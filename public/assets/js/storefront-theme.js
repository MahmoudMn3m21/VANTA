(function () {
    function applyDarkTheme() {
        document.documentElement.setAttribute('data-bs-theme', 'dark');

        try {
            localStorage.setItem('hayah-storefront-theme', 'dark');
        } catch (e) {}
    }

    window.StorefrontTheme = {
        get: function () { return 'dark'; },
        apply: applyDarkTheme,
        toggle: applyDarkTheme,
    };

    applyDarkTheme();
})();
