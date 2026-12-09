// ============================================================
// DeraNexa — Main JavaScript Entry Point
// ============================================================

// Bootstrap JS (includes Popper.js)
import * as bootstrap from 'bootstrap';

// Make bootstrap available globally for inline event handlers
window.bootstrap = bootstrap;

// ── Navbar scroll behaviour ───────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.querySelector('.navbar-dn');
    if (navbar) {
        const handleScroll = () => {
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        };
        window.addEventListener('scroll', handleScroll, { passive: true });
    }

    // ── Auto-dismiss alerts ──────────────────────────────────
    document.querySelectorAll('.alert-auto-dismiss').forEach((el) => {
        setTimeout(() => {
            const alert = bootstrap.Alert.getOrCreateInstance(el);
            alert.close();
        }, 5000);
    });

    // ── Tooltip initialisation ───────────────────────────────
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
        bootstrap.Tooltip.getOrCreateInstance(el);
    });

    // ── Popover initialisation ───────────────────────────────
    document.querySelectorAll('[data-bs-toggle="popover"]').forEach((el) => {
        bootstrap.Popover.getOrCreateInstance(el);
    });
});
