@extends('layouts.admin')

@section('title', 'Search Engine Verification')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.settings.general.index') }}">Settings</a></li>
    <li class="breadcrumb-item active">Search Engine Verification</li>
@endsection

@section('content')
<div class="admin-page-header d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-shield-alt me-2"></i>Search Engine Verification</h1>
        <p class="mb-0 text-muted">Connect your website to Google Search Console and Bing Webmaster Tools.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-3">
        @include('admin.partials.settings-sidebar')
    </div>
    <div class="col-lg-9">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            Enter only the verification code from your search engine account. The matching verification meta tags will be added to your public website's page head; this settings page is available to administrators only.
        </div>

        <form method="POST" action="{{ route('admin.settings.search-engine-verification.update') }}" class="form-dn">
            @csrf
            @method('PATCH')

            <div class="form-section">
                <h4><i class="fab fa-google me-2"></i>Google Search Console</h4>
                <p class="text-muted">In Search Console, add your site as a URL-prefix property and choose the HTML tag verification method. Paste the value from the <code>content</code> attribute below.</p>
                <label for="google-site-verification" class="form-label">Google verification code</label>
                <input
                    id="google-site-verification"
                    name="google_site_verification"
                    type="text"
                    class="form-control @error('google_site_verification') is-invalid @enderror"
                    value="{{ old('google_site_verification', $settings->google_site_verification) }}"
                    maxlength="100"
                    autocomplete="off"
                    placeholder="Example: a1b2c3d4..."
                >
                @error('google_site_verification')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">For a tag like <code>&lt;meta name="google-site-verification" content="YOUR_CODE"&gt;</code>, enter only <code>YOUR_CODE</code>.</small>
            </div>

            <div class="form-section">
                <h4><i class="fas fa-search me-2"></i>Bing Webmaster Tools</h4>
                <p class="text-muted">In Bing Webmaster Tools, add your site and choose the HTML meta tag verification method. Paste the value from the <code>content</code> attribute below.</p>
                <label for="bing-site-verification" class="form-label">Bing verification code</label>
                <input
                    id="bing-site-verification"
                    name="bing_site_verification"
                    type="text"
                    class="form-control @error('bing_site_verification') is-invalid @enderror"
                    value="{{ old('bing_site_verification', $settings->bing_site_verification) }}"
                    maxlength="100"
                    autocomplete="off"
                    placeholder="Example: 1234567890ABCDEF..."
                >
                @error('bing_site_verification')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">For a tag like <code>&lt;meta name="msvalidate.01" content="YOUR_CODE"&gt;</code>, enter only <code>YOUR_CODE</code>.</small>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-gold">
                    <i class="fas fa-save me-2"></i>Save Verification Codes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
