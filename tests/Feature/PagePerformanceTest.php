<?php

use App\Support\WebImage;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

test('urls that cannot be converted are kept as they are', function (?string $url) {
    expect(WebImage::url($url))->toBe($url);
})->with([null, '', 'https://example.com/storage/a.png', '/storage/missing.png', '/storage/../.env.png', '/frontend/images/quiconbd-favicon.svg']);

test('a large local image is served as a smaller webp copy', function () {
    $image = imagecreatetruecolor(1200, 600);
    Storage::disk('public')->makeDirectory('homepage');
    imagepng($image, Storage::disk('public')->path('homepage/big.png'), 0);

    $url = WebImage::url(asset('storage/homepage/big.png'), 400);

    expect($url)->toContain('/storage/optimized/')->toEndWith('.webp');
    [$width] = getimagesize(Storage::disk('public')->path('optimized/'.basename($url)));
    expect($width)->toBe(400);
})->skip(! function_exists('imagewebp'), 'GD is not enabled');
