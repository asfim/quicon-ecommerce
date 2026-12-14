<?php

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\HomepageSetting;
use App\Models\Product;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->withoutMiddleware(ValidateCsrfToken::class);
    $this->seed(RolePermissionSeeder::class);

    $this->admin = Admin::create([
        'email' => 'product-admin@example.com',
        'password' => bcrypt('password123'),
    ]);
    $this->admin->assignRole('Super Admin');

    $this->category = Category::create([
        'name' => 'Hoodies',
        'is_active' => true,
        'is_trending' => true,
    ]);

    $this->brand = Brand::create([
        'name' => 'Marvique',
        'is_active' => true,
    ]);
});

test('newly added simple product appears on home, shop, category, and product details', function () {
    $response = $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'Executive Fleece Hoodie',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 1950,
            'stock' => 25,
            'is_active' => '1',
            'discount_type' => 'fixed',
            'discount_value' => 200,
            'discount_start_date' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'discount_expiry_date' => now()->addDays(10)->format('Y-m-d H:i:s'),
        ]);

    $response->assertRedirect(route('admin.products.index'))
        ->assertSessionHas('success');

    $product = Product::where('name', 'Executive Fleece Hoodie')->firstOrFail();

    $this->get(route('home'))->assertSuccessful()->assertSee('Executive Fleece Hoodie');
    $this->get(route('shop'))->assertSuccessful()->assertSee('Executive Fleece Hoodie');
    $this->get(route('category.products', $this->category->id))->assertSuccessful()->assertSee('Executive Fleece Hoodie');
    $this->get(route('product.details', $product->slug))->assertSuccessful()->assertSee('Executive Fleece Hoodie');
});

test('products with duplicate names or non-latin names generate unique slugs and appear on frontend', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'Duplicate Hoodie',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 1500,
            'stock' => 10,
            'is_active' => '1',
        ])
        ->assertRedirect(route('admin.products.index'));

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'Duplicate Hoodie',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 1600,
            'stock' => 12,
            'is_active' => '1',
        ])
        ->assertRedirect(route('admin.products.index'));

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'প্রিমিয়াম হুডি',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 1800,
            'stock' => 15,
            'is_active' => '1',
        ])
        ->assertRedirect(route('admin.products.index'));

    expect(Product::count())->toBe(3);

    $this->get(route('shop'))
        ->assertSuccessful()
        ->assertSee('Duplicate Hoodie')
        ->assertSee('প্রিমিয়াম হুডি');
});

test('variant product without main image uses uploaded variant image on storefront and gallery', function () {
    Storage::fake('public');

    $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    $variantFile = UploadedFile::fake()->createWithContent('black-hoodie.png', $tinyPng);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'Variant Street Hoodie',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 2100,
            'stock' => 20,
            'is_active' => '1',
            'variants' => [
                [
                    'sku' => 'VSH-BLK-M',
                    'price' => 2100,
                    'stock' => 20,
                    'active' => 1,
                    'combo' => ['Color' => 'Black', 'Size' => 'M'],
                    'image' => $variantFile,
                ],
            ],
        ])
        ->assertRedirect(route('admin.products.index'));

    $product = Product::where('name', 'Variant Street Hoodie')->firstOrFail();

    expect($product->image)->not->toBeNull()
        ->and($product->primary_image_url)->toContain('products/variants/')
        ->and($product->gallery_image_urls[0])->toContain('products/variants/');

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Variant Street Hoodie')
        ->assertSee('products/variants/');

    $this->get(route('product.details', $product->slug))
        ->assertSuccessful()
        ->assertSee('data-selected-label="Color"', false)
        ->assertSee('data-selected-label="Size"', false)
        ->assertSee('View Size Chart');
});

test('variant product edit page keeps main and gallery images outside the sections hidden for variants', function () {
    $product = Product::create([
        'name' => 'Variant Slingback',
        'slug' => 'variant-slingback',
        'sku' => 'VSB-1',
        'category_id' => $this->category->id,
        'brand_id' => $this->brand->id,
        'price' => 2190,
        'stock' => 20,
        'is_active' => true,
        'image' => 'products/slingback-main.jpg',
        'images' => ['products/gallery/slingback-side.jpg'],
        'variants' => [
            ['combo' => ['Color' => 'Maroon', 'Size' => '36'], 'sku' => 'VSB-MAR-36', 'price' => 2190, 'stock' => 20, 'active' => true, 'image' => null],
        ],
    ]);

    $content = $this->actingAs($this->admin, 'admin')
        ->get(route('admin.products.edit', $product))
        ->assertSuccessful()
        ->assertSee('id="typeVariant" value="variant" checked', false)
        ->assertSee('storage/products/slingback-main.jpg', false)
        ->assertSee('storage/products/gallery/slingback-side.jpg', false)
        ->getContent();

    // toggleProductType() hides every .general-inputs-section for variant products,
    // so the image blocks must live in their own always-visible section.
    expect($content)
        ->toMatch('/<div class="row product-media-section">\s*<div class="col-md-6 mb-3">\s*<label class="form-label">Main Image<\/label>/')
        ->toContain('<div class="mb-3 card p-3 product-media-section simple-only-media">');

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.products.create'))
        ->assertSuccessful()
        ->assertSee('<div class="row product-media-section">', false);
});

test('variant products only offer the main image: gallery fields are marked simple-only', function (string $page) {
    $product = Product::create([
        'name' => 'Gallery Check Pump',
        'slug' => 'gallery-check-pump',
        'sku' => 'GCP-1',
        'category_id' => $this->category->id,
        'brand_id' => $this->brand->id,
        'price' => 1500,
        'stock' => 5,
        'is_active' => true,
    ]);

    $url = $page === 'create' ? route('admin.products.create') : route('admin.products.edit', $product);

    $content = $this->actingAs($this->admin, 'admin')->get($url)->assertSuccessful()->getContent();

    expect($content)
        ->toMatch('/<div class="col-md-6 mb-3 simple-only-media">\s*<label class="form-label">Gallery Images/')
        ->toContain('variant-only-hint')
        ->toContain('function toggleVariantMedia(isVariant)')
        ->toContain('toggleVariantMedia(isVariant);');
})->with(['create', 'edit']);

test('admin can save dynamic size chart on product and render it on product details', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'Tailored Zip Jacket',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 2400,
            'stock' => 15,
            'is_active' => '1',
            'size_chart' => [
                ['size' => 'S', 'chest' => '39', 'length' => '26'],
                ['size' => 'M', 'chest' => '41', 'length' => '27.5'],
                ['size' => '', 'chest' => '', 'length' => ''],
            ],
        ])
        ->assertRedirect(route('admin.products.index'));

    $product = Product::where('name', 'Tailored Zip Jacket')->firstOrFail();

    expect($product->size_chart)->toHaveCount(2);

    $this->get(route('product.details', $product->slug))
        ->assertSuccessful()
        ->assertSee('View Size Chart')
        ->assertSee('27.5')
        ->assertSee('39');
});

test('admin can manage category size chart from Size Charts menu and reflect on product details', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.size-charts.update'), [
            'scope' => 'category_'.$this->category->id,
            'rows' => [
                ['size' => 'S', 'chest' => '38', 'length' => '25.5'],
                ['size' => 'M', 'chest' => '40', 'length' => '26.5'],
            ],
        ])
        ->assertRedirect(route('admin.size-charts.index', ['scope' => 'category_'.$this->category->id]))
        ->assertSessionHas('success');

    $product = Product::create([
        'name' => 'Category Chart Hoodie',
        'slug' => 'category-chart-hoodie',
        'category_id' => $this->category->id,
        'brand_id' => $this->brand->id,
        'price' => 1700,
        'stock' => 10,
        'is_active' => true,
        'variants' => [
            ['combo' => ['Size' => 'S'], 'price' => 1700, 'stock' => 5, 'active' => true],
            ['combo' => ['Size' => 'M'], 'price' => 1700, 'stock' => 5, 'active' => true],
        ],
    ]);

    $this->get(route('product.details', $product->slug))
        ->assertSuccessful()
        ->assertSee('View Size Chart')
        ->assertSee('25.5')
        ->assertSee('26.5');
});

test('product with uploaded video or youtube link autoplays video first on product details', function () {
    Storage::fake('public');

    $videoFile = UploadedFile::fake()->create('promo.mp4', 100, 'video/mp4');

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'Video Uploaded Hoodie',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 2200,
            'stock' => 10,
            'is_active' => '1',
            'video_file' => $videoFile,
        ])
        ->assertRedirect(route('admin.products.index'));

    $uploadedProduct = Product::where('name', 'Video Uploaded Hoodie')->firstOrFail();

    expect($uploadedProduct->has_video)->toBeTrue()
        ->and($uploadedProduct->video_url)->toContain('products/videos/');

    $this->get(route('product.details', $uploadedProduct->slug))
        ->assertSuccessful()
        ->assertSee('id="pd-main-video"', false)
        ->assertSee('id="pd-video-thumb-preview"', false)
        ->assertSee('autoplay muted loop playsinline', false)
        ->assertSee('data-gallery-video="true"', false);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'YouTube Showcase Jacket',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 2800,
            'stock' => 12,
            'is_active' => '1',
            'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ',
        ])
        ->assertRedirect(route('admin.products.index'));

    $ytProduct = Product::where('name', 'YouTube Showcase Jacket')->firstOrFail();

    expect($ytProduct->has_video)->toBeTrue()
        ->and($ytProduct->youtube_video_id)->toBe('dQw4w9WgXcQ')
        ->and($ytProduct->youtube_embed_url)->toContain('autoplay=1&mute=1&loop=1&playlist=dQw4w9WgXcQ');

    $this->get(route('product.details', $ytProduct->slug))
        ->assertSuccessful()
        ->assertSee('id="pd-main-youtube"', false)
        ->assertSee('youtube.com/embed/dQw4w9WgXcQ?autoplay=1&amp;mute=1&amp;loop=1&amp;playlist=dQw4w9WgXcQ', false)
        ->assertSee('data-gallery-video="true"', false);
});

test('customer review submitted on product details appears in admin reviews panel', function () {
    $product = Product::create([
        'name' => 'Reviewable Fleece Hoodie',
        'slug' => 'reviewable-fleece-hoodie',
        'category_id' => $this->category->id,
        'brand_id' => $this->brand->id,
        'price' => 1850,
        'stock' => 10,
        'is_active' => true,
    ]);

    $this->post(route('product.review.store', $product), [
        'name' => 'Rakib Hasan',
        'rating' => 5,
        'comment' => 'Awesome fabric and stitching quality!',
    ])->assertRedirect()->assertSessionHas('success');

    $this->get(route('product.details', $product->slug))
        ->assertSuccessful()
        ->assertDontSee('Awesome fabric and stitching quality!');

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.reviews.index'))
        ->assertSuccessful()
        ->assertSee('Reviewable Fleece Hoodie')
        ->assertSee('Rakib Hasan')
        ->assertSee('Awesome fabric and stitching quality!');
});

test('admin can manage dynamic hero text and multiple scroll showcase images', function () {
    Storage::fake('public');

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.settings.homepage.update', 'hero_config'), [
            'badge_text' => 'Winter Drop 2026',
            'title_line_1' => 'Own The',
            'title_line_2' => 'Streets.',
            'subtitle' => 'Custom dynamic hero subtitle from admin settings.',
            'primary_btn_text' => 'Shop Now',
            'primary_btn_url' => '/shop',
            'secondary_btn_text' => 'Categories',
            'secondary_btn_url' => '/categories',
            'featured_tag' => 'Limited Drop',
            'spec_tag' => '450 GSM Fleece',
            'trust_1_title' => '100%',
            'trust_1_sub' => 'Cotton Fleece',
            'trust_2_title' => '24H',
            'trust_2_sub' => 'Express Dispatch',
            'trust_3_title' => 'Easy',
            'trust_3_sub' => '7-Day Exchange',
        ])
        ->assertRedirect(route('admin.settings.homepage', ['tab' => 'hero_config']))
        ->assertSessionHas('success');

    $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    $img1 = UploadedFile::fake()->createWithContent('shoe-1-top-cutout.png', $tinyPng);
    $img2 = UploadedFile::fake()->createWithContent('shoe-2-cutout.png', $tinyPng);
    $img3 = UploadedFile::fake()->createWithContent('shoe-3.png', $tinyPng);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.settings.homepage.update', 'hero_banners'), [
            'images' => [$img1, $img2, $img3],
        ])
        ->assertRedirect(route('admin.settings.homepage', ['tab' => 'hero_banners']))
        ->assertSessionHas('success');

    $storedHeroBanners = HomepageSetting::get('hero_banners', []);
    expect($storedHeroBanners)->toHaveCount(3);
    expect($storedHeroBanners[0])->toEndWith('-top-cutout.png');
    expect($storedHeroBanners[1])->toEndWith('-cutout.png');

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Winter Drop 2026')
        ->assertSee('Own The')
        ->assertSee('Streets.')
        ->assertSee('data-hero-count="3"', false)
        ->assertSee('data-hero-slide="0"', false)
        ->assertSee('data-hero-slide="1"', false)
        ->assertSee('data-hero-slide="2"', false)
        ->assertSee('is-top-anchored');
});

test('admin can save and update a product short description', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.products.create'))
        ->assertSuccessful()
        ->assertSee('Short Description');

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'Short Desc Sandal',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 1200,
            'stock' => 5,
            'is_active' => '1',
            'short_description' => '<p>Soft strap, all-day comfort.</p>',
        ])
        ->assertRedirect(route('admin.products.index'));

    $product = Product::where('name', 'Short Desc Sandal')->firstOrFail();
    expect($product->short_description)->toBe('<p>Soft strap, all-day comfort.</p>');

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.products.edit', $product))
        ->assertSuccessful()
        ->assertSee('Soft strap, all-day comfort.', false);

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.products.update', $product), [
            'name' => 'Short Desc Sandal',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 1200,
            'stock' => 5,
            'is_active' => '1',
            'short_description' => '<p><br></p>',
        ])
        ->assertRedirect();

    expect($product->fresh()->short_description)->toBeNull();
});
