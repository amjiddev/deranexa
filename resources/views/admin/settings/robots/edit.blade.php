@extends('layouts.admin')

@section('title', 'Robots.txt Settings')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.settings.general.index') }}">Settings</a></li>
    <li class="breadcrumb-item active">Robots.txt</li>
@endsection

@section('content')
<div class="admin-page-header d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-robot me-2"></i>Robots.txt</h1>
        <p class="mb-0 text-muted">Manage the rules search engines receive at <code>/robots.txt</code>.</p>
    </div>
    <a href="{{ route('robots') }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
        <i class="fas fa-external-link-alt me-2"></i>View robots.txt
    </a>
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
            Changes are served immediately at <a href="{{ route('robots') }}" target="_blank" rel="noopener">/robots.txt</a>.
            Enter one robots.txt directive per line.
        </div>

        <form method="POST" action="{{ route('admin.settings.robots.update') }}" class="form-dn">
            @csrf
            @method('PATCH')

            <div class="form-section">
                <label for="robots-txt" class="form-label">Robots.txt content</label>
                <textarea
                    id="robots-txt"
                    name="robots_txt"
                    class="form-control font-monospace @error('robots_txt') is-invalid @enderror"
                    rows="28"
                    required
                    spellcheck="false"
                >{{ old('robots_txt', $robotsTxt) }}</textarea>
                @error('robots_txt')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Maximum 100,000 characters.</small>
                <small class="form-text text-muted">Use <code>{sitemap_url}</code> on the Sitemap line to generate the URL from the current site domain.</small>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('robots') }}" target="_blank" rel="noopener" class="btn btn-dn-dark">
                    <i class="fas fa-eye me-2"></i>Preview
                </a>
                <button type="submit" class="btn btn-gold">
                    <i class="fas fa-save me-2"></i>Save Robots.txt
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
