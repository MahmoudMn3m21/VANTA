(function () {
    var stack = document.createElement('div');
    stack.className = 'v-toast-stack';
    stack.setAttribute('aria-live', 'polite');
    document.body.appendChild(stack);

    function show(message, type) {
        if (!message) return;
        var toast = document.createElement('div');
        toast.className = 'v-toast' + (type ? ' v-toast-' + type : '');
        toast.textContent = message;
        stack.appendChild(toast);
        window.setTimeout(function () {
            toast.remove();
        }, 4000);
    }

    window.vantaToast = show;
    window.toastr = {
        success: function (message) { show(message, 'success'); },
        error: function (message) { show(message, 'error'); },
        info: function (message) { show(message, 'info'); },
        warning: function (message) { show(message, 'info'); },
        options: {},
    };
})();
