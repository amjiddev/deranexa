@extends('layouts.admin')

@section('title', 'Schema Markup')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.settings.general.index') }}">Settings</a></li>
    <li class="breadcrumb-item active">Schema Markup</li>
@endsection

@section('content')
<div class="admin-page-header d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-code me-2"></i>Schema Markup (JSON-LD)</h1>
        <p class="mb-0 text-muted">Manage the structured data included in your public homepage.</p>
    </div>
    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
        <i class="fas fa-external-link-alt me-2"></i>View public homepage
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
            Enter valid JSON-LD as a JSON object or array. Saving custom markup replaces the automatically generated homepage schema; reset to restore the generated Website and Organization schema.
        </div>

        <form method="POST" action="{{ route('admin.settings.schema-markup.update') }}" class="form-dn">
            @csrf
            @method('PATCH')

            <div class="form-section">
                <label for="schema-markup" class="form-label">Homepage JSON-LD</label>
                <textarea
                    id="schema-markup"
                    name="schema_markup"
                    class="form-control font-monospace @error('schema_markup') is-invalid @enderror"
                    rows="24"
                    required
                    spellcheck="false"
                >{{ old('schema_markup', $schemaMarkup) }}</textarea>
                @error('schema_markup')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Maximum 100,000 characters. Do not include a <code>&lt;script&gt;</code> tag; enter JSON only.</small>
            </div>

            <div class="d-flex justify-content-end gap-2 flex-wrap">
                <button type="submit" name="reset_to_generated" value="1" class="btn btn-outline-warning" formnovalidate>
                    <i class="fas fa-undo me-2"></i>Reset to generated
                </button>
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-dn-dark">
                    <i class="fas fa-eye me-2"></i>Preview
                </a>
                <button type="submit" class="btn btn-gold">
                    <i class="fas fa-save me-2"></i>Save Schema Markup
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
