{{--
    Homepage "QuiconBD Standard" section. Content comes from Admin > Homepage Settings > QuiconBD Standard.
    Blank fields are hidden.

    @param array<string, mixed> $standardConfig
--}}
@php
    $icons = \App\Http\Controllers\Admin\HomepageSettingController::STANDARD_ICONS;
    $standardImage = ! empty($standardConfig['image'])
        ? asset('storage/'.$standardConfig['image'])
        : asset('frontend/images/quicon-shoe-default.jpg');
@endphp
<section class="qbs-section" aria-labelledby="qbs-heading" data-qbs-reveal>
    <div class="qbs-panel">
        <div class="qbs-media">
            <div class="qbs-media-frame">
                <img src="{{ $standardImage }}" alt="{{ $standardConfig['title'] }}" class="qbs-media-img" loading="lazy">
            </div>

            @if(! empty($standardConfig['chip_value']))
                <div class="qbs-chip qbs-chip-bottom">
                    <span class="qbs-chip-value">{{ $standardConfig['chip_value'] }}</span>
                    @if(! empty($standardConfig['chip_label']))
                        <span class="qbs-chip-label">{{ $standardConfig['chip_label'] }}</span>
                    @endif
                </div>
            @endif
        </div>

        <div class="qbs-content">
            @if(! empty($standardConfig['eyebrow']))
                <span class="qbs-eyebrow">{{ $standardConfig['eyebrow'] }}</span>
            @endif

            <h2 id="qbs-heading" class="qbs-heading">
                {{ $standardConfig['title'] }}
                @if(! empty($standardConfig['title_accent']))
                    <em>{{ $standardConfig['title_accent'] }}</em>
                @endif
            </h2>

            @if(! empty($standardConfig['lead']))
                <p class="qbs-lead">{{ $standardConfig['lead'] }}</p>
            @endif

            @if(! empty($standardConfig['features']))
                <ul class="qbs-features">
                    @foreach($standardConfig['features'] as $feature)
                        <li class="qbs-feature">
                            <span class="qbs-feature-icon" aria-hidden="true">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icons[$feature['icon']] ?? $icons['sparkle'] }}"/></svg>
                            </span>
                            <div>
                                <h3 class="qbs-feature-title">{{ $feature['title'] }}</h3>
                                @if(! empty($feature['text']))
                                    <p class="qbs-feature-text">{{ $feature['text'] }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if(! empty($standardConfig['button_text']) || ! empty($standardConfig['note']))
                <div class="qbs-actions">
                    @if(! empty($standardConfig['button_text']))
                        <a href="{{ $standardConfig['button_url'] ?: route('shop') }}" class="qbs-button">
                            {{ $standardConfig['button_text'] }}
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endif
                    @if(! empty($standardConfig['note']))
                        <span class="qbs-note">{{ $standardConfig['note'] }}</span>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>
