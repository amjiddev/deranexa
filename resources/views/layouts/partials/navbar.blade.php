{{-- Google AdSense Banner (Above Navbar) --}}
<div style="width: 100%; background-color: var(--dn-card-bg); border-bottom: 1px solid var(--dn-border); padding: 0; display: flex; align-items: center; justify-content: center; min-height: 80px; position: fixed; top: 0; left: 0; right: 0; z-index: 1031;">
    <div class="container-fluid" style="display: flex; align-items: center; justify-content: center; width: 100%; padding: 0.5rem 1rem;">
        <div style="width: 100%; max-width: 728px;">
            <x-adsense-ad
                :adSlot="setting('adsense_slot_homepage', config('services.adsense.slots.homepage', config('services.adsense.ad_slot', '')))"
                :adClient="setting('adsense_client_id', config('services.adsense.client_id', ''))"
                style="display:block; margin: 0;"
            />
        </div>
    </div>
</div>

{{-- Luxury Navigation Bar --}}
<nav class="navbar navbar-expand-lg navbar-dark fixed-top " id="mainNavbar" style="background-color: var(--dn-dark); border-bottom: 1px solid var(--dn-border); top: 80px !important; margin-top: 0 !important;">
    <div class="container mt-3">
        <div style="display: flex; align-items: center; justify-content: space-between; width: 100%; padding: 0;">
            {{-- Logo (Left) --}}
            <a class="navbar-brand" href="{{ route('home') }}" style="display: flex; align-items: center; gap: 0.75rem; margin: 0; flex-shrink: 0;">
                @if(setting('logo'))
                    <img loading="eager" src="{{ asset('storage/' . setting('logo')) }}" alt="{{ setting('site_name', 'DeraNexa') }}" width="55" height="55" style="object-fit: contain;">
                @else
                    <div style="width: 55px; height: 55px; background: linear-gradient(135deg, #C9A96E 0%, #e8dcc8 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #0A0A0A; font-size: 1.5rem; font-family: 'Playfair Display';">D</div>
                @endif
                <span style="font-size: 1.3rem; font-weight: 700; font-family: 'Playfair Display'; color: var(--dn-text); letter-spacing: 0.05em; white-space: nowrap;">
                    {{ setting('site_name', 'DeraNexa') }}
                </span>
            </a>

            {{-- Navbar Toggler (Mobile/Tablet) --}}
            <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation" style="border-color: var(--dn-gold); margin-right: 0.5rem;">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Navigation Menu (Center) --}}
            <div class="navbar-collapse" id="navbarNav">
                <ul class="navbar-nav gap-4 justify-content-center mx-auto" style="background: linear-gradient(135deg, rgba(201, 169, 110, 0.15) 0%, rgba(201, 169, 110, 0.08) 100%); border: 1px solid rgba(201, 169, 110, 0.3); border-radius: 50px; padding: 0.5rem 1.5rem; backdrop-filter: blur(10px);">
                    {{-- Home --}}
                    <li class="nav-item">
                        <a class="nav-link nav-item-link" href="{{ route('home') }}" style="padding: 0.75rem 1.25rem;">
                            Home
                        </a>
                    </li>

                    {{-- Services (Simple Link - No Dropdown) --}}
                    <li class="nav-item">
                        <a class="nav-link nav-item-link" href="{{ route('services') }}" style="padding: 0.75rem 1.25rem;">
                            Service
                        </a>
                    </li>

                    {{-- Portfolio --}}
                    <li class="nav-item">
                        <a class="nav-link nav-item-link" href="{{ route('portfolio.index') }}" style="padding: 0.75rem 1.25rem;">
                            Portfolio
                        </a>
                    </li>

                    {{-- About D.N Dropdown --}}
                    <li class="nav-item about-nav-item" style="position: relative; display: flex; align-items: center; gap: 0;">
                        <a class="nav-link nav-item-link about-link" href="{{ route('about') }}" style="padding: 0.75rem 1.25rem; margin: 0;">
                            About D.N
                        </a>
                        <button type="button" class="about-chevron-btn" aria-label="Toggle About D.N. menu" aria-controls="aboutDropdownMenu" aria-expanded="false" style="background: none; border: none; padding: 0.5rem 0.5rem; cursor: pointer; display: flex; align-items: center; color: var(--dn-text); transition: all 0.3s ease; margin: 0;">
                            <i class="fas fa-chevron-down about-chevron" style="font-size: 0.65rem; transition: transform 0.3s ease; color: var(--dn-text);"></i>
                        </button>
                        <ul id="aboutDropdownMenu" class="dropdown-menu dropdown-menu-dark about-dropdown-menu" style="background-color: #1a1a1a; border-color: rgba(201, 169, 110, 0.2); border-radius: 12px; min-width: auto; width: auto; left: 0; top: 100%; position: absolute; display: none; opacity: 0; visibility: hidden; transition: all 0.3s ease; z-index: 2000; overflow: visible;">
                            <li><a class="dropdown-item" href="{{ route('blog.index') }}">
                                <i class="fas fa-blog me-2" style="color: var(--dn-gold);"></i>Blog
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('team') }}">
                                <i class="fas fa-user-tie me-2" style="color: var(--dn-gold);"></i>Team
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('contact.index') }}">
                                <i class="fas fa-envelope me-2" style="color: var(--dn-gold);"></i>Contact Us
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('case-studies.index') }}">
                                <i class="fas fa-folder-open me-2" style="color: var(--dn-gold);"></i>Case Studies
                            </a></li>
                        </ul>
                    </li>
                </ul>
                
                {{-- Mobile Menu Bottom Items --}}
                <div class="navbar-menu-bottom" style="display: none; border-top: 1px solid rgba(201, 169, 110, 0.2); padding-top: 1rem; margin-top: 1rem;">
                    {{-- Contact Button --}}
                    <a href="{{ route('contact.index') }}" class="btn btn-gold btn-sm" style="padding: 0.75rem 1.5rem; border-radius: 50px; white-space: nowrap; font-weight: 500; display: block; text-align: center; margin: 0.75rem 1rem; text-decoration: none;">
                        <i class="fas fa-envelope me-2"></i>Contact Us
                    </a>

                    {{-- User Profile Section --}}
                    @auth
                        <div style="padding: 0.75rem 1rem; border-top: 1px solid rgba(201, 169, 110, 0.2); margin-top: 0.75rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                                @if(auth()->user()->avatar)
                                    <div style="background-image: url('{{ asset('storage/' . auth()->user()->avatar) }}'); background-size: cover; background-position: center; width: 40px; height: 40px; border-radius: 50%; overflow: hidden; border: 2px solid rgba(201, 169, 110, 0.3); flex-shrink: 0;">
                                    </div>
                                @else
                                    <div style="background: rgba(201, 169, 110, 0.2); display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; overflow: hidden; border: 2px solid rgba(201, 169, 110, 0.3); flex-shrink: 0;">
                                        <i class="fas fa-user" style="font-size: 1.2rem; color: var(--dn-gold);"></i>
                                    </div>
                                @endif
                                <div>
                                    <p style="margin: 0; color: var(--dn-gold); font-weight: 600;">{{ auth()->user()->name }}</p>
                                    <p style="margin: 0; color: var(--dn-text-muted); font-size: 0.85rem;">{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                            
                            <a href="{{ route('profile.edit') }}" class="dropdown-item" style="color: var(--dn-text); padding: 0.5rem 0; display: block; text-decoration: none; margin-bottom: 0.5rem;">
                                <i class="fas fa-user-edit me-2" style="color: var(--dn-gold);"></i>My Profile
                            </a>
                            
                            @if(auth()->user()->hasAnyRole(['super_admin', 'admin', 'manager', 'editor']))
                                <a href="{{ route('dashboard') }}" class="dropdown-item" style="color: var(--dn-text); padding: 0.5rem 0; display: block; text-decoration: none; margin-bottom: 0.5rem;">
                                    <i class="fas fa-th-large me-2" style="color: var(--dn-gold);"></i>Dashboard
                                </a>
                            @endif
                            
                            <form method="POST" action="{{ route('logout') }}" style="margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid rgba(201, 169, 110, 0.2);">
                                @csrf
                                <button type="submit" style="color: #ff6b6b; background: none; border: none; cursor: pointer; text-align: left; width: 100%; padding: 0.5rem 0;">
                                    <i class="fas fa-sign-out-alt me-2"></i>Sign Out
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-gold btn-sm" style="padding: 0.75rem 1.5rem; border-radius: 50px; white-space: nowrap; font-weight: 500; display: block; text-align: center; margin: 0.75rem 1rem; text-decoration: none;">
                            <i class="fas fa-sign-in-alt me-2"></i>Sign In
                        </a>
                    @endauth
                </div>
            </div>

            {{-- CTA Buttons (Right - Desktop Only) --}}
            <div style="display: flex; align-items: center; gap: 0.75rem; flex-shrink: 0;" class="navbar-buttons-container">
            
                {{-- Contact Button --}}
                <a href="{{ route('contact.index') }}" class="btn btn-gold btn-sm navbar-contact-btn" style="padding: 0.75rem 1.75rem; border-radius: 50px; white-space: nowrap; font-weight: 500;">
                    <span class="contact-text">Contact</span>
                    <i class="fas fa-envelope contact-icon-only" style="display: none;"></i>
                </a>

                {{-- User Icon/Login Button --}}
                @auth
                    {{-- User is logged in - Show Profile Dropdown --}}
                    <div class="dropdown" style="display: inline-block; position: relative;">
                        @if(auth()->user()->avatar)
                            <button class="nav-link dropdown-toggle" type="button" id="userProfileDropdown" data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false" style="background-image: url('{{ asset('storage/' . auth()->user()->avatar) }}'); background-size: cover; background-position: center; width: 45px; height: 45px; border: 1.5px solid rgba(201, 169, 110, 0.3); border-radius: 50%; overflow: hidden; transition: all 0.3s ease; color: var(--dn-gold); padding: 0; margin: 0; background-color: transparent; cursor: pointer;">
                            </button>
                        @else
                            <button class="nav-link dropdown-toggle" type="button" id="userProfileDropdown" data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false" style="background: rgba(201, 169, 110, 0.15); display: flex; align-items: center; justify-content: center; width: 45px; height: 45px; border: 1.5px solid rgba(201, 169, 110, 0.3); border-radius: 50%; overflow: hidden; transition: all 0.3s ease; color: var(--dn-gold); padding: 0; margin: 0; cursor: pointer;">
                                <i class="fas fa-user" style="font-size: 1.1rem;"></i>
                            </button>
                        @endif
                        
                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="userProfileDropdown" style="background-color: #1a1a1a; border: 1px solid rgba(201, 169, 110, 0.3); border-radius: 12px; min-width: 280px; padding: 1rem;">
                            {{-- User Info --}}
                            <li style="padding: 0.75rem; border-bottom: 1px solid rgba(201, 169, 110, 0.2); margin-bottom: 0.5rem;">
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    @if(auth()->user()->avatar)
                                        <div style="background-image: url('{{ asset('storage/' . auth()->user()->avatar) }}'); background-size: cover; background-position: center; width: 50px; height: 50px; border-radius: 50%; overflow: hidden; border: 2px solid rgba(201, 169, 110, 0.3); flex-shrink: 0;">
                                        </div>
                                    @else
                                        <div style="background: rgba(201, 169, 110, 0.2); display: flex; align-items: center; justify-content: center; width: 50px; height: 50px; border-radius: 50%; overflow: hidden; border: 2px solid rgba(201, 169, 110, 0.3); flex-shrink: 0;">
                                            <i class="fas fa-user" style="font-size: 1.5rem; color: var(--dn-gold);"></i>
                                        </div>
                                    @endif
                                    <div style="flex: 1;">
                                        <p style="margin: 0; color: var(--dn-text-muted); font-size: 0.85rem;">{{ auth()->user()->email }}</p>
                                        <p style="margin: 0.25rem 0 0 0; color: var(--dn-gold); font-weight: 600; font-size: 1rem;">{{ auth()->user()->name }}</p>
                                    </div>
                                </div>
                                {{-- User Role Badge --}}
                                <div style="margin-top: 0.75rem;">
                                    @foreach(auth()->user()->roles as $role)
                                        <span style="display: inline-block; background-color: var(--dn-gold); color: #1a1a1a; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; margin-right: 0.5rem;">
                                            {{ $role->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </li>

                            {{-- My Profile --}}
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}" style="color: var(--dn-text); padding: 0.75rem 1rem; border-radius: 6px; display: flex; align-items: center; gap: 0.75rem;">
                                    <i class="fas fa-user-edit" style="color: var(--dn-gold); width: 18px;"></i>
                                    <span>My Profile</span>
                                </a>
                            </li>

                            {{-- Dashboard Link (only for admin roles) --}}
                            @if(auth()->user()->hasAnyRole(['super_admin', 'admin', 'manager', 'editor']))
                                <li>
                                    <a class="dropdown-item" href="{{ route('dashboard') }}" style="color: var(--dn-text); padding: 0.75rem 1rem; border-radius: 6px; display: flex; align-items: center; gap: 0.75rem;">
                                        <i class="fas fa-th-large" style="color: var(--dn-gold); width: 18px;"></i>
                                        <span>Dashboard</span>
                                    </a>
                                </li>
                            @endif

                            {{-- Divider --}}
                            <li><hr class="dropdown-divider" style="border-color: rgba(201, 169, 110, 0.2); margin: 0.5rem 0;"></li>

                            {{-- Logout --}}
                            <li>
                                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="dropdown-item" style="color: #ff6b6b; padding: 0.75rem 1rem; border-radius: 6px; display: flex; align-items: center; gap: 0.75rem; width: 100%; text-align: left; border: none; background: none; cursor: pointer;">
                                        <i class="fas fa-sign-out-alt" style="color: #ff6b6b; width: 18px;"></i>
                                        <span>Sign Out</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

<style>
    .navbar {
        padding: 1.25rem 0;
        transition: all 0.3s ease;
    }

    @media (max-width: 1024px) and (min-width: 768px) {
        .navbar {
            padding: 0.7rem 0 !important;
        }
    }

    @media (max-width: 767px) {
        .navbar-buttons-container {
            display: none !important;
        }
        
        .navbar-toggler {
            display: block !important;
            order: 2;
        }

        .navbar-menu-bottom {
            display: block !important;
        }
    }

    @media (max-width: 767px) and (min-width: 426px) {
        .navbar-buttons-container {
            display: none !important;
        }

        .navbar-toggler {
            display: block !important;
        }
    }

    @media (max-width: 425px) and (min-width: 375px) {
        .navbar {
            padding: 0.5rem 0 !important;
        }

        .navbar > .container {
            padding-left: 0.3rem !important;
            padding-right: 0.3rem !important;
        }

        .navbar-buttons-container {
            display: none !important;
        }

        .navbar-toggler {
            display: block !important;
        }

        .navbar-brand {
            flex-shrink: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            gap: 0.3rem !important;
        }

        .navbar-brand img,
        .navbar-brand > div:first-child {
            height: 32px !important;
            width: 32px !important;
            flex-shrink: 0 !important;
        }

        .navbar-brand span {
            font-size: 1rem !important;
        }
    }

    @media (max-width: 374px) {
        .navbar {
            padding: 0.45rem 0 !important;
        }

        .navbar > .container {
            padding-left: 0.25rem !important;
            padding-right: 0.25rem !important;
        }

        .navbar-buttons-container {
            display: none !important;
        }

        .navbar-toggler {
            display: block !important;
        }

        .navbar-brand {
            flex-shrink: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            gap: 0.2rem !important;
        }

        .navbar-brand img,
        .navbar-brand > div:first-child {
            height: 28px !important;
            width: 28px !important;
            flex-shrink: 0 !important;
        }

        .navbar-brand span {
            font-size: 0.9rem !important;
        }
    }

    .navbar.navbar-hidden {
        transform: translateY(-100%);
        box-shadow: none;
    }

    .navbar.navbar-visible {
        transform: translateY(0);
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.4);
    }

    .navbar-brand {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
    }

    @media (max-width: 767px) {
        .navbar-brand img,
        .navbar-brand > div:first-child {
            height: 40px !important;
            width: 40px !important;
            font-size: 1rem !important;
        }

        .navbar-brand span {
            font-size: 1rem !important;
        }
    }

    @media (max-width: 425px) {
        .navbar-brand img,
        .navbar-brand > div:first-child {
            height: 32px !important;
            width: 32px !important;
            font-size: 0.85rem !important;
        }

        .navbar-brand span {
            font-size: 0.9rem !important;
        }
    }

    @media (max-width: 374px) {
        .navbar-brand img,
        .navbar-brand > div:first-child {
            height: 28px !important;
            width: 28px !important;
            font-size: 0.75rem !important;
        }

        .navbar-brand span {
            font-size: 0.8rem !important;
        }
    }

    .nav-item-link {
        color: var(--dn-text) !important;
        font-weight: 500;
        transition: all 0.3s ease;
        position: relative;
        white-space: nowrap;
    }

    .nav-item-link:hover,
    .nav-item-link.active {
        color: var(--dn-gold) !important;
        background-color: rgba(201, 169, 110, 0.15);
        border-radius: 8px;
    }

    /* Chevron button hover effect */
    .about-chevron {
        transition: transform 0.3s ease, color 0.3s ease;
    }

    @media (min-width: 1025px) {
        .about-chevron-btn {
            display: none !important;
        }
    }

    @media (min-width: 1025px) and (hover: hover) {
        .about-chevron-btn:hover .about-chevron {
            transform: rotate(180deg);
            color: var(--dn-gold) !important;
        }

        .about-nav-item:hover .about-dropdown-menu {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
        }
    }

    /* Dropdown item hover effect */
    .dropdown-menu .dropdown-item:hover {
        background-color: rgba(201, 169, 110, 0.2);
        color: var(--dn-gold) !important;
    }

    /* Responsive - Tablet and Mobile */
    @media (max-width: 1024px) {
        .navbar-toggler {
            display: block !important;
        }
        
        .navbar-collapse {
            flex: none !important;
            width: 100%;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            max-height: 0;
            overflow: visible !important;
            transition: max-height 0.3s ease;
            background-color: var(--dn-dark);
            border-bottom: 1px solid var(--dn-border);
            visibility: hidden;
            opacity: 0;
            z-index: 1050;
        }

        .navbar-collapse.show {
            max-height: 600px;
            visibility: visible;
            opacity: 1;
        }
        
        .navbar-nav {
            flex-direction: column !important;
            gap: 0.5rem !important;
            border-radius: 12px !important;
            padding: 1rem !important;
            background: linear-gradient(135deg, rgba(201, 169, 110, 0.15) 0%, rgba(201, 169, 110, 0.08) 100%) !important;
            border: 1px solid rgba(201, 169, 110, 0.3) !important;
            margin: 1rem !important;
            justify-content: flex-start !important;
        }

        .about-nav-item {
            display: flex !important;
            align-items: center !important;
            width: auto !important;
            flex-direction: row !important;
            gap: 0 !important;
        }

        .about-nav-item .about-link {
            padding: 0.75rem 1.25rem !important;
            width: auto !important;
        }

        .navbar-nav .nav-item {
            padding: 0.25rem 0;
        }
    }

    /* User Icon Styles */
    .nav-link[href*="dashboard"],
    .nav-link[href*="login"] {
        transition: all 0.3s ease !important;
    }

    .navbar-contact-btn {
        transition: all 0.3s ease;
    }

    .navbar-contact-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(201, 169, 110, 0.3);
    }

    .theme-toggle-btn {
        background: none;
        border: 1.5px solid rgba(201, 169, 110, 0.3);
        color: var(--dn-text);
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1.1rem;
    }

    .theme-toggle-btn:hover {
        border-color: var(--dn-gold);
        color: var(--dn-gold);
    }

    /* Dropdown menu positioning and styling */
    .dropdown-menu {
        border: 1px solid rgba(201, 169, 110, 0.3) !important;
        border-radius: 12px !important;
    }

    .dropdown-item {
        color: var(--dn-text);
        transition: all 0.3s ease;
        padding: 0.75rem 1rem;
        margin: 0.25rem;
        white-space: nowrap;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        border-radius: 6px;
        width: calc(100% - 0.5rem);
    }

</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ─── Navbar Scroll Hide/Show Functionality ───
        const navbar = document.querySelector('#mainNavbar');
        let lastScrollTop = 0;
        let isScrolling = false;

        window.addEventListener('scroll', function() {
            if (!navbar) return;

            let currentScroll = window.pageYOffset || document.documentElement.scrollTop;

            // Hide navbar when scrolling down
            if (currentScroll > lastScrollTop && currentScroll > 100) {
                if (!isScrolling) {
                    navbar.classList.remove('navbar-visible');
                    navbar.classList.add('navbar-hidden');
                    isScrolling = true;
                }
            }
            // Show navbar when scrolling up
            else {
                if (isScrolling) {
                    navbar.classList.remove('navbar-hidden');
                    navbar.classList.add('navbar-visible');
                    isScrolling = false;
                }
            }

            lastScrollTop = currentScroll <= 0 ? 0 : currentScroll; // For Mobile or negative scrolling
        }, false);

        // ─── Dropdown Menu Management ───
        const dropdowns = [
            {
                button: document.querySelector('.about-chevron-btn'),
                item: document.querySelector('.about-nav-item'),
                menu: document.querySelector('.about-dropdown-menu'),
                chevron: document.querySelector('.about-chevron'),
            },
        ];

        function setDropdownOpen(dropdown, isOpen) {
            if (!dropdown.button || !dropdown.menu || !dropdown.chevron) return;

            dropdown.menu.style.display = isOpen ? 'block' : 'none';
            dropdown.menu.style.opacity = isOpen ? '1' : '0';
            dropdown.menu.style.visibility = isOpen ? 'visible' : 'hidden';
            dropdown.chevron.style.transform = isOpen ? 'rotate(180deg)' : 'rotate(0deg)';
            dropdown.button.setAttribute('aria-expanded', String(isOpen));
        }

        dropdowns.forEach(function(dropdown) {
            if (!dropdown.button || !dropdown.menu) return;

            dropdown.button.addEventListener('click', function(event) {
                event.preventDefault();
                const shouldOpen = dropdown.menu.style.display !== 'block';

                dropdowns.forEach(function(otherDropdown) {
                    setDropdownOpen(otherDropdown, otherDropdown === dropdown && shouldOpen);
                });
            });
        });

        document.addEventListener('click', function(event) {
            dropdowns.forEach(function(dropdown) {
                if (dropdown.item && !dropdown.item.contains(event.target)) {
                    setDropdownOpen(dropdown, false);
                }
            });
        });

        // ─── Mobile Menu Collapse ───
        const navbarCollapse = document.querySelector('#navbarNav');
        const navbarToggler = document.querySelector('.navbar-toggler');

        document.addEventListener('click', function(event) {
            if (window.innerWidth > 1024 || !navbarCollapse?.classList.contains('show')) return;
            if (navbarCollapse.contains(event.target) || navbarToggler?.contains(event.target)) return;

            navbarToggler?.click();
        });
    });
</script>
