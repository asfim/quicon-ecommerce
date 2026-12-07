<?php

namespace App\Models;

use Database\Factories\BlogPostFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    /** @use HasFactory<BlogPostFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'summary',
        'body',
        'image',
        'is_active',
        'views',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'views' => 'integer',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }

    /**
     * Body as HTML. A post typed as plain text keeps its line breaks.
     */
    public function getBodyHtmlAttribute(): string
    {
        $body = (string) $this->body;

        return $body === strip_tags($body) ? nl2br(e($body)) : $body;
    }

    public function getReadingMinutesAttribute(): int
    {
        $words = preg_split('/\s+/u', trim(strip_tags((string) $this->body)), -1, PREG_SPLIT_NO_EMPTY);

        return max(1, (int) ceil(count($words) / 200));
    }

    private function uniqueSlug(): string
    {
        $base = Str::slug($this->title) ?: 'post';
        $slug = $base;

        for ($i = 2; static::where('slug', $slug)->whereKeyNot($this->getKey() ?? 0)->exists(); $i++) {
            $slug = $base.'-'.$i;
        }

        return $slug;
    }

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        parent::booted();

        static::saving(function (BlogPost $post) {
            if (empty($post->slug) || $post->isDirty('title')) {
                $post->slug = $post->uniqueSlug();
            }
        });
    }
}
