@extends('layouts.admin')

@section('title', 'Sitemap Management')

@section('breadcrumb')
    <li class="breadcrumb-item active">Sitemap</li>
@endsection

@push('styles')
<style>
    .sitemap-page .sitemap-actions .btn {
        min-height: 34px;
        padding: .35rem .6rem;
        font-size: .8rem;
        line-height: 1.2;
    }
    .sitemap-page .sitemap-actions .sitemap-delete {
        width: 36px;
        flex: 0 0 36px;
        padding-inline: .4rem;
    }
</style>
@endpush

@section('content')
<div class="sitemap-page">
<div class="admin-page-header d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-sitemap me-2"></i>Sitemap</h1>
        <p class="mb-0 text-muted">Manage URLs published in your XML sitemap.</p>
    </div>
    <a href="{{ route('sitemap') }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
        <i class="fas fa-external-link-alt me-2"></i>View sitemap.xml
    </a>
</div>

<div class="alert alert-info">
    <i class="fas fa-info-circle me-2"></i>
    Active URLs below are included in <code>/sitemap.xml</code>. Published services, blog posts, and case studies are also added automatically.
</div>

<div class="card mb-4">
    <div class="card-header">
        <h2 class="h5 mb-0">Add URL</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.sitemap.store') }}" method="POST" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-3">
                <label for="new-title" class="form-label">Admin label</label>
                <input id="new-title" name="title" class="form-control" maxlength="255" value="{{ old('title') }}" placeholder="Optional page name">
            </div>
            <div class="col-md-3">
                <label for="new-url" class="form-label">URL or path</label>
                <input id="new-url" name="url" class="form-control" maxlength="2048" value="{{ old('url') }}" placeholder="/about" required>
            </div>
            <div class="col-md-2">
                <label for="new-changefreq" class="form-label">Change frequency</label>
                <select id="new-changefreq" name="changefreq" class="form-select" required>
                    @foreach($changefreqOptions as $value => $label)
                        <option value="{{ $value }}" @selected(old('changefreq', 'weekly') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <label for="new-priority" class="form-label">Priority</label>
                <input id="new-priority" type="number" name="priority" class="form-control" min="0" max="1" step="0.1" value="{{ old('priority', '0.5') }}" required>
            </div>
            <div class="col-md-2">
                <label for="new-lastmod" class="form-label">Last modified (optional)</label>
                <input id="new-lastmod" type="date" name="lastmod" class="form-control" value="{{ old('lastmod') }}">
            </div>
            <div class="col-md-1 d-grid sitemap-actions">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add</button>
            </div>
            <div class="col-md-8">
                <label for="new-images" class="form-label">Image URLs (optional)</label>
                <textarea id="new-images" name="images_text" class="form-control" rows="2" placeholder="One absolute URL or site path per line">{{ old('images_text') }}</textarea>
                <small class="form-text text-muted">Optional image sitemap entries; enter one image URL per line.</small>
            </div>
            <div class="col-md-4 d-flex align-items-center">
                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input id="new-active" type="checkbox" name="is_active" value="1" class="form-check-input" @checked(old('is_active', '1') === '1')>
                    <label for="new-active" class="form-check-label">Include this URL in sitemap</label>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="h5 mb-0">Managed URLs <span class="badge bg-secondary">{{ $entries->count() }}</span></h2>
    </div>
    <div class="card-body">
        @forelse($entries as $entry)
            <form action="{{ route('admin.sitemap.update', $entry) }}" method="POST" class="border rounded p-3 mb-3">
                @csrf
                @method('PATCH')
                <div class="row g-3 align-items-end">
                    <div class="col-md-2">
                        <label for="title-{{ $entry->id }}" class="form-label">Admin label</label>
                        <input id="title-{{ $entry->id }}" name="title" class="form-control" maxlength="255" value="{{ $entry->title }}">
                    </div>
                    <div class="col-md-3">
                        <label for="url-{{ $entry->id }}" class="form-label">URL or path</label>
                        <input id="url-{{ $entry->id }}" name="url" class="form-control" maxlength="2048" value="{{ $entry->url }}" required>
                    </div>
                    <div class="col-md-2">
                        <label for="changefreq-{{ $entry->id }}" class="form-label">Frequency</label>
                        <select id="changefreq-{{ $entry->id }}" name="changefreq" class="form-select" required>
                            @foreach($changefreqOptions as $value => $label)
                                <option value="{{ $value }}" @selected($entry->changefreq === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label for="priority-{{ $entry->id }}" class="form-label">Priority</label>
                        <input id="priority-{{ $entry->id }}" type="number" name="priority" class="form-control" min="0" max="1" step="0.1" value="{{ number_format($entry->priority, 1) }}" required>
                    </div>
                    <div class="col-md-2">
                        <label for="lastmod-{{ $entry->id }}" class="form-label">Last modified (optional)</label>
                        <input id="lastmod-{{ $entry->id }}" type="date" name="lastmod" class="form-control" value="{{ $entry->lastmod?->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-2 d-flex gap-2 sitemap-actions">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="fas fa-save me-1"></i>Save</button>
                        <button type="submit" form="delete-sitemap-entry-{{ $entry->id }}" class="btn btn-outline-danger btn-sm sitemap-delete" aria-label="Delete {{ $entry->title ?: $entry->url }}" onclick="return confirm('Delete this sitemap URL?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div class="col-md-8">
                        <label for="images-{{ $entry->id }}" class="form-label">Image URLs (optional)</label>
                        <textarea id="images-{{ $entry->id }}" name="images_text" class="form-control" rows="2" placeholder="One absolute URL or site path per line">{{ implode("\n", $entry->images ?? []) }}</textarea>
                        <small class="form-text text-muted">One image URL per line, up to 100 images.</small>
                    </div>
                    <div class="col-md-4 d-flex align-items-center">
                        <div class="form-check">
                            <input type="hidden" name="is_active" value="0">
                            <input id="active-{{ $entry->id }}" type="checkbox" name="is_active" value="1" class="form-check-input" @checked($entry->is_active)>
                            <label for="active-{{ $entry->id }}" class="form-check-label">Include in sitemap</label>
                        </div>
                    </div>
                </div>
            </form>
            <form id="delete-sitemap-entry-{{ $entry->id }}" action="{{ route('admin.sitemap.destroy', $entry) }}" method="POST" class="d-none">
                @csrf
                @method('DELETE')
            </form>
        @empty
            <p class="text-muted mb-0">No managed URLs yet. Add a URL above to get started.</p>
        @endforelse
    </div>
</div>
</div>
@endsection
