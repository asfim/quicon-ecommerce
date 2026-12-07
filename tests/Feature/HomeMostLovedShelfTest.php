<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\HomepageSetting;
use App\Models\Product;

beforeEach(function () {
    $this->brand = Brand::create(['name' => 'Quicon', 'is_active' => true]);
});

test('most loved pairs shelf shows every active product with its price', function () {
    $category = Category::create(['name' => 'Heels', 'is_active' => true]);

    foreach (range(1, 15) as $number) {
        Product::create([
            'name' => "Shelf Pump {$number}",
            'slug' => "shelf-pump-{$number}",
            'sku' => "SHELF-{$number}",
            'category_id' => $category->id,
            'brand_id' => $this->brand->id,
            'price' => 1000 + $number,
            'stock' => 10,
            'is_active' => true,
        ]);
    }

    $response = $this->get(route('home'))->assertSuccessful();

    $response->assertSee('data-mlp-shelf', false)
        ->assertSee('Shelf Pump 1')
        ->assertSee('Shelf Pump 15')
        ->assertSee('৳1,015');

    expect(substr_count($response->getContent(), 'class="mlp-item"'))->toBe(15);
});

test('each most loved pair stands on its own display box with a cut-out ready image', function () {
    $category = Category::create(['name' => 'Loafers', 'is_active' => true]);

    foreach (range(1, 3) as $number) {
        Product::create([
            'name' => "Box Loafer {$number}",
            'slug' => "box-loafer-{$number}",
            'sku' => "BOX-{$number}",
            'category_id' => $category->id,
            'brand_id' => $this->brand->id,
            'price' => 1500,
            'stock' => 5,
            'is_active' => true,
        ]);
    }

    $content = $this->get(route('home'))->assertSuccessful()->getContent();

    expect(substr_count($content, 'class="mlp-plinth"'))->toBe(3)
        ->and(substr_count($content, 'data-mlp-cutout'))->toBe(3)
        ->and(substr_count($content, 'class="mlp-contact"'))->toBe(3)
        ->and(substr_count($content, 'class="mlp-plinth-wordmark">QuiconBD<'))->toBe(3);
});

test('display boxes carry the store logo when one is uploaded', function () {
    HomepageSetting::set('company_settings', ['site_name' => 'QuiconBD', 'logo' => 'company/box-logo.png']);

    Product::create([
        'name' => 'Logo Box Pump',
        'slug' => 'logo-box-pump',
        'sku' => 'LOGO-1',
        'category_id' => Category::create(['name' => 'Pumps', 'is_active' => true])->id,
        'brand_id' => $this->brand->id,
        'price' => 1800,
        'stock' => 5,
        'is_active' => true,
    ]);

    $content = $this->get(route('home'))->assertSuccessful()->getContent();

    expect($content)->toMatch('/<img src="[^"]*storage\/company\/box-logo\.png" alt="" class="mlp-plinth-logo"/')
        ->not->toContain('class="mlp-plinth-wordmark"');
});

test('most loved pairs shelf shows discounted price with the original price', function () {
    $category = Category::create(['name' => 'Flats', 'is_active' => true]);

    Product::create([
        'name' => 'Sale Ballet Flat',
        'slug' => 'sale-ballet-flat',
        'sku' => 'SHELF-SALE',
        'category_id' => $category->id,
        'brand_id' => $this->brand->id,
        'price' => 2000,
        'discount_type' => 'fixed',
        'discount_value' => 500,
        'stock' => 10,
        'is_active' => true,
    ]);

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('mlp-price-now is-sale', false)
        ->assertSee('৳1,500')
        ->assertSee('৳2,000');
});

test('the QuiconBD standard section renders its features and shop link', function () {
    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('class="qbs-section"', false)
        ->assertSee('The QuiconBD Standard')
        ->assertSee('Multi-Layer Memory Foam')
        ->assertSee('Precision EU 36–41 Fit')
        ->assertSee('href="/shop" class="qbs-button"', false);
});
