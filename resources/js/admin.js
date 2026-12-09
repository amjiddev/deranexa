/**
 * DeraNexa Admin Panel — Main JS
 * Handles: sidebar, theme, search, alerts, tooltips
 */

document.addEventListener('DOMContentLoaded', () => {

    // ── Sidebar ───────────────────────────────────────────────
    const sidebar        = document.getElementById('adminSidebar');
    const overlay        = document.getElementById('sidebarOverlay');
    const mobileToggle   = document.getElementById('mobileSidebarToggle');
    const desktopToggle  = document.getElementById('sidebarCollapseDesktop');
    const collapseTrigger= document.getElementById('sidebarCollapseTrigger');
    const collapseIcon   = document.getElementById('sidebarCollapseIcon');
    const wrapper        = document.getElementById('adminWrapper');

    // Debug: Log initial state
    console.log('🎯 Admin JS Initialized');
    console.log('✓ sidebar:', !!sidebar, sidebar?.id);
    console.log('✓ overlay:', !!overlay, overlay?.id);
    console.log('✓ mobileToggle:', !!mobileToggle, mobileToggle?.id);
    console.log('✓ Toggle visible:', mobileToggle ? window.getComputedStyle(mobileToggle).display : 'N/A');
    console.log('✓ Viewport:', window.innerWidth, 'x', window.innerHeight);

    // Mobile: open/close
    function openSidebar() { 
        if (sidebar) {
            sidebar.classList.add('sidebar-open');
            console.log('✅ Sidebar opened, classes:', sidebar.className);
            console.log('Transform style:', window.getComputedStyle(sidebar).transform);
        }
        if (mobileToggle) mobileToggle.setAttribute('aria-expanded','true');
    }
    
    function closeSidebar() { 
        if (sidebar) {
            sidebar.classList.remove('sidebar-open');
            console.log('❌ Sidebar closed, classes:', sidebar.className);
            console.log('Transform style:', window.getComputedStyle(sidebar).transform);
        }
        if (mobileToggle) mobileToggle.setAttribute('aria-expanded','false');
    }

    if (mobileToggle) {
        console.log('📌 Setting up mobile toggle listener');
        mobileToggle.addEventListener('click', () => {
            console.log('🔘 Toggle clicked! Sidebar has sidebar-open:', sidebar?.classList.contains('sidebar-open'));
            sidebar?.classList.contains('sidebar-open') ? closeSidebar() : openSidebar();
        });
    } else {
        console.warn('⚠️ mobileToggle button not found!');
    }

    // Keyboard: Escape closes sidebar
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && sidebar?.classList.contains('sidebar-open')) closeSidebar(); });

    // Close sidebar when clicking outside on mobile/tablet
    if (sidebar && overlay) {
        document.addEventListener('click', (e) => {
            // Only on mobile/tablet (max-width: 991.98px)
            if (window.innerWidth > 991.98) return;

            // Check if sidebar is open
            if (!sidebar.classList.contains('sidebar-open')) return;

            // Check if click is inside sidebar or the toggle button
            const isClickInsideSidebar = sidebar.contains(e.target);
            const isClickOnToggle = mobileToggle?.contains(e.target);

            // If click is outside sidebar and not on toggle, close sidebar
            if (!isClickInsideSidebar && !isClickOnToggle) {
                closeSidebar();
                console.log('👉 Clicked outside sidebar, closing');
            }
        });
    }

    // Desktop: mini collapse
    let isMini = localStorage.getItem('dn_sidebar_mini') === '1';

    function applySidebarMini() {
        wrapper?.classList.toggle('sidebar-mini', isMini);
        if (collapseIcon) collapseIcon.className = isMini ? 'fas fa-chevron-right' : 'fas fa-chevron-left';
    }

    applySidebarMini();

    [desktopToggle, collapseTrigger].forEach(btn => btn?.addEventListener('click', () => {
        isMini = !isMini;
        localStorage.setItem('dn_sidebar_mini', isMini ? '1' : '0');
        applySidebarMini();
    }));

    // Bootstrap's native accordion behavior via data-bs-parent handles the collapse logic
    // We just need to persist state to localStorage
    const sidebarCollapses = document.querySelectorAll('.admin-sidebar .sidebar-submenu');
    
    sidebarCollapses.forEach(el => {
        const key = 'dn_nav_' + el.id;

        el.addEventListener('shown.bs.collapse', () => {
            localStorage.setItem(key, '1');
        });
        
        el.addEventListener('hidden.bs.collapse', () => {
            localStorage.setItem(key, '0');
        });
    });

    // ── Auto-dismiss alerts ───────────────────────────────────
    document.querySelectorAll('.alert-auto-dismiss').forEach(el => {
        setTimeout(() => {
            const bsAlert = window.bootstrap?.Alert?.getOrCreateInstance(el);
            bsAlert?.close();
        }, 5000);
    });

    // ── Tooltips ──────────────────────────────────────────────
    if (window.bootstrap?.Tooltip) {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el =>
            window.bootstrap.Tooltip.getOrCreateInstance(el)
        );
    }

    // ── Popovers ──────────────────────────────────────────────
    if (window.bootstrap?.Popover) {
        document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el =>
            window.bootstrap.Popover.getOrCreateInstance(el)
        );
    }

    // ── Global search (client-side stub) ─────────────────────
    const searchInput = document.getElementById('adminGlobalSearch');
    searchInput?.addEventListener('keydown', e => {
        if (e.key === 'Enter') {
            const q = searchInput.value.trim();
            if (q) window.location.href = `/admin/users?search=${encodeURIComponent(q)}`;
        }
    });
    // Keyboard shortcut: Ctrl+K / Cmd+K focuses search
    document.addEventListener('keydown', e => {
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            searchInput?.focus();
        }
    });

    // ── Active link header scroll shadow ─────────────────────
    const header = document.getElementById('adminHeader');
    if (header) {
        const onScroll = () => {
            const content = document.getElementById('adminContent');
            const scrolled = content ? content.scrollTop > 0 : window.scrollY > 0;
            header.style.boxShadow = scrolled
                ? '0 2px 12px rgba(0,0,0,0.4)'
                : '0 1px 0 rgba(201,169,110,0.05)';
        };
        document.getElementById('adminMain')?.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    // ── Confirm-delete helper (data-confirm attribute) ────────
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', e => {
            const msg = el.getAttribute('data-confirm') || 'Are you sure?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

    // ── Sidebar scroll position preservation ─────────────────
    if (sidebar) {
        const STORAGE_KEY = 'adminSidebarScrollPos'; // Universal key (not path-specific)
        
        // Restore scroll position after a short delay to ensure DOM is fully rendered
        setTimeout(() => {
            const savedPos = sessionStorage.getItem(STORAGE_KEY);
            if (savedPos !== null) {
                sidebar.scrollTop = parseInt(savedPos);
                console.log('📜 Restored sidebar scroll position:', parseInt(savedPos));
            }
        }, 50);

        // Save scroll position before navigation
        function saveScrollPosition() {
            sessionStorage.setItem(STORAGE_KEY, sidebar.scrollTop);
            console.log('💾 Saved sidebar scroll position:', sidebar.scrollTop);
        }

        // Monitor all sidebar links
        sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                // Save for navigation links (but not hash links)
                if (this.href && !this.href.includes('#')) {
                    saveScrollPosition();
                }
            });
        });

        // Monitor sidebar forms
        sidebar.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', saveScrollPosition);
        });

        // Save on page unload
        window.addEventListener('beforeunload', saveScrollPosition);
    }
});
