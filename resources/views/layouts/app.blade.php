<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $branding = \App\Models\HomepageSetting::branding();
        $siteName = $branding['site_name'];
        $favicon = $branding['favicon_url'];
        $defaultMetaDesc = $siteName . ' — Refined women\'s footwear in Bangladesh. Shop heels, flats, mules, and festive sandals with cloud-soft comfort, EU 36–41 sizing, and nationwide Cash on Delivery.';

        $mktSettings = \App\Models\MarketingSetting::current();
        $pixelId = trim((string) ($mktSettings->pixel_id ?? ''));
        $gtmId = trim((string) ($mktSettings->gtm_id ?? ''));
        $pixelEnabled = (bool) ($mktSettings->is_pixel_enabled ?? true);
        $capiEnabled = (bool) ($mktSettings->is_capi_enabled ?? true);
        $dlEnabled = (bool) ($mktSettings->is_datalayer_enabled ?? true);
        $bizEnabled = (bool) ($mktSettings->is_bizmation_enabled ?? true)
            && !empty($mktSettings->bizmation_token)
            && !empty($mktSettings->bizmation_inventory_id);
        $bizUid = \App\Services\BizmationService::getBrowserUid();
    @endphp
    <title>@hasSection('title')@yield('title') — @endif{{ $siteName }}</title>
    <meta name="description" content="@yield('meta_description', $defaultMetaDesc)">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="@hasSection('title')@yield('title') — @endif{{ $siteName }}">
    <meta property="og:description" content="@yield('meta_description', $defaultMetaDesc)">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    @stack('meta')
    <link rel="icon" href="{{ $favicon }}">
    @stack('preload')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"></noscript>
    <link rel="stylesheet" href="{{ asset('frontend/css/tailwind.css') }}?v={{ filemtime(public_path('frontend/css/tailwind.css')) }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/custom.css') }}?v={{ filemtime(public_path('frontend/css/custom.css')) }}">

    @if($dlEnabled && $gtmId !== '')
        <!-- Google Tag Manager -->
        <script>
            window.dataLayer = window.dataLayer || [];
            (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
            new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
            })(window,document,'script','dataLayer',@js($gtmId));
        </script>
    @endif

    @stack('styles')
</head>
<body class="font-sans antialiased qb-page-surface">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[9999] focus:bg-[#CB1D4E] focus:text-white focus:px-4 focus:py-2 focus:rounded-lg focus:text-xs focus:font-bold">Skip to main content</a>

    @if($dlEnabled && $gtmId !== '')
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ urlencode($gtmId) }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    @include('layouts.header.header')

    <main id="main-content" class="min-h-screen">
        @yield('content')
    </main>

    @include('layouts.footer.footer')

    <script>
        window.dataLayer = window.dataLayer || [];
        window.STOREFRONT_CONFIG = {
            csrfToken: @json(csrf_token()),
            searchUrl: @json(route('products.search-api')),
            cartUrl: @json(route('cart')),
            checkoutUrl: @json(route('checkout')),
            shopUrl: @json(route('shop')),
            orderStoreUrl: @json(route('order.store')),
            couponApplyUrl: @json(route('coupon.apply')),
            productLocksUrl: @json(route('order.product-locks')),
            marketing: {
                pixelId: @json($pixelId),
                pixelEnabled: @json($pixelEnabled),
                capiEnabled: @json($capiEnabled),
                dlEnabled: @json($dlEnabled),
                bizEnabled: @json($bizEnabled),
                bizUid: @json($bizUid),
                capiUrl: @json(route('meta.capi.track')),
                bizFailedUrl: @json(route('bizmation.failed.order'))
            }
        };
    </script>
    @stack('tracking')
    <script defer src="{{ asset('frontend/js/storefront.js') }}?v={{ filemtime(public_path('frontend/js/storefront.js')) }}"></script>
    @stack('scripts')
</body>
</html>
