import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const root = document.documentElement;
    const button = document.getElementById('theme-toggle');
    const sun = button?.querySelector('[data-theme-icon="sun"]');
    const moon = button?.querySelector('[data-theme-icon="moon"]');

    const applyTheme = (dark) => {
        root.classList.toggle('dark', dark);
        button?.setAttribute('aria-pressed', dark ? 'true' : 'false');
        sun?.classList.toggle('hidden', dark);
        moon?.classList.toggle('hidden', !dark);
    };

    const stored = localStorage.getItem('theme');
    applyTheme(stored ? stored === 'dark' : true);

    button?.addEventListener('click', () => {
        const dark = !root.classList.contains('dark');
        localStorage.setItem('theme', dark ? 'dark' : 'light');
        applyTheme(dark);
    });

    const menuButton = document.getElementById('mobile-menu-toggle');
    const menuWrap = document.getElementById('mobile-navigation-wrap');
    menuButton?.addEventListener('click', () => {
        const expanded = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        menuWrap?.classList.toggle('hidden', expanded);
    });
});
