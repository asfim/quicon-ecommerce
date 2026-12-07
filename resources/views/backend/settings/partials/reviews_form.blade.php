{{--
    Admin: heading of the homepage customer reviews section.

    @param array<string, mixed> $reviewsConfig
    @param int $testimonialCount
--}}
<div class="stat-card">
    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-chat-heart me-2 text-primary"></i>Customer Reviews Section</h5>
    <p class="text-muted small mb-3">The two sliding rows of reviews on the homepage.</p>

    <div class="alert {{ $testimonialCount ? 'alert-success' : 'alert-warning' }} small">
        @if($testimonialCount)
            {{ $testimonialCount }} {{ \Illuminate\Support\Str::plural('testimonial', $testimonialCount) }} {{ $reviewsConfig['is_enabled'] ? 'showing.' : 'ready, but the section is switched off.' }}
        @else
            No testimonial yet, so this section is hidden on the homepage.
        @endif
        <a href="{{ route('admin.testimonials.index') }}" class="alert-link">Manage testimonials</a>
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
