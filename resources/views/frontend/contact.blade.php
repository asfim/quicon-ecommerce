@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
@php
    $branding = \App\Models\HomepageSetting::branding();
    $siteName = $branding['site_name'];
    $phone = $branding['phone'] ?: '+880 1700-000000';
    $email = $branding['email'] ?: 'support@quiconbd.com';
    $address = $branding['address'] ?: 'Dhaka, Bangladesh';
    $whatsapp = $branding['whatsapp'];
    $whatsappDigits = $whatsapp ? preg_replace('/\D+/', '', $whatsapp) : '';
    $googleMapRaw = $branding['google_map'] ?? '';
    $googleMapSrc = null;
    if ($googleMapRaw !== '') {
        if (preg_match('/src=["\']([^"\']+)["\']/i', $googleMapRaw, $m)) {
            $googleMapSrc = $m[1];
        } elseif (filter_var($googleMapRaw, FILTER_VALIDATE_URL)) {
            $googleMapSrc = $googleMapRaw;
        }
    }
    $socials = $branding['socials'];
@endphp
<div class="qb-contact-page font-sans">

    <!-- Airy Editorial Header -->
    <section class="shop-hero">
        <div class="shop-hero-glow" aria-hidden="true"></div>
        <div class="shop-hero-inner">
            <nav class="shop-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span class="shop-breadcrumb-sep">/</span>
                <span>Contact</span>
            </nav>

            <div>
                <span class="mv-cat-eyebrow">
                    <span class="mv-cat-eyebrow-dot"></span>
                    Get In Touch
                </span>
            </div>

            <h1 class="shop-hero-title">Contact <span>{{ $siteName }}</span></h1>
            <div class="qb-accent-bar" style="margin:0 auto 16px;"></div>
            <p class="shop-hero-sub">
                Have a question about EU 36–41 sizing, nationwide Cash on Delivery, or your order? Our customer care team is always happy to assist.
            </p>
        </div>
    </section>

    <div class="qb-contact-container">
        <!-- 3 Frosted-Porcelain Contact Cards -->
        <div class="qb-contact-grid">
            <a href="tel:{{ preg_replace('/[^+\d]/', '', $phone) }}" class="qb-contact-card">
                <div class="qb-contact-icon" aria-hidden="true">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <span class="qb-contact-label">Phone &amp; WhatsApp</span>
                <h2 class="qb-contact-value">{{ $phone }}</h2>
                <p class="qb-contact-note">
                    @if($whatsapp)
                        WhatsApp: {{ $whatsapp }} · Sat – Thu · 10:00 AM – 8:00 PM
                    @else
                        Available Sat – Thu · 10:00 AM – 8:00 PM
                    @endif
                </p>
            </a>

            <a href="mailto:{{ $email }}" class="qb-contact-card">
                <div class="qb-contact-icon" aria-hidden="true">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="qb-contact-label">Email Support</span>
                <h2 class="qb-contact-value">{{ $email }}</h2>
                <p class="qb-contact-note">Fast response within 24 hours</p>
            </a>

            <div class="qb-contact-card">
                <div class="qb-contact-icon" aria-hidden="true">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <span class="qb-contact-label">Studio Address</span>
                <h2 class="qb-contact-value">{{ $address }}</h2>
                <p class="qb-contact-note">Nationwide Cash On Delivery across Bangladesh</p>
            </div>
        </div>

        @if($whatsappDigits !== '' || !empty($socials))
            <div class="d-flex flex-wrap align-items-center justify-content-center gap-2 mb-4">
                @if($whatsappDigits !== '')
                    <a href="https://wa.me/{{ $whatsappDigits }}" target="_blank" rel="noopener noreferrer" class="cat-btn-red" style="padding:10px 20px;font-size:12px;">
                        Chat on WhatsApp ({{ $whatsapp }})
                    </a>
                @endif
                @foreach($socials as $network => $socialUrl)
                    <a href="{{ $socialUrl }}" target="_blank" rel="noopener noreferrer" class="cat-btn-ghost" style="padding:10px 18px;font-size:12px;text-transform:capitalize;">
                        {{ $network }}
                    </a>
                @endforeach
            </div>
        @endif

        @if($googleMapSrc)
            <div class="mb-4 rounded-4 overflow-hidden shadow-sm border" style="border-color: rgba(203, 29, 78, 0.14) !important;">
                <iframe src="{{ $googleMapSrc }}" width="100%" height="320" style="border:0;display:block;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="{{ $siteName }} Location Map"></iframe>
            </div>
        @endif

        <!-- Customer Care Promise Banner -->
        <div class="cat-bottom-banner">
            <div>
                <span class="cat-bottom-eyebrow">QuiconBD Care</span>
                <h2 class="cat-bottom-title">Need help finding your perfect EU 36–41 fit?</h2>
                <p class="cat-bottom-sub">Enjoy easy size exchanges, verified quality checks, and fast doorstep delivery anywhere in Bangladesh.</p>
            </div>
            <div class="cat-bottom-actions">
                <a href="{{ route('shop') }}" class="cat-btn-red">Browse Collection</a>
                <a href="{{ route('categories.index') }}" class="cat-btn-ghost">Shop By Category</a>
            </div>
        </div>
    </div>
</div>
@endsection
