<?php

use App\Models\Admin;
use App\Models\Category;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->withoutMiddleware(ValidateCsrfToken::class);
    $this->seed(RolePermissionSeeder::class);
    Storage::fake('public');

    $this->admin = Admin::create([
        'email' => 'category-video@example.com',
        'password' => bcrypt('password123'),
    ]);
    $this->admin->assignRole('Super Admin');
});

test('category create page shows video upload field', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.categories.create'))
        ->assertSuccessful()
        ->assertSee('name="video"', false);
});

test('admin can create a category with a video', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.categories.store'), [
            'name' => 'Heels',
            'is_active' => 1,
            'video' => UploadedFile::fake()->create('promo.mp4', 1024, 'video/mp4'),
        ])
        ->assertRedirect(route('admin.categories.index'));

    $category = Category::where('name', 'Heels')->firstOrFail();

    expect($category->video)->toStartWith('categories/videos/');
    Storage::disk('public')->assertExists($category->video);
});

test('category video upload rejects non video files', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.categories.store'), [
            'name' => 'Flats',
            'video' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
        ])
        ->assertSessionHasErrors('video');
});

test('admin can replace and remove a category video', function () {
    $oldPath = UploadedFile::fake()->create('old.mp4', 100, 'video/mp4')->store('categories/videos', 'public');
    $category = Category::create(['name' => 'Sandals', 'is_active' => true, 'video' => $oldPath]);

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.categories.update', $category), [
            'name' => 'Sandals',
            'is_active' => 1,
            'video' => UploadedFile::fake()->create('new.webm', 100, 'video/webm'),
        ])
        ->assertRedirect(route('admin.categories.index'));

    $category->refresh();
    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($category->video);

    $newPath = $category->video;

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.categories.update', $category), [
            'name' => 'Sandals',
            'is_active' => 1,
            'remove_video' => 1,
        ]);

    expect($category->refresh()->video)->toBeNull();
    Storage::disk('public')->assertMissing($newPath);
});

test('category video is rendered on the frontend category cards', function () {
    Category::create(['name' => 'Loafers', 'is_active' => true, 'video' => 'categories/videos/loafers.mp4']);

    $this->get(route('categories.index'))
        ->assertSuccessful()
        ->assertSee('storage/categories/videos/loafers.mp4', false)
        ->assertSee('<video', false);

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('storage/categories/videos/loafers.mp4', false);
});

test('category index lists the video and the frontend media toggle', function () {
    Category::create(['name' => 'Boots', 'is_active' => true, 'video' => 'categories/videos/boots.mp4']);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.categories.index'))
        ->assertSuccessful()
        ->assertSee('storage/categories/videos/boots.mp4', false)
        ->assertSee('frontend-media-select', false);
});

test('admin can select frontend media between video and image', function () {
    $category = Category::create(['name' => 'Mules', 'is_active' => true, 'video' => 'categories/videos/mules.mp4']);

    expect($category->refresh()->show_video)->toBeTrue();

    $this->actingAs($this->admin, 'admin')
        ->patchJson(route('admin.categories.update-media', $category), ['media' => 'image'])
        ->assertSuccessful()
        ->assertJson(['show_video' => false]);

    expect($category->refresh()->show_video)->toBeFalse();

    $this->get(route('categories.index'))
        ->assertSuccessful()
        ->assertDontSee('storage/categories/videos/mules.mp4', false);

    $this->actingAs($this->admin, 'admin')
        ->patchJson(route('admin.categories.update-media', $category), ['media' => 'video'])
        ->assertJson(['show_video' => true]);

    $this->get(route('categories.index'))
        ->assertSee('storage/categories/videos/mules.mp4', false)
        ->assertSee('cat-media-fit', false);
});

test('selecting video media requires an uploaded video', function () {
    $category = Category::create(['name' => 'Wedges', 'is_active' => true]);

    $this->actingAs($this->admin, 'admin')
        ->patchJson(route('admin.categories.update-media', $category), ['media' => 'video'])
        ->assertUnprocessable();

    $this->actingAs($this->admin, 'admin')
        ->patchJson(route('admin.categories.update-media', $category), ['media' => 'banner'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('media');
});

test('category images render with the fit wrapper on the frontend', function () {
    Category::create(['name' => 'Slides', 'is_active' => true, 'image' => 'categories/slides.jpg']);

    $this->get(route('categories.index'))
        ->assertSuccessful()
        ->assertSee('cat-media-backdrop', false)
        ->assertSee('cat-media-fit', false);
});
