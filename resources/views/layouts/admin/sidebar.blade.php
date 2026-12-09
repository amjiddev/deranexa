@php
    use App\Models\ContactInquiry;
    use App\Models\ProjectRequest;
    use App\Models\Question;
    use App\Models\GeneralSetting;

    // Get settings without caching the model object (avoid unserialization issues)
    try {
        $settings = GeneralSetting::first() ?? GeneralSetting::getInstance();
    } catch (\Exception $e) {
        $settings = new GeneralSetting(['site_name' => 'DeraNexa']);
    }

    // New inquiry counts (cached 60s) - count only UNREAD/UNSEEN items
    $newInquiries = cache()->remember('admin_new_inquiries', 60, fn() =>
        ContactInquiry::where('status', 'unread')->count()
    );
    $newProjects = cache()->remember('admin_new_projects', 60, fn() =>
        ProjectRequest::whereNull('seen_at')->count()
    );
    $newQuestions = cache()->remember('admin_new_questions', 60, fn() =>
        Question::whereNull('seen_at')->count()
    );
    $totalNew = $newInquiries + $newProjects + $newQuestions;

    // Helper: is current route active?
    $active = fn(string|array $patterns) => request()->routeIs($patterns) ? 'active' : '';
    $open   = fn(string|array $patterns) => request()->routeIs($patterns) ? 'show' : '';
    $notCollapsed = fn(string|array $patterns) => request()->routeIs($patterns) ? '' : 'collapsed';
@endphp

<aside class="admin-sidebar" id="adminSidebar" role="navigation" aria-label="Main navigation">

    {{-- ── Brand ───────────────────────────────────────────── --}}
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="sidebar-logo" aria-label="DeraNexa Dashboard">
            @if($settings->logo)
                <img loading="lazy" src="{{ Storage::url($settings->logo) }}" alt="{{ $settings->site_name ?? 'DeraNexa' }}" class="logo-img">
            @else
                <div class="logo-placeholder" aria-hidden="true">D</div>
            @endif
            <span class="logo-text">
                <span class="brand-gold">Dera</span><span class="brand-white">Nexa</span>
            </span>
        </a>
        <button class="sidebar-collapse-btn d-none d-lg-flex" id="sidebarCollapseTrigger"
                title="Collapse sidebar" aria-label="Collapse sidebar">
            <i class="fas fa-chevron-left" id="sidebarCollapseIcon"></i>
        </button>
    </div>

    {{-- ── Navigation ─────────────────────────────────────── --}}
    <nav class="sidebar-nav" id="sidebarNav" aria-label="Admin navigation">

        {{-- ┌─────────────────────────────────────────────────┐ --}}
        {{-- │  DASHBOARD                                      │ --}}
        {{-- └─────────────────────────────────────────────────┘ --}}
        @can('view_dashboard')
        <div class="sidebar-item">
            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ $active('dashboard') }}"
               aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}">
                <i class="fas fa-tachometer-alt sidebar-icon"></i>
                <span class="sidebar-label">Dashboard</span>
            </a>
        </div>
        @endcan

        {{-- ┌─────────────────────────────────────────────────┐ --}}
        {{-- │  CONTENT MANAGEMENT                             │ --}}
        {{-- └─────────────────────────────────────────────────┘ --}}
        <div class="sidebar-group-label">Content Management</div>

        <div class="sidebar-item">
            <a class="sidebar-link sidebar-submenu-toggle {{ $notCollapsed(['admin.pages.*', 'admin.settings.legal.*']) }}"
               data-bs-toggle="collapse" data-bs-target="#navPages" data-bs-parent="#sidebarNav" role="button"
               aria-expanded="{{ request()->routeIs(['admin.pages.*', 'admin.settings.legal.*']) ? 'true' : 'false' }}"
               aria-controls="navPages">
                <i class="fas fa-file-alt sidebar-icon"></i>
                <span class="sidebar-label">Page Settings</span>
                <i class="fas fa-chevron-right sidebar-arrow"></i>
            </a>
            <div class="collapse sidebar-submenu {{ $open(['admin.pages.*', 'admin.settings.legal.*']) }}" id="navPages" data-bs-parent="#sidebarNav">
                <a href="{{ route('admin.landing-page.edit') }}" class="sidebar-sublink {{ $active('admin.landing-page.*') }}">
                    <i class="fas fa-home sub-icon"></i> Landing Page
                </a>
                <a href="{{ route('admin.about-page.edit') }}" class="sidebar-sublink {{ $active('admin.about-page.*') }}">
                    <i class="fas fa-info-circle sub-icon"></i> About Page
                </a>
                <a href="{{ route('admin.contact-page.edit') }}" class="sidebar-sublink {{ $active('admin.contact-page.*') }}">
                    <i class="fas fa-envelope sub-icon"></i> Contact Page
                </a>
                <a href="{{ route('admin.services-page.edit') }}" class="sidebar-sublink {{ $active('admin.services-page.*') }}">
                    <i class="fas fa-concierge-bell sub-icon"></i> Services Page
                </a>
                <a href="{{ route('admin.blog-page.edit') }}" class="sidebar-sublink {{ $active('admin.blog-page.*') }}">
                    <i class="fas fa-blog sub-icon"></i> Blog Page
                </a>
                <a href="{{ route('admin.team-page.edit') }}" class="sidebar-sublink {{ $active('admin.team-page.*') }}">
                    <i class="fas fa-user-tie sub-icon"></i> Team Page
                </a>
                <a href="{{ route('admin.case-study-page.edit') }}" class="sidebar-sublink {{ $active('admin.case-study-page.*') }}">
                    <i class="fas fa-briefcase sub-icon"></i> Case Studies Page
                </a>
                <a href="{{ route('admin.portfolio-page.edit') }}" class="sidebar-sublink {{ $active('admin.portfolio-page.*') }}">
                    <i class="fas fa-images sub-icon"></i> Portfolio Page
                </a>
                {{-- Legal Pages --}}
                <hr style="margin: 0.5rem 0; opacity: 0.2; border-color: var(--dn-gold);">
                <a href="{{ route('admin.settings.legal.privacy.edit') }}" class="sidebar-sublink {{ $active('admin.settings.legal.privacy.*') }}">
                    <i class="fas fa-shield-alt sub-icon"></i> Privacy Policy
                </a>
                <a href="{{ route('admin.settings.legal.terms.edit') }}" class="sidebar-sublink {{ $active('admin.settings.legal.terms.*') }}">
                    <i class="fas fa-file-contract sub-icon"></i> Terms & Conditions
                </a>
                <a href="{{ route('admin.settings.legal.disclaimer.edit') }}" class="sidebar-sublink {{ $active('admin.settings.legal.disclaimer.*') }}">
                    <i class="fas fa-exclamation-triangle sub-icon"></i> Disclaimer
                </a>
            </div>
        </div>

        {{-- ┌─────────────────────────────────────────────────┐ --}}
        {{-- │  MODULES                                        │ --}}
        {{-- └─────────────────────────────────────────────────┘ --}}
        <div class="sidebar-group-label">Modules</div>

        <div class="sidebar-item">
            <a class="sidebar-link sidebar-submenu-toggle {{ $notCollapsed(['admin.services.*','admin.sub-services.*','admin.portfolio.*','admin.blog.*','admin.testimonials.*','admin.team.*','admin.kpi.*','admin.brands.*','admin.case-studies.*','admin.modules.faqs.*']) }}"
               data-bs-toggle="collapse" data-bs-target="#navModules" data-bs-parent="#sidebarNav" role="button"
               aria-expanded="{{ request()->routeIs('admin.services.*','admin.sub-services.*','admin.portfolio.*','admin.blog.*','admin.testimonials.*','admin.team.*','admin.kpi.*','admin.brands.*','admin.case-studies.*','admin.modules.faqs.*') ? 'true' : 'false' }}"
               aria-controls="navModules">
                <i class="fas fa-cube sidebar-icon"></i>
                <span class="sidebar-label">Modules</span>
                <i class="fas fa-chevron-right sidebar-arrow"></i>
            </a>
            <div class="collapse sidebar-submenu {{ $open(['admin.services.*','admin.sub-services.*','admin.portfolio.*','admin.blog.*','admin.testimonials.*','admin.team.*','admin.kpi.*','admin.brands.*','admin.case-studies.*','admin.modules.faqs.*']) }}" id="navModules" data-bs-parent="#sidebarNav">
                
                {{-- Services --}}
                @canany(['manage_services', 'create_services', 'edit_services'])
                <div class="sidebar-item">
                    <a class="sidebar-link {{ $notCollapsed(['admin.services.*','admin.sub-services.*']) ? '' : 'collapsed' }}"
                       data-bs-toggle="collapse" data-bs-target="#navServices" role="button"
                       aria-expanded="{{ request()->routeIs('admin.services.*','admin.sub-services.*') ? 'true' : 'false' }}"
                       aria-controls="navServices">
                        <i class="fas fa-server sidebar-icon"></i>
                        <span class="sidebar-label">Services</span>
                        <i class="fas fa-chevron-right sidebar-arrow"></i>
                    </a>
                    <div class="collapse sidebar-submenu {{ $open(['admin.services.*','admin.sub-services.*']) }}" id="navServices">
                        <a href="{{ route('admin.services.index') }}" class="sidebar-sublink {{ $active('admin.services.*') }}">
                            <i class="fas fa-server sub-icon"></i> All Services
                        </a>
                        <a href="{{ route('admin.sub-services.index') }}" class="sidebar-sublink {{ $active('admin.sub-services.*') }}">
                            <i class="fas fa-stream sub-icon"></i> Sub-Services
                        </a>
                    </div>
                </div>
                @endcanany

                {{-- Blog --}}
                @canany(['manage_blog','create_blog','edit_blog'])
                <a href="{{ route('admin.blog.index') }}" class="sidebar-sublink {{ $active('admin.blog.*') }}">
                    <i class="fas fa-pen-alt sub-icon"></i> Blog
                </a>
                @endcanany

                {{-- Testimonials --}}
                @canany(['manage_testimonials','create_testimonials','edit_testimonials'])
                <a href="{{ route('admin.testimonials.index') }}" class="sidebar-sublink {{ $active('admin.testimonials.*') }}">
                    <i class="fas fa-star sub-icon"></i> Testimonials
                </a>
                @endcanany

                {{-- Team --}}
                @canany(['manage_team','create_team','edit_team'])
                <a href="{{ route('admin.team.index') }}" class="sidebar-sublink {{ $active('admin.team.*') }}">
                    <i class="fas fa-user-tie sub-icon"></i> Team
                </a>
                @endcanany

                {{-- KPI Sections --}}
                @canany(['manage_kpi','create_kpi','edit_kpi'])
                <a href="{{ route('admin.kpi.index') }}" class="sidebar-sublink {{ $active('admin.kpi.*') }}">
                    <i class="fas fa-chart-bar sub-icon"></i> KPI Sections
                </a>
                @endcanany

                {{-- Brands --}}
                @canany(['manage_brands','create_brands','edit_brands'])
                <a href="{{ route('admin.brands.index') }}" class="sidebar-sublink {{ $active('admin.brands.*') }}">
                    <i class="fas fa-certificate sub-icon"></i> Brands
                </a>
                @endcanany

                {{-- Case Studies --}}
                @canany(['manage_case_studies','create_case_studies','edit_case_studies'])
                <a href="{{ route('admin.case-studies.index') }}" class="sidebar-sublink {{ $active('admin.case-studies.*') }}">
                    <i class="fas fa-book-open sub-icon"></i> Case Studies
                </a>
                @endcanany

                {{-- FAQ --}}
                @canany(['manage_pages'])
                <a href="{{ route('admin.modules.faqs.index') }}" class="sidebar-sublink {{ $active('admin.modules.faqs.*') }}">
                    <i class="fas fa-question-circle sub-icon"></i> FAQ
                </a>
                @endcanany

            </div>
        </div>

        {{-- ┌─────────────────────────────────────────────────┐ --}}
        {{-- │  INQUIRIES                                      │ --}}
        {{-- └─────────────────────────────────────────────────┘ --}}
        @canany(['manage_inquiries','view_inquiries'])
        <div class="sidebar-group-label">Inquiries</div>

        <div class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.inquiries.*','admin.project-requests.*','admin.questions.*','admin.case-study-downloads.*') ? '' : 'collapsed' }}"
               data-bs-toggle="collapse" data-bs-target="#navInquiries" role="button"
               aria-expanded="{{ request()->routeIs('admin.inquiries.*','admin.project-requests.*','admin.questions.*','admin.case-study-downloads.*') ? 'true' : 'false' }}"
               aria-controls="navInquiries">
                <i class="fas fa-inbox sidebar-icon"></i>
                <span class="sidebar-label">All Inquiries</span>
                @if($totalNew > 0)
                    <span class="sidebar-badge">{{ $totalNew }}</span>
                @endif
                <i class="fas fa-chevron-right sidebar-arrow"></i>
            </a>
            <div class="collapse sidebar-submenu {{ $open(['admin.inquiries.*','admin.project-requests.*','admin.questions.*','admin.case-study-downloads.*']) }}" id="navInquiries">
                <a href="{{ route('admin.inquiries.contact.index') }}" class="sidebar-sublink {{ $active('admin.inquiries.contact.*') }}">
                    <i class="fas fa-envelope sub-icon"></i> Contact Inquiries
                    <span class="sidebar-badge ms-auto">{{ $newInquiries }}</span>
                </a>
                <a href="{{ route('admin.inquiries.project.index') }}" class="sidebar-sublink {{ $active('admin.inquiries.project.*') }}">
                    <i class="fas fa-project-diagram sub-icon"></i> Project Requests
                    <span class="sidebar-badge ms-auto">{{ $newProjects }}</span>
                </a>
                <a href="{{ route('admin.inquiries.questions.index') }}" class="sidebar-sublink {{ $active('admin.inquiries.questions.*') }}">
                    <i class="fas fa-question-circle sub-icon"></i> Questions
                    <span class="sidebar-badge ms-auto">{{ $newQuestions }}</span>
                </a>
                <a href="{{ route('admin.inquiries.case-study-downloads.index') }}" class="sidebar-sublink {{ $active('admin.inquiries.case-study-downloads.*') }}">
                    <i class="fas fa-download sub-icon"></i> CS Downloads
                </a>
                <a href="{{ route('admin.inquiries.newsletter.index') }}" class="sidebar-sublink {{ $active('admin.inquiries.newsletter.*') }}">
                    <i class="fas fa-envelope-open-text sub-icon"></i> Newsletter Subscriptions
                </a>
            </div>
        </div>
        @endcanany

        {{-- ┌─────────────────────────────────────────────────┐ --}}
        {{-- │  ATTENDANCE                                     │ --}}
        {{-- └─────────────────────────────────────────────────┘ --}}
        <div class="sidebar-group-label">Attendance</div>

        <div class="sidebar-item">
            <a class="sidebar-link sidebar-submenu-toggle {{ $notCollapsed('admin.attendance.*') }}"
               data-bs-toggle="collapse" data-bs-target="#navAttendance" data-bs-parent="#sidebarNav" role="button"
               aria-expanded="{{ request()->routeIs('admin.attendance.*') ? 'true' : 'false' }}"
               aria-controls="navAttendance">
                <i class="fas fa-clock sidebar-icon"></i>
                <span class="sidebar-label">Attendance</span>
                <i class="fas fa-chevron-right sidebar-arrow"></i>
            </a>
            <div class="collapse sidebar-submenu {{ $open('admin.attendance.*') }}" id="navAttendance" data-bs-parent="#sidebarNav">
                <a href="{{ route('admin.attendance.my-attendance') }}" class="sidebar-sublink {{ $active('admin.attendance.my-attendance') }}">
                    <i class="fas fa-clock sub-icon"></i> My Attendance
                </a>
                @canany(['manage_attendance','view_team_attendance'])
                <a href="{{ route('admin.attendance.team-attendance') }}" class="sidebar-sublink {{ $active('admin.attendance.team-attendance') }}">
                    <i class="fas fa-users-clock sub-icon"></i> Team Attendance
                </a>
                @endcanany
                @can('manage_attendance')
                <a href="{{ route('admin.attendance.pending-approvals') }}" class="sidebar-sublink {{ $active('admin.attendance.pending-approvals') }}">
                    <i class="fas fa-clipboard-check sub-icon"></i> Pending Approvals
                    @php
                        try {
                            $pendingCount = \App\Models\AttendanceRequest::pending()->count();
                        } catch (\Exception $e) {
                            $pendingCount = 0;
                        }
                    @endphp
                    @if($pendingCount > 0)
                        <span class="badge bg-warning badge-sm ms-auto">{{ $pendingCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.attendance.reports') }}" class="sidebar-sublink {{ $active('admin.attendance.reports') }}">
                    <i class="fas fa-chart-bar sub-icon"></i> Reports
                </a>
                <a href="{{ route('admin.attendance.settings') }}" class="sidebar-sublink {{ $active('admin.attendance.settings') }}">
                    <i class="fas fa-cog sub-icon"></i> Settings
                </a>
                @endcan
            </div>
        </div>

        {{-- ┌─────────────────────────────────────────────────┐ --}}
        {{-- │  SETTINGS                                       │ --}}
        {{-- └─────────────────────────────────────────────────┘ --}}
        @can('manage_settings')
        <div class="sidebar-group-label">Settings</div>

        <div class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.settings.*') ? '' : 'collapsed' }}"
               data-bs-toggle="collapse" data-bs-target="#navSettings" role="button"
               aria-expanded="{{ request()->routeIs('admin.settings.*') ? 'true' : 'false' }}"
               aria-controls="navSettings">
                <i class="fas fa-sliders-h sidebar-icon"></i>
                <span class="sidebar-label">Settings</span>
                <i class="fas fa-chevron-right sidebar-arrow"></i>
            </a>
            <div class="collapse sidebar-submenu {{ $open('admin.settings.*') }}" id="navSettings">
                <a href="{{ route('admin.seo-analytics.index') }}" class="sidebar-sublink {{ $active('admin.seo-analytics.*') }}">
                    <i class="fas fa-chart-line sub-icon"></i> SEO Analytics
                </a>
                <a href="{{ route('admin.settings.general.index') }}" class="sidebar-sublink {{ $active('admin.settings.general.*') }}">
                    <i class="fas fa-cog sub-icon"></i> General Settings
                </a>
                <a href="{{ route('admin.settings.search-engine-verification.edit') }}" class="sidebar-sublink {{ $active('admin.settings.search-engine-verification.*') }}">
                    <i class="fas fa-shield-alt sub-icon"></i> Search Engine Verification
                </a>
                <a href="{{ route('admin.settings.robots.edit') }}" class="sidebar-sublink {{ $active('admin.settings.robots.*') }}">
                    <i class="fas fa-robot sub-icon"></i> Robots.txt
                </a>
                <a href="{{ route('admin.settings.llms.edit') }}" class="sidebar-sublink {{ $active('admin.settings.llms.*') }}">
                    <i class="fas fa-file-alt sub-icon"></i> llms.txt
                </a>
                <a href="{{ route('admin.settings.schema-markup.edit') }}" class="sidebar-sublink {{ $active('admin.settings.schema-markup.*') }}">
                    <i class="fas fa-code sub-icon"></i> Schema Markup
                </a>
                <a href="{{ route('admin.sitemap.index') }}" class="sidebar-sublink {{ $active('admin.sitemap.*') }}">
                    <i class="fas fa-sitemap sub-icon"></i> Sitemap
                </a>
            </div>
        </div>
        @endcan

        {{-- ┌─────────────────────────────────────────────────┐ --}}
        {{-- │  USER MANAGEMENT                                │ --}}
        {{-- └─────────────────────────────────────────────────┘ --}}
        @canany(['manage_users','manage_roles','manage_permissions'])
        <div class="sidebar-group-label">User Management</div>

        @can('manage_users')
        <div class="sidebar-item">
            <a href="{{ route('admin.users.index') }}"
               class="sidebar-link {{ $active('admin.users.*') }}">
                <i class="fas fa-users-cog sidebar-icon"></i>
                <span class="sidebar-label">Users</span>
            </a>
        </div>
        @endcan

        @can('manage_roles')
        <div class="sidebar-item">
            <a href="{{ route('admin.roles.index') }}"
               class="sidebar-link {{ $active('admin.roles.*') }}">
                <i class="fas fa-user-shield sidebar-icon"></i>
                <span class="sidebar-label">Roles</span>
            </a>
        </div>
        @endcan

        @can('manage_permissions')
        {{-- Permissions are managed through roles, so we can hide this or link to roles --}}
        @endcan
        @endcanany

    </nav>{{-- /.sidebar-nav --}}

    {{-- ── Sidebar footer ─────────────────────────────────── --}}
    <div class="sidebar-footer">
        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="sidebar-footer-link">
            <i class="fas fa-globe sidebar-icon" style="font-size:0.85rem;"></i>
            <span class="sidebar-footer-text">View Public Site</span>
        </a>
    </div>

</aside>
