{{--
    Homepage newsletter ("Private Invitations"). Content comes from Admin > Homepage Settings > Newsletter.
    Works without JavaScript; storefront.js submits it in the background.

    @param array<string, mixed> $newsletterConfig
--}}
<section class="qbn-section" id="newsletter" aria-labelledby="qbn-heading">
    <div class="qbn-card">
        @if(! empty($newsletterConfig['eyebrow']))
            <span class="qbn-eyebrow">{{ $newsletterConfig['eyebrow'] }}</span>
        @endif
        <h2 id="qbn-heading" class="qbn-heading">{{ $newsletterConfig['title'] }}</h2>
        @if(! empty($newsletterConfig['subtitle']))
            <p class="qbn-text">{{ $newsletterConfig['subtitle'] }}</p>
        @endif

        <form id="newsletter-form" class="qbn-form" method="POST" action="{{ route('newsletter.subscribe') }}">
            @csrf
            <label for="qbn-email" class="qbn-sr-only">Email address</label>
            <input type="email" id="qbn-email" name="email" class="qbn-input" required maxlength="255" autocomplete="email" placeholder="{{ $newsletterConfig['placeholder'] }}">
            <button type="submit" class="qbn-button">{{ $newsletterConfig['button_text'] }}</button>
        </form>

        <p class="qbn-status" role="status" data-newsletter-status>{{ session('newsletter_success') ?? $errors->first('email') }}</p>
    </div>
</section>
