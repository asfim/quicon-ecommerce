{{--
    Admin: newsletter section text and the subscriber list.

    @param array<string, mixed> $newsletterConfig
    @param \Illuminate\Contracts\Pagination\LengthAwarePaginator $subscribers
--}}
<div class="stat-card mb-4">
    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-envelope-heart me-2 text-primary"></i>Newsletter Section</h5>
    <p class="text-muted small mb-4">Text of the "Private Invitations" box at the bottom of the homepage.</p>

    <form method="POST" action="{{ route('admin.settings.homepage.update', 'newsletter_config') }}">
        @csrf

        <div class="form-check form-switch mb-4">
            <input type="checkbox" class="form-check-input" id="newsletterEnabled" name="is_enabled" value="1" @checked(session()->hasOldInput() ? old('is_enabled') : $newsletterConfig['is_enabled'])>
            <label class="form-check-label fw-semibold" for="newsletterEnabled">Show this section on the homepage</label>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Small Heading</label>
                <input type="text" name="eyebrow" class="form-control" maxlength="60" value="{{ old('eyebrow', $newsletterConfig['eyebrow']) }}">
            </div>
            <div class="col-md-8">
                <label class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" maxlength="90" required value="{{ old('title', $newsletterConfig['title']) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <input type="text" name="subtitle" class="form-control" maxlength="250" value="{{ old('subtitle', $newsletterConfig['subtitle']) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Email Box Placeholder</label>
                <input type="text" name="placeholder" class="form-control" maxlength="60" value="{{ old('placeholder', $newsletterConfig['placeholder']) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Button Text <span class="text-danger">*</span></label>
                <input type="text" name="button_text" class="form-control" maxlength="30" required value="{{ old('button_text', $newsletterConfig['button_text']) }}">
            </div>
            <div class="col-md-5">
                <label class="form-label">Message After Subscribing</label>
                <input type="text" name="success_message" class="form-control" maxlength="150" value="{{ old('success_message', $newsletterConfig['success_message']) }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Section</button>
    </form>
</div>

<div class="stat-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold text-dark mb-0">Subscribers <span class="badge bg-primary-subtle text-primary">{{ $subscribers->total() }}</span></h5>
        <a href="{{ route('admin.settings.subscribers.export') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-download"></i> Download CSV</a>
    </div>

    <table class="table table-sm align-middle">
        <thead>
            <tr>
                <th>Email</th>
                <th>Subscribed</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subscribers as $subscriber)
                <tr>
                    <td>{{ $subscriber->email }}</td>
                    <td>{{ $subscriber->created_at->format('d M Y, h:i A') }}</td>
                    <td class="text-end">
                        <form method="POST" action="{{ route('admin.settings.subscribers.destroy', $subscriber) }}" class="d-inline" onsubmit="return confirm('Remove this subscriber?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" aria-label="Remove {{ $subscriber->email }}"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-muted text-center py-3">No subscribers yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $subscribers->links() }}
</div>
