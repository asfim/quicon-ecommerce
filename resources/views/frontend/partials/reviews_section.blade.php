{{--
    Homepage "Customer Notes": two rows of cards that scroll in opposite directions.
    Shows the reviews switched on in Admin > Reviews. Until one is switched on, sample notes are shown.

    @param array<string, mixed> $reviewsConfig
    @param \Illuminate\Support\Collection<int, \App\Models\Review> $homepageReviews
--}}
@php
    $reviews = $homepageReviews->isNotEmpty()
        ? $homepageReviews->map(fn ($review) => [
            'name' => $review->name,
            'rating' => $review->rating,
            'comment' => $review->comment,
            'label' => $review->product?->name,
        ])->all()
        : [
            ['name' => 'Nusrat Jahan', 'rating' => 5, 'label' => 'Verified Buyer', 'comment' => 'The slingback heels look straight out of a luxury boutique and the cushioned insole kept my feet completely pain-free through an entire wedding reception!'],
            ['name' => 'Tasnim Rahman', 'rating' => 5, 'label' => 'Verified Buyer', 'comment' => 'Ordered two pairs of everyday flats in size 38. True-to-size fit, super soft lining with zero shoe bite, and delivery inside Dhaka was so quick.'],
            ['name' => 'Farzana Karim', 'rating' => 5, 'label' => 'Verified Buyer', 'comment' => 'Elegant finish, rich maroon and coffee shades, and thoughtful packaging. QuiconBD has easily become my favorite women\'s shoe store in Bangladesh.'],
        ];

    // Five cards a row: the second row continues where the first stopped, cycling when there are few.
    $rows = collect([0, 5])->map(fn (int $start) => collect(range($start, $start + 4))->map(fn (int $i) => $reviews[$i % count($reviews)]));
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
            <div class="qbr-track">
                {{-- The second, identical group makes the loop seamless. --}}
                @foreach([false, true] as $isCopy)
                    <ul class="qbr-group" @if($isCopy) aria-hidden="true" @endif>
                        @foreach($cards as $review)
                            <li class="qbr-card">
                                <span class="qbr-quote" aria-hidden="true">&ldquo;</span>
                                <div class="qbr-stars" role="img" aria-label="{{ $review['rating'] }} out of 5 stars">{{ str_repeat('★', $review['rating']) }}</div>
                                <p class="qbr-text">{{ $review['comment'] }}</p>
                                <div class="qbr-author">
                                    <span class="qbr-avatar" aria-hidden="true">{{ mb_substr($review['name'], 0, 1) }}</span>
                                    <span>
                                        <span class="qbr-name">{{ $review['name'] }}</span>
                                        <span class="qbr-badge">{{ $review['label'] }}</span>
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
