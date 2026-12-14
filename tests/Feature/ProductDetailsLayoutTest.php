<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;

test('an empty editor description does not leave an empty details box', function (string $description, bool $shown) {
    $product = Product::create([
        'name' => 'Plain Pump',
        'slug' => 'plain-pump',
        'sku' => 'PLAIN-1',
        'category_id' => Category::create(['name' => 'Heels', 'is_active' => true])->id,
        'brand_id' => Brand::create(['name' => 'Quicon', 'is_active' => true])->id,
        'price' => 900,
        'stock' => 3,
        'is_active' => true,
        'description' => $description,
    ]);

    $response = $this->get(route('product.details', $product->slug))->assertSuccessful();

    $shown
        ? $response->assertSee('Product Details &amp; Specifications', false)
        : $response->assertDontSee('Product Details &amp; Specifications', false);
})->with([
    'blank paragraph' => ['<p><br></p>', false],
    'non breaking space' => ['<p>&nbsp;</p>', false],
    'text' => ['<p>Soft lining.</p>', true],
]);

test('product details page no longer shows the review section', function () {
    $product = Product::create([
        'name' => 'Review Free Flat',
        'slug' => 'review-free-flat',
        'sku' => 'RFF-1',
        'category_id' => Category::create(['name' => 'Flats', 'is_active' => true])->id,
        'brand_id' => Brand::create(['name' => 'Quicon', 'is_active' => true])->id,
        'price' => 900,
        'stock' => 3,
        'is_active' => true,
        'short_description' => '<p>Cushioned everyday flat.</p>',
    ]);

    $this->get(route('product.details', $product->slug))
        ->assertSuccessful()
        ->assertSee('Cushioned everyday flat.')
        ->assertDontSee('Customer Reviews')
        ->assertDontSee('Submit Review');
});
