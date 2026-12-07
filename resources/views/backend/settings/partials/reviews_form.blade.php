{{--
    Admin: heading of the homepage customer reviews section.

    @param array<string, mixed> $reviewsConfig
    @param int $homepageReviewCount
--}}
<div class="stat-card">
    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-chat-heart me-2 text-primary"></i>Customer Reviews Section</h5>
    <p class="text-muted small mb-3">The two sliding rows of reviews on the homepage.</p>

    <div class="alert {{ $homepageReviewCount ? 'alert-success' : 'alert-warning' }} small">
        @if($homepageReviewCount)
            {{ $homepageReviewCount }} {{ \Illuminate\Support\Str::plural('review', $homepageReviewCount) }} switched on. The newest 10 are shown.
        @else
            No review is switched on yet, so the three built-in sample notes are shown.
        @endif
        <a href="{{ route('admin.reviews.index') }}" class="alert-link">Choose reviews</a>
    </div>

    <form method="POST" action="{{ route('admin.settings.homepage.update', 'reviews_config') }}">
        @csrf

        <div class="form-check form-switch mb-4">
            <input type="checkbox" class="form-check-input" id="reviewsEnabled" name="is_enabled" value="1" @checked(session()->hasOldInput() ? old('is_enabled') : $reviewsConfig['is_enabled'])>
            <label class="form-check-label fw-semibold" for="reviewsEnabled">Show this section on the homepage</label>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-5">
                <label class="form-label">Small Heading</label>
                <input type="text" name="eyebrow" class="form-control" maxlength="60" value="{{ old('eyebrow', $reviewsConfig['eyebrow']) }}">
            </div>
            <div class="col-md-7">
                <label class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" maxlength="90" required value="{{ old('title', $reviewsConfig['title']) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <input type="text" name="subtitle" class="form-control" maxlength="200" value="{{ old('subtitle', $reviewsConfig['subtitle']) }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Section</button>
    </form>
</div>
