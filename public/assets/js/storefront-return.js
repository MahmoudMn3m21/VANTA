(function () {
    var storageKey = 'vanta-place';
    var holdCount = 0;
    var restoring = false;
    var pinGeneration = 0;
    var MAX_ROUNDS = 6;
    var WIDTH_SLACK = 80;

    if ('scrollRestoration' in window.history) {
        window.history.scrollRestoration = 'manual';
    }

    function placeId(url) {
        if (url) {
            try {
                var parsed = url instanceof URL ? url : new URL(url, window.location.origin);
                return parsed.pathname + parsed.search;
            } catch (error) {
                return '';
            }
        }
        return window.location.pathname + window.location.search;
    }

    function readMap() {
        try {
            var parsed = JSON.parse(sessionStorage.getItem(storageKey) || '{}');
            return parsed && typeof parsed === 'object' ? parsed : {};
        } catch (error) {
            return {};
        }
    }

    function record(entry) {
        if (typeof entry === 'number') {
            return { y: entry, w: 0 };
        }
        if (entry && typeof entry.y === 'number') {
            return { y: entry.y, w: typeof entry.w === 'number' ? entry.w : 0 };
        }
        return null;
    }

    function read() {
        return record(readMap()[placeId()]);
    }

    function save() {
        if (holdCount || restoring) {
            return;
        }
        var map = readMap();
        map[placeId()] = { y: window.scrollY, w: window.innerWidth };
        try {
            sessionStorage.setItem(storageKey, JSON.stringify(map));
        } catch (error) {
            return;
        }
    }

    function hiddenImage(img) {
        var style = window.getComputedStyle(img);
        return style.display === 'none' || style.visibility === 'hidden';
    }

    function incompleteImages(y) {
        var floor = y + window.innerHeight + 240;
        return Array.prototype.filter.call(document.images, function (img) {
            if (img.complete || hiddenImage(img)) {
                return false;
            }
            var rect = img.getBoundingClientRect();
            if (rect.width === 0 && rect.height === 0) {
                return false;
            }
            return rect.top + window.scrollY < floor;
        });
    }

    function maxScroll() {
        return Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
    }

    function jump(y) {
        if (window.scrollY === y) {
            return;
        }
        window.scrollTo(0, y);
    }

    function cancel() {
        pinGeneration += 1;
        restoring = false;
    }

    function restore(raw) {
        var saved = typeof raw === 'number' ? { y: raw, w: window.innerWidth } : (raw || read());
        if (!saved || typeof saved.y !== 'number') {
            return;
        }
        if (saved.w && Math.abs(saved.w - window.innerWidth) > WIDTH_SLACK) {
            return;
        }

        var value = saved.y;
        var generation = ++pinGeneration;
        var rounds = 0;
        restoring = true;

        function alive() {
            return generation === pinGeneration;
        }

        function apply() {
            if (!alive()) {
                return false;
            }
            var max = maxScroll();
            if (value > max) {
                return false;
            }
            jump(value);
            return window.scrollY === value || Math.abs(window.scrollY - value) <= 1;
        }

        function finish() {
            if (!alive()) {
                return;
            }
            apply();
            restoring = false;
        }

        function afterLayout(done) {
            window.requestAnimationFrame(function () {
                window.requestAnimationFrame(function () {
                    if (!alive()) {
                        return;
                    }
                    done();
                });
            });
        }

        function waitImages(done) {
            var pending = incompleteImages(value);
            if (pending.length === 0) {
                done();
                return;
            }
            var left = pending.length;
            var settled = false;
            function one() {
                if (settled || !alive()) {
                    return;
                }
                left -= 1;
                if (left <= 0) {
                    settled = true;
                    done();
                }
            }
            pending.forEach(function (img) {
                img.addEventListener('load', one, { once: true });
                img.addEventListener('error', one, { once: true });
            });
        }

        function round() {
            if (!alive()) {
                return;
            }
            var placed = apply();
            waitImages(function () {
                afterLayout(function () {
                    if (!alive()) {
                        return;
                    }
                    placed = apply();
                    var height = document.documentElement.scrollHeight;
                    var waiting = incompleteImages(value);
                    rounds += 1;
                    if ((placed && waiting.length === 0) || rounds >= MAX_ROUNDS) {
                        finish();
                        return;
                    }
                    afterLayout(function () {
                        if (!alive()) {
                            return;
                        }
                        if (document.documentElement.scrollHeight === height) {
                            apply();
                            finish();
                            return;
                        }
                        round();
                    });
                });
            });
        }

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(function () {
                if (alive()) {
                    apply();
                }
            });
        }
        round();
    }

    function historyTraversal(event) {
        if (event && event.persisted) {
            return true;
        }
        var nav = performance.getEntriesByType('navigation')[0];
        return !!(nav && nav.type === 'back_forward');
    }

    function stopForUserInput() {
        if (!restoring) {
            return;
        }
        cancel();
    }

    var frame = 0;
    window.addEventListener('scroll', function () {
        if (frame) {
            return;
        }
        frame = window.requestAnimationFrame(function () {
            frame = 0;
            save();
        });
    }, { passive: true });

    window.addEventListener('pagehide', save);
    window.addEventListener('wheel', stopForUserInput, { passive: true });
    window.addEventListener('touchstart', stopForUserInput, { passive: true });
    window.addEventListener('keydown', stopForUserInput);

    window.addEventListener('pageshow', function (event) {
        if (!historyTraversal(event)) {
            return;
        }
        restore();
    });

    document.addEventListener('click', function (event) {
        var link = event.target.closest('a[data-return-back]');
        if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }
        if (!document.referrer || window.history.length < 2) {
            return;
        }
        var previous;
        try {
            previous = new URL(document.referrer);
        } catch (error) {
            return;
        }
        if (previous.origin !== window.location.origin) {
            return;
        }
        if (link.getAttribute('href')) {
            var destination = placeId(link.href);
            if (destination && destination !== placeId(previous)) {
                return;
            }
        }
        event.preventDefault();
        save();
        window.history.back();
    });

    window.storefrontPlace = {
        read: function () {
            var saved = read();
            return saved ? saved.y : null;
        },
        save: save,
        hold: function () { holdCount += 1; },
        release: function () { holdCount = Math.max(0, holdCount - 1); },
        cancel: cancel,
        restore: restore,
    };
})();
