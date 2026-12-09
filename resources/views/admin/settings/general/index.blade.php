@extends('layouts.admin')

@section('title','General Settings')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.settings.general.index') }}">Settings</a></li>
    <li class="breadcrumb-item active">General</li>
@endsection

@push('styles')
<style>
    .form-section { margin-bottom: 2.5rem; padding: 2rem; border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); }
    .form-section h4 { color: var(--dn-gold); margin-bottom: 1.5rem; font-size: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; }
    .preview-box { border: 2px dashed var(--dn-gold); padding: 1rem; border-radius: 0.5rem; text-align: center; background: rgba(201,169,110,0.05); }
    .preview-box img { max-width: 100%; max-height: 200px; border-radius: 0.5rem; }
    .social-links-group { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-cog me-2"></i>General Settings</h1>
    </div>
</div>

<div class="row">
    <div class="col-lg-3">
        @include('admin.partials.settings-sidebar')
    </div>
    <div class="col-lg-9">
        <form method="POST" action="{{ route('admin.settings.general.update') }}" enctype="multipart/form-data" class="form-dn">
    @csrf
    @method('PATCH')

    {{-- ── Basic Information ────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-info-circle me-2"></i>Basic Information</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Site Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('site_name') is-invalid @enderror" name="site_name" 
                    value="{{ old('site_name', $settings->site_name) }}" required>
                @error('site_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Site Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control @error('site_email') is-invalid @enderror" name="site_email" 
                    value="{{ old('site_email', $settings->site_email) }}" required>
                @error('site_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="tel" class="form-control @error('phone') is-invalid @enderror" name="phone" 
                    value="{{ old('phone', $settings->phone) }}">
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Address</label>
                <textarea class="form-control @error('address') is-invalid @enderror" name="address" rows="3">{{ old('address', $settings->address) }}</textarea>
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    {{-- ── Media ─────────────────────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-image me-2"></i>Media</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Logo</label>
                <input type="file" class="form-control @error('logo') is-invalid @enderror" name="logo" 
                    accept="image/*" onchange="previewImage(this, 'logo-preview')">
                <small class="text-muted">JPG, PNG, WebP, SVG | Max: 2MB</small>
                @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror

                @if($settings->hasLogo())
                <div class="preview-box mt-2">
                    <img loading="lazy" src="{{ $settings->getLogoUrl() }}" alt="Logo">
                </div>
                @else
                <div class="preview-box mt-2" id="logo-preview">
                    No logo selected
                </div>
                @endif
            </div>

            <div class="col-md-6">
                <label class="form-label">Favicon</label>
                <input type="file" class="form-control @error('favicon') is-invalid @enderror" name="favicon" 
                    accept="image/*" onchange="previewImage(this, 'favicon-preview')">
                <small class="text-muted">JPG, PNG, WebP, ICO | Max: 1MB</small>
                @error('favicon') <div class="invalid-feedback">{{ $message }}</div> @enderror

                @if($settings->hasFavicon())
                <div class="preview-box mt-2">
                    <img loading="lazy" src="{{ $settings->getFaviconUrl() }}" alt="Favicon" style="max-width: 100px;">
                </div>
                @else
                <div class="preview-box mt-2" id="favicon-preview">
                    No favicon selected
                </div>
                @endif
            </div>

            <div class="col-12">
                <label class="form-label">Open Graph Image (1200 × 630)</label>
                <input type="file" class="form-control @error('og_image') is-invalid @enderror" name="og_image"
                    accept="image/jpeg,image/png,image/webp">
                <small class="text-muted">Optional social sharing image. Upload an image exactly 1200 × 630 pixels, max 2MB.</small>
                @error('og_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @if($settings->og_image)
                    <div class="preview-box mt-2">
                        <img loading="lazy" src="{{ asset('storage/' . $settings->og_image) }}" alt="Open Graph image">
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── SEO ────────────────────────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-search me-2"></i>SEO</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Meta Keywords</label>
                <input type="text" class="form-control @error('meta_keywords') is-invalid @enderror" name="meta_keywords" 
                    value="{{ old('meta_keywords', $settings->meta_keywords) }}" maxlength="255">
                @error('meta_keywords') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Comma-separated keywords for SEO</small>
            </div>

            <div class="col-12">
                <label class="form-label">Meta Description</label>
                <textarea class="form-control @error('meta_description') is-invalid @enderror" name="meta_description" rows="2" maxlength="160">{{ old('meta_description', $settings->meta_description) }}</textarea>
                @error('meta_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Recommended: 150-160 characters</small>
            </div>
        </div>
    </div>

    <div class="form-section">
        <h4><i class="fas fa-chart-line me-2"></i>Analytics and Advertising</h4>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="google-analytics-id">Google Analytics Measurement ID</label>
                <input id="google-analytics-id" type="text" class="form-control @error('google_analytics_id') is-invalid @enderror"
                    name="google_analytics_id" value="{{ old('google_analytics_id', $settings->google_analytics_id ?? config('services.google_analytics.id')) }}" maxlength="100">
                @error('google_analytics_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="clarity-project-id">Microsoft Clarity Project ID</label>
                <input id="clarity-project-id" type="text" class="form-control @error('clarity_project_id') is-invalid @enderror"
                    name="clarity_project_id" value="{{ old('clarity_project_id', $settings->clarity_project_id) }}" maxlength="100">
                @error('clarity_project_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="adsense-client-id">AdSense Client ID</label>
                <input id="adsense-client-id" type="text" class="form-control @error('adsense_client_id') is-invalid @enderror"
                    name="adsense_client_id" value="{{ old('adsense_client_id', $settings->adsense_client_id ?? config('services.adsense.client_id')) }}" maxlength="100">
                @error('adsense_client_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            @foreach(['homepage' => 'Homepage', 'sidebar' => 'Sidebar', 'footer' => 'Footer'] as $slot => $label)
                @php($field = 'adsense_slot_' . $slot)
                <div class="col-md-4">
                    <label class="form-label" for="{{ $field }}">AdSense {{ $label }} Slot ID</label>
                    <input id="{{ $field }}" type="text" class="form-control @error($field) is-invalid @enderror"
                        name="{{ $field }}" value="{{ old($field, $settings->{$field} ?? config('services.adsense.slots.' . $slot)) }}" maxlength="100">
                    @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            @endforeach
            <div class="col-12">
                <small class="text-muted">Saved IDs override environment configuration. Analytics loads only after analytics consent; AdSense loads only after marketing consent.</small>
            </div>
        </div>
    </div>

    {{-- ── Social Links ──────────────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-share-alt me-2"></i>Social Links</h4>

        <div class="social-links-group">
            <div class="form-group">
                <label class="form-label"><i class="fab fa-facebook me-2"></i>Facebook</label>
                <input type="url" class="form-control @error('social_links.facebook') is-invalid @enderror" name="social_links[facebook]" 
                    value="{{ old('social_links.facebook', $settings->getSocialLink('facebook')) }}" placeholder="https://facebook.com/...">
                @error('social_links.facebook') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label"><i class="fab fa-twitter me-2"></i>Twitter</label>
                <input type="url" class="form-control @error('social_links.twitter') is-invalid @enderror" name="social_links[twitter]" 
                    value="{{ old('social_links.twitter', $settings->getSocialLink('twitter')) }}" placeholder="https://twitter.com/...">
                @error('social_links.twitter') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label"><i class="fab fa-linkedin me-2"></i>LinkedIn</label>
                <input type="url" class="form-control @error('social_links.linkedin') is-invalid @enderror" name="social_links[linkedin]" 
                    value="{{ old('social_links.linkedin', $settings->getSocialLink('linkedin')) }}" placeholder="https://linkedin.com/...">
                @error('social_links.linkedin') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label"><i class="fab fa-instagram me-2"></i>Instagram</label>
                <input type="url" class="form-control @error('social_links.instagram') is-invalid @enderror" name="social_links[instagram]" 
                    value="{{ old('social_links.instagram', $settings->getSocialLink('instagram')) }}" placeholder="https://instagram.com/...">
                @error('social_links.instagram') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

        </div>
    </div>

    {{-- ── Form Actions ─────────────────────────────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <a href="{{ route('dashboard') }}" class="btn btn-dn-dark">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-gold">
            <i class="fas fa-save me-2"></i>Save Settings
        </button>
    </div>

</form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.innerHTML = `<img loading="lazy" src="${e.target.result}" alt="Preview">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
