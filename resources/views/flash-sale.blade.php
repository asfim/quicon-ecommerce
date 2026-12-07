@extends('layouts.app')

@section('title', 'Flash Sale')

@section('content')
@php
    $saleTotal = method_exists($products, 'total') ? $products->total() : $products->count();
@endphp
<div class="shop-page font-sans">

    <!-- Airy Editorial Flash Sale Header -->
    <section class="shop-hero">
        <div class="shop-hero-glow" aria-hidden="true"></div>
        <div class="shop-hero-inner">
            <nav class="shop-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span class="shop-breadcrumb-sep">/</span>
                <span>Flash Sale</span>
            </nav>

            <div>
                <span class="mv-cat-eyebrow">
                    <span class="mv-cat-eyebrow-dot"></span>
                    Limited Time Offers
                </span>
            </div>

            <h1 class="shop-hero-title">Flash <span>Sale</span></h1>
            <div class="qb-accent-bar" style="margin:0 auto 16px;"></div>
            <p class="shop-hero-sub">
                Exclusive seasonal savings on selected QuiconBD women's footwear — crafted with cloud-soft comfort while stocks last.
            </p>

            <div class="shop-hero-stats">
                <span class="shop-stat-item">
                    <span class="shop-stat-dot"></span>
                    <strong>{{ $saleTotal }}</strong> {{ \Illuminate\Support\Str::plural('Style', $saleTotal) }} On Sale
                </span>
                <span class="shop-stat-sep" aria-hidden="true"></span>
                <span class="shop-stat-item">
                    <span class="shop-stat-dot"></span>
                    <span class="qb-hide-phone">Nationwide</span> Cash On Delivery
                </span>
                <span class="shop-stat-sep" aria-hidden="true"></span>
                <span class="shop-stat-item">
                    <span class="shop-stat-dot"></span>
                    Easy Size Exchange
                </span>
            </div>
        </div>
    </section>

    <div class="flash-container">
        <div class="shop-toolbar">
            <div class="shop-count-wrap">
                <span class="shop-count-dot"></span>
                <span>Showing {{ $products->count() }} of {{ $saleTotal }} flash sale {{ \Illuminate\Support\Str::plural('piece', $saleTotal) }}</span>
            </div>

            <a href="{{ route('shop') }}" class="cat-toolbar-cta">
                <span>View Full Shop</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="shop-grid flash-grid">
            @forelse($products as $product)
                @include('frontend.partials.product_card', ['product' => $product, 'cardStyle' => 'catalog', 'loopIndex' => $loop->iteration])
            @empty
                <div class="col-span-full shop-empty-card">
                    <h3 class="text-2xl font-serif text-stone-900 mb-2">No flash sale items right now</h3>
                    <p class="text-stone-500 text-sm mb-6">Check back soon for new seasonal markdowns, or explore our latest signature arrivals.</p>
                    <a href="{{ route('shop') }}" class="cat-btn-red">Explore All Footwear</a>
                </div>
            @endforelse
        </div>

        @if(method_exists($products, 'links') && $products->hasPages())
            <div class="mt-10 flex justify-center">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
