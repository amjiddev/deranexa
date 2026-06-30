/**
 * Modern Dropdown Menu System
 * Version: 1.0
 * Date: June 22, 2026
 * 
 * A modern, glassmorphic dropdown menu system with smooth animations
 * and full keyboard/mouse support.
 */

class DropdownMenu {
    constructor(options = {}) {
        this.triggerSelector = options.triggerSelector || '.dropdown-trigger';
        this.menuSelector = options.menuSelector || '.dropdown-menu';
        this.activeClass = options.activeClass || 'show';
        this.closeOnSelect = options.closeOnSelect !== false; // default true
        this.animation = options.animation || 'fade'; // 'fade' or 'slide'
        this.mobileBreakpoint = options.mobileBreakpoint || 768;
        
        this.triggers = [];
        this.menus = [];
        this.init();
    }

    init() {
        this.cacheDOMElements();
        this.bindEvents();
    }

    cacheDOMElements() {
        this.triggers = document.querySelectorAll(this.triggerSelector);
        this.menus = document.querySelectorAll(this.menuSelector);
    }

    bindEvents() {
        this.triggers.forEach(trigger => {
            // Click event for toggle
            trigger.addEventListener('click', (e) => this.handleTriggerClick(e, trigger));
            
            // Hover event for desktop
            if (window.innerWidth > this.mobileBreakpoint) {
                trigger.addEventListener('mouseenter', () => this.handleTriggerHover(trigger));
                trigger.addEventListener('mouseleave', () => this.handleTriggerLeave(trigger));
            }

            // Keyboard support
            trigger.addEventListener('keydown', (e) => this.handleTriggerKeydown(e, trigger));
        });

        // Menu item events
        this.menus.forEach(menu => {
            menu.addEventListener('mouseleave', () => this.handleMenuLeave(menu));

            const items = menu.querySelectorAll('.dropdown-item');
            items.forEach(item => {
                item.addEventListener('click', (e) => this.handleItemClick(e, menu));
                item.addEventListener('keydown', (e) => this.handleItemKeydown(e, item, menu));
            });
        });

        // Close on outside click
        document.addEventListener('click', (e) => this.handleOutsideClick(e));

        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' || e.code === 'Escape') {
                this.closeAll();
            }
        });

        // Handle window resize
        window.addEventListener('resize', () => this.handleWindowResize());
    }

    handleTriggerClick(e, trigger) {
        e.preventDefault();
        e.stopPropagation();
        
        const menuId = trigger.dataset.dropdown;
        if (!menuId) return;

        const menu = document.getElementById(menuId);
        if (!menu) return;

        const isOpen = menu.classList.contains(this.activeClass);
        
        this.closeAll();
        
        if (!isOpen) {
            this.open(trigger, menu);
        }
    }

    handleTriggerHover(trigger) {
        const menuId = trigger.dataset.dropdown;
        if (!menuId) return;

        const menu = document.getElementById(menuId);
        if (!menu) return;

        this.open(trigger, menu);
    }

    handleTriggerLeave(trigger) {
        const menuId = trigger.dataset.dropdown;
        if (!menuId) return;

        const menu = document.getElementById(menuId);
        if (!menu) return;

        // Close after delay to allow moving to menu
        setTimeout(() => {
            if (!menu.matches(':hover')) {
                this.close(trigger, menu);
            }
        }, 200);
    }

    handleMenuLeave(menu) {
        if (window.innerWidth > this.mobileBreakpoint) {
            setTimeout(() => {
                const trigger = this.getTriggerForMenu(menu);
                if (trigger && !trigger.matches(':hover')) {
                    this.close(trigger, menu);
                }
            }, 200);
        }
    }

    handleTriggerKeydown(e, trigger) {
        const menuId = trigger.dataset.dropdown;
        if (!menuId) return;

        const menu = document.getElementById(menuId);
        if (!menu) return;

        if (e.key === 'Enter' || e.key === ' ' || e.code === 'Space') {
            e.preventDefault();
            this.handleTriggerClick(e, trigger);
        }

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            this.open(trigger, menu);
            const firstItem = menu.querySelector('.dropdown-item');
            if (firstItem) firstItem.focus();
        }
    }

    handleItemClick(e, menu) {
        if (this.closeOnSelect) {
            const trigger = this.getTriggerForMenu(menu);
            this.close(trigger, menu);
        }
    }

    handleItemKeydown(e, item, menu) {
        const items = Array.from(menu.querySelectorAll('.dropdown-item'));
        const currentIndex = items.indexOf(item);

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            const nextIndex = currentIndex + 1;
            if (nextIndex < items.length) {
                items[nextIndex].focus();
            }
        }

        if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (currentIndex === 0) {
                const trigger = this.getTriggerForMenu(menu);
                if (trigger) trigger.focus();
            } else {
                items[currentIndex - 1].focus();
            }
        }

        if (e.key === 'Escape' || e.code === 'Escape') {
            e.preventDefault();
            const trigger = this.getTriggerForMenu(menu);
            this.close(trigger, menu);
            if (trigger) trigger.focus();
        }

        if (e.key === 'Tab') {
            if (e.shiftKey) {
                // Shift + Tab
                if (currentIndex === 0) {
                    const trigger = this.getTriggerForMenu(menu);
                    this.close(trigger, menu);
                }
            } else {
                // Tab
                if (currentIndex === items.length - 1) {
                    const trigger = this.getTriggerForMenu(menu);
                    this.close(trigger, menu);
                }
            }
        }
    }

    handleOutsideClick(e) {
        const isClickInsideTrigger = e.target.closest(this.triggerSelector);
        const isClickInsideMenu = e.target.closest(this.menuSelector);

        if (!isClickInsideTrigger && !isClickInsideMenu) {
            this.closeAll();
        }
    }

    handleWindowResize() {
        // Close all menus on resize
        this.closeAll();
        
        // Re-bind events based on new screen size
        if (window.innerWidth <= this.mobileBreakpoint) {
            // Remove hover events
            this.triggers.forEach(trigger => {
                trigger.removeEventListener('mouseenter', () => {});
                trigger.removeEventListener('mouseleave', () => {});
            });
        }
    }

    getTriggerForMenu(menu) {
        const menuId = menu.id;
        return Array.from(this.triggers).find(t => t.dataset.dropdown === menuId);
    }

    open(trigger, menu) {
        menu.classList.add(this.activeClass);
        trigger.classList.add(this.activeClass);
    }

    close(trigger, menu) {
        menu.classList.remove(this.activeClass);
        trigger.classList.remove(this.activeClass);
    }

    closeAll() {
        this.triggers.forEach(trigger => trigger.classList.remove(this.activeClass));
        this.menus.forEach(menu => menu.classList.remove(this.activeClass));
    }

    destroy() {
        this.triggers.forEach(trigger => {
            trigger.removeEventListener('click', null);
            trigger.removeEventListener('mouseenter', null);
            trigger.removeEventListener('mouseleave', null);
            trigger.removeEventListener('keydown', null);
        });

        this.menus.forEach(menu => {
            menu.removeEventListener('mouseleave', null);
            const items = menu.querySelectorAll('.dropdown-item');
            items.forEach(item => {
                item.removeEventListener('click', null);
                item.removeEventListener('keydown', null);
            });
        });

        document.removeEventListener('click', null);
        document.removeEventListener('keydown', null);
        window.removeEventListener('resize', null);
    }
}

/**
 * Simple Dropdown Menu (Non-class version for quick setup)
 * Just include this function and call initSimpleDropdowns()
 */
function initSimpleDropdowns() {
    const triggers = document.querySelectorAll('.dropdown-trigger');
    const menus = document.querySelectorAll('.dropdown-menu');

    triggers.forEach(trigger => {
        // Click toggle
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();

            const menuId = trigger.dataset.dropdown;
            const menu = document.getElementById(menuId);

            if (!menu) return;

            const isOpen = menu.classList.contains('show');

            // Close all menus
            menus.forEach(m => m.classList.remove('show'));
            triggers.forEach(t => t.classList.remove('active'));

            // Open current menu if it was closed
            if (!isOpen) {
                menu.classList.add('show');
                trigger.classList.add('active');
            }
        });

        // Hover for desktop
        if (window.innerWidth > 768) {
            trigger.addEventListener('mouseenter', () => {
                const menuId = trigger.dataset.dropdown;
                const menu = document.getElementById(menuId);
                if (menu) {
                    menus.forEach(m => m.classList.remove('show'));
                    triggers.forEach(t => t.classList.remove('active'));
                    menu.classList.add('show');
                    trigger.classList.add('active');
                }
            });

            trigger.addEventListener('mouseleave', () => {
                setTimeout(() => {
                    const menuId = trigger.dataset.dropdown;
                    const menu = document.getElementById(menuId);
                    if (menu && !menu.matches(':hover')) {
                        menu.classList.remove('show');
                        trigger.classList.remove('active');
                    }
                }, 200);
            });
        }
    });

    // Close on outside click
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.dropdown-trigger') && 
            !e.target.closest('.dropdown-menu')) {
            menus.forEach(m => m.classList.remove('show'));
            triggers.forEach(t => t.classList.remove('active'));
        }
    });

    // Close on Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            menus.forEach(m => m.classList.remove('show'));
            triggers.forEach(t => t.classList.remove('active'));
        }
    });

    // Keyboard navigation
    menus.forEach(menu => {
        const items = menu.querySelectorAll('.dropdown-item');
        
        items.forEach((item, index) => {
            item.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowDown' && index < items.length - 1) {
                    e.preventDefault();
                    items[index + 1].focus();
                } else if (e.key === 'ArrowUp' && index > 0) {
                    e.preventDefault();
                    items[index - 1].focus();
                } else if (e.key === 'Escape') {
                    e.preventDefault();
                    menu.classList.remove('show');
                    const trigger = Array.from(triggers).find(
                        t => t.dataset.dropdown === menu.id
                    );
                    if (trigger) {
                        trigger.classList.remove('active');
                        trigger.focus();
                    }
                }
            });
        });
    });
}

/**
 * Initialize when DOM is ready
 */
document.addEventListener('DOMContentLoaded', () => {
    // Choose one approach:
    
    // Option 1: Simple setup (lightweight)
    initSimpleDropdowns();
    
    // Option 2: Full-featured setup (uncomment to use)
    // const dropdownMenu = new DropdownMenu({
    //     triggerSelector: '.dropdown-trigger',
    //     menuSelector: '.dropdown-menu',
    //     mobileBreakpoint: 768,
    //     closeOnSelect: true
    // });
});

/**
 * Export for module usage
 */
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { DropdownMenu, initSimpleDropdowns };
}
