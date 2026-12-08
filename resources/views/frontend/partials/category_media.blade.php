{{--
    Category card media (image or video) that fits any size / aspect ratio.
    The media is shown whole (object-fit: contain) above a blurred backdrop that fills the empty space.

    @param \App\Models\Category $category
    @param string $catImage   Resolved image URL (falls back to the default image)
    @param string $mediaClass Existing card media class (e.g. mv-cat-card-img, cat-card-img)
--}}
@php($catImage = \App\Support\WebImage::url($catImage, 800))
@if($category->displaysVideo())
    @if(!empty($category->image))
        <img src="{{ $catImage }}" alt="" class="cat-media-backdrop" aria-hidden="true" loading="lazy">
    @endif
    <video data-src="{{ asset('storage/' . ltrim((string) $category->video, '/')) }}"
           @if(!empty($category->image)) poster="{{ $catImage }}" @endif
           class="{{ $mediaClass }} cat-media-fit" muted loop playsinline preload="none" data-lazy-video
           aria-label="{{ $category->name }}"></video>
@else
    <img src="{{ $catImage }}" alt="" class="cat-media-backdrop" aria-hidden="true" loading="lazy">
    <img src="{{ $catImage }}" alt="{{ $category->name }}" class="{{ $mediaClass }} cat-media-fit" loading="lazy">
@endif
