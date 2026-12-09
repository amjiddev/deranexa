{{-- Settings Sidebar Navigation --}}
<div class="settings-sidebar">
    <div class="settings-nav">
        <h5 class="settings-nav-title">
            <i class="fas fa-cog me-2"></i>Settings
        </h5>

        {{-- General Settings --}}
        <div class="settings-nav-section">
            <h6 class="settings-nav-subtitle">System</h6>
            <a href="{{ route('admin.settings.general.index') }}" 
               class="settings-nav-link @if(request()->routeIs('admin.settings.general.*')) active @endif">
                <i class="fas fa-sliders-h me-2"></i>General Settings
                <span class="badge bg-gold text-dark ms-auto" title="Site name, email, logo, social links">1</span>
            </a>
            <a href="{{ route('admin.settings.robots.edit') }}"
               class="settings-nav-link @if(request()->routeIs('admin.settings.robots.*')) active @endif">
                <i class="fas fa-robot me-2"></i>Robots.txt
            </a>
            <a href="{{ route('admin.settings.llms.edit') }}"
               class="settings-nav-link @if(request()->routeIs('admin.settings.llms.*')) active @endif">
                <i class="fas fa-file-alt me-2"></i>llms.txt
            </a>
            <a href="{{ route('admin.settings.schema-markup.edit') }}"
               class="settings-nav-link @if(request()->routeIs('admin.settings.schema-markup.*')) active @endif">
                <i class="fas fa-code me-2"></i>Schema Markup
            </a>
            <a href="{{ route('admin.settings.search-engine-verification.edit') }}"
               class="settings-nav-link @if(request()->routeIs('admin.settings.search-engine-verification.*')) active @endif">
                <i class="fas fa-shield-alt me-2"></i>Search Engine Verification
            </a>
        </div>


    </div>
</div>

@push('styles')
<style>
    .settings-sidebar {
        background: rgba(201,169,110,0.05);
        border: 1px solid rgba(201,169,110,0.2);
        border-radius: 0.5rem;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .settings-nav-title {
        color: #C9A96E;
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid rgba(201,169,110,0.2);
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .settings-nav-section {
        margin-bottom: 1.5rem;
    }

    .settings-nav-section:last-child {
        margin-bottom: 0;
    }

    .settings-nav-subtitle {
        color: #b8a888;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.75rem;
        padding-left: 0.5rem;
    }

    .settings-nav-link {
        display: flex;
        align-items: center;
        padding: 0.75rem 1rem;
        color: #d4c4a8;
        text-decoration: none;
        border-radius: 0.35rem;
        margin-bottom: 0.5rem;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
    }

    .settings-nav-link:hover {
        background: rgba(201,169,110,0.1);
        color: #C9A96E;
        border-left-color: #C9A96E;
    }

    .settings-nav-link.active {
        background: rgba(201,169,110,0.15);
        color: #C9A96E;
        border-left-color: #C9A96E;
        font-weight: 600;
    }

    .settings-nav-link .badge {
        padding: 0.25rem 0.6rem;
        font-size: 0.75rem;
        font-weight: 600;
    }
</style>
@endpush
