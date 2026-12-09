@php
    use App\Models\GeneralSetting;
    
    // Get settings without caching the model object (avoid unserialization issues)
    try {
        $settings = GeneralSetting::first() ?? GeneralSetting::getInstance();
    } catch (\Exception $e) {
        $settings = new GeneralSetting(['site_name' => 'DeraNexa']);
    }
    
    $user     = auth()->user();
    $isDark   = ($user->admin_theme ?? 'dark') === 'dark';
@endphp

<header class="admin-header" id="adminHeader" role="banner">
    <div class="admin-content-container" style="display: flex; align-items: center; width: 100%; gap: 0.75rem;">

        {{-- ── Left: Sidebar toggle (Mobile/Tablet only) ──────── --}}
        <div class="header-start d-lg-none">
            <button class="admin-icon-btn" id="mobileSidebarToggle"
                    title="Toggle sidebar"
                    aria-label="Toggle sidebar"
                    aria-expanded="false"
                    data-testid="mobile-sidebar-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        {{-- ── Center: search ─────────────────────────────────── --}}
        <div class="header-center">
            <div class="admin-search-wrap">
                <i class="fas fa-search admin-search-icon"></i>
                <input type="text" id="adminGlobalSearch"
                       class="admin-search-input"
                       placeholder="Quick search…"
                       autocomplete="off"
                       aria-label="Search">
            </div>
        </div>

        {{-- ── Right: tools ─────────────────────────────────────── --}}
        <div class="header-end">

            <div class="header-divider d-none d-md-block"></div>

            {{-- Notifications --}}
            @livewire('admin.notifications-dropdown')

            <div class="header-divider d-none d-md-block"></div>

            {{-- User profile dropdown --}}
            <div class="dropdown" id="userDropdown">
                <button class="admin-user-trigger" data-bs-toggle="dropdown"
                        data-bs-auto-close="outside"
                        aria-haspopup="true" aria-label="User menu">

                    @if($user->avatar)
                        <img loading="lazy" src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}" class="admin-avatar">
                    @else
                        <div class="admin-avatar-placeholder" aria-hidden="true">
                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                        </div>
                    @endif

                    <span class="admin-user-name">{{ $user->name }}</span>
                    <i class="fas fa-chevron-down admin-user-chevron" aria-hidden="true"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end admin-dropdown" style="min-width:220px;">

                    {{-- User info --}}
                    <li>
                        <div class="user-dropdown-info">
                            <div class="user-email">{{ $user->email }}</div>
                            <div class="user-name-menu">{{ $user->name }}</div>
                            <span class="badge bg-{{ $user->role_badge_color }} user-role-badge">
                                {{ str_replace('_', ' ', $user->primary_role) }}
                            </span>
                        </div>
                    </li>

                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                        <i class="fas fa-user-edit di-icon"></i> My Profile
                    </a></li>

                    <li><a class="dropdown-item" href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt di-icon"></i> Dashboard
                    </a></li>

                    @can('manage_settings')
                    <li><a class="dropdown-item" href="#">
                        <i class="fas fa-cog di-icon"></i> Settings
                    </a></li>
                    @endcan

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt di-icon"></i> Sign Out
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>

    </div>
</header>
