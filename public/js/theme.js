/**
 * Clinic Report — Theme JS
 * Dark / Light mode toggle with localStorage persistence
 */
(function () {
    'use strict';

    const STORAGE_KEY = 'cr_theme';

    /* ── Apply saved theme immediately (before paint) ── */
    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem(STORAGE_KEY, theme);
    }

    /* ── Read saved preference — default is always 'light' ── */
    const saved = localStorage.getItem(STORAGE_KEY) || 'light';
    applyTheme(saved);

    /* ── Inject the floating toggle button once DOM is ready ── */
    function injectToggleButton() {
        if (document.getElementById('themeToggle')) return; // already exists

        const btn = document.createElement('button');
        btn.id = 'themeToggle';
        btn.className = 'theme-toggle no-print';
        btn.setAttribute('aria-label', 'Toggle dark / light mode');
        btn.setAttribute('title', 'Toggle dark / light mode');
        btn.innerHTML = `
            <span class="icon-sun"  aria-hidden="true">☀️</span>
            <span class="icon-moon" aria-hidden="true">🌙</span>
        `;

        btn.addEventListener('click', function () {
            const current = document.documentElement.getAttribute('data-theme') || 'light';
            const next    = current === 'dark' ? 'light' : 'dark';
            applyTheme(next);

            /* Ripple feedback */
            btn.style.transform = 'scale(0.88) rotate(20deg)';
            setTimeout(() => { btn.style.transform = ''; }, 200);
        });

        document.body.appendChild(btn);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', injectToggleButton);
    } else {
        injectToggleButton();
    }
})();
