@php
    $branding = \App\Models\HomepageSetting::branding();
    $siteName = $branding['site_name'];
    $logoUrl = $branding['logo_url'];
    $hasCustomLogo = $branding['has_custom_logo'];
    $logoInitial = strtoupper(mb_substr($siteName, 0, 1));
@endphp
<footer class="site-footer-brand">
    <div class="qb-footer-inner">
        <div class="qb-footer-grid">
            <div class="qb-footer-brand-col">
                <a href="{{ route('home') }}" class="qb-footer-logo" aria-label="{{ $siteName }}">
                    @if($hasCustomLogo && $logoUrl)
                        <img src="{{ \App\Support\WebImage::url($logoUrl, 320) }}" alt="{{ $siteName }}" class="qb-footer-logo-img" width="160" height="44" loading="lazy" decoding="async">
                    @else
                        <span class="qb-footer-wordmark">
                            <span class="qb-footer-crest" aria-hidden="true">{{ $logoInitial }}</span>
                            <span>
                                <span class="qb-footer-name">{{ $siteName }}</span>
                                <span class="qb-footer-sub">Women's Footwear</span>
                            </span>
                        </span>
                    @endif
                </a>
                <p class="qb-footer-desc">
                    Refined women's footwear designed in Bangladesh for effortless grace — crafted with cloud-soft cushioned insoles for all-day comfort.
                </p>
            </div>

            <div>
                <h2 class="qb-footer-heading">Explore</h2>
                <ul class="qb-footer-links">
                    <li><a href="{{ route('shop') }}">All Footwear</a></li>
                    <li><a href="{{ route('categories.index') }}">Shop by Category</a></li>
                    <li><a href="{{ route('flash-sale') }}">Seasonal Sale</a></li>
                    <li><a href="{{ route('blogs.index') }}">Style Journal</a></li>
                </ul>
            </div>

            <div>
                <h2 class="qb-footer-heading">Customer Care</h2>
                <ul class="qb-footer-links">
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    <li><a href="{{ route('checkout') }}">Fast COD Checkout</a></li>
                    @if(!empty($branding['phone']))
                        <li><a href="tel:{{ preg_replace('/\s+/', '', $branding['phone']) }}">{{ $branding['phone'] }}</a></li>
                    @endif
                    @if(!empty($branding['email']))
                        <li><a href="mailto:{{ $branding['email'] }}">{{ $branding['email'] }}</a></li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="qb-footer-bottom">
            <p>&copy; {{ date('Y') }} <strong>{{ $siteName }}</strong>. All rights reserved.</p>
            <p class="qb-footer-tagline">Cash On Delivery &middot; Nationwide Fast Shipping &middot; Easy Size Exchange</p>
        </div>
    </div>
</footer>
