<?php

use App\Models\BlogPost;
use Database\Seeders\BlogPostSeeder;
use Illuminate\Support\Facades\Storage;

test('the journal lists published posts and hides drafts', function () {
    BlogPost::factory()->create(['title' => 'Visible Story', 'image' => 'blogs/a.jpg']);
    BlogPost::factory()->create(['title' => 'Secret Draft', 'is_active' => false]);

    $this->get(route('blogs.index'))
        ->assertSuccessful()
        ->assertSee('Visible Story')
        ->assertSee('storage/blogs/a.jpg', false)
        ->assertDontSee('Secret Draft');
});

test('the article page shows the saved body and summary', function () {
    $post = BlogPost::factory()->create(['summary' => 'Short intro', 'body' => '<h2>Inside the article</h2>']);

    $this->get(route('blogs.show', $post->slug))
        ->assertSuccessful()
        ->assertSee('Short intro')
        ->assertSee('<h2>Inside the article</h2>', false);
});

test('a plain text body keeps its line breaks and is escaped', function () {
    $post = BlogPost::factory()->create(['body' => "First line\nSecond & last"]);

    expect($post->body_html)->toContain('<br />')->toContain('Second &amp; last');
});

test('posts with the same or non latin titles get unique slugs', function () {
    $first = BlogPost::factory()->create(['title' => 'New Arrivals!']);
    $second = BlogPost::factory()->create(['title' => 'New Arrivals!']);
    $third = BlogPost::factory()->create(['title' => '!!!']);
    $fourth = BlogPost::factory()->create(['title' => '???']);

    expect([$first->slug, $second->slug, $third->slug, $fourth->slug])
        ->toBe(['new-arrivals', 'new-arrivals-2', 'post', 'post-2']);
});

test('older posts move to the second page', function () {
    BlogPost::factory()->create(['title' => 'Oldest Story', 'created_at' => now()->subYear()]);
    BlogPost::factory()->count(7)->create();

    $this->get(route('blogs.index'))->assertDontSee('Oldest Story')->assertSee('Page 1 of 2');
    $this->get(route('blogs.index', ['page' => 2]))->assertSee('Oldest Story');
});

test('the seeder publishes the footwear posts with photos once', function () {
    Storage::fake('public');

    $this->seed(BlogPostSeeder::class);
    $this->seed(BlogPostSeeder::class);

    expect(BlogPost::count())->toBe(4);
    BlogPost::all()->each(fn (BlogPost $post) => Storage::disk('public')->assertExists($post->image));
});
