@extends('layouts.backend.app')

@section('title', 'Edit Category')

@section('content')
<div class="clearfix mb-4">
  <h4>Edit Category</h4>
</div>

<div class="stat-card">
  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required style="border-color: #a1a1a1 !important;">
        @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6 mb-3 d-flex align-items-end">
        <div class="form-check form-switch">
          <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive"
                 {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
          <label class="form-check-label fw-semibold" for="isActive">Active</label>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Image</label>
        <input type="file" name="image" class="form-control" accept="image/*" id="categoryImage" style="border-color: #a1a1a1 !important;">
        @error('image')<div class="text-danger small">{{ $message }}</div>@enderror
        @if($category->image)
          <div class="mt-2">
            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="rounded" style="max-height:120px;">
            <small class="d-block text-muted mt-1">Current image</small>
          </div>
        @endif
        <div class="mt-2" id="imagePreviewWrapper" style="display:none;">
          <img id="imagePreview" src="" alt="Preview" class="rounded" style="max-height:120px;">
          <small class="d-block text-muted mt-1">New image preview</small>
        </div>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Video</label>
        <input type="file" name="video" class="form-control" accept="video/mp4,video/webm,video/quicktime,video/ogg" id="categoryVideo" style="border-color: #a1a1a1 !important;">
        <small class="text-muted">MP4 / WebM / MOV, max 40MB. Frontend category card e image er bodole auto-play hobe.</small>
        @error('video')<div class="text-danger small">{{ $message }}</div>@enderror
        @if($category->video)
          <div class="mt-2">
            <video src="{{ asset('storage/' . $category->video) }}" class="rounded" style="max-height:160px; max-width:100%;" muted controls playsinline></video>
            <small class="d-block text-muted mt-1">Current video</small>
            <div class="form-check mt-1">
              <input type="checkbox" name="remove_video" value="1" class="form-check-input" id="removeVideo">
              <label class="form-check-label small" for="removeVideo">Remove current video</label>
            </div>
          </div>
        @endif
        <div class="mt-2" id="videoPreviewWrapper" style="display:none;">
          <video id="videoPreview" class="rounded" style="max-height:160px; max-width:100%;" muted controls playsinline></video>
          <small class="d-block text-muted mt-1">New video preview</small>
        </div>
      </div>
    </div>
    <button type="submit" class="btn btn-primary">Update Category</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
  </form>
</div>

<script>
  document.getElementById('categoryImage').addEventListener('change', function(e) {
    const wrapper = document.getElementById('imagePreviewWrapper');
    const preview = document.getElementById('imagePreview');
    if (e.target.files && e.target.files[0]) {
      const reader = new FileReader();
      reader.onload = function(ev) {
        preview.src = ev.target.result;
        wrapper.style.display = 'block';
      };
      reader.readAsDataURL(e.target.files[0]);
    } else {
      wrapper.style.display = 'none';
    }
  });

  document.getElementById('categoryVideo').addEventListener('change', function(e) {
    const wrapper = document.getElementById('videoPreviewWrapper');
    const preview = document.getElementById('videoPreview');
    if (e.target.files && e.target.files[0]) {
      preview.src = URL.createObjectURL(e.target.files[0]);
      wrapper.style.display = 'block';
    } else {
      preview.removeAttribute('src');
      wrapper.style.display = 'none';
    }
  });
</script>
@endsection
