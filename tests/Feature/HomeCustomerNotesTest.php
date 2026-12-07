<?php

use App\Models\Admin;
use App\Models\Testimonial;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\TestimonialSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->withoutMiddleware(ValidateCsrfToken::class);
    $this->seed(RolePermissionSeeder::class);
    Storage::fake('public');

    $this->admin = Admin::create(['email' => 'testimonial-admin@example.com', 'password' => bcrypt('password123')]);
    $this->admin->assignRole('Super Admin');
});

function testimonialPhoto(): UploadedFile
{
    return UploadedFile::fake()->createWithContent('face.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
}

test('testimonials scroll in two opposite rows of at least five cards', function () {
    $this->seed(TestimonialSeeder::class);

    $content = $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Customer Notes')
        ->assertSee('Nusrat Jahan')
        ->assertSee('qbr-row is-rightward', false)
        ->assertSee('qbr-row is-leftward', false)
        ->getContent();

    // Five cards per row, each row rendered twice for the seamless loop.
    expect(substr_count($content, 'class="qbr-card"'))->toBe(20);
});

test('the section is hidden without a visible testimonial', function () {
    Testimonial::factory()->create(['is_active' => false]);

    $this->get(route('home'))->assertSuccessful()->assertDontSee('class="qbr-section"', false);
});

test('admin adds, edits and deletes a testimonial with its image', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.testimonials.create'))
        ->assertSuccessful()
        ->assertSee('name="description"', false);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.testimonials.store'), [
            'name' => 'Mitu Akter', 'rating' => 4, 'description' => 'Very comfortable', 'image' => testimonialPhoto(), 'is_active' => '1',
        ])
        ->assertRedirect(route('admin.testimonials.index'));

    $testimonial = Testimonial::sole();
    $firstImage = $testimonial->image;
    Storage::disk('public')->assertExists($firstImage);
    $this->get(route('home'))->assertSee('Very comfortable')->assertSee('storage/'.$firstImage, false);

    $this->actingAs($this->admin, 'admin')->get(route('admin.testimonials.index'))->assertSee('Mitu Akter');
    $this->actingAs($this->admin, 'admin')->get(route('admin.testimonials.edit', $testimonial))->assertSee('Remove image');

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.testimonials.update', $testimonial), [
            'name' => 'Mitu Akter', 'rating' => 5, 'description' => 'Still love them', 'image' => testimonialPhoto(), 'is_active' => '1',
        ])
        ->assertSessionHasNoErrors();

    $testimonial->refresh();
    expect($testimonial->description)->toBe('Still love them')->and($testimonial->rating)->toBe(5);
    Storage::disk('public')->assertMissing($firstImage);

    $this->actingAs($this->admin, 'admin')->delete(route('admin.testimonials.destroy', $testimonial));

    expect(Testimonial::count())->toBe(0);
    Storage::disk('public')->assertMissing($testimonial->image);
});

test('invalid testimonials are rejected', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.testimonials.store'), ['name' => '', 'rating' => 6, 'description' => ''])
        ->assertSessionHasErrors(['name', 'rating', 'description']);
});

test('guests and admins without permission cannot manage testimonials', function () {
    $this->get(route('admin.testimonials.index'))->assertRedirect();

    $plain = Admin::create(['email' => 'plain-admin@example.com', 'password' => bcrypt('password123')]);
    $this->actingAs($plain, 'admin')
        ->post(route('admin.testimonials.store'), ['name' => 'A', 'rating' => 5, 'description' => 'B'])
        ->assertForbidden();
});

test('admin edits the heading and can hide the section', function () {
    Testimonial::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.settings.homepage.update', 'reviews_config'), ['is_enabled' => '1', 'title' => 'Happy Feet'])
        ->assertSessionHasNoErrors();
    $this->get(route('home'))->assertSee('Happy Feet')->assertDontSee('Loved Across Bangladesh');

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.settings.homepage', ['tab' => 'reviews_config']))
        ->assertSee('Manage testimonials');

    $this->actingAs($this->admin, 'admin')->post(route('admin.settings.homepage.update', 'reviews_config'), ['title' => 'Off']);
    $this->get(route('home'))->assertDontSee('class="qbr-section"', false);
});
