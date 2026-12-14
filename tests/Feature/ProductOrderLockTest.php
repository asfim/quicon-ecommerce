<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductOrderLock;
use App\Models\User;
use App\Services\ProductOrderLockService;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;

beforeEach(function () {
    $this->withoutMiddleware(ValidateCsrfToken::class);
    Http::fake();

    $category = Category::create(['name' => 'Heels', 'is_active' => true]);
    $brand = Brand::create(['name' => 'Quicon', 'is_active' => true]);

    $makeProduct = fn (string $name): Product => Product::create([
        'name' => $name,
        'slug' => str($name)->slug()->toString(),
        'category_id' => $category->id,
        'brand_id' => $brand->id,
        'price' => 1000,
        'stock' => 50,
        'is_active' => true,
    ]);

    $this->productA = $makeProduct('Lock Pump A');
    $this->productB = $makeProduct('Lock Pump B');
    $this->productC = $makeProduct('Lock Pump C');
});

/**
 * @param  list<Product>  $products
 * @return array<string, mixed>
 */
function lockOrderPayload(array $products, string $phone = '01711000001'): array
{
    $items = array_map(fn (Product $product): array => [
        'product_id' => $product->id,
        'product_name' => $product->name,
        'price' => 1000,
        'quantity' => 1,
    ], $products);

    return [
        'customer_name' => 'Nusrat Jahan',
        'customer_phone' => $phone,
        'customer_address' => 'House 1, Road 2, Dhanmondi, Dhaka',
        'shipping_method' => 'inside_dhaka',
        'shipping_cost' => 60,
        'payment_method' => 'cod',
        'subtotal' => 1000 * count($items),
        'tax' => 0,
        'total' => 1000 * count($items) + 60,
        'items' => $items,
    ];
}

/**
 * Place an order as a guest browser identified by the given cookie (or a fresh browser when null).
 */
function placeLockOrder(object $test, array $payload, ?string $guestKey = null): TestResponse
{
    $request = $guestKey ? $test->withCredentials()->withCookie(ProductOrderLockService::GUEST_COOKIE, $guestKey) : $test;

    return $request->postJson(route('order.store'), $payload);
}

function guestKeyFrom(TestResponse $response): string
{
    return $response->getCookie(ProductOrderLockService::GUEST_COOKIE)->getValue();
}

test('a placed order locks each ordered product for that customer for six hours', function () {
    $response = placeLockOrder($this, lockOrderPayload([$this->productA, $this->productB]))
        ->assertSuccessful()
        ->assertJson(['success' => true]);

    $order = Order::where('invoice_no', $response->json('invoice_no'))->firstOrFail();
    $locks = ProductOrderLock::where('order_id', $order->id)->get();

    expect($locks)->toHaveCount(2)
        ->and($locks->pluck('product_id')->sort()->values()->all())->toBe([$this->productA->id, $this->productB->id])
        ->and($locks->first()->customer_phone)->toBe('01711000001')
        ->and($locks->first()->guest_key)->toBe(guestKeyFrom($response))
        ->and($locks->first()->expires_at->equalTo($order->created_at->copy()->addHours(6)))->toBeTrue();
});

test('the same customer cannot order the same product twice within six hours', function () {
    $first = placeLockOrder($this, lockOrderPayload([$this->productA]))->assertSuccessful();

    placeLockOrder($this, lockOrderPayload([$this->productA]), guestKeyFrom($first))
        ->assertStatus(422)
        ->assertJson([
            'success' => false,
            'code' => 'products_locked',
            'restricted_items' => [['product_id' => $this->productA->id, 'product_name' => 'Lock Pump A']],
        ])
        ->assertJsonPath('message', fn (string $message) => str_contains($message, 'You have already ordered this product. You can order it again after 6 hours.'));

    expect(Order::count())->toBe(1);
});

test('the same customer can order a different product right away', function () {
    $first = placeLockOrder($this, lockOrderPayload([$this->productA]))->assertSuccessful();

    placeLockOrder($this, lockOrderPayload([$this->productB]), guestKeyFrom($first))
        ->assertSuccessful()
        ->assertJson(['success' => true]);

    expect(Order::count())->toBe(2);
});

test('only the locked product is restricted when the cart mixes locked and unlocked products', function () {
    $first = placeLockOrder($this, lockOrderPayload([$this->productA]))->assertSuccessful();
    $guestKey = guestKeyFrom($first);

    $this->withCredentials()->withCookie(ProductOrderLockService::GUEST_COOKIE, $guestKey)
        ->postJson(route('order.product-locks'), [
            'product_ids' => [$this->productA->id, $this->productB->id, $this->productC->id],
        ])
        ->assertSuccessful()
        ->assertJsonCount(1, 'locks')
        ->assertJsonPath('locks.0.product_id', $this->productA->id)
        ->assertJsonPath('locks.0.remaining_seconds', fn (int $seconds) => $seconds > 6 * 3600 - 60 && $seconds <= 6 * 3600);

    $mixed = placeLockOrder($this, lockOrderPayload([$this->productA, $this->productB, $this->productC]), $guestKey)
        ->assertStatus(422);
    expect(collect($mixed->json('restricted_items'))->pluck('product_id')->all())->toBe([$this->productA->id]);

    placeLockOrder($this, lockOrderPayload([$this->productB, $this->productC]), $guestKey)
        ->assertSuccessful();

    expect(Order::count())->toBe(2);
});

test('a different customer can order the same product', function () {
    placeLockOrder($this, lockOrderPayload([$this->productA], '01711000001'))->assertSuccessful();

    placeLockOrder($this, lockOrderPayload([$this->productA], '01811000002'))
        ->assertSuccessful();

    expect(Order::count())->toBe(2);
});

test('the lock expires exactly six hours after the order', function () {
    $this->freezeTime();
    $first = placeLockOrder($this, lockOrderPayload([$this->productA]))->assertSuccessful();
    $guestKey = guestKeyFrom($first);

    $this->travel(6)->hours();
    $this->travel(-1)->seconds();
    placeLockOrder($this, lockOrderPayload([$this->productA]), $guestKey)->assertStatus(422);

    $this->travel(1)->seconds();
    placeLockOrder($this, lockOrderPayload([$this->productA]), $guestKey)->assertSuccessful();
});

test('the lock survives a page refresh and is seen from another browser by the same logged in user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('order.store'), lockOrderPayload([$this->productA]))
        ->assertSuccessful();

    expect(ProductOrderLock::first()->user_id)->toBe($user->id);

    // Another device: fresh browser (no guest cookie) and a different phone number
    $this->actingAs($user)
        ->postJson(route('order.product-locks'), ['product_ids' => [$this->productA->id]])
        ->assertJsonPath('locks.0.product_id', $this->productA->id);

    $this->actingAs($user)
        ->postJson(route('order.store'), lockOrderPayload([$this->productA], '01911000009'))
        ->assertStatus(422);
});

test('a guest is recognised by phone number on another browser', function () {
    placeLockOrder($this, lockOrderPayload([$this->productA], '01711000001'))->assertSuccessful();

    // New browser, no cookie: checkout check after typing the phone, then the direct submit
    $this->postJson(route('order.product-locks'), ['product_ids' => [$this->productA->id], 'phone' => '+8801711000001'])
        ->assertJsonPath('locks.0.product_id', $this->productA->id);

    placeLockOrder($this, lockOrderPayload([$this->productA], '01711000001'))
        ->assertStatus(422);
});

test('a guest is recognised by the browser cookie even with a different phone', function () {
    $first = placeLockOrder($this, lockOrderPayload([$this->productA], '01711000001'))->assertSuccessful();

    placeLockOrder($this, lockOrderPayload([$this->productA], '01811000002'), guestKeyFrom($first))
        ->assertStatus(422);
});

test('a direct api request cannot bypass the lock with a different item name or price', function () {
    $first = placeLockOrder($this, lockOrderPayload([$this->productA]))->assertSuccessful();

    $payload = lockOrderPayload([$this->productA]);
    $payload['items'][0]['product_name'] = 'Something Else';
    $payload['items'][0]['price'] = 1;
    $payload['items'][0]['quantity'] = 3;

    placeLockOrder($this, $payload, guestKeyFrom($first))->assertStatus(422);

    expect(Order::count())->toBe(1);
});

test('a stale checkout mutex left by a crashed request does not block the customer', function () {
    $this->freezeTime();
    $heldLock = Cache::lock('product-order-lock:phone:01711000001', 15);
    expect($heldLock->get())->toBeTrue();

    $this->travel(20)->seconds();

    // Lock expired while waiting → order goes through
    placeLockOrder($this, lockOrderPayload([$this->productA]))->assertSuccessful();
});

test('a checkout is refused while another checkout for the same customer is still running', function () {
    $service = Mockery::mock(ProductOrderLockService::class)->makePartial();
    $service->shouldReceive('withCustomerMutex')->andThrow(new LockTimeoutException);
    $this->app->instance(ProductOrderLockService::class, $service);

    placeLockOrder($this, lockOrderPayload([$this->productA]))->assertStatus(429);

    expect(Order::count())->toBe(0)
        ->and(ProductOrderLock::count())->toBe(0);
});

test('the lock is re-checked inside the customer mutex before the order is created', function () {
    $first = placeLockOrder($this, lockOrderPayload([$this->productB]))->assertSuccessful();
    $existingOrder = Order::firstOrFail();

    // Simulate a parallel request that committed an order for product A after this request's early check
    $service = Mockery::mock(ProductOrderLockService::class)->makePartial();
    $service->shouldReceive('withCustomerMutex')->andReturnUsing(function (array $identity, Closure $callback) use ($existingOrder) {
        ProductOrderLock::factory()->create([
            'product_id' => $this->productA->id,
            'order_id' => $existingOrder->id,
            'guest_key' => $identity['guest_key'],
            'customer_phone' => $identity['phone'],
        ]);

        return $callback();
    });
    $this->app->instance(ProductOrderLockService::class, $service);

    placeLockOrder($this, lockOrderPayload([$this->productA]), guestKeyFrom($first))
        ->assertStatus(422)
        ->assertJsonPath('code', 'products_locked');

    expect(Order::count())->toBe(1);
});

test('a failed or cancelled online payment releases the product locks', function (string $route) {
    $response = placeLockOrder($this, lockOrderPayload([$this->productA]))->assertSuccessful();
    $order = Order::where('invoice_no', $response->json('invoice_no'))->firstOrFail();
    expect(ProductOrderLock::where('order_id', $order->id)->count())->toBe(1);

    $this->post(route($route), ['tran_id' => $order->invoice_no])->assertRedirect();

    expect(ProductOrderLock::where('order_id', $order->id)->count())->toBe(0);

    placeLockOrder($this, lockOrderPayload([$this->productA]), guestKeyFrom($response))->assertSuccessful();
})->with(['sslc.failure', 'sslc.cancel']);

test('expired locks are inactive and old ones are pruned', function () {
    $order = Order::create([
        'invoice_no' => 'INV-LOCK-PRUNE',
        'customer_name' => 'Old Customer',
        'customer_phone' => '01711000001',
        'customer_address' => 'Dhaka',
        'shipping_method' => 'inside_dhaka',
        'shipping_cost' => 60,
        'payment_method' => 'cod',
        'subtotal' => 1000,
        'tax' => 0,
        'total' => 1060,
    ]);

    $expired = ProductOrderLock::factory()->expired()->create(['product_id' => $this->productA->id, 'order_id' => $order->id, 'customer_phone' => '01711000001']);
    $active = ProductOrderLock::factory()->create(['product_id' => $this->productB->id, 'order_id' => $order->id, 'customer_phone' => '01711000001']);

    expect(ProductOrderLock::active()->pluck('id')->all())->toBe([$active->id]);

    $this->travel(2)->days();
    $this->artisan('model:prune', ['--model' => [ProductOrderLock::class]])->assertSuccessful();

    expect(ProductOrderLock::whereKey($expired->id)->exists())->toBeFalse();
});

test('cart, checkout and product pages expose the lock hooks', function () {
    $this->get(route('checkout'))->assertSuccessful()->assertSee('id="checkout-restricted-items"', false);
    $this->get(route('product.details', $this->productA->slug))->assertSuccessful()->assertSee('id="pd-order-lock-notice"', false);
    $this->get(route('cart'))->assertSuccessful()->assertSee('productLocksUrl', false);
});
