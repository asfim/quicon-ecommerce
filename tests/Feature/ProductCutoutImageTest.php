<?php

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function cutoutTestPng(string $name): UploadedFile
{
    return UploadedFile::fake()->createWithContent($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
}

function cutoutTestJpeg(string $name): UploadedFile
{
    return UploadedFile::fake()->createWithContent($name, base64_decode('/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAMCAgMCAgMDAwMEAwMEBQgFBQQEBQoHBwYIDAoMDAsKCwsNDhIQDQ4RDgsLEBYQERMUFRUVDA8XGBYUGBIUFRT/2wBDAQMEBAUEBQkFBQkUDQsNFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBT/wAARCAACAAIDASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwD8qqKKKAP/2Q=='));
}

beforeEach(function () {
    $this->withoutMiddleware(ValidateCsrfToken::class);
    $this->seed(RolePermissionSeeder::class);
    Storage::fake('public');

    $this->admin = Admin::create([
        'email' => 'cutout-admin@example.com',
        'password' => bcrypt('password123'),
    ]);
    $this->admin->assignRole('Super Admin');

    $this->category = Category::create(['name' => 'Heels', 'is_active' => true]);
    $this->brand = Brand::create(['name' => 'Quicon', 'is_active' => true]);

    $this->productPayload = fn (array $overrides = []): array => array_merge([
        'name' => 'Cutout Slingback',
        'slug' => 'cutout-slingback',
        'category_id' => $this->category->id,
        'brand_id' => $this->brand->id,
        'price' => 2190,
        'stock' => 10,
        'is_active' => '1',
    ], $overrides);

    $this->makeProduct = function (array $attributes = []): Product {
        $main = cutoutTestJpeg('main.jpg')->store('products', 'public');
        $cutout = cutoutTestPng('old-cutout.png')->store('products/cutouts', 'public');

        return Product::create(array_merge([
            'name' => 'Cutout Slingback',
            'slug' => 'cutout-slingback',
            'sku' => 'CUT-1',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 2190,
            'stock' => 10,
            'is_active' => true,
            'image' => $main,
            'cutout_image' => $cutout,
        ], $attributes));
    };
});

test('creating a product saves the AI cut-out of its main image', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), ($this->productPayload)([
            'image' => cutoutTestJpeg('main.jpg'),
            'cutout_image' => cutoutTestPng('cutout.png'),
        ]))
        ->assertRedirect(route('admin.products.index'));

    $product = Product::where('slug', 'cutout-slingback')->firstOrFail();

    expect($product->cutout_image)->toStartWith('products/cutouts/')
        ->and($product->cutout_image_url)->toContain('storage/products/cutouts/');
    Storage::disk('public')->assertExists($product->cutout_image);
});

test('a cut-out without a main image is ignored on create', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), ($this->productPayload)([
            'cutout_image' => cutoutTestPng('cutout.png'),
        ]))
        ->assertRedirect(route('admin.products.index'));

    expect(Product::where('slug', 'cutout-slingback')->firstOrFail()->cutout_image)->toBeNull();
});

test('the cut-out must be a PNG', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), ($this->productPayload)([
            'image' => cutoutTestJpeg('main.jpg'),
            'cutout_image' => cutoutTestJpeg('cutout.jpg'),
        ]))
        ->assertSessionHasErrors('cutout_image');
});

test('regenerating the cut-out for the unchanged main image replaces the old one', function () {
    $product = ($this->makeProduct)();
    $oldCutout = $product->cutout_image;
    $mainImage = $product->image;

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.products.update', $product), ($this->productPayload)([
            'cutout_image' => cutoutTestPng('new-cutout.png'),
        ]))
        ->assertRedirect(route('admin.products.index'));

    $product->refresh();
    expect($product->image)->toBe($mainImage)
        ->and($product->cutout_image)->not->toBe($oldCutout);
    Storage::disk('public')->assertMissing($oldCutout);
    Storage::disk('public')->assertExists($product->cutout_image);
});

test('saving without touching the main image keeps the cut-out', function () {
    $product = ($this->makeProduct)();
    $cutout = $product->cutout_image;

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.products.update', $product), ($this->productPayload)(['name' => 'Renamed Slingback']))
        ->assertRedirect(route('admin.products.index'));

    expect($product->refresh()->cutout_image)->toBe($cutout);
    Storage::disk('public')->assertExists($cutout);
});

test('a new main image without a cut-out clears the stale cut-out', function () {
    $product = ($this->makeProduct)();
    $oldCutout = $product->cutout_image;

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.products.update', $product), ($this->productPayload)([
            'image' => cutoutTestJpeg('another-main.jpg'),
        ]));

    expect($product->refresh()->cutout_image)->toBeNull();
    Storage::disk('public')->assertMissing($oldCutout);
});

test('removing the main image removes its cut-out', function () {
    $product = ($this->makeProduct)();
    $oldCutout = $product->cutout_image;

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.products.update', $product), ($this->productPayload)(['remove_main_image' => '1']));

    $product->refresh();
    expect($product->image)->toBeNull()
        ->and($product->cutout_image)->toBeNull();
    Storage::disk('public')->assertMissing($oldCutout);
});

test('product forms include the AI cut-out tool and show the saved cut-out', function () {
    $product = ($this->makeProduct)();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.products.create'))
        ->assertSuccessful()
        ->assertSee('name="cutout_image"', false)
        ->assertSee('@imgly/background-removal@1.7.0', false);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.products.edit', $product))
        ->assertSuccessful()
        ->assertSee('name="cutout_image"', false)
        ->assertSee('storage/'.$product->cutout_image, false);
});

test('the homepage display box uses the cut-out when there is one', function () {
    $product = ($this->makeProduct)();

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('src="'.$product->cutout_image_url.'"', false);
});
