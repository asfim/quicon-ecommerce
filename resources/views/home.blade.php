@extends('layouts.app')

@section('title', "Women's Signature Footwear")

@section('content')
@php
    $defaultShoeImage = asset('frontend/images/quicon-shoe-default.jpg');
    $featuredCategories = $hotCategories->take(6)->values();
    $featuredCatCount = $featuredCategories->count();
    $heroCount = count($heroSlides);
@endphp

<div class="qb-page-surface min-h-screen font-sans">

    <!-- 1. QUICONBD EDITORIAL WOMEN'S FOOTWEAR HERO SECTION -->
    <section class="mv-hero qb-hero" id="mv-hero-section" data-hero-count="{{ $heroCount }}">
        <div class="qb-hero-backdrop" aria-hidden="true">
            <span class="qb-hero-orb qb-hero-orb-1"></span>
            <span class="qb-hero-orb qb-hero-orb-2"></span>

            <!-- Full-Bleed Sculptural 3D Iridescent Liquid-Silk Wave originating seamlessly from Right Edge & Corners -->
            <svg class="qb-hero-ribbons-back" viewBox="0 0 1440 680" preserveAspectRatio="xMaxYMid slice" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <!-- Upper Cool Opal-Pearl Silk Loop (Top Edge -> Top-Right Corner) -->
                    <linearGradient id="qbOpalLoop" x1="820" y1="-20" x2="1320" y2="310" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#C6DFE5" stop-opacity="0.92"/>
                        <stop offset="32%" stop-color="#F2F9FB" stop-opacity="0.98"/>
                        <stop offset="62%" stop-color="#E8D2E1" stop-opacity="0.92"/>
                        <stop offset="86%" stop-color="#F7E4EC" stop-opacity="0.9"/>
                        <stop offset="100%" stop-color="#CB1D4E" stop-opacity="0.34"/>
                    </linearGradient>

                    <linearGradient id="qbOpalFold" x1="860" y1="0" x2="1190" y2="290" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#7EA1AC" stop-opacity="0.32"/>
                        <stop offset="50%" stop-color="#FFFFFF" stop-opacity="0.92"/>
                        <stop offset="100%" stop-color="#B03A64" stop-opacity="0.3"/>
                    </linearGradient>

                    <!-- Grand Diagonal Silk Wave sweeping from Top-Right Corner and feathering smoothly toward Bottom-Center -->
                    <linearGradient id="qbSilkSweepMain" x1="460" y1="670" x2="1470" y2="30" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#E7D8E8" stop-opacity="0"/>
                        <stop offset="14%" stop-color="#E6D2E6" stop-opacity="0.65"/>
                        <stop offset="34%" stop-color="#FAF3F7" stop-opacity="0.96"/>
                        <stop offset="52%" stop-color="#EBB5C8" stop-opacity="0.94"/>
                        <stop offset="68%" stop-color="#FFFDFE" stop-opacity="0.98"/>
                        <stop offset="84%" stop-color="#D98BA6" stop-opacity="0.94"/>
                        <stop offset="94%" stop-color="#CB1D4E" stop-opacity="0.72"/>
                        <stop offset="100%" stop-color="#F3D2C8" stop-opacity="0.95"/>
                    </linearGradient>

                    <linearGradient id="qbSilkSweepShadow" x1="520" y1="680" x2="1480" y2="90" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#8B5174" stop-opacity="0"/>
                        <stop offset="18%" stop-color="#8B5174" stop-opacity="0.22"/>
                        <stop offset="54%" stop-color="#A82450" stop-opacity="0.26"/>
                        <stop offset="82%" stop-color="#CB1D4E" stop-opacity="0.36"/>
                        <stop offset="100%" stop-color="#5A142D" stop-opacity="0.32"/>
                    </linearGradient>

                    <!-- Lower Wrapping Satin Ribbon entering from Right Edge / Bottom-Right Corner and melting smoothly left -->
                    <linearGradient id="qbLowerRibbon" x1="440" y1="610" x2="1490" y2="320" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#E5D8EC" stop-opacity="0"/>
                        <stop offset="16%" stop-color="#E1CFE9" stop-opacity="0.72"/>
                        <stop offset="34%" stop-color="#FFFFFF" stop-opacity="0.96"/>
                        <stop offset="56%" stop-color="#F2BFD0" stop-opacity="0.94"/>
                        <stop offset="76%" stop-color="#CB1D4E" stop-opacity="0.76"/>
                        <stop offset="90%" stop-color="#ECC7BF" stop-opacity="0.95"/>
                        <stop offset="100%" stop-color="#FDF4F7" stop-opacity="0.92"/>
                    </linearGradient>

                    <!-- Secondary Corner Ribbon Accent flowing directly out of Bottom-Right Corner -->
                    <linearGradient id="qbCornerRibbon" x1="940" y1="700" x2="1490" y2="470" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#F7DCE6" stop-opacity="0"/>
                        <stop offset="30%" stop-color="#F5C0D1" stop-opacity="0.82"/>
                        <stop offset="65%" stop-color="#FFFDFE" stop-opacity="0.96"/>
                        <stop offset="100%" stop-color="#CB1D4E" stop-opacity="0.62"/>
                    </linearGradient>

                    <linearGradient id="qbSpecularSheen" x1="520" y1="660" x2="1460" y2="20" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0"/>
                        <stop offset="18%" stop-color="#FFFFFF" stop-opacity="0.5"/>
                        <stop offset="48%" stop-color="#FFFFFF" stop-opacity="0.96"/>
                        <stop offset="76%" stop-color="#FFE6EF" stop-opacity="0.92"/>
                        <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.9"/>
                    </linearGradient>

                    <linearGradient id="qbLowerSpecular" x1="490" y1="620" x2="1480" y2="330" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0"/>
                        <stop offset="22%" stop-color="#FFFFFF" stop-opacity="0.78"/>
                        <stop offset="64%" stop-color="#FFEAF0" stop-opacity="0.94"/>
                        <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.85"/>
                    </linearGradient>

                    <filter id="qbRibbonSoftShadow" x="-10%" y="-15%" width="120%" height="130%">
                        <feDropShadow dx="0" dy="14" stdDeviation="16" flood-color="#7A183B" flood-opacity="0.14"/>
                    </filter>

                    <filter id="qbGlowBlur" x="-15%" y="-15%" width="130%" height="130%">
                        <feGaussianBlur stdDeviation="4"/>
                    </filter>
                </defs>

                <!-- Strand 1: Upper Cool Opal-Pearl Loop descending behind upper heel from Top Edge -->
                <g class="qb-ribbon-strand qb-ribbon-strand-1" filter="url(#qbRibbonSoftShadow)">
                    <path d="M902 -48 C918 60, 956 164, 1020 228 C1088 296, 1142 204, 1152 126 C1160 54, 1126 -18, 1106 -52 L1164 -52 C1190 6, 1212 102, 1184 192 C1154 290, 1052 342, 958 268 C890 214, 852 96, 844 -48 Z" fill="url(#qbOpalLoop)"/>
                    <path d="M878 -44 C892 72, 932 184, 1004 244 C1070 298, 1138 242, 1164 148" stroke="url(#qbOpalFold)" stroke-width="14" stroke-linecap="round" opacity="0.72"/>
                    <path d="M900 -36 C916 66, 954 166, 1018 224 C1078 276, 1130 224, 1150 136" stroke="#FFFFFF" stroke-width="3.2" stroke-linecap="round" opacity="0.88"/>
                </g>

                <!-- Strand 2: Grand Full-Bleed Diagonal Liquid-Silk Wave entering from Top-Right Corner -->
                <g class="qb-ribbon-strand qb-ribbon-strand-2" filter="url(#qbRibbonSoftShadow)">
                    <path d="M460 690 C586 584, 718 518, 868 450 C1054 366, 1236 226, 1436 -56 L1524 -12 C1324 276, 1138 426, 944 514 C792 582, 666 644, 548 738 Z" fill="url(#qbSilkSweepMain)"/>
                    <path d="M512 726 C644 624, 774 560, 924 492 C1110 408, 1296 264, 1496 -14 L1528 24 C1326 306, 1140 448, 954 532 C806 600, 684 662, 574 750 Z" fill="url(#qbSilkSweepShadow)"/>
                    <path d="M500 688 C628 584, 758 520, 906 452 C1090 368, 1272 228, 1468 -44" stroke="url(#qbSpecularSheen)" stroke-width="7.5" stroke-linecap="round" filter="url(#qbGlowBlur)"/>
                    <path d="M494 684 C622 580, 752 516, 900 448 C1084 364, 1266 224, 1462 -48" stroke="url(#qbSpecularSheen)" stroke-width="2.6" stroke-linecap="round"/>
                </g>

                <!-- Strand 3: Sweeping Rose-Gold & Berry Satin Wave curling out of Right Side Edge -->
                <g class="qb-ribbon-strand qb-ribbon-strand-3" filter="url(#qbRibbonSoftShadow)">
                    <path d="M440 618 C546 534, 664 522, 744 568 C834 620, 962 632, 1126 566 C1268 508, 1384 396, 1512 226 L1536 306 C1404 476, 1278 584, 1122 638 C942 700, 796 686, 696 626 C622 582, 536 594, 460 662 Z" fill="url(#qbLowerRibbon)"/>
                    <path d="M464 636 C562 560, 668 552, 744 596 C836 650, 966 660, 1128 598 C1272 544, 1392 430, 1518 266" stroke="url(#qbLowerSpecular)" stroke-width="5.5" stroke-linecap="round" opacity="0.86"/>
                    <path d="M456 620 C556 544, 666 534, 746 580 C838 632, 966 642, 1130 578 C1272 520, 1390 406, 1516 240" stroke="url(#qbLowerSpecular)" stroke-width="2.2" stroke-linecap="round"/>
                </g>

                <!-- Strand 4: Soft Pearl-Berry Satin Fold anchored cleanly into the Bottom-Right Corner -->
                <path d="M936 720 C1094 676, 1252 612, 1512 456 L1536 564 C1324 662, 1152 714, 984 748 Z" fill="url(#qbCornerRibbon)" opacity="0.82"/>
            </svg>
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

            <!-- Right Sculptural Floating Iridescent Ribbon Footwear Showcase -->
            <div class="mv-hero-right qb-hero-right">
                <div class="qb-hero-showcase qb-hero-open-showcase {{ $heroCount > 1 ? 'has-multi-looks' : '' }}">
                    <!-- Ambient Pearl, Opal & Berry Studio Halos -->
                    <div class="qb-hero-halo qb-hero-halo-opal" aria-hidden="true"></div>
                    <div class="qb-hero-halo qb-hero-halo-berry" aria-hidden="true"></div>

                    <!-- Soft Studio Floor Shadow beneath floating heels -->
                    <div class="qb-hero-ground-shadow" aria-hidden="true"></div>

                    <!-- Floating Product Cutout / Editorial Slide Stage -->
                    <div class="mv-hero-stage qb-hero-stage qb-hero-open-stage" id="mv-hero-stage">
                        <div class="mv-hero-hoodie-deck qb-hero-deck" id="mv-hero-deck">
                            @foreach($heroSlides as $slideIdx => $slideUrl)
                                @php
                                    $cleanSlidePath = strtolower((string) parse_url($slideUrl, PHP_URL_PATH));
                                    $isCutoutSlide = str_ends_with($cleanSlidePath, '.png') || str_contains($cleanSlidePath, '-cutout.') || str_contains($cleanSlidePath, '-hero.');
                                    $isTopAnchored = str_contains($cleanSlidePath, 'ribbon-cutout') || str_contains($cleanSlidePath, '-top-cutout.');
                                @endphp
                                <div
                                    class="mv-hero-hoodie-layer qb-hero-slide {{ $isCutoutSlide ? 'is-cutout' : 'is-editorial' }} {{ $isTopAnchored ? 'is-top-anchored' : '' }} {{ $slideIdx === 0 ? 'is-current' : ($slideIdx === 1 ? 'is-next' : 'is-hidden-right') }}"
                                    data-hero-slide="{{ $slideIdx }}"
                                    data-hero-src="{{ $slideUrl }}"
                                >
                                    <img
                                        src="{{ $slideUrl }}"
                                        alt="QuiconBD Women's Footwear Showcase {{ $slideIdx + 1 }}"
                                        class="qb-hero-slide-img"
                                    >
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Delicate Foreground Pearl Diamond Sparkles (Zero Hard Edges) -->
                    <svg class="qb-hero-ribbons-front" viewBox="0 0 680 680" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path class="qb-hero-sparkle qb-hero-sparkle-1" d="M582 146 L586 160 L600 164 L586 168 L582 182 L578 168 L564 164 L578 160 Z" fill="#FFFFFF"/>
                        <path class="qb-hero-sparkle qb-hero-sparkle-2" d="M618 534 L621 544 L631 547 L621 550 L618 560 L615 550 L605 547 L615 544 Z" fill="#CB1D4E" fill-opacity="0.52"/>
                        <path class="qb-hero-sparkle qb-hero-sparkle-3" d="M112 222 L114.5 230 L122.5 232.5 L114.5 235 L112 243 L109.5 235 L101.5 232.5 L109.5 230 Z" fill="#CB1D4E" fill-opacity="0.42"/>
                    </svg>

                    @if($heroCount > 1)
                        <button
                            type="button"
                            class="qb-hero-next-card"
                            data-hero-next-preview
                            aria-label="Preview next footwear look"
                        >
                            <span class="qb-hero-next-thumb">
                                <img
                                    src="{{ $heroSlides[1] }}"
                                    alt="Up next QuiconBD look"
                                    data-hero-next-img
                                >
                            </span>
                            <span class="qb-hero-next-meta">
                                <span class="qb-hero-next-text">
                                    <span class="qb-hero-next-label">Next Look</span>
                                    <span class="qb-hero-next-num" data-hero-next-num>02</span>
                                </span>
                                <span class="qb-hero-next-arrow" aria-hidden="true">&rarr;</span>
                            </span>
                        </button>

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
                        <div class="mv-cat-card-media">
                            @include('frontend.partials.category_media', ['mediaClass' => 'mv-cat-card-img'])
                            <div class="mv-cat-card-scrim" aria-hidden="true"></div>
                            <div class="mv-cat-card-glow" aria-hidden="true"></div>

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
                        </div>

                        <div class="mv-cat-card-bottom">
                            <div class="mv-cat-card-bottom-head">
                                <span class="mv-cat-card-line" aria-hidden="true"></span>
                                <span class="mv-cat-card-kicker">Collection {{ $catNumber }}</span>
                            </div>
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
            <span class="text-[11px] font-bold uppercase tracking-[0.24em] qb-section-eyebrow mb-2">Most Loved Pairs</span>
            <h2 class="text-3xl md:text-5xl font-serif qb-section-heading mb-6">Trending Footwear</h2>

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

        @if($bestSellingProducts->isNotEmpty())
            <div class="mlp-shelf" data-mlp-shelf>
                <button type="button" class="mlp-arrow mlp-arrow-prev" data-mlp-prev aria-label="Previous pairs">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>

                <div class="mlp-viewport" data-mlp-track>
                    @php
                        $shelfBranding = \App\Models\HomepageSetting::branding();
                    @endphp
                    @foreach($bestSellingProducts as $product)
                        @include('frontend.partials.shelf_product', [
                            'product' => $product,
                            'boxLogoUrl' => $shelfBranding['has_custom_logo'] ? $shelfBranding['logo_url'] : null,
                            'boxBrandName' => $shelfBranding['site_name'],
                        ])
                    @endforeach
                </div>

                <button type="button" class="mlp-arrow mlp-arrow-next" data-mlp-next aria-label="Next pairs">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        @else
            <div class="py-12 text-center text-stone-500 text-sm">
                No footwear available yet.
            </div>
        @endif

        <div class="text-center mt-12">
            <a href="{{ route('shop') }}" class="qb-view-all-link">
                View All Footwear
            </a>
        </div>
    </div>

    <!-- 4. CRAFTSMANSHIP & COMFORT HIGHLIGHT SECTION -->
    <div class="qb-craft-section py-16 md:py-24">
        <div class="container mx-auto px-4 md:px-8 max-w-6xl">
            <div class="flex flex-col md:flex-row items-center gap-10 md:gap-20">
                <div class="w-full md:w-1/2 flex justify-center relative">
                    <div class="absolute inset-0 qb-craft-glow rounded-full blur-3xl transform scale-75 -z-10"></div>
                    <img src="{{ $defaultShoeImage }}" class="w-4/5 object-cover aspect-[4/5] rounded-t-full shadow-xl border-4 border-white/80" alt="QuiconBD Footwear Craftsmanship">
                </div>
                <div class="w-full md:w-1/2 text-left">
                    <span class="text-[11px] font-bold uppercase tracking-[0.28em] qb-section-eyebrow mb-4 block">The QuiconBD Standard</span>
                    <h2 class="text-3xl md:text-5xl font-serif mb-8 leading-tight qb-section-heading">Sculpted elegance meets cloud-soft comfort.</h2>

                    <div class="space-y-8">
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-full qb-craft-icon flex items-center justify-center shrink-0 mr-5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold uppercase tracking-widest mb-2 qb-section-heading">Multi-Layer Memory Foam</h4>
                                <p class="text-stone-600 text-sm leading-relaxed">Plush impact-absorbing footbeds cushion every step so you stay graceful and comfortable through long workdays and festive nights.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-full qb-craft-icon flex items-center justify-center shrink-0 mr-5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold uppercase tracking-widest mb-2 qb-section-heading">Precision EU 36–41 Fit</h4>
                                <p class="text-stone-600 text-sm leading-relaxed">Thoughtfully contoured toe boxes, anti-slip outsoles, and gentle heel linings crafted to prevent blisters from the very first wear.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. CUSTOMER REVIEWS -->
    <div class="qb-reviews-section py-16 md:py-24">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="text-center mb-14">
                <span class="text-[11px] font-bold uppercase tracking-[0.24em] qb-section-eyebrow mb-2 block">Loved Across Bangladesh</span>
                <h2 class="text-3xl md:text-5xl font-serif qb-section-heading mb-3">Customer Notes</h2>
                <p class="text-sm text-stone-500 tracking-wide">Real stories from women who walk with confidence in QuiconBD.</p>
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
                    <div class="qb-review-card p-10 rounded-xl relative">
                        <svg class="w-8 h-8 qb-review-quote absolute top-6 left-6" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                        <div class="flex qb-review-stars mb-6 mt-6">
                            @for($s = 0; $s < $rev['rating']; $s++)
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            @endfor
                        </div>
                        <p class="text-stone-700 italic mb-8 text-sm leading-relaxed">"{{ $rev['comment'] }}"</p>
                        <div class="flex items-center">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest qb-section-heading">{{ $rev['name'] }}</p>
                                <p class="text-[10px] qb-review-badge uppercase tracking-widest mt-0.5">Verified Buyer</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 6. NEWSLETTER -->
    <div class="qb-newsletter-band py-20 text-white">
        <div class="container mx-auto px-4 text-center max-w-2xl">
            <span class="text-[10px] font-bold uppercase tracking-[0.28em] qb-newsletter-eyebrow mb-3 block">Private Invitations</span>
            <h2 class="text-3xl md:text-4xl font-serif text-white mb-4">Join The QuiconBD Style Club</h2>
            <p class="text-stone-300 mb-10 text-sm font-light">Subscribe for early access to new women's footwear drops, styling notes, and exclusive member-only privileges.</p>
            <form id="newsletter-form" class="qb-newsletter-form flex flex-col sm:flex-row gap-0 transition-colors rounded-full overflow-hidden p-1.5">
                <input type="email" required placeholder="Enter your email address" class="flex-1 bg-transparent border-none px-6 py-3.5 text-sm focus:outline-none text-white placeholder-stone-400">
                <button type="submit" class="qb-newsletter-btn px-8 py-3.5 rounded-full uppercase tracking-widest text-[11px] cursor-pointer">Subscribe</button>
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
