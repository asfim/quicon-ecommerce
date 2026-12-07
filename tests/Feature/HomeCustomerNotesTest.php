<?php

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

test('customer notes scroll in two opposite rows of five cards', function () {
    $content = $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Customer Notes')
        ->assertSee('qbr-row is-rightward', false)
        ->assertSee('qbr-row is-leftward', false)
        ->getContent();

    // Five cards per row, each row rendered twice for the seamless loop.
    expect(substr_count($content, 'class="qbr-card"'))->toBe(20);
});

function homeReviewProduct(): Product
{
    return Product::create([
        'name' => 'Rose Slingback',
        'slug' => 'rose-slingback',
        'sku' => 'ROSE-1',
        'category_id' => Category::create(['name' => 'Heels', 'is_active' => true])->id,
        'brand_id' => Brand::create(['name' => 'Quicon', 'is_active' => true])->id,
        'price' => 1500,
        'stock' => 5,
        'is_active' => true,
    ]);
}

function reviewsAdmin(): Admin
{
    test()->seed(RolePermissionSeeder::class);
    $admin = Admin::create(['email' => 'reviews-admin@example.com', 'password' => bcrypt('password123')]);
    $admin->assignRole('Super Admin');

    return $admin;
}

test('only reviews the admin switches on replace the sample notes', function () {
    $this->withoutMiddleware(ValidateCsrfToken::class);
    $product = homeReviewProduct();
    $review = Review::factory()->create(['product_id' => $product->id, 'name' => 'Real Buyer', 'comment' => 'Fits me well']);

    $this->get(route('home'))->assertSee('Nusrat Jahan')->assertDontSee('Fits me well');

    $this->actingAs(reviewsAdmin(), 'admin')
        ->patch(route('admin.reviews.toggle-homepage', $review))
        ->assertSessionHas('success');

    $this->get(route('home'))
        ->assertSee('Fits me well')
        ->assertSee('Rose Slingback')
        ->assertDontSee('Nusrat Jahan')
        ->assertDontSee('Verified Buyer');
});

test('the public review form cannot put a review on the homepage', function () {
    $this->withoutMiddleware(ValidateCsrfToken::class);
    $product = homeReviewProduct();

    $this->post(route('product.review.store', $product), [
        'name' => 'Spammer', 'rating' => 5, 'comment' => 'Buy cheap stuff', 'show_on_homepage' => 1,
    ]);

    expect(Review::sole()->show_on_homepage)->toBeFalse();
});

test('guests cannot switch a review on', function () {
    $this->withoutMiddleware(ValidateCsrfToken::class);
    $review = Review::factory()->create(['product_id' => homeReviewProduct()->id]);

    $this->patch(route('admin.reviews.toggle-homepage', $review))->assertRedirect();

    expect($review->fresh()->show_on_homepage)->toBeFalse();
});

test('admin edits the heading and can hide the section', function () {
    $this->withoutMiddleware(ValidateCsrfToken::class);
    $admin = reviewsAdmin();

    $this->actingAs($admin, 'admin')
        ->post(route('admin.settings.homepage.update', 'reviews_config'), ['is_enabled' => '1', 'title' => 'Happy Feet'])
        ->assertSessionHasNoErrors();
    $this->get(route('home'))->assertSee('Happy Feet')->assertDontSee('Loved Across Bangladesh');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.settings.homepage', ['tab' => 'reviews_config']))
        ->assertSee('Choose reviews');
    $this->actingAs($admin, 'admin')->get(route('admin.reviews.index'))->assertSuccessful();

    $this->actingAs($admin, 'admin')->post(route('admin.settings.homepage.update', 'reviews_config'), ['title' => 'Off']);
    $this->get(route('home'))->assertDontSee('class="qbr-section"', false);
});
