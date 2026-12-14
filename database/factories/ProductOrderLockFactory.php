<?php

namespace Database\Factories;

use App\Models\ProductOrderLock;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Product and Order have no factories, so callers pass `product_id` and `order_id`.
 *
 * @extends Factory<ProductOrderLock>
 */
class ProductOrderLockFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lockedAt = now();

        return [
            'user_id' => null,
            'guest_key' => Str::random(40),
            'customer_phone' => '017'.fake()->numerify('########'),
            'locked_at' => $lockedAt,
            'expires_at' => $lockedAt->copy()->addHours(ProductOrderLock::LOCK_HOURS),
        ];
    }

    /**
     * A lock whose six-hour window has already passed.
     */
    public function expired(): static
    {
        return $this->state(fn (): array => [
            'locked_at' => now()->subHours(ProductOrderLock::LOCK_HOURS + 1),
            'expires_at' => now()->subHour(),
        ]);
    }
}
