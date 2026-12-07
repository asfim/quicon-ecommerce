@extends('layouts.app')

@section('title', "Women's Signature Footwear")

@section('content')
@php
    $defaultShoeImage = asset('frontend/images/quicon-shoe-default.jpg');
    $featuredCategories = $hotCategories->take(6)->values();
    $featuredCatCount = $featuredCategories->count();
    $heroCount = count($heroSlides);
@endphp

<div class="bg-[#FAF7F4] min-h-screen font-sans text-[#1B1412]">

    <!-- 1. QUICONBD EDITORIAL WOMEN'S FOOTWEAR HERO SECTION -->
    <section class="mv-hero qb-hero" id="mv-hero-section" data-hero-count="{{ $heroCount }}">
        <div class="qb-hero-backdrop" aria-hidden="true">
            <span class="qb-hero-orb qb-hero-orb-1"></span>
            <span class="qb-hero-orb qb-hero-orb-2"></span>
            <span class="qb-hero-arch-watermark"></span>
        </div>

        <div class="qb-hero-side-note" aria-hidden="true">
            <span>QuiconBD &middot; Atelier</span>
        </div>

        <div class="mv-hero-inner qb-hero-inner">
            <!-- Left Editorial Column (100% Dynamic from Admin -> Homepage Settings) -->
            <div class="mv-hero-left qb-hero-left">
                @if(!empty($heroConfig['badge_text']))
                    <div class="mv-hero-pill qb-hero-pill">
                        <span class="mv-hero-pill-dot qb-hero-pill-dot"></span>
                        <span>{{ $heroConfig['badge_text'] }}</span>
                    </div>
                @endif

                <h1 class="mv-hero-title qb-hero-title">
                    <span class="mv-hero-title-top qb-hero-title-top">{{ $heroConfig['title_line_1'] ?? 'Walk In' }}</span>
                    <span class="mv-hero-title-accent qb-hero-title-accent">{{ $heroConfig['title_line_2'] ?? 'Effortless Grace.' }}</span>
                </h1>

                @if(!empty($heroConfig['subtitle']))
                    <p class="mv-hero-desc qb-hero-desc">{{ $heroConfig['subtitle'] }}</p>
                @endif

                <div class="mv-hero-actions qb-hero-actions">
                    <a href="{{ $heroConfig['primary_btn_url'] ?? route('shop') }}" class="mv-hero-btn-primary qb-hero-btn-primary">
                        <span class="mv-hero-btn-shimmer" aria-hidden="true"></span>
                        <span>{{ $heroConfig['primary_btn_text'] ?? 'Shop Collection' }}</span>
                        <span class="mv-hero-btn-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                    @if(!empty($heroConfig['secondary_btn_text']))
                        <a href="{{ $heroConfig['secondary_btn_url'] ?? '#shop' }}" class="mv-hero-btn-outline qb-hero-btn-outline">
                            <span>{{ $heroConfig['secondary_btn_text'] }}</span>
                            <span class="mv-hero-btn-arrow" aria-hidden="true">&rarr;</span>
                        </a>
                    @endif
                </div>

                <div class="mv-hero-trust qb-hero-trust">
                    <div class="mv-hero-trust-item qb-hero-trust-item">
                        <span class="mv-hero-trust-icon qb-hero-trust-icon" aria-hidden="true">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                            </svg>
                        </span>
                        <div>
                            <div class="mv-hero-trust-top qb-hero-trust-top">{{ $heroConfig['trust_1_title'] ?? 'Cloud-Soft' }}</div>
                            <div class="mv-hero-trust-sub qb-hero-trust-sub">{{ $heroConfig['trust_1_sub'] ?? 'Memory Foam Sole' }}</div>
                        </div>
                    </div>

                    <div class="mv-hero-trust-item qb-hero-trust-item">
                        <span class="mv-hero-trust-icon qb-hero-trust-icon" aria-hidden="true">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                            </svg>
                        </span>
                        <div>
                            <div class="mv-hero-trust-top qb-hero-trust-top">{{ $heroConfig['trust_2_title'] ?? 'Fast COD' }}</div>
                            <div class="mv-hero-trust-sub qb-hero-trust-sub">{{ $heroConfig['trust_2_sub'] ?? 'Nationwide Delivery' }}</div>
                        </div>
                    </div>

                    <div class="mv-hero-trust-item qb-hero-trust-item">
                        <span class="mv-hero-trust-icon qb-hero-trust-icon" aria-hidden="true">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                        </span>
                        <div>
                            <div class="mv-hero-trust-top qb-hero-trust-top">{{ $heroConfig['trust_3_title'] ?? 'EU 36–41' }}</div>
                            <div class="mv-hero-trust-sub qb-hero-trust-sub">{{ $heroConfig['trust_3_sub'] ?? 'Easy Size Exchange' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sculptural Boutique Arch Showcase -->
            <div class="mv-hero-right qb-hero-right">
                <div class="qb-hero-showcase">
                    <div class="qb-hero-arch-outline" aria-hidden="true"></div>

                    <div class="mv-hero-stage qb-hero-stage" id="mv-hero-stage">
                        <img
                            src="{{ asset('frontend/images/quicon-hero-stage.jpg') }}"
                            alt="QuiconBD Luxury Travertine Stage"
                            class="qb-hero-stage-bg"
                        >

                        <div class="mv-hero-hoodie-deck qb-hero-deck" id="mv-hero-deck">
                            @foreach($heroSlides as $slideIdx => $slideUrl)
                                @php
                                    $isCutoutSlide = str_contains($slideUrl, '-cutout.') || str_contains($slideUrl, '-hero.') || str_contains($slideUrl, '-hero-blend.');
                                @endphp
                                <div
                                    class="mv-hero-hoodie-layer qb-hero-slide {{ $isCutoutSlide ? 'is-cutout' : 'is-editorial' }} {{ $slideIdx === 0 ? 'is-current' : ($slideIdx === 1 ? 'is-next' : 'is-hidden-right') }}"
                                    data-hero-slide="{{ $slideIdx }}"
                                >
                                    <img
                                        src="{{ $slideUrl }}"
                                        alt="QuiconBD Women's Footwear Showcase {{ $slideIdx + 1 }}"
                                        class="qb-hero-slide-img"
                                    >
                                </div>
                            @endforeach
                        </div>

                        <div class="qb-hero-arch-sheen" aria-hidden="true"></div>
                    </div>

                    @if(!empty($heroConfig['featured_tag']))
                        <div class="mv-hero-float-featured qb-hero-float-featured">
                            <span class="qb-hero-float-star" aria-hidden="true">&#10022;</span>
                            <span>{{ trim($heroConfig['featured_tag']) }}</span>
                        </div>
                    @endif

                    @if(!empty($heroConfig['spec_tag']))
                        <div class="mv-hero-float-spec qb-hero-float-spec">
                            <span class="qb-hero-spec-dot" aria-hidden="true"></span>
                            <div>
                                <div class="qb-hero-spec-label">Crafted For All-Day Poise</div>
                                <div class="qb-hero-spec-val">{{ $heroConfig['spec_tag'] }}</div>
                            </div>
                        </div>
                    @endif

                    @if($heroCount > 1)
                        <div class="qb-hero-controls" aria-label="Hero showcase controls">
                            <button type="button" class="qb-hero-nav-btn" data-hero-prev aria-label="Previous look">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>

                            <div class="qb-hero-dots">
                                @foreach($heroSlides as $dotIdx => $unused)
                                    <button
                                        type="button"
                                        class="qb-hero-dot {{ $dotIdx === 0 ? 'is-active' : '' }}"
                                        data-hero-look="{{ $dotIdx }}"
                                        aria-label="View footwear look {{ $dotIdx + 1 }}"
                                    >
                                        {{ str_pad((string) ($dotIdx + 1), 2, '0', STR_PAD_LEFT) }}
                                    </button>
                                @endforeach
                            </div>

                            <button type="button" class="qb-hero-nav-btn" data-hero-next aria-label="Next look">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- 2. CATEGORY SECTION (Editorial Women's Footwear Collections) -->
    <section class="mv-cat-section" aria-labelledby="mv-cat-heading">
        <div class="mv-cat-container">
            <div class="mv-cat-header">
                <div class="mv-cat-header-left">
                    <span class="mv-cat-eyebrow">
                        <span class="mv-cat-eyebrow-dot"></span>
                        Curated Collections
                    </span>
                    <h2 id="mv-cat-heading" class="mv-cat-heading">Shop By Category</h2>
                    <div class="mv-cat-heading-bar" aria-hidden="true"></div>
                    <p class="mv-cat-subtitle">
                        Signature women's footwear silhouettes engineered for cloud-soft comfort, sculpted balance, and effortless everyday elegance.
                    </p>
                </div>

                <div class="mv-cat-header-right">
                    <a href="{{ route('categories.index') }}" class="mv-cat-all-btn">
                        <span>View All Categories</span>
                        <span class="mv-cat-all-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="mv-cat-grid" data-cat-count="{{ $featuredCatCount }}">
                @foreach($featuredCategories as $catIdx => $category)
                    @php
                        $catImage = !empty($category->image)
                            ? (str_starts_with((string) $category->image, 'http') ? $category->image : asset('storage/' . ltrim((string) $category->image, '/')))
                            : $defaultShoeImage;
                        $catCount = (int) ($category->products_count ?? 0);
                        $catNumber = str_pad((string) ($catIdx + 1), 2, '0', STR_PAD_LEFT);
                        $catDesc = $category->description ?: ('Explore our signature ' . strtolower($category->name) . ' crafted for cushioned comfort and modern femininity.');
                    @endphp
                    <a href="{{ route('category.products', $category->id) }}" class="mv-cat-card">
                        <img src="{{ $catImage }}" alt="{{ $category->name }}" class="mv-cat-card-img" loading="lazy">
                        <div class="mv-cat-card-scrim" aria-hidden="true"></div>
                        <div class="mv-cat-card-glow" aria-hidden="true"></div>
                        <div class="mv-cat-card-border" aria-hidden="true"></div>

                        <div class="mv-cat-card-top">
                            <div class="mv-cat-card-meta">
                                <span class="mv-cat-index">{{ $catNumber }}</span>
                                <span class="mv-cat-count-pill">
                                    {{ $catCount }} {{ \Illuminate\Support\Str::plural('Style', $catCount) }}
                                </span>
                            </div>

                            @if($category->is_trending)
                                <span class="mv-cat-trending-pill">
                                    <span class="mv-cat-trending-dot"></span>
                                    Trending
                                </span>
                            @endif
                        </div>

                        <div class="mv-cat-card-bottom">
                            <span class="mv-cat-card-line" aria-hidden="true"></span>
                            <h3 class="mv-cat-card-title">{{ $category->name }}</h3>
                            <p class="mv-cat-card-desc">{{ $catDesc }}</p>

                            <div class="mv-cat-card-footer">
                                <span class="mv-cat-card-cta-label">Explore Collection</span>
                                <span class="mv-cat-card-arrow" aria-hidden="true">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 12h14m-6-6l6 6-6 6"></path>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. MAIN PRODUCT GRID -->
    <div class="container mx-auto px-4 md:px-8 py-16" id="shop">
        <div class="flex flex-col items-center mb-12 text-center">
            <span class="text-[11px] font-bold uppercase tracking-[0.24em] text-[#9E2A3B] mb-2">Most Loved Pairs</span>
            <h2 class="text-3xl md:text-5xl font-serif text-[#1B1412] mb-6">Trending Footwear</h2>

            <!-- Filter Tabs -->
            <div class="w-full overflow-x-auto scrollbar-hide">
                <div class="flex sm:flex-wrap justify-start sm:justify-center gap-6 md:gap-10 min-w-max pb-2 px-2 border-b border-stone-200">
                    <button type="button" data-home-tab="all" class="text-xs font-bold uppercase tracking-[0.15em] pb-3 border-b-2 transition-all border-amber-500 text-slate-900">
                        All Styles
                    </button>
                    @foreach($hotCategories as $category)
                        <button type="button" data-home-tab="{{ \Illuminate\Support\Str::slug($category->name) }}" class="text-xs font-bold uppercase tracking-[0.15em] pb-3 border-b-2 transition-all border-transparent text-slate-400 hover:text-slate-900">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-3 gap-y-10 md:gap-x-6 md:gap-y-16">
            @forelse($bestSellingProducts as $product)
                @include('frontend.partials.product_card', ['product' => $product, 'cardStyle' => 'home'])
            @empty
                <div class="col-span-full py-12 text-center text-stone-500 text-sm">
                    No footwear available yet.
                </div>
            @endforelse
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('shop') }}" class="inline-block border-b-2 border-[#1B1412] text-[#1B1412] pb-1 font-bold uppercase tracking-[0.15em] text-xs hover:text-[#9E2A3B] hover:border-[#9E2A3B] transition">
                View All Footwear
            </a>
        </div>
    </div>

    <!-- 4. CRAFTSMANSHIP & COMFORT HIGHLIGHT SECTION -->
    <div class="bg-[#F6EFE9] border-y border-[#E8DCD1] py-16 md:py-24">
        <div class="container mx-auto px-4 md:px-8 max-w-6xl">
            <div class="flex flex-col md:flex-row items-center gap-10 md:gap-20">
                <div class="w-full md:w-1/2 flex justify-center relative">
                    <div class="absolute inset-0 bg-[#E6C7C2]/40 rounded-full blur-3xl transform scale-75 -z-10"></div>
                    <img src="{{ $defaultShoeImage }}" class="w-4/5 object-cover aspect-[4/5] rounded-t-full shadow-xl border-4 border-white/80" alt="QuiconBD Footwear Craftsmanship">
                </div>
                <div class="w-full md:w-1/2 text-left">
                    <span class="text-[11px] font-bold uppercase tracking-[0.28em] text-[#9E2A3B] mb-4 block">The QuiconBD Standard</span>
                    <h2 class="text-3xl md:text-5xl font-serif mb-8 leading-tight text-[#1B1412]">Sculpted elegance meets cloud-soft comfort.</h2>

                    <div class="space-y-8">
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-full bg-[#FBF1F2] text-[#9E2A3B] flex items-center justify-center shrink-0 mr-5 border border-[#ECCFD3]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold uppercase tracking-widest mb-2 text-[#1B1412]">Multi-Layer Memory Foam</h4>
                                <p class="text-[#5C4E49] text-sm leading-relaxed">Plush impact-absorbing footbeds cushion every step so you stay graceful and comfortable through long workdays and festive nights.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-full bg-[#FBF1F2] text-[#9E2A3B] flex items-center justify-center shrink-0 mr-5 border border-[#ECCFD3]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold uppercase tracking-widest mb-2 text-[#1B1412]">Precision EU 36–41 Fit</h4>
                                <p class="text-[#5C4E49] text-sm leading-relaxed">Thoughtfully contoured toe boxes, anti-slip outsoles, and gentle heel linings crafted to prevent blisters from the very first wear.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. CUSTOMER REVIEWS -->
    <div class="py-16 md:py-24 bg-white">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="text-center mb-14">
                <span class="text-[11px] font-bold uppercase tracking-[0.24em] text-[#9E2A3B] mb-2 block">Loved Across Bangladesh</span>
                <h2 class="text-3xl md:text-5xl font-serif text-[#1B1412] mb-3">Customer Notes</h2>
                <p class="text-sm text-[#6B5D57] tracking-wide">Real stories from women who walk with confidence in QuiconBD.</p>
            </div>

            @php
                $displayReviews = [
                    ['name' => 'Nusrat Jahan', 'rating' => 5, 'comment' => 'The slingback heels look straight out of a luxury boutique and the cushioned insole kept my feet completely pain-free through an entire wedding reception!'],
                    ['name' => 'Tasnim Rahman', 'rating' => 5, 'comment' => 'Ordered two pairs of everyday flats in size 38. True-to-size fit, super soft lining with zero shoe bite, and delivery inside Dhaka was so quick.'],
                    ['name' => 'Farzana Karim', 'rating' => 5, 'comment' => 'Elegant finish, rich maroon and coffee shades, and thoughtful packaging. QuiconBD has easily become my favorite women\'s shoe store in Bangladesh.'],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($displayReviews as $rev)
                    <div class="bg-[#FAF7F4] p-10 rounded-xl border border-[#ECE2D8] relative">
                        <svg class="w-8 h-8 text-[#E4C9CE] absolute top-6 left-6" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                        <div class="flex text-[#C89D66] mb-6 mt-6">
                            @for($s = 0; $s < $rev['rating']; $s++)
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            @endfor
                        </div>
                        <p class="text-[#3C312D] italic mb-8 text-sm leading-relaxed">"{{ $rev['comment'] }}"</p>
                        <div class="flex items-center">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-[#1B1412]">{{ $rev['name'] }}</p>
                                <p class="text-[10px] text-[#9E2A3B] uppercase tracking-widest mt-0.5">Verified Buyer</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 6. NEWSLETTER -->
    <div class="bg-[#1B1412] py-20 text-white">
        <div class="container mx-auto px-4 text-center max-w-2xl">
            <span class="text-[10px] font-bold uppercase tracking-[0.28em] text-[#C89D66] mb-3 block">Private Invitations</span>
            <h2 class="text-3xl md:text-4xl font-serif text-[#FAF7F4] mb-4">Join The QuiconBD Style Club</h2>
            <p class="text-[#BDB2AC] mb-10 text-sm font-light">Subscribe for early access to new women's footwear drops, styling notes, and exclusive member-only privileges.</p>
            <form id="newsletter-form" class="flex flex-col sm:flex-row gap-0 border border-[#3E322E] focus-within:border-[#C89D66] transition-colors rounded-full overflow-hidden p-1.5 bg-white/5">
                <input type="email" required placeholder="Enter your email address" class="flex-1 bg-transparent border-none px-6 py-3.5 text-sm focus:outline-none text-white placeholder-[#9C8E88]">
                <button type="submit" class="bg-[#9E2A3B] text-white px-8 py-3.5 rounded-full font-bold uppercase tracking-widest text-[11px] hover:bg-[#C89D66] hover:text-[#1B1412] transition cursor-pointer">Subscribe</button>
            </form>
        </div>
    </div>

</div>
@endsection

@push('tracking')
<script>
    window.MARVIQUE_PAGE_TRACKING = {
        page: 'home',
        pvEventId: @json('pv_home_' . uniqid() . '_' . time())
    };
</script>
@endpush
