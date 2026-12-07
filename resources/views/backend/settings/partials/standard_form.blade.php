{{--
    Admin form for the homepage "QuiconBD Standard" section.

    @param array<string, mixed> $standardConfig
    @param list<string> $standardIcons
--}}
<div class="stat-card">
    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-award me-2 text-primary"></i>The QuiconBD Standard Section</h5>
    <p class="text-muted small mb-4">Edit the text, photo, button and highlights of this homepage section. Fields left blank are hidden.</p>

    <form method="POST" action="{{ route('admin.settings.homepage.update', 'standard_config') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-check form-switch mb-4">
            <input type="checkbox" class="form-check-input" id="standardEnabled" name="is_enabled" value="1" @checked(session()->hasOldInput() ? old('is_enabled') : $standardConfig['is_enabled'])>
            <label class="form-check-label fw-semibold" for="standardEnabled">Show this section on the homepage</label>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Small Heading</label>
                <input type="text" name="eyebrow" class="form-control" maxlength="60" value="{{ old('eyebrow', $standardConfig['eyebrow']) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" maxlength="90" value="{{ old('title', $standardConfig['title']) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Title Highlight (italic)</label>
                <input type="text" name="title_accent" class="form-control" maxlength="60" value="{{ old('title_accent', $standardConfig['title_accent']) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="lead" class="form-control" rows="2" maxlength="300">{{ old('lead', $standardConfig['lead']) }}</textarea>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Photo</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Portrait photo (about 800×1000) looks best. Max 10MB.</small>
            </div>
            <div class="col-md-6 d-flex align-items-center gap-3">
                <img src="{{ $standardConfig['image'] ? asset('storage/'.$standardConfig['image']) : asset('frontend/images/quicon-shoe-default.jpg') }}" alt="Current photo" class="rounded border" style="height:90px; width:72px; object-fit:cover;">
                @if($standardConfig['image'])
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="standardRemoveImage" name="remove_image" value="1" @checked(old('remove_image'))>
                        <label class="form-check-label small" for="standardRemoveImage">Remove and use the default photo</label>
                    </div>
                @endif
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label">Photo Badge Value</label>
                <input type="text" name="chip_value" class="form-control" maxlength="12" value="{{ old('chip_value', $standardConfig['chip_value']) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Photo Badge Label</label>
                <input type="text" name="chip_label" class="form-control" maxlength="30" value="{{ old('chip_label', $standardConfig['chip_label']) }}">
            </div>
        </div>

        <h6 class="fw-bold">Highlights <span class="text-muted fw-normal small">(up to 4; a row without a title is not shown)</span></h6>
        @for($i = 0; $i < 4; $i++)
            @php
                $feature = $standardConfig['features'][$i] ?? [];
            @endphp
            <div class="row g-2 mb-2">
                <div class="col-md-2">
                    <select name="features[{{ $i }}][icon]" class="form-select" aria-label="Icon {{ $i + 1 }}">
                        @foreach($standardIcons as $icon)
                            <option value="{{ $icon }}" @selected(old("features.$i.icon", $feature['icon'] ?? 'sparkle') === $icon)>{{ ucfirst($icon) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="text" name="features[{{ $i }}][title]" class="form-control" maxlength="60" placeholder="Title {{ $i + 1 }}" value="{{ old("features.$i.title", $feature['title'] ?? '') }}">
                </div>
                <div class="col-md-7">
                    <input type="text" name="features[{{ $i }}][text]" class="form-control" maxlength="180" placeholder="Short description" value="{{ old("features.$i.text", $feature['text'] ?? '') }}">
                </div>
            </div>
        @endfor

        <div class="row g-3 mt-2 mb-4">
            <div class="col-md-4">
                <label class="form-label">Button Text</label>
                <input type="text" name="button_text" class="form-control" maxlength="40" value="{{ old('button_text', $standardConfig['button_text']) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Button Link</label>
                <input type="text" name="button_url" class="form-control" maxlength="255" value="{{ old('button_url', $standardConfig['button_url']) }}" placeholder="/shop">
            </div>
            <div class="col-md-4">
                <label class="form-label">Note Beside Button</label>
                <input type="text" name="note" class="form-control" maxlength="90" value="{{ old('note', $standardConfig['note']) }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Section</button>
    </form>
</div>
