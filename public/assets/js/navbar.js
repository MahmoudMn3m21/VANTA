(function () {
    var header = document.querySelector('[data-vnav]');
    if (!header) return;

    var drawer = document.querySelector('[data-vnav-drawer]');
    var search = document.querySelector('[data-vnav-search]');
    var shade = document.querySelector('[data-vnav-shade]');
    var menuBtn = header.querySelector('[data-vnav-open="drawer"]');
    var searchBtns = document.querySelectorAll('[data-vnav-open="search"]');
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function lock(on) {
        document.documentElement.classList.toggle('vnav-lock', on);
    }

    function setExpanded(selector, open) {
        document.querySelectorAll(selector).forEach(function (button) {
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    function closeMenus() {
        header.querySelectorAll('[data-vnav-menu].is-open').forEach(function (item) {
            item.classList.remove('is-open');
            var link = item.querySelector('.vnav-link');
            if (link) link.setAttribute('aria-expanded', 'false');
        });
    }

    function closeAccount() {
        var account = header.querySelector('[data-vnav-account]');
        if (!account) return;
        var menu = account.querySelector('.vnav-account-menu');
        var button = account.querySelector('[data-vnav-account-btn]');
        if (menu) menu.hidden = true;
        if (button) button.setAttribute('aria-expanded', 'false');
    }

    function closeDrawer() {
        if (!drawer) return;
        drawer.classList.remove('is-open');
        if (menuBtn) menuBtn.setAttribute('aria-expanded', 'false');
        window.setTimeout(function () {
            if (!drawer.classList.contains('is-open')) drawer.hidden = true;
        }, reduce ? 0 : 280);
        if (shade) shade.hidden = true;
        if (!search || search.hidden) lock(false);
    }

    function openDrawer() {
        if (!drawer) return;
        closeSearch();
        closeAccount();
        drawer.hidden = false;
        if (shade) shade.hidden = false;
        lock(true);
        window.requestAnimationFrame(function () {
            drawer.classList.add('is-open');
        });
        if (menuBtn) menuBtn.setAttribute('aria-expanded', 'true');
        var close = drawer.querySelector('[data-vnav-close="drawer"]');
        if (close) close.focus();
    }

    function closeSearch() {
        if (!search || search.hidden) return;
        search.classList.remove('is-open');
        setExpanded('[data-vnav-open="search"]', false);
        window.setTimeout(function () {
            if (!search.classList.contains('is-open')) search.hidden = true;
        }, reduce ? 0 : 220);
        if (!drawer || !drawer.classList.contains('is-open')) lock(false);
    }

    function openSearch() {
        if (!search) return;
        closeDrawer();
        closeAccount();
        closeMenus();
        search.hidden = false;
        lock(true);
        window.requestAnimationFrame(function () {
            search.classList.add('is-open');
        });
        setExpanded('[data-vnav-open="search"]', true);
        var input = search.querySelector('.search-input-full');
        if (input) input.focus();
    }

    if (menuBtn) {
        menuBtn.addEventListener('click', function () {
            if (drawer && drawer.classList.contains('is-open')) closeDrawer();
            else openDrawer();
        });
    }

    document.querySelectorAll('[data-vnav-close="drawer"]').forEach(function (button) {
        button.addEventListener('click', closeDrawer);
    });

    if (shade) shade.addEventListener('click', closeDrawer);

    searchBtns.forEach(function (button) {
        button.addEventListener('click', function () {
            if (search && !search.hidden && search.classList.contains('is-open')) closeSearch();
            else openSearch();
        });
    });

    document.querySelectorAll('[data-vnav-close="search"]').forEach(function (button) {
        button.addEventListener('click', closeSearch);
    });

    var coarse = window.matchMedia('(hover: none), (pointer: coarse)');
    header.querySelectorAll('[data-vnav-menu] > .vnav-link').forEach(function (link) {
        link.addEventListener('click', function (event) {
            var item = link.closest('[data-vnav-menu]');
            if (!item || !item.querySelector('.vnav-drop')) return;
            if (!coarse.matches && item.matches(':hover')) return;
            if (item.classList.contains('is-open')) return;
            event.preventDefault();
            closeMenus();
            closeAccount();
            item.classList.add('is-open');
            link.setAttribute('aria-expanded', 'true');
        });
    });

    var accountBtn = header.querySelector('[data-vnav-account-btn]');
    if (accountBtn) {
        accountBtn.addEventListener('click', function () {
            var menu = header.querySelector('.vnav-account-menu');
            var open = menu && menu.hidden;
            closeAccount();
            closeMenus();
            if (open && menu) {
                menu.hidden = false;
                accountBtn.setAttribute('aria-expanded', 'true');
            }
        });
    }

    document.querySelectorAll('.vnav-fold-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            var fold = button.closest('.vnav-fold');
            var panel = fold ? fold.querySelector('.vnav-fold-panel') : null;
            if (!panel) return;
            var open = panel.hidden;
            document.querySelectorAll('.vnav-fold').forEach(function (other) {
                var otherPanel = other.querySelector('.vnav-fold-panel');
                var otherBtn = other.querySelector('.vnav-fold-btn');
                if (other !== fold) {
                    other.classList.remove('is-open');
                    if (otherPanel) otherPanel.hidden = true;
                    if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                }
            });
            panel.hidden = !open;
            fold.classList.toggle('is-open', open);
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });

    function releaseMenuFocus() {
        var active = document.activeElement;
        if (active && active.closest && active.closest('[data-vnav-menu], [data-vnav-account]')) {
            active.blur();
        }
    }

    document.addEventListener('click', function (event) {
        if (!event.target.closest('[data-vnav-menu]')) {
            closeMenus();
            releaseMenuFocus();
        }
        var account = header.querySelector('[data-vnav-account]');
        if (account && !account.contains(event.target)) closeAccount();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;
        closeSearch();
        closeDrawer();
        closeMenus();
        closeAccount();
        releaseMenuFocus();
    });

    var scrolled = false;
    function onScroll() {
        var next = window.scrollY > 8;
        if (next === scrolled) return;
        scrolled = next;
        header.classList.toggle('is-scrolled', next);
    }
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
})();
