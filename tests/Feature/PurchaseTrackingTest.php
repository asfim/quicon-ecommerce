<?php

use App\Models\MarketingSetting;
use App\Models\Order;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    Http::fake(['https://graph.facebook.com/*' => Http::response(['events_received' => 1])]);

    MarketingSetting::create([
        'pixel_id' => '1713374416984120',
        'capi_token' => 'capi-secret',
        'is_pixel_enabled' => true,
        'is_capi_enabled' => true,
    ]);
});

function purchaseOrder(array $attributes = []): Order
{
    $order = Order::create(array_merge([
        'invoice_no' => 'INV-'.fake()->unique()->numerify('######'),
        'customer_name' => 'Tanvir Ahmed',
        'customer_phone' => '01711223344',
        'customer_address' => 'Dhanmondi, Dhaka',
        'shipping_method' => 'inside_dhaka',
        'shipping_cost' => 60,
        'payment_method' => 'cod',
        'payment_status' => 'pending',
        'order_status' => 'pending',
        'discount_amount' => 0,
        'subtotal' => 1500,
        'tax' => 0,
        'total' => 1560,
    ], $attributes));

    $order->items()->create([
        'product_id' => null,
        'product_name' => 'Premium Shoe',
        'price' => 750,
        'original_price' => 750,
        'quantity' => 2,
        'line_total' => 1500,
    ]);

    return $order;
}

function sentPurchases(): array
{
    return Http::recorded()
        ->map(fn ($pair) => $pair[0]->data()['data'][0] ?? [])
        ->filter(fn ($event) => ($event['event_name'] ?? null) === 'Purchase')
        ->values()
        ->all();
}

test('thank-you page sends one server Purchase with the same event id as the pixel', function () {
    $order = purchaseOrder();

    $this->get(route('order.invoice', $order->invoice_no))
        ->assertSuccessful()
        ->assertSee('trackPurchase: true', false)
        ->assertSee('"pur_'.$order->invoice_no.'"', false);

    $purchases = sentPurchases();
    expect($purchases)->toHaveCount(1)
        ->and($purchases[0]['event_id'])->toBe('pur_'.$order->invoice_no)
        ->and($purchases[0]['custom_data']['value'])->toEqual(1560)
        ->and($purchases[0]['custom_data']['num_items'])->toBe(2)
        ->and($purchases[0]['user_data']['ph'][0])->toBe(hash('sha256', '8801711223344'))
        ->and($order->fresh()->purchase_tracked_at)->not->toBeNull();
});

test('reopening the thank-you page does not send Purchase again', function () {
    $order = purchaseOrder();

    $this->get(route('order.invoice', $order->invoice_no))->assertSuccessful();
    $this->get(route('order.invoice', $order->invoice_no))
        ->assertSuccessful()
        ->assertSee('trackPurchase: false', false);

    expect(sentPurchases())->toHaveCount(1);
});

test('unpaid online order sends no Purchase until it is paid', function () {
    $order = purchaseOrder(['payment_method' => 'sslcommerz']);

    $this->get(route('order.invoice', $order->invoice_no))
        ->assertSuccessful()
        ->assertSee('trackPurchase: false', false);
    expect(sentPurchases())->toHaveCount(0);

    $order->update(['payment_status' => 'paid']);

    $this->get(route('order.invoice', $order->invoice_no))->assertSee('trackPurchase: true', false);
    expect(sentPurchases())->toHaveCount(1);
});

test('browser cannot send a Purchase through the tracking endpoint', function () {
    $this->postJson(route('meta.capi.track'), [
        'event_name' => 'purchase',
        'event_id' => 'pur_fake',
        'custom_data' => ['value' => 99999, 'currency' => 'BDT'],
    ])->assertStatus(422);

    expect(sentPurchases())->toHaveCount(0);
});

test('checkout page has no Purchase event and the pixel ignores button clicks', function () {
    $this->get(route('checkout'))
        ->assertSuccessful()
        ->assertDontSee('purchaseEventId', false)
        ->assertDontSee("'Purchase'", false);

    $script = file_get_contents(public_path('frontend/js/storefront.js'));
    expect($script)->toContain("window.fbq('set', 'autoConfig', false, MKT.pixelId);")
        ->and(substr_count($script, "'Purchase'"))->toBe(1);
});

test('order button and form use the new ids so old Meta button rules no longer match', function () {
    $this->get(route('checkout'))
        ->assertSuccessful()
        ->assertSee('id="qc-checkout-order"', false)
        ->assertSee('id="qc-order-confirm"', false)
        ->assertDontSee('checkout-submit-btn', false)
        ->assertDontSee('id="checkout-form"', false);
});
