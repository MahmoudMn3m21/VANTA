(function () {
    var LOCK_MS = 8000;

    function formMethod(form) {
        var methodField = form.querySelector('input[name="_method"]');
        var raw = (methodField && methodField.value) || form.getAttribute('method') || 'GET';
        return String(raw).toUpperCase();
    }

    function submitButtons(form) {
        return form.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]');
    }

    function setSubmitting(form, locked) {
        form.dataset.storefrontSubmitting = locked ? '1' : '0';
        submitButtons(form).forEach(function (btn) {
            btn.disabled = !!locked;
        });
    }

    function lockForm(form) {
        if (form._storefrontUnlock) {
            clearTimeout(form._storefrontUnlock);
        }
        setSubmitting(form, true);
        form._storefrontUnlock = setTimeout(function () {
            setSubmitting(form, false);
            form._storefrontUnlock = null;
        }, LOCK_MS);
    }

    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }
        if (form.dataset.noDebounce === '1' || form.hasAttribute('data-no-debounce')) {
            return;
        }
        var searchField = form.querySelector('#storefront-search');
        if (searchField) {
            var query = String(searchField.value || '').trim();
            if (query === '') {
                event.preventDefault();
                searchField.focus();
                return;
            }
            searchField.value = query;
        }
        var method = formMethod(form);
        if (method === 'GET' || method === '') {
            return;
        }
        if (form.dataset.storefrontSubmitting === '1') {
            event.preventDefault();
            return;
        }
        lockForm(form);
    }, true);
})();
