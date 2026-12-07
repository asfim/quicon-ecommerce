@extends('layouts.backend.app')

@section('title', 'Homepage Settings')

@section('content')
@php
    $adminEmail = Auth::guard('admin')->user()->email;
    $tab = request('tab', 'hero_banners');
    $heroImages = $settings['hero_banners'] ?? [];
    $maxHeroImages = 20;
@endphp

<div class="dash-topbar d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Homepage &amp; Dynamic Hero Settings</h4>
        <p class="text-muted small mb-0">Upload Hero footwear showcase images and customize all Hero headings, comfort tags &amp; buttons for QuiconBD.</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('home') }}" target="_blank" class="dash-action-link">
            <i class="bi bi-box-arrow-up-right"></i> Preview Home
        </a>
        <div class="dropdown ms-1">
            <a href="#" class="user-chip dropdown-toggle" data-bs-toggle="dropdown">
                <img src="https://placehold.co/32x32/0f172a/fff?text={{ strtoupper(substr($adminEmail, 0, 1)) }}" class="rounded-circle" alt="Admin">
                <span>
                    <span class="name d-block">{{ $adminEmail }}</span>
                    <span class="role">Administrator</span>
                </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-globe me-2"></i>Visit Site</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0 ps-3 small">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    {{-- Left Navigation Tabs --}}
    <div class="col-lg-3">
        <div class="stat-card p-0 overflow-hidden">
            <div class="list-group list-group-flush">
                <a href="{{ route('admin.settings.homepage', ['tab' => 'hero_banners']) }}"
                   class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3 px-3 {{ $tab === 'hero_banners' ? 'active' : '' }}">
                    <span class="small fw-semibold"><i class="bi bi-images me-2"></i>Hero Product Images</span>
                    <span class="badge {{ $tab === 'hero_banners' ? 'bg-white text-dark' : 'bg-primary-subtle text-primary' }}">{{ count($heroImages) }}</span>
                </a>
                <a href="{{ route('admin.settings.homepage', ['tab' => 'hero_config']) }}"
                   class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3 px-3 {{ $tab === 'hero_config' ? 'active' : '' }}">
                    <span class="small fw-semibold"><i class="bi bi-type-h1 me-2"></i>Hero Text &amp; Buttons</span>
                </a>
                <a href="{{ route('admin.settings.homepage', ['tab' => 'standard_config']) }}"
                   class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3 px-3 {{ $tab === 'standard_config' ? 'active' : '' }}">
                    <span class="small fw-semibold"><i class="bi bi-award me-2"></i>QuiconBD Standard</span>
                </a>
                <a href="{{ route('admin.settings.homepage', ['tab' => 'reviews_config']) }}"
                   class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3 px-3 {{ $tab === 'reviews_config' ? 'active' : '' }}">
                    <span class="small fw-semibold"><i class="bi bi-chat-heart me-2"></i>Customer Reviews</span>
                </a>
                <a href="{{ route('admin.settings.homepage', ['tab' => 'newsletter_config']) }}"
                   class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3 px-3 {{ $tab === 'newsletter_config' ? 'active' : '' }}">
                    <span class="small fw-semibold"><i class="bi bi-envelope-heart me-2"></i>Newsletter</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Right Content --}}
    <div class="col-lg-9">
        @if($tab === 'reviews_config')
            @include('backend.settings.partials.reviews_form')
        @elseif($tab === 'newsletter_config')
            @include('backend.settings.partials.newsletter_form')
        @elseif($tab === 'standard_config')
            @include('backend.settings.partials.standard_form')
        @elseif($tab === 'hero_config')
            <div class="stat-card">
                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-type-h1 me-2 text-primary"></i>Dynamic Hero Text &amp; CTA Buttons</h5>
                <p class="text-muted small mb-4">Customize all text, badges, buttons, and trust highlights displayed on the homepage Hero Section.</p>

                <form method="POST" action="{{ route('admin.settings.homepage.update', 'hero_config') }}">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Top Pill Badge</label>
                            <input type="text" name="badge_text" class="form-control" value="{{ old('badge_text', $heroConfig['badge_text']) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Headline Line 1 (Espresso)</label>
                            <input type="text" name="title_line_1" class="form-control" value="{{ old('title_line_1', $heroConfig['title_line_1']) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Headline Line 2 (Berry Crimson Italic)</label>
                            <input type="text" name="title_line_2" class="form-control" value="{{ old('title_line_2', $heroConfig['title_line_2']) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Subtitle Description</label>
                        <textarea name="subtitle" rows="3" class="form-control" required>{{ old('subtitle', $heroConfig['subtitle']) }}</textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Primary Button Text</label>
                            <input type="text" name="primary_btn_text" class="form-control" value="{{ old('primary_btn_text', $heroConfig['primary_btn_text']) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Primary Button Link</label>
                            <input type="text" name="primary_btn_url" class="form-control" value="{{ old('primary_btn_url', $heroConfig['primary_btn_url']) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Secondary Button Text</label>
                            <input type="text" name="secondary_btn_text" class="form-control" value="{{ old('secondary_btn_text', $heroConfig['secondary_btn_text']) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Secondary Button Link</label>
                            <input type="text" name="secondary_btn_url" class="form-control" value="{{ old('secondary_btn_url', $heroConfig['secondary_btn_url']) }}">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Top-Right Floating Tag (e.g. Signature Edit)</label>
                            <input type="text" name="featured_tag" class="form-control" value="{{ old('featured_tag', $heroConfig['featured_tag']) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bottom-Left Spec Tag (e.g. Cloud-Soft Memory Foam · EU 36–41)</label>
                            <input type="text" name="spec_tag" class="form-control" value="{{ old('spec_tag', $heroConfig['spec_tag']) }}">
                        </div>
                    </div>

                    <div class="border-top pt-3 mb-4">
                        <label class="form-label fw-bold text-dark d-block mb-3">Hero Trust Highlights (3 Items)</label>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <input type="text" name="trust_1_title" class="form-control mb-2" value="{{ old('trust_1_title', $heroConfig['trust_1_title']) }}" placeholder="e.g. 100%">
                                <input type="text" name="trust_1_sub" class="form-control form-control-sm" value="{{ old('trust_1_sub', $heroConfig['trust_1_sub']) }}" placeholder="e.g. Premium Quality">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="trust_2_title" class="form-control mb-2" value="{{ old('trust_2_title', $heroConfig['trust_2_title']) }}" placeholder="e.g. Fast">
                                <input type="text" name="trust_2_sub" class="form-control form-control-sm" value="{{ old('trust_2_sub', $heroConfig['trust_2_sub']) }}" placeholder="e.g. Nationwide Delivery">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="trust_3_title" class="form-control mb-2" value="{{ old('trust_3_title', $heroConfig['trust_3_title']) }}" placeholder="e.g. Easy">
                                <input type="text" name="trust_3_sub" class="form-control form-control-sm" value="{{ old('trust_3_sub', $heroConfig['trust_3_sub']) }}" placeholder="e.g. Returns">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save"></i> Save Hero Content
                        </button>
                    </div>
                </form>
            </div>
        @else
            <div class="stat-card">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold text-dark mb-1"><i class="bi bi-images me-2 text-primary"></i>Dynamic Hero Footwear Showcase Images</h5>
                        <p class="text-muted small mb-0">
                            Upload up to <strong>{{ $maxHeroImages }}</strong> women's shoe images (JPG, PNG, WebP). Any uploaded image automatically has its background removed via AI and floats cleanly over the QuiconBD silk-ribbon Hero canvas.
                        </p>
                    </div>
                    <span class="badge bg-dark px-3 py-2">{{ count($heroImages) }} / {{ $maxHeroImages }} Images</span>
                </div>

                {{-- Current Hero Showcase Images --}}
                @if(count($heroImages) > 0)
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Current Showcase Order (01 shows first, next scrolls into 02, 03...)</label>
                        <div class="row g-3">
                            @foreach($heroImages as $imgIdx => $img)
                                <div class="col-6 col-sm-4 col-md-3">
                                    <div class="border rounded-3 overflow-hidden bg-white position-relative shadow-sm">
                                        <span class="badge position-absolute top-0 start-0 m-2" style="z-index:2; background:#CB1D4E;">
                                            {{ str_pad((string) ($imgIdx + 1), 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <div class="p-2 d-flex align-items-center justify-content-center" style="height: 175px; background: radial-gradient(circle at 75% 20%, rgba(212,232,238,0.45), transparent 55%), radial-gradient(circle at 85% 80%, rgba(203,29,78,0.14), transparent 55%), linear-gradient(124deg, #FFFFFF 0%, #FDF8FA 50%, #F9EBF0 100%);">
                                            <img src="{{ asset('storage/' . $img) }}" alt="Hero Product {{ $imgIdx + 1 }}" style="width: 88%; height: 88%; object-fit: contain; filter: drop-shadow(0 14px 16px rgba(96,14,42,0.22));">
                                        </div>
                                        <div class="p-2 bg-white border-top d-flex align-items-center justify-content-between gap-1">
                                            <div class="d-flex gap-1">
                                                @if($imgIdx > 0)
                                                    <form method="POST" action="{{ route('admin.settings.homepage.update', 'hero_banners') }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" name="move_left" value="{{ $imgIdx }}" class="btn btn-sm btn-light border px-2 py-0" title="Move Earlier">
                                                            <i class="bi bi-arrow-left"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                @if($imgIdx < count($heroImages) - 1)
                                                    <form method="POST" action="{{ route('admin.settings.homepage.update', 'hero_banners') }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" name="move_right" value="{{ $imgIdx }}" class="btn btn-sm btn-light border px-2 py-0" title="Move Later">
                                                            <i class="bi bi-arrow-right"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                            <form method="POST" action="{{ route('admin.settings.homepage.update', 'hero_banners') }}" class="d-inline" onsubmit="return confirm('Remove this hero image?')">
                                                @csrf
                                                <button type="submit" name="delete_images[]" value="{{ $img }}" class="btn btn-sm btn-outline-danger px-2 py-0" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="alert alert-info small mb-4">
                        <i class="bi bi-info-circle me-1"></i>
                        No custom hero images uploaded yet — currently showing the built-in QuiconBD transparent floating shoe cutout. Upload any footwear photo (JPG, PNG, WebP) below and its background will be removed automatically!
                    </div>
                @endif

                {{-- Multi-Upload Form with Automatic AI Background Removal --}}
                @if(count($heroImages) < $maxHeroImages)
                    <form method="POST" action="{{ route('admin.settings.homepage.update', 'hero_banners') }}" enctype="multipart/form-data" class="border-top pt-4" id="heroUploadForm">
                        @csrf
                        <div class="mb-3">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <label class="form-label fw-semibold mb-0">
                                    Upload Hero Product Images
                                    <span class="text-muted fw-normal small">({{ $maxHeroImages - count($heroImages) }} slots remaining)</span>
                                </label>
                                <div class="d-flex align-items-center gap-2">
                                    <label for="heroBgModeSelect" class="small fw-bold text-dark mb-0 text-nowrap">
                                        <i class="bi bi-magic text-danger me-1"></i>Auto BG Removal:
                                    </label>
                                    <select id="heroBgModeSelect" class="form-select form-select-sm" style="width: auto; min-width: 235px;">
                                        <option value="auto" selected>Auto AI Remove Background (Recommended)</option>
                                        <option value="cutout">Fast Studio Cutout (Solid BG)</option>
                                        <option value="original">Keep Original Image (No BG Remove)</option>
                                    </select>
                                </div>
                            </div>

                            <input type="file" name="images[]" id="heroImagesInput" class="form-control" accept="image/*" multiple required>

                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-2 p-2 px-3 rounded-3 bg-light border" id="bgSensitivityBar">
                                <div class="small text-muted">
                                    <i class="bi bi-sparkles text-danger me-1"></i>
                                    যেকোনো JPG/PNG/WebP জুতোর ছবি আপলোড করলে অটোমেটিক ব্যাকগ্রাউন্ড রিমুভ হয়ে ট্রান্সপারেন্ট PNG হিসেবে হিরো সেকশনে বসে যাবে।
                                </div>
                                <div class="d-flex align-items-center gap-2" id="bgToleranceControl" style="min-width: 220px;">
                                    <label for="bgToleranceSlider" class="small fw-semibold text-dark mb-0 text-nowrap">Edge Cutoff:</label>
                                    <input type="range" id="bgToleranceSlider" class="form-range mb-0" min="16" max="75" value="38">
                                    <span id="bgToleranceVal" class="badge bg-dark">38</span>
                                </div>
                            </div>
                        </div>

                        {{-- Live Processed Preview Over QuiconBD Hero Canvas --}}
                        <div id="heroProcessedPreviewWrap" class="mb-3" style="display:none;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="small fw-bold text-dark"><i class="bi bi-eye text-danger me-1"></i>Live Transparent Hero Preview</span>
                                <span id="heroProcessStatus" class="badge bg-success-subtle text-success">Ready</span>
                            </div>
                            <div id="heroProcessedPreviewGrid" class="row g-3"></div>
                        </div>

                        <button type="submit" id="heroUploadSubmitBtn" class="btn btn-primary">
                            <i class="bi bi-cloud-arrow-up"></i> Upload Hero Images
                        </button>
                    </form>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const uploadForm = document.getElementById('heroUploadForm');
    const fileInput = document.getElementById('heroImagesInput');
    const modeSelect = document.getElementById('heroBgModeSelect');
    const toleranceSlider = document.getElementById('bgToleranceSlider');
    const toleranceVal = document.getElementById('bgToleranceVal');
    const toleranceControl = document.getElementById('bgToleranceControl');
    const previewWrap = document.getElementById('heroProcessedPreviewWrap');
    const previewGrid = document.getElementById('heroProcessedPreviewGrid');
    const statusBadge = document.getElementById('heroProcessStatus');
    const submitBtn = document.getElementById('heroUploadSubmitBtn');

    if (!fileInput) return;

    let rawOriginalFiles = [];
    let isProcessing = false;
    let runCounter = 0;
    let aiRemoveBgFn = null;
    let aiLoadAttempted = false;

    async function loadAiBackgroundRemover() {
        if (aiRemoveBgFn) return aiRemoveBgFn;
        if (aiLoadAttempted) return null;
        aiLoadAttempted = true;

        const cdnUrls = [
            'https://cdn.jsdelivr.net/npm/@imgly/background-removal@1.5.5/+esm',
            'https://esm.sh/@imgly/background-removal@1.5.5'
        ];

        for (const url of cdnUrls) {
            try {
                const mod = await import(url);
                const fn = mod.removeBackground || mod.default;
                if (typeof fn === 'function') {
                    aiRemoveBgFn = fn;
                    return aiRemoveBgFn;
                }
            } catch (err) {
                // Try next CDN or fall back cleanly to local cutout
            }
        }
        return null;
    }

    function colorDist(r1, g1, b1, r2, g2, b2) {
        const dr = r1 - r2;
        const dg = g1 - g2;
        const db = b1 - b2;
        return Math.sqrt(dr * dr + dg * dg + db * db);
    }

    function loadImageFromSource(blobOrFile) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            const url = URL.createObjectURL(blobOrFile);
            img.onload = () => {
                URL.revokeObjectURL(url);
                resolve(img);
            };
            img.onerror = (err) => {
                URL.revokeObjectURL(url);
                reject(err);
            };
            img.src = url;
        });
    }

    function runSafeFloodFill(d, w, h, tolerance) {
        const buckets = new Map();
        const samplePoint = (x, y, weight) => {
            const off = (y * w + x) * 4;
            if (d[off + 3] < 25) return;
            const qr = Math.round(d[off] / 12) * 12;
            const qg = Math.round(d[off + 1] / 12) * 12;
            const qb = Math.round(d[off + 2] / 12) * 12;
            const key = `${qr},${qg},${qb}`;
            const entry = buckets.get(key) || { r: 0, g: 0, b: 0, count: 0 };
            entry.r += d[off] * weight;
            entry.g += d[off + 1] * weight;
            entry.b += d[off + 2] * weight;
            entry.count += weight;
            buckets.set(key, entry);
        };

        const cornerPatch = Math.max(4, Math.min(12, Math.floor(Math.min(w, h) * 0.02)));
        for (let dy = 0; dy < cornerPatch; dy++) {
            for (let dx = 0; dx < cornerPatch; dx++) {
                samplePoint(dx, dy, 4);
                samplePoint(w - 1 - dx, dy, 4);
                samplePoint(dx, h - 1 - dy, 2);
                samplePoint(w - 1 - dx, h - 1 - dy, 2);
            }
        }

        const stepX = Math.max(1, Math.floor(w / 110));
        const stepY = Math.max(1, Math.floor(h / 110));
        for (let x = 0; x < w; x += stepX) {
            samplePoint(x, 0, 2);
            samplePoint(x, Math.min(h - 1, 2), 1);
            samplePoint(x, h - 1, 1);
        }
        for (let y = 0; y < h; y += stepY) {
            samplePoint(0, y, 2);
            samplePoint(Math.min(w - 1, 2), y, 1);
            samplePoint(w - 1, y, 2);
            samplePoint(Math.max(0, w - 3), y, 1);
        }

        const sortedBuckets = Array.from(buckets.values())
            .sort((a, b) => b.count - a.count)
            .map((e) => ({
                r: e.r / e.count,
                g: e.g / e.count,
                b: e.b / e.count,
                count: e.count,
            }));

        const bgSeeds = [];
        if (sortedBuckets.length > 0) {
            const primary = sortedBuckets[0];
            bgSeeds.push(primary);

            const pMax = Math.max(primary.r, primary.g, primary.b);
            const pMin = Math.min(primary.r, primary.g, primary.b);
            const pLum = (primary.r * 299 + primary.g * 587 + primary.b * 114) / 1000;
            const primaryLightNeutral = (pMax - pMin) <= 24 && pLum >= 165;

            for (let i = 1; i < sortedBuckets.length && bgSeeds.length < 4; i++) {
                const cand = sortedBuckets[i];
                const dist = colorDist(cand.r, cand.g, cand.b, primary.r, primary.g, primary.b);
                const cMax = Math.max(cand.r, cand.g, cand.b);
                const cMin = Math.min(cand.r, cand.g, cand.b);
                const cLum = (cand.r * 299 + cand.g * 587 + cand.b * 114) / 1000;
                const candLightNeutral = (cMax - cMin) <= 24 && cLum >= 165;

                if (dist <= 78 || (primaryLightNeutral && candLightNeutral && cand.count >= primary.count * 0.18)) {
                    bgSeeds.push(cand);
                }
            }
        }

        const bgIsLightNeutral = bgSeeds.length > 0 && bgSeeds.every((c) => {
            const max = Math.max(c.r, c.g, c.b);
            const min = Math.min(c.r, c.g, c.b);
            const lum = (c.r * 299 + c.g * 587 + c.b * 114) / 1000;
            return (max - min) <= 28 && lum >= 158;
        });

        const lightLumCutoff = Math.max(135, 222 - tolerance * 1.15);

        const matchesBg = (x, y) => {
            const off = (y * w + x) * 4;
            if (d[off + 3] < 25) return true;
            const r = d[off], g = d[off + 1], b = d[off + 2];

            for (let s = 0; s < bgSeeds.length; s++) {
                if (colorDist(r, g, b, bgSeeds[s].r, bgSeeds[s].g, bgSeeds[s].b) <= tolerance) {
                    return true;
                }
            }

            if (bgIsLightNeutral) {
                const max = Math.max(r, g, b);
                const min = Math.min(r, g, b);
                const lum = (r * 299 + g * 587 + b * 114) / 1000;
                if ((max - min) <= 22 && lum >= lightLumCutoff) {
                    return true;
                }
            }
            return false;
        };

        const isBg = new Uint8Array(w * h);
        const queue = new Int32Array(w * h);
        let head = 0, tail = 0;

        const pushSeed = (x, y) => {
            const idx = y * w + x;
            if (!isBg[idx] && matchesBg(x, y)) {
                isBg[idx] = 1;
                queue[tail++] = idx;
            }
        };

        for (let x = 0; x < w; x++) {
            pushSeed(x, 0);
            pushSeed(x, h - 1);
        }
        for (let y = 0; y < h; y++) {
            pushSeed(0, y);
            pushSeed(w - 1, y);
        }

        while (head < tail) {
            const cur = queue[head++];
            const cx = cur % w;
            const cy = (cur - cx) / w;

            if (cx > 0) {
                const n = cur - 1;
                if (!isBg[n] && matchesBg(cx - 1, cy)) { isBg[n] = 1; queue[tail++] = n; }
            }
            if (cx < w - 1) {
                const n = cur + 1;
                if (!isBg[n] && matchesBg(cx + 1, cy)) { isBg[n] = 1; queue[tail++] = n; }
            }
            if (cy > 0) {
                const n = cur - w;
                if (!isBg[n] && matchesBg(cx, cy - 1)) { isBg[n] = 1; queue[tail++] = n; }
            }
            if (cy < h - 1) {
                const n = cur + w;
                if (!isBg[n] && matchesBg(cx, cy + 1)) { isBg[n] = 1; queue[tail++] = n; }
            }
        }

        return { isBg, bgSeeds, removedCount: tail };
    }

    function normalizeCropCanvas(sourceCanvas, d, w, h) {
        let minX = w, minY = h, maxX = 0, maxY = 0;
        let fgCount = 0;
        for (let y = 0; y < h; y++) {
            for (let x = 0; x < w; x++) {
                const off = (y * w + x) * 4;
                if (d[off + 3] > 20) {
                    fgCount++;
                    if (x < minX) minX = x;
                    if (x > maxX) maxX = x;
                    if (y < minY) minY = y;
                    if (y > maxY) maxY = y;
                }
            }
        }

        if (fgCount < 50 || maxX <= minX || maxY <= minY) {
            return { canvas: sourceCanvas, touchesTop: false };
        }

        const touchesTop = minY <= 4;
        const pad = 16;
        minX = Math.max(0, minX - pad);
        minY = touchesTop ? 0 : Math.max(0, minY - pad);
        maxX = Math.min(w - 1, maxX + pad);
        maxY = Math.min(h - 1, maxY + pad);
        const cw = maxX - minX + 1;
        const ch = maxY - minY + 1;

        const targetMax = 1024;
        const targetMin = 720;
        const longest = Math.max(cw, ch);
        let scale = 1;
        if (longest > targetMax) scale = targetMax / longest;
        else if (longest < targetMin) scale = targetMin / longest;

        const outW = Math.max(1, Math.round(cw * scale));
        const outH = Math.max(1, Math.round(ch * scale));

        const finalCanvas = document.createElement('canvas');
        finalCanvas.width = outW;
        finalCanvas.height = outH;
        const fctx = finalCanvas.getContext('2d');
        fctx.imageSmoothingEnabled = true;
        fctx.imageSmoothingQuality = 'high';
        fctx.drawImage(sourceCanvas, minX, minY, cw, ch, 0, 0, outW, outH);

        return { canvas: finalCanvas, touchesTop };
    }

    function canvasToPngFile(canvas, origName, touchesTop) {
        return new Promise((resolve) => {
            canvas.toBlob((blob) => {
                const baseName = (origName.replace(/\.[^.]+$/, '') || 'hero-product')
                    .replace(/-(top-)?cutout$/i, '')
                    .replace(/-hero(-blend)?$/i, '');
                const suffix = touchesTop ? '-top-cutout.png' : '-cutout.png';
                const outFile = new File([blob], baseName + suffix, { type: 'image/png' });
                resolve({ file: outFile, previewUrl: canvas.toDataURL('image/png') });
            }, 'image/png');
        });
    }

    function runLocalFloodCutout(canvas, ctx, d, w, h, tolerance) {
        const totalPixels = w * h;
        let flood = runSafeFloodFill(d, w, h, tolerance);
        let fgRatio = 1 - (flood.removedCount / totalPixels);

        if (fgRatio < 0.05) {
            const tighter = Math.max(12, Math.round(tolerance * 0.45));
            flood = runSafeFloodFill(d, w, h, tighter);
        }

        const { isBg, bgSeeds } = flood;

        // 2-pass anti-aliased edge feathering (keeps crisp clean edges on bright pearl Hero background)
        const softEdge = new Uint8Array(totalPixels);
        for (let pass = 0; pass < 2; pass++) {
            const toClear = [];
            for (let y = 1; y < h - 1; y++) {
                for (let x = 1; x < w - 1; x++) {
                    const idx = y * w + x;
                    if (isBg[idx]) continue;
                    if (isBg[idx - 1] || isBg[idx + 1] || isBg[idx - w] || isBg[idx + w]) {
                        const off = idx * 4;
                        const r = d[off], g = d[off + 1], b = d[off + 2];
                        let minDist = 999;
                        for (let s = 0; s < bgSeeds.length; s++) {
                            const dist = colorDist(r, g, b, bgSeeds[s].r, bgSeeds[s].g, bgSeeds[s].b);
                            if (dist < minDist) minDist = dist;
                        }
                        if (minDist <= tolerance * 1.4) {
                            toClear.push(idx);
                        } else if (pass === 1 && minDist <= tolerance * 2.05) {
                            softEdge[idx] = 1;
                        }
                    }
                }
            }
            for (let i = 0; i < toClear.length; i++) isBg[toClear[i]] = 1;
        }

        for (let i = 0; i < totalPixels; i++) {
            const off = i * 4;
            if (isBg[i]) {
                d[off + 3] = 0;
            } else if (softEdge[i]) {
                d[off + 3] = Math.round(d[off + 3] * 0.55);
            }
        }

        ctx.putImageData(new ImageData(d, w, h), 0, 0);
        return normalizeCropCanvas(canvas, d, w, h);
    }

    async function processImageFile(file, mode, tolerance, onProgress) {
        try {
            const img = await loadImageFromSource(file);
            const maxDim = 1024;
            let w = img.naturalWidth || img.width;
            let h = img.naturalHeight || img.height;
            if (w > maxDim || h > maxDim) {
                const ratio = Math.min(maxDim / w, maxDim / h);
                w = Math.max(1, Math.round(w * ratio));
                h = Math.max(1, Math.round(h * ratio));
            }

            const canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;
            const ctx = canvas.getContext('2d', { willReadFrequently: true });
            ctx.drawImage(img, 0, 0, w, h);

            if (mode === 'original') {
                return { file, previewUrl: canvas.toDataURL('image/png'), modeLabel: 'Original' };
            }

            const imgData = ctx.getImageData(0, 0, w, h);
            const d = imgData.data;

            // 1. Already transparent PNG/WebP — preserve pristine cutout immediately
            const cornerIdx = [
                0,
                (w - 1) * 4,
                ((h - 1) * w) * 4,
                ((h - 1) * w + (w - 1)) * 4,
            ];
            let transparentCorners = 0;
            cornerIdx.forEach((off) => {
                if (d[off + 3] < 25) transparentCorners++;
            });

            if (transparentCorners >= 3) {
                const cropped = normalizeCropCanvas(canvas, d, w, h);
                const out = await canvasToPngFile(cropped.canvas, file.name, cropped.touchesTop);
                return { ...out, modeLabel: 'Transparent PNG' };
            }

            // 2. Auto AI Neural Background Removal (works on ANY complex, room, marble, or textured background!)
            if (mode === 'auto') {
                if (onProgress) onProgress('Loading AI background remover...');
                const removeBg = await loadAiBackgroundRemover();
                if (removeBg) {
                    try {
                        const resizedBlob = await new Promise((res) => canvas.toBlob(res, 'image/png'));
                        const aiBlob = await removeBg(resizedBlob || file, {
                            model: 'isnet_quint8',
                            output: { format: 'image/png', type: 'foreground' },
                            progress: (key, current, total) => {
                                if (onProgress && total > 0) {
                                    const pct = Math.min(99, Math.round((current / total) * 100));
                                    onProgress(`AI removing background (${pct}%)...`);
                                }
                            },
                        });
                        const aiImg = await loadImageFromSource(aiBlob);
                        const aiCanvas = document.createElement('canvas');
                        aiCanvas.width = aiImg.naturalWidth || aiImg.width;
                        aiCanvas.height = aiImg.naturalHeight || aiImg.height;
                        const aiCtx = aiCanvas.getContext('2d', { willReadFrequently: true });
                        aiCtx.drawImage(aiImg, 0, 0);
                        const aiData = aiCtx.getImageData(0, 0, aiCanvas.width, aiCanvas.height).data;
                        const cropped = normalizeCropCanvas(aiCanvas, aiData, aiCanvas.width, aiCanvas.height);
                        const out = await canvasToPngFile(cropped.canvas, file.name, cropped.touchesTop);
                        return { ...out, modeLabel: 'AI Auto BG Removed' };
                    } catch (aiErr) {
                        // Gracefully fall back to local edge-aware studio cutout below
                    }
                }
            }

            // 3. Fast Studio Cutout (or offline fallback)
            const cropped = runLocalFloodCutout(canvas, ctx, d, w, h, tolerance);
            const out = await canvasToPngFile(cropped.canvas, file.name, cropped.touchesTop);
            return { ...out, modeLabel: 'Auto Studio Cutout' };
        } catch (err) {
            return { file, previewUrl: null, modeLabel: 'Original' };
        }
    }

    async function runProcessingPipeline() {
        if (!rawOriginalFiles.length) {
            previewWrap.style.display = 'none';
            return;
        }

        const currentRun = ++runCounter;
        const mode = modeSelect ? modeSelect.value : 'auto';
        const tolerance = toleranceSlider ? parseInt(toleranceSlider.value, 10) : 38;

        if (toleranceControl) {
            const usesCutoff = (mode === 'cutout');
            toleranceControl.style.opacity = usesCutoff ? '1' : '0.45';
            if (toleranceSlider) toleranceSlider.disabled = !usesCutoff;
        }

        isProcessing = true;
        previewWrap.style.display = 'block';
        statusBadge.className = 'badge bg-warning-subtle text-warning';
        statusBadge.textContent = 'Removing background from ' + rawOriginalFiles.length + ' image(s)...';
        if (submitBtn) submitBtn.disabled = true;

        const dt = new DataTransfer();
        previewGrid.innerHTML = '';

        for (let i = 0; i < rawOriginalFiles.length; i++) {
            const result = await processImageFile(rawOriginalFiles[i], mode, tolerance, (msg) => {
                if (currentRun === runCounter) {
                    statusBadge.textContent = `[${i + 1}/${rawOriginalFiles.length}] ${msg}`;
                }
            });
            if (currentRun !== runCounter) return;

            dt.items.add(result.file);

            if (result.previewUrl) {
                const col = document.createElement('div');
                col.className = 'col-6 col-sm-4 col-md-3';
                col.innerHTML = `
                    <div class="rounded-3 overflow-hidden border position-relative shadow-sm" style="height:195px; background: radial-gradient(circle at 75% 20%, rgba(212,232,238,0.45), transparent 55%), radial-gradient(circle at 85% 80%, rgba(203,29,78,0.14), transparent 55%), linear-gradient(124deg, #FFFFFF 0%, #FDF8FA 50%, #F9EBF0 100%);">
                        <span class="badge position-absolute top-0 start-0 m-2" style="z-index:2; background:#CB1D4E;">New ${String(i + 1).padStart(2, '0')}</span>
                        <span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 end-0 m-2" style="z-index:2; font-size:10px;">${result.modeLabel}</span>
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center p-2">
                            <img src="${result.previewUrl}" alt="Transparent Hero Preview" style="width:86%; height:86%; object-fit:contain; filter: drop-shadow(0 16px 18px rgba(96,14,42,0.22));">
                        </div>
                    </div>
                `;
                previewGrid.appendChild(col);
            }
        }

        if (currentRun !== runCounter) return;

        fileInput.files = dt.files;
        isProcessing = false;
        statusBadge.className = 'badge bg-success-subtle text-success';
        statusBadge.textContent = mode === 'original' ? 'Original Images Ready' : 'Background Removed & Ready to Upload!';
        if (submitBtn) submitBtn.disabled = false;
    }

    fileInput.addEventListener('change', function () {
        rawOriginalFiles = Array.from(this.files || []);
        runProcessingPipeline();
    });

    if (modeSelect) {
        modeSelect.addEventListener('change', runProcessingPipeline);
    }

    if (toleranceSlider && toleranceVal) {
        let debounce = null;
        toleranceSlider.addEventListener('input', function () {
            toleranceVal.textContent = this.value;
            clearTimeout(debounce);
            debounce = setTimeout(runProcessingPipeline, 180);
        });
    }

    if (uploadForm) {
        uploadForm.addEventListener('submit', function (e) {
            if (isProcessing) {
                e.preventDefault();
            }
        });
    }
});
</script>
@endpush
