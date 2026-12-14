<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductOrderLock;
use Closure;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

/**
 * Blocks a customer from re-ordering the same product for six hours after a successful order.
 *
 * A customer is matched by any of: logged-in user id, a persistent first-party guest cookie,
 * or the order phone number (so the same guest is recognised on another browser or device).
 */
class ProductOrderLockService
{
    public const GUEST_COOKIE = 'qb_order_guest';

    public const MESSAGE = 'You have already ordered this product. You can order it again after 6 hours.';

    private const GUEST_COOKIE_MINUTES = 60 * 24 * 365;

    private const MUTEX_SECONDS = 15;

    private const MUTEX_WAIT_SECONDS = 10;

    /**
     * Read the guest identifier cookie, issuing a new one when missing or malformed.
     */
    public function guestKey(Request $request): string
    {
        $guestKey = $request->cookie(self::GUEST_COOKIE);

        if (is_string($guestKey) && preg_match('/^[A-Za-z0-9]{40}$/', $guestKey)) {
            return $guestKey;
        }

        $guestKey = Str::random(40);
        Cookie::queue(self::GUEST_COOKIE, $guestKey, self::GUEST_COOKIE_MINUTES);

        return $guestKey;
    }

    /**
     * @return array{user_id: int|null, guest_key: string, phone: string|null}
     */
    public function identityFor(Request $request, ?string $phone = null): array
    {
        $phone = BizmationService::normalizePhone11($phone);

        return [
            'user_id' => $request->user()?->id,
            'guest_key' => $this->guestKey($request),
            'phone' => $phone ?: null,
        ];
    }

    /**
     * Active locks for the customer, one (the longest-running) per product, keyed by product id.
     *
     * @param  array{user_id: int|null, guest_key: string|null, phone: string|null}  $identity
     * @param  iterable<int|string|null>  $productIds
     * @return Collection<int, ProductOrderLock>
     */
    public function activeLocks(array $identity, iterable $productIds): Collection
    {
        $productIds = collect($productIds)->filter()->map(fn ($id): int => (int) $id)->unique()->values();

        if ($productIds->isEmpty() || (! $identity['user_id'] && ! $identity['guest_key'] && ! $identity['phone'])) {
            return collect();
        }

        return ProductOrderLock::query()
            ->active()
            ->whereIn('product_id', $productIds)
            ->where(function ($query) use ($identity): void {
                if ($identity['user_id']) {
                    $query->orWhere('user_id', $identity['user_id']);
                }
                if ($identity['guest_key']) {
                    $query->orWhere('guest_key', $identity['guest_key']);
                }
                if ($identity['phone']) {
                    $query->orWhere('customer_phone', $identity['phone']);
                }
            })
            ->with('product:id,name')
            ->orderByDesc('expires_at')
            ->get()
            ->unique('product_id')
            ->keyBy('product_id');
    }

    /**
     * Shape locks for the storefront. Remaining time comes from the server clock, never the device.
     *
     * @param  Collection<int, ProductOrderLock>  $locks
     * @return list<array{product_id: int, product_name: string|null, expires_at: string, remaining_seconds: int, message: string}>
     */
    public function present(Collection $locks): array
    {
        return $locks->map(fn (ProductOrderLock $lock): array => [
            'product_id' => (int) $lock->product_id,
            'product_name' => $lock->product?->name,
            'expires_at' => $lock->expires_at->toIso8601String(),
            'remaining_seconds' => max(0, (int) now()->diffInSeconds($lock->expires_at, false)),
            'message' => self::MESSAGE,
        ])->values()->all();
    }

    /**
     * Lock every product in the order for the customer. Safe to call more than once.
     *
     * @param  array{user_id: int|null, guest_key: string|null, phone: string|null}  $identity
     */
    public function lockOrderedProducts(Order $order, array $identity): void
    {
        $orderedProductIds = $order->items()->whereNotNull('product_id')->pluck('product_id')->unique();
        $existingProductIds = Product::whereIn('id', $orderedProductIds)->pluck('id');

        $lockedAt = $order->created_at ?? now();

        foreach ($existingProductIds as $productId) {
            ProductOrderLock::firstOrCreate(
                ['order_id' => $order->id, 'product_id' => $productId],
                [
                    'user_id' => $identity['user_id'],
                    'guest_key' => $identity['guest_key'],
                    'customer_phone' => $identity['phone'],
                    'locked_at' => $lockedAt,
                    'expires_at' => $lockedAt->copy()->addHours(ProductOrderLock::LOCK_HOURS),
                ]
            );
        }
    }

    /**
     * Remove the locks of an order that did not complete (e.g. failed or cancelled online payment).
     */
    public function releaseOrder(Order $order): int
    {
        return ProductOrderLock::where('order_id', $order->id)->delete();
    }

    /**
     * Run the callback while holding an atomic lock for each of the customer's identifiers,
     * so simultaneous checkouts by the same customer are serialised.
     *
     * @template TResult
     *
     * @param  array{user_id: int|null, guest_key: string|null, phone: string|null}  $identity
     * @param  Closure(): TResult  $callback
     * @return TResult
     *
     * @throws LockTimeoutException
     */
    public function withCustomerMutex(array $identity, Closure $callback): mixed
    {
        $keys = collect([
            $identity['user_id'] ? 'user:'.$identity['user_id'] : null,
            $identity['guest_key'] ? 'guest:'.$identity['guest_key'] : null,
            $identity['phone'] ? 'phone:'.$identity['phone'] : null,
        ])->filter()->sort()->values()->all();

        $run = $callback;
        foreach (array_reverse($keys) as $key) {
            $inner = $run;
            $run = fn () => Cache::lock('product-order-lock:'.$key, self::MUTEX_SECONDS)
                ->block(self::MUTEX_WAIT_SECONDS, $inner);
        }

        return $run();
    }
}
