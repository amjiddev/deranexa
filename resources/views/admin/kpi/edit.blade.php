@extends('layouts.admin')

@section('title','Edit KPI Section')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.kpi.index') }}">KPI Sections</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@push('styles')
<style>
    .form-section { margin-bottom: 2.5rem; padding: 2rem; border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); }
    .form-section h4 { color: var(--dn-gold); margin-bottom: 1.5rem; font-size: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; }
    .icon-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(50px, 1fr)); gap: 0.5rem; max-height: 400px; overflow-y: auto; border: 1px solid rgba(201,169,110,0.2); padding: 1rem; border-radius: 0.5rem; }
    .icon-option { cursor: pointer; padding: 0.75rem; text-align: center; border: 2px solid rgba(201,169,110,0.2); border-radius: 0.5rem; transition: all 0.2s ease; }
    .icon-option:hover { border-color: var(--dn-gold); background: rgba(201,169,110,0.1); }
    .icon-option.selected { border-color: var(--dn-gold); background: rgba(201,169,110,0.2); }
    .icon-option i { font-size: 1.5rem; color: var(--dn-gold); display: block; margin-bottom: 0.25rem; }
    .icon-option small { font-size: 0.65rem; color: var(--dn-text-muted); word-break: break-word; }
    .icon-preview { display: flex; align-items: center; justify-content: center; width: 60px; height: 60px; background: rgba(201,169,110,0.1); border-radius: 0.5rem; margin-top: 0.5rem; }
    .icon-preview i { font-size: 2rem; color: var(--dn-gold); }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-edit me-2"></i>Edit KPI Section</h1>
    </div>
</div>

<form method="POST" action="{{ route('admin.kpi.update', $kpi) }}" class="form-dn">
    @csrf
    @method('PATCH')

    {{-- ── Basic Information ────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-info-circle me-2"></i>Basic Information</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">KPI Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" 
                    value="{{ old('title', $kpi->title) }}" 
                    placeholder="e.g., Happy Clients" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Count <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('count') is-invalid @enderror" name="count" 
                    value="{{ old('count', $kpi->count) }}" 
                    placeholder="e.g., 500, 100+, 1.2K" required>
                @error('count') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Can include suffix like +, K, M</small>
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" name="description" 
                    rows="2" placeholder="Optional description for this KPI">{{ old('description', $kpi->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Order/Position</label>
                <input type="number" class="form-control @error('order') is-invalid @enderror" name="order" 
                    value="{{ old('order', $kpi->order) }}" min="0">
                @error('order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Lower numbers appear first</small>
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    <input type="checkbox" name="show_on_landing" value="1" 
                        {{ old('show_on_landing', $kpi->show_on_landing) ? 'checked' : '' }}>
                    Show on Landing Page
                </label>
            </div>
        </div>
    </div>

    {{-- ── Icon Selection ────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-icons me-2"></i>Icon Selection</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Icon (FontAwesome 6)</label>
                <input type="text" class="form-control @error('icon') is-invalid @enderror" id="icon-input" name="icon" 
                    value="{{ old('icon', $kpi->icon) }}" placeholder="e.g., fa-users" maxlength="100">
                @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Enter FontAwesome 6 class. Select from grid below.</small>

                @if($kpi->icon)
                <div class="icon-preview">
                    <i class="fas {{ $kpi->icon }}"></i>
                </div>
                @else
                <div class="icon-preview" id="icon-preview" style="display: none;">
                    <i class="fas"></i>
                </div>
                @endif
            </div>
        </div>

        <div class="mt-3">
            <label class="form-label">Browse Icons:</label>
            <div class="icon-grid" id="icon-grid"></div>
        </div>
    </div>

    {{-- ── Form Actions ─────────────────────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <a href="{{ route('admin.kpi.index') }}" class="btn btn-dn-dark">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-gold">
            <i class="fas fa-save me-2"></i>Save Changes
        </button>
    </div>

</form>

@endsection

@push('scripts')
<script>
// FontAwesome icons for KPI
const kpiIcons = [
    'fa-users', 'fa-chart-line', 'fa-heart', 'fa-star', 'fa-target',
    'fa-rocket', 'fa-award', 'fa-trophy', 'fa-gem', 'fa-crown',
    'fa-briefcase', 'fa-laptop', 'fa-cog', 'fa-wrench', 'fa-tools',
    'fa-lightbulb', 'fa-zap', 'fa-fire', 'fa-eye', 'fa-globe',
    'fa-handshake', 'fa-thumbs-up', 'fa-check', 'fa-code', 'fa-pencil',
    'fa-paint-brush', 'fa-camera', 'fa-music', 'fa-phone', 'fa-envelope',
    'fa-calendar', 'fa-clock', 'fa-map', 'fa-database', 'fa-shield',
    'fa-key', 'fa-lock', 'fa-bell', 'fa-cube', 'fa-layers'
];

// Populate icon grid
const iconGrid = document.getElementById('icon-grid');
const iconInput = document.getElementById('icon-input');
const currentIcon = '{{ $kpi->icon }}';

kpiIcons.forEach(icon => {
    const btn = document.createElement('div');
    btn.className = 'icon-option' + (currentIcon === icon ? ' selected' : '');
    btn.innerHTML = `<i class="fas ${icon}"></i><small>${icon.replace('fa-', '')}</small>`;
    btn.onclick = () => {
        iconInput.value = icon;
        updateIconPreview(icon);
        document.querySelectorAll('.icon-option').forEach(el => el.classList.remove('selected'));
        btn.classList.add('selected');
    };
    iconGrid.appendChild(btn);
});

// Update icon preview
function updateIconPreview(icon) {
    const preview = document.getElementById('icon-preview');
    preview.style.display = 'flex';
    preview.querySelector('i').className = 'fas ' + icon;
}

// Show preview on input change
iconInput.addEventListener('input', function(e) {
    if (this.value.trim()) {
        updateIconPreview(this.value);
    }
});
</script>
@endpush
