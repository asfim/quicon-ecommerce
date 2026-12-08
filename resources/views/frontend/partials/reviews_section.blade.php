{{--
    Homepage testimonials: two rows of cards that scroll in opposite directions.
    Content comes from Admin > Testimonials.

    @param array<string, mixed> $reviewsConfig
    @param \Illuminate\Support\Collection<int, \App\Models\Testimonial> $testimonials Never empty.
--}}
@php
    // At least five cards a row, cycling when there are few; the second row continues where the first stopped.
    $perRow = max(5, (int) ceil($testimonials->count() / 2));
    $rows = collect([0, $perRow])->map(fn (int $start) => collect(range($start, $start + $perRow - 1))->map(fn (int $i) => $testimonials[$i % $testimonials->count()]));
@endphp
<section class="qbr-section" aria-labelledby="qbr-heading">
    <div class="qbr-head">
        @if(! empty($reviewsConfig['eyebrow']))
            <span class="qbr-eyebrow">{{ $reviewsConfig['eyebrow'] }}</span>
        @endif
        <h2 id="qbr-heading">{{ $reviewsConfig['title'] }}</h2>
        @if(! empty($reviewsConfig['subtitle']))
            <p>{{ $reviewsConfig['subtitle'] }}</p>
        @endif
    </div>

    @foreach($rows as $row => $cards)
        <div class="qbr-row {{ $row === 0 ? 'is-rightward' : 'is-leftward' }}">
            <div class="qbr-track" style="animation-duration: {{ $perRow * 9 }}s">
                {{-- The second, identical group makes the loop seamless. --}}
                @foreach([false, true] as $isCopy)
                    <ul class="qbr-group" @if($isCopy) aria-hidden="true" @endif>
                        @foreach($cards as $testimonial)
                            <li class="qbr-card">
                                <span class="qbr-quote" aria-hidden="true">&ldquo;</span>
                                <div class="qbr-stars" role="img" aria-label="{{ $testimonial->rating }} out of 5 stars">{{ str_repeat('★', $testimonial->rating) }}</div>
                                <p class="qbr-text">{{ $testimonial->description }}</p>
                                <div class="qbr-author">
                                    @if($testimonial->image_url)
                                    <img src="{{ \App\Support\WebImage::url($testimonial->image_url, 120) }}" width="48" height="48" alt="" class="qbr-avatar" loading="lazy">
                                    @else
                                    <span class="qbr-avatar" aria-hidden="true">{{ mb_substr($testimonial->name, 0, 1) }}</span>
                                    @endif
                                    <span>
                                        <span class="qbr-name">{{ $testimonial->name }}</span>
                                    </span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>
    @endforeach
</section>
