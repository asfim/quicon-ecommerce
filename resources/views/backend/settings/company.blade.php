@extends('layouts.backend.app')

@section('title', 'Company Settings')

@section('content')
<div class="clearfix mb-4">
  <div class="dropdown float-end">
    <a href="#" class="user-chip dropdown-toggle" data-bs-toggle="dropdown">
      <img src="https://placehold.co/28x28/1a73e8/fff?text={{ strtoupper(substr(Auth::guard('admin')->user()->email, 0, 1)) }}" class="rounded-circle">
      <span>
        <span class="name d-block">{{ Auth::guard('admin')->user()->email }}</span>
        <span class="role">eCommerce</span>
      </span>
    </a>
    <ul class="dropdown-menu dropdown-menu-end">
      <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-globe me-2"></i>Visit Site</a></li>
      <li><hr class="dropdown-divider"></li>
      <li>
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
        </form>
      </li>
    </ul>
  </div>
  <h4>Company Settings</h4>
</div>

<div class="stat-card">
  @if(session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
  @endif

  <form method="POST" action="{{ route('admin.settings.company.update') }}" enctype="multipart/form-data">
    @csrf
    
    <div class="mb-3">
      <label class="form-label fw-bold">Company Name</label>
      <input type="text" name="name" class="form-control" value="{{ old('name', $settings['name'] ?? '') }}" required style="border-color: #a1a1a1 !important;">
      @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Site Name</label>
      <input type="text" name="site_name" class="form-control" value="{{ old('site_name', $settings['site_name'] ?? '') }}" required style="border-color: #a1a1a1 !important;">
      @error('site_name') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Company Logo (Dynamic Storefront Header &amp; Footer Logo)</label>
      @if(!empty($settings['logo']))
        <div class="mb-2 d-flex flex-wrap align-items-center gap-3 p-3 rounded border bg-light">
          <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Company Logo" class="img-thumbnail bg-white" style="max-height: 68px; max-width: 240px; object-fit: contain;">
          <div class="form-check mb-0">
            <input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="removeLogoCheck">
            <label class="form-check-label small text-danger fw-semibold" for="removeLogoCheck">
              Remove uploaded logo (revert to dynamic text wordmark)
            </label>
          </div>
        </div>
      @else
        <div class="mb-2 p-3 rounded border bg-light small text-muted">
          No logo uploaded yet — storefront header &amp; footer currently display your dynamic brand wordmark (<strong>{{ $settings['site_name'] ?? 'QuiconBD' }}</strong>).
        </div>
      @endif
      <input type="file" name="logo" class="form-control" accept="image/*,.svg" style="border-color: #a1a1a1 !important;">
      <div class="form-text text-muted">Automatically updates the storefront header (desktop &amp; mobile), menu drawer, and footer. Recommended: Transparent PNG, WebP, or SVG. Max size: 2MB.</div>
      @error('logo') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Company Favicon</label>
      @if(!empty($settings['favicon']))
        <div class="mb-2">
          <img src="{{ asset('storage/' . $settings['favicon']) }}" alt="Company Favicon" class="img-thumbnail" style="max-height: 48px; width: 48px; object-fit: contain;">
        </div>
      @endif
      <input type="file" name="favicon" class="form-control" style="border-color: #a1a1a1 !important;">
      <div class="form-text text-muted">Recommended: Square format (e.g. 32x32 or 48x48 pixels). Max size: 1MB.</div>
      @error('favicon') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Company Address</label>
      <textarea name="address" class="form-control" rows="3" placeholder="e.g. House 12, Road 5, Dhanmondi, Dhaka">{{ old('address', $settings['address'] ?? '') }}</textarea>
      @error('address') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Company Phone Number</label>
      <input type="text" name="phone" class="form-control" value="{{ old('phone', $settings['phone'] ?? '') }}" placeholder="e.g. +8801700000000" style="border-color: #a1a1a1 !important;">
      @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Company Email Address</label>
      <input type="email" name="email" class="form-control" value="{{ old('email', $settings['email'] ?? '') }}" placeholder="e.g. support@quiconbd.com" style="border-color: #a1a1a1 !important;">
      @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">WhatsApp Number</label>
      <input type="text" name="whatsapp" class="form-control" value="{{ old('whatsapp', $settings['whatsapp'] ?? '') }}" placeholder="e.g. +8801700000000" style="border-color: #a1a1a1 !important;">
      @error('whatsapp') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Google Maps Embed Link (Iframe Src or URL)</label>
      <textarea name="google_map" class="form-control" rows="3" placeholder="Paste Google Maps iframe src attribute or embed URL">{{ old('google_map', $settings['google_map'] ?? '') }}</textarea>
      <div class="form-text text-muted">Paste the Google Maps embed URL (e.g. <code>https://www.google.com/maps/embed?pb=...</code>) or the full <code>&lt;iframe&gt;</code> HTML code.</div>
      @error('google_map') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <hr class="my-4">
    <h5 class="fw-bold mb-2"><i class="bi bi-megaphone me-2 text-primary"></i>Top Header Announcement Bar</h5>
    <p class="text-muted small mb-3">Controls the top bar above the storefront header. The left side automatically displays your Company Phone Number above, and the right CTA links to the Contact page.</p>

    <div class="row">
      <div class="col-md-3 mb-3">
        <label class="form-label small fw-semibold">Highlight 1</label>
        <input type="text" name="announcement_1" class="form-control form-control-sm" value="{{ old('announcement_1', $settings['announcement_1'] ?? 'Cash On Delivery') }}" placeholder="Cash On Delivery" style="border-color: #a1a1a1 !important;">
        @error('announcement_1') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>
      <div class="col-md-3 mb-3">
        <label class="form-label small fw-semibold">Center Accent Highlight</label>
        <input type="text" name="announcement_2" class="form-control form-control-sm" value="{{ old('announcement_2', $settings['announcement_2'] ?? 'Cloud-Soft Comfort') }}" placeholder="Cloud-Soft Comfort" style="border-color: #a1a1a1 !important;">
        @error('announcement_2') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>
      <div class="col-md-3 mb-3">
        <label class="form-label small fw-semibold">Highlight 3</label>
        <input type="text" name="announcement_3" class="form-control form-control-sm" value="{{ old('announcement_3', $settings['announcement_3'] ?? 'Easy Size Exchange') }}" placeholder="Easy Size Exchange" style="border-color: #a1a1a1 !important;">
        @error('announcement_3') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>
      <div class="col-md-3 mb-3">
        <label class="form-label small fw-semibold">Right Link Label</label>
        <input type="text" name="announcement_cta" class="form-control form-control-sm" value="{{ old('announcement_cta', $settings['announcement_cta'] ?? 'Need Help?') }}" placeholder="Need Help?" style="border-color: #a1a1a1 !important;">
        @error('announcement_cta') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>
    </div>

    <hr class="my-4">
    <h5 class="fw-bold mb-3"><i class="bi bi-share me-2 text-primary"></i>Social Media Links</h5>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label small fw-semibold">Facebook URL</label>
        <input type="url" name="facebook" class="form-control form-control-sm" value="{{ old('facebook', $settings['facebook'] ?? '') }}" placeholder="https://facebook.com/yourpage" style="border-color: #a1a1a1 !important;">
        @error('facebook') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label small fw-semibold">Twitter / X URL</label>
        <input type="url" name="twitter" class="form-control form-control-sm" value="{{ old('twitter', $settings['twitter'] ?? '') }}" placeholder="https://twitter.com/yourhandle" style="border-color: #a1a1a1 !important;">
        @error('twitter') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label small fw-semibold">YouTube URL</label>
        <input type="url" name="youtube" class="form-control form-control-sm" value="{{ old('youtube', $settings['youtube'] ?? '') }}" placeholder="https://youtube.com/c/yourchannel" style="border-color: #a1a1a1 !important;">
        @error('youtube') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label small fw-semibold">Instagram URL</label>
        <input type="url" name="instagram" class="form-control form-control-sm" value="{{ old('instagram', $settings['instagram'] ?? '') }}" placeholder="https://instagram.com/yourprofile" style="border-color: #a1a1a1 !important;">
        @error('instagram') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>
    </div>

    <div class="row mb-4">
      <div class="col-md-6 mb-3">
        <label class="form-label small fw-semibold">Pinterest URL</label>
        <input type="url" name="pinterest" class="form-control form-control-sm" value="{{ old('pinterest', $settings['pinterest'] ?? '') }}" placeholder="https://pinterest.com/yourprofile" style="border-color: #a1a1a1 !important;">
        @error('pinterest') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label small fw-semibold">LinkedIn URL</label>
        <input type="url" name="linkedin" class="form-control form-control-sm" value="{{ old('linkedin', $settings['linkedin'] ?? '') }}" placeholder="https://linkedin.com/company/yourcompany" style="border-color: #a1a1a1 !important;">
        @error('linkedin') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>
    </div>

    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save Settings</button>
  </form>
</div>
@endsection
