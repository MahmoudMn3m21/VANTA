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
        header.querySelectorAll('[data-vnav-menu].tw-is-open').forEach(function (item) {
            item.classList.remove('tw-is-open');
            var link = item.querySelector('[data-vnav-link]');
            if (link) link.setAttribute('aria-expanded', 'false');
        });
    }

    function closeAccount() {
        var account = header.querySelector('[data-vnav-account]');
        if (!account) return;
        var menu = account.querySelector('[data-vnav-account-menu]');
        var button = account.querySelector('[data-vnav-account-btn]');
        if (menu) menu.hidden = true;
        if (button) button.setAttribute('aria-expanded', 'false');
    }

    function closeDrawer() {
        if (!drawer) return;
        drawer.classList.remove('tw-is-open');
        if (menuBtn) menuBtn.setAttribute('aria-expanded', 'false');
        window.setTimeout(function () {
            if (!drawer.classList.contains('tw-is-open')) drawer.hidden = true;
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
            drawer.classList.add('tw-is-open');
        });
        if (menuBtn) menuBtn.setAttribute('aria-expanded', 'true');
        var close = drawer.querySelector('[data-vnav-close="drawer"]');
        if (close) close.focus();
    }

    function closeSearch() {
        if (!search || search.hidden) return;
        search.classList.remove('tw-is-open');
        setExpanded('[data-vnav-open="search"]', false);
        window.setTimeout(function () {
            if (!search.classList.contains('tw-is-open')) search.hidden = true;
        }, reduce ? 0 : 220);
        if (!drawer || !drawer.classList.contains('tw-is-open')) lock(false);
    }

    function openSearch() {
        if (!search) return;
        closeDrawer();
        closeAccount();
        closeMenus();
        search.hidden = false;
        lock(true);
        window.requestAnimationFrame(function () {
            search.classList.add('tw-is-open');
        });
        setExpanded('[data-vnav-open="search"]', true);
        var input = search.querySelector('[data-vnav-search-input]');
        if (input) input.focus();
    }

    if (menuBtn) {
        menuBtn.addEventListener('click', function () {
            if (drawer && drawer.classList.contains('tw-is-open')) closeDrawer();
            else openDrawer();
        });
    }

    document.querySelectorAll('[data-vnav-close="drawer"]').forEach(function (button) {
        button.addEventListener('click', closeDrawer);
    });

    if (shade) shade.addEventListener('click', closeDrawer);

    searchBtns.forEach(function (button) {
        button.addEventListener('click', function () {
            if (search && !search.hidden && search.classList.contains('tw-is-open')) closeSearch();
            else openSearch();
        });
    });

    document.querySelectorAll('[data-vnav-close="search"]').forEach(function (button) {
        button.addEventListener('click', closeSearch);
    });

    var coarse = window.matchMedia('(hover: none), (pointer: coarse)');
    header.querySelectorAll('[data-vnav-menu] > [data-vnav-link]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            var item = link.closest('[data-vnav-menu]');
            if (!item || !item.querySelector('[data-vnav-drop]')) return;
            if (!coarse.matches && item.matches(':hover')) return;
            if (item.classList.contains('tw-is-open')) return;
            event.preventDefault();
            closeMenus();
            closeAccount();
            item.classList.add('tw-is-open');
            link.setAttribute('aria-expanded', 'true');
        });
    });

    var accountBtn = header.querySelector('[data-vnav-account-btn]');
    if (accountBtn) {
        accountBtn.addEventListener('click', function () {
            var menu = header.querySelector('[data-vnav-account-menu]');
            var open = menu && menu.hidden;
            closeAccount();
            closeMenus();
            if (open && menu) {
                menu.hidden = false;
                accountBtn.setAttribute('aria-expanded', 'true');
            }
        });
    }

    document.querySelectorAll('[data-vnav-fold-btn]').forEach(function (button) {
        button.addEventListener('click', function () {
            var fold = button.closest('[data-vnav-fold]');
            if (!fold) return;
            var open = !fold.classList.contains('tw-is-open');
            document.querySelectorAll('[data-vnav-fold]').forEach(function (other) {
                var otherBtn = other.querySelector('[data-vnav-fold-btn]');
                var otherPanel = other.querySelector('[data-vnav-fold-panel]');
                var isThis = other === fold && open;
                other.classList.toggle('tw-is-open', isThis);
                if (otherPanel) otherPanel.inert = !isThis;
                if (otherBtn) otherBtn.setAttribute('aria-expanded', isThis ? 'true' : 'false');
            });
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
        header.classList.toggle('tw-is-scrolled', next);
    }
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    var desktop = window.matchMedia('(min-width: 1024px)');
    function closeIfDesktop() {
        if (desktop.matches) closeDrawer();
    }
    if (typeof desktop.addEventListener === 'function') desktop.addEventListener('change', closeIfDesktop);
    else if (typeof desktop.addListener === 'function') desktop.addListener(closeIfDesktop);
})();
