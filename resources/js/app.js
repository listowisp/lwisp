import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('[data-sidebar]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const toggles = document.querySelectorAll('[data-toggle-sidebar]');

    if (!sidebar) return;

    const openSidebar = () => {
        sidebar.classList.remove('-translate-x-full');
        if (backdrop) {
            backdrop.classList.remove('hidden');
        }
    };

    const closeSidebar = () => {
        sidebar.classList.add('-translate-x-full');
        if (backdrop) {
            backdrop.classList.add('hidden');
        }
    };

    toggles.forEach(btn => {
        btn.addEventListener('click', () => {
            if (sidebar.classList.contains('-translate-x-full')) {
                openSidebar();
            } else {
                closeSidebar();
            }
        });
    });

    if (backdrop) {
        backdrop.addEventListener('click', closeSidebar);
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const wrapper   = document.querySelector('[data-user-menu-wrapper]');
    const toggle    = document.querySelector('[data-user-menu-toggle]');
    const menu      = document.querySelector('[data-user-menu]');

    if (!wrapper || !toggle || !menu) {
        return;
    }

    function closeMenu() {
        menu.classList.add('hidden');
    }

    function openMenu() {
        menu.classList.remove('hidden');
    }

    toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = !menu.classList.contains('hidden');
        if (isOpen) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    document.addEventListener('click', (e) => {
        if (!wrapper.contains(e.target)) {
            closeMenu();
        }
    });
});

