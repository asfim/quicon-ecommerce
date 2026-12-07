@extends('layouts.backend.app')

@section('title', $testimonial->exists ? 'Edit Testimonial' : 'Add Testimonial')

@section('content')
<h4 class="mb-4">{{ $testimonial->exists ? 'Edit Testimonial' : 'Add Testimonial' }}</h4>

<div class="stat-card">
    <form method="POST" enctype="multipart/form-data" action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}">
        @csrf
        @if($testimonial->exists)
            @method('PUT')
        @endif

        <div class="row g-3 mb-3">
            <div class="col-md-8">
                <label class="form-label fw-bold" for="name">Name <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control" maxlength="100" required value="{{ old('name', $testimonial->name) }}">
                @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold" for="rating">Stars <span class="text-danger">*</span></label>
                <select id="rating" name="rating" class="form-select">
                    @foreach([5, 4, 3, 2, 1] as $stars)
                        <option value="{{ $stars }}" @selected((int) old('rating', $testimonial->rating) === $stars)>{{ str_repeat('★', $stars) }} ({{ $stars }})</option>
                    @endforeach
                </select>
                @error('rating') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold" for="description">Description <span class="text-danger">*</span></label>
            <textarea id="description" name="description" class="form-control" rows="4" maxlength="250" required>{{ old('description', $testimonial->description) }}</textarea>
            <div class="text-muted small mt-1">Up to 250 characters, so the whole text fits on the card.</div>
            @error('description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold" for="image">Image</label>
            <input type="file" id="image" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            <div class="text-muted small mt-1">A square photo looks best. Max 2MB. Without one, the first letter of the name is shown.</div>
            @error('image') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            @if($testimonial->image_url)
                <div class="d-flex align-items-center gap-3 mt-2">
                    <img src="{{ $testimonial->image_url }}" alt="Current image" class="rounded-circle border" style="width:64px; height:64px; object-fit:cover;">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remove_image" name="remove_image" value="1">
                        <label class="form-check-label small" for="remove_image">Remove image</label>
                    </div>
                </div>
            @endif
        </div>

        <div class="form-check form-switch mb-4">
            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" @checked(session()->hasOldInput() ? old('is_active') : $testimonial->is_active)>
            <label class="form-check-label fw-semibold" for="is_active">Show on the homepage</label>
        </div>

        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Save</button>
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
