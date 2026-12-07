<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'description', 'image', 'video', 'show_video', 'is_active', 'is_trending'];

    protected $attributes = [
        'show_video' => true,
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_trending' => 'boolean',
            'show_video' => 'boolean',
        ];
    }

    /**
     * Determine whether the frontend should display the video instead of the image.
     */
    public function displaysVideo(): bool
    {
        return ! empty($this->video) && $this->show_video;
    }

    public function subCategories(): HasMany
    {
        return $this->hasMany(SubCategory::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
