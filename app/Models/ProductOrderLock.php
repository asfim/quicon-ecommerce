<?php

namespace App\Models;

use Database\Factories\ProductOrderLockFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A customer's temporary block on re-ordering one product after a successful order.
 */
class ProductOrderLock extends Model
{
    /** @use HasFactory<ProductOrderLockFactory> */
    use HasFactory, Prunable;

    /**
     * How long a product stays locked for the customer after an order.
     */
    public const LOCK_HOURS = 6;

    protected $fillable = [
        'product_id',
        'order_id',
        'user_id',
        'guest_key',
        'customer_phone',
        'locked_at',
        'expires_at',
    ];

    /**
     * @return array{locked_at: 'datetime', expires_at: 'datetime'}
     */
    protected function casts(): array
    {
        return [
            'locked_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Locks that have not yet expired.
     *
     * @param  Builder<ProductOrderLock>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('expires_at', '>', now());
    }

    /**
     * Expired locks are kept for a day for support lookups, then pruned.
     *
     * @return Builder<ProductOrderLock>
     */
    public function prunable(): Builder
    {
        return static::where('expires_at', '<=', now()->subDay());
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
