(function () {
    var root = document.querySelector('.home-page');
    if (!root) return;

    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    root.querySelectorAll('.home-hero-media, .home-panel-media, .product-card .image-wrapper').forEach(function (wrap) {
        var images = wrap.querySelectorAll('img');
        if (!images.length) {
            wrap.classList.add('is-ready');
            return;
        }

        var settle = function () {
            var visible = Array.prototype.filter.call(images, function (img) {
                return window.getComputedStyle(img).display !== 'none';
            });
            var done = visible.length > 0 && visible.every(function (img) {
                return img.dataset.homeReady === '1';
            });
            if (done) wrap.classList.add('is-ready');
        };

        Array.prototype.forEach.call(images, function (img) {
            var mark = function () {
                img.dataset.homeReady = '1';
                img.classList.add('is-ready');
                settle();
            };
            if (img.complete) mark();
            else {
                img.addEventListener('load', mark, { once: true });
                img.addEventListener('error', mark, { once: true });
            }
        });
    });

    var reveals = root.querySelectorAll('.home-reveal');
    if (reduce || !('IntersectionObserver' in window)) {
        reveals.forEach(function (el) { el.classList.add('is-in'); });
        return;
    }

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-in');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.16, rootMargin: '0px 0px -8% 0px' });

    reveals.forEach(function (el) { observer.observe(el); });
})();
