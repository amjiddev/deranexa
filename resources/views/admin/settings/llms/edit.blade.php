@extends('layouts.admin')

@section('title', 'llms.txt Settings')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.settings.general.index') }}">Settings</a></li>
    <li class="breadcrumb-item active">llms.txt</li>
@endsection

@section('content')
<div class="admin-page-header d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-robot me-2"></i>llms.txt</h1>
        <p class="mb-0 text-muted">Manage the AI-readable site guide served at <code>/llms.txt</code>.</p>
    </div>
    <a href="{{ route('llms') }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
        <i class="fas fa-external-link-alt me-2"></i>View llms.txt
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
            Changes are served immediately at <a href="{{ route('llms') }}" target="_blank" rel="noopener">/llms.txt</a>.
            Leave the recommended content unchanged or reset it to regenerate from published site content.
        </div>

        <form method="POST" action="{{ route('admin.settings.llms.update') }}" class="form-dn">
            @csrf
            @method('PATCH')

            <div class="form-section">
                <label for="llms-txt" class="form-label">llms.txt content</label>
                <textarea
                    id="llms-txt"
                    name="llms_txt"
                    class="form-control font-monospace @error('llms_txt') is-invalid @enderror"
                    rows="28"
                    required
                    spellcheck="false"
                >{{ old('llms_txt', $llmsTxt) }}</textarea>
                @error('llms_txt')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Maximum 100,000 characters.</small>
            </div>

            <div class="d-flex justify-content-end gap-2 flex-wrap">
                <button type="submit" name="reset_to_recommended" value="1" class="btn btn-outline-warning" formnovalidate>
                    <i class="fas fa-undo me-2"></i>Reset to recommended
                </button>
                <a href="{{ route('llms') }}" target="_blank" rel="noopener" class="btn btn-dn-dark">
                    <i class="fas fa-eye me-2"></i>Preview
                </a>
                <button type="submit" class="btn btn-gold">
                    <i class="fas fa-save me-2"></i>Save llms.txt
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
