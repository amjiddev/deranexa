@extends('layouts.admin')

@section('title', 'Cache Management')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Cache Management</li>
@endsection

@push('styles')
<style>
    .cache-stats { background: rgba(201,169,110,0.05); border-left: 4px solid #C9A96E; padding: 1.5rem; border-radius: 0.5rem; margin-bottom: 2rem; }
    .stat-item { display: flex; justify-content: space-between; align-items: center; margin: 0.5rem 0; }
    .stat-label { font-weight: 600; color: #e8dcc8; }
    .stat-value { color: #C9A96E; font-size: 1.1rem; font-weight: 700; }
    .cache-key-item { background: #0a0a0a; border: 1px solid rgba(201,169,110,0.2); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center; }
    .cache-key-name { flex: 1; }
    .cache-key-status { display: flex; align-items: center; gap: 1rem; }
    .status-badge { padding: 0.25rem 0.75rem; border-radius: 0.25rem; font-size: 0.85rem; font-weight: 600; }
    .status-cached { background: rgba(34,197,94,0.2); color: #22c55e; }
    .status-empty { background: rgba(107,114,128,0.2); color: #9ca3af; }
    .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.85rem; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-memory me-2"></i>Cache Management</h1>
    </div>
</div>

<!-- Cache Statistics -->
<div class="cache-stats">
    <h5 class="mb-3" style="color: #C9A96E;">
        <i class="fas fa-chart-pie me-2"></i>Cache Statistics
    </h5>
    <div class="stat-item">
        <span class="stat-label">Cache Driver:</span>
        <span class="stat-value">{{ $stats['driver'] }}</span>
    </div>
    <div class="stat-item">
        <span class="stat-label">Default TTL:</span>
        <span class="stat-value">{{ $stats['ttl'] / 3600 }} hours</span>
    </div>
    <div class="stat-item">
        <span class="stat-label">Defined Keys:</span>
        <span class="stat-value">{{ $stats['keys_defined'] }}</span>
    </div>
    <div class="stat-item">
        <span class="stat-label">Keys in Use:</span>
        <span class="stat-value">{{ $stats['keys_in_use'] }} / {{ $stats['keys_defined'] }}</span>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <form action="{{ route('admin.cache.clear-all') }}" method="POST" class="d-grid">
            @csrf
            <button type="submit" class="btn btn-danger" onclick="return confirm('Clear ALL cache?')">
                <i class="fas fa-trash-alt me-2"></i>Clear All Cache
            </button>
        </form>
    </div>
    <div class="col-md-4">
        <form action="{{ route('admin.cache.clear-settings') }}" method="POST" class="d-grid">
            @csrf
            <button type="submit" class="btn btn-warning">
                <i class="fas fa-cog me-2"></i>Clear Settings
            </button>
        </form>
    </div>
    <div class="col-md-4">
        <form action="{{ route('admin.cache.clear-content') }}" method="POST" class="d-grid">
            @csrf
            <button type="submit" class="btn btn-info">
                <i class="fas fa-newspaper me-2"></i>Clear Content
            </button>
        </form>
    </div>
</div>

<!-- Cache Keys -->
<div class="card" style="background: #1a1a1a; border: 1px solid #C9A96E;">
    <div class="card-header" style="background: rgba(201,169,110,0.1); border-bottom: 1px solid #C9A96E;">
        <h5 class="mb-0" style="color: #C9A96E;">
            <i class="fas fa-key me-2"></i>Cache Keys
        </h5>
    </div>
    <div class="card-body" style="color: #e8dcc8;">
        @forelse($keysStatus as $name => $info)
            <div class="cache-key-item">
                <div class="cache-key-name">
                    <div style="font-weight: 600; margin-bottom: 0.25rem;">{{ ucfirst(str_replace('_', ' ', $name)) }}</div>
                    <small style="color: #9ca3af;">{{ $info['key'] }}</small>
                </div>
                <div class="cache-key-status">
                    <span class="status-badge {{ $info['cached'] ? 'status-cached' : 'status-empty' }}">
                        {{ $info['cached'] ? '✓ Cached' : '○ Empty' }}
                    </span>
                    <form action="{{ route('admin.cache.clear-key') }}" method="POST" style="display: inline;">
                        @csrf
                        <input type="hidden" name="key" value="{{ $name }}">
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Clear this key">
                            <i class="fas fa-times"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>No cache keys defined.
            </div>
        @endforelse
    </div>
</div>

<!-- Documentation -->
<div class="card mt-4" style="background: #1a1a1a; border: 1px solid rgba(201,169,110,0.2);">
    <div class="card-header" style="background: rgba(201,169,110,0.05);">
        <h5 class="mb-0">Cache Information</h5>
    </div>
    <div class="card-body" style="color: #e8dcc8; font-size: 0.9rem;">
        <p>
            <strong>Default TTL:</strong> 1 day (86,400 seconds). Cache is automatically invalidated when content is updated.
        </p>
        <p>
            <strong>Cache Driver:</strong> Configured in <code>.env</code> as <code>CACHE_DRIVER={{ $stats['driver'] }}</code>
        </p>
        <p>
            <strong>Artisan Commands:</strong>
        </p>
        <ul class="mb-3">
            <li><code>php artisan cache:manage stats</code> - View cache statistics</li>
            <li><code>php artisan cache:manage clear-settings</code> - Clear settings cache</li>
            <li><code>php artisan cache:manage clear-content</code> - Clear content cache</li>
            <li><code>php artisan cache:manage clear-all</code> - Clear all cache</li>
        </ul>
        <p>
            <strong>Automatic Invalidation:</strong> When you create, update, or delete content, the relevant cache is automatically cleared.
        </p>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Refresh cache stats periodically in development
@if(config('app.debug'))
    setInterval(() => {
        location.reload();
    }, 30000); // Refresh every 30 seconds
@endif
</script>
@endpush
