{{--
    "Most Loved Pairs" shelf item: the shoe stands on its own display box (plinth),
    with its name and price below. storefront.js cuts the shoe out of plain photo
    backgrounds (data-mlp-cutout) so it looks really placed on the box.

    @param \App\Models\Product $product
    @param string|null $boxLogoUrl   Store logo printed on the box front (falls back to the brand name)
    @param string|null $boxBrandName Store name used when there is no logo image
--}}
@php
    $effectivePrice = $product->effective_price;
    $regularPrice = $product->regular_price;
    $isOnSale = $effectivePrice < $regularPrice;
    $categorySlug = $product->category ? \Illuminate\Support\Str::slug($product->category->name) : 'uncategorized';
@endphp
<a href="{{ route('product.details', $product->slug) }}"
   class="mlp-item"
   data-home-product
   data-category="{{ $categorySlug }}">
    <div class="mlp-stage">
        @if($isOnSale)
            <span class="mlp-sale-tag">-{{ (int) round((1 - $effectivePrice / max($regularPrice, 1)) * 100) }}%</span>
        @endif
        <div class="mlp-shoe-spot">
            <span class="mlp-contact" aria-hidden="true"></span>
            {{-- Prefer the AI cut-out made in the admin; otherwise storefront.js tries a plain-background cut-out --}}
            <img src="{{ \App\Support\WebImage::url($product->cutout_image_url ?? $product->primary_image_url, 600) }}" width="400" height="400" alt="{{ $product->name }}" class="mlp-shoe" loading="lazy" decoding="async" data-mlp-cutout>
        </div>
        <div class="mlp-plinth" aria-hidden="true">
            <span class="mlp-plinth-top"></span>
            <span class="mlp-plinth-front">
                @if(!empty($boxLogoUrl))
                    <img src="{{ \App\Support\WebImage::url($boxLogoUrl, 240) }}" alt="" class="mlp-plinth-logo" loading="lazy" decoding="async">
                @elseif(!empty($boxBrandName))
                    <span class="mlp-plinth-wordmark">{{ $boxBrandName }}</span>
                @endif
            </span>
            <span class="mlp-plinth-base"></span>
        </div>
    </div>
    <div class="mlp-info">
        <h3 class="mlp-name">{{ $product->name }}</h3>
        <div class="mlp-price">
            @if($product->is_variable)
                <span class="mlp-price-from">From</span>
            @endif
            <span class="mlp-price-now {{ $isOnSale ? 'is-sale' : '' }}">৳{{ number_format($effectivePrice, 0) }}</span>
            @if($isOnSale)
                <span class="mlp-price-old">৳{{ number_format($regularPrice, 0) }}</span>
            @endif
        </div>
    </div>
</a>
