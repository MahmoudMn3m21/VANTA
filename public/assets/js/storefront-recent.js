(function () {
    var key = 'vanta-recent';

    function read() {
        try {
            var parsed = JSON.parse(localStorage.getItem(key) || '[]');
            return Array.isArray(parsed) ? parsed : [];
        } catch (error) {
            return [];
        }
    }

    function write(items) {
        localStorage.setItem(key, JSON.stringify(items.slice(0, 8)));
    }

    var source = document.getElementById('v-recent-product');
    if (source) {
        try {
            var product = JSON.parse(source.textContent);
            if (product && product.id) {
                var next = read().filter(function (item) {
                    return String(item.id) !== String(product.id);
                });
                next.unshift(product);
                write(next);
            }
        } catch (error) {}
    }

    var mount = document.querySelector('[data-recent]');
    if (!mount) return;
    var row = mount.querySelector('[data-recent-row]');
    var items = read();
    if (!row || items.length === 0) return;
    mount.hidden = false;
    items.forEach(function (item) {
        var card = document.createElement('a');
        card.href = item.url;
        card.className = 'tw-block tw-w-[74%] tw-shrink-0 tw-snap-start tw-no-underline sm:tw-w-[46%] lg:tw-w-[28%]';
        var price = item.price || '';
        var frame = document.createElement('span');
        frame.className = 'tw-block tw-aspect-[3/4] tw-overflow-hidden tw-bg-vanta-photo';
        var img = document.createElement('img');
        img.alt = '';
        img.className = 'tw-h-full tw-w-full tw-object-cover';
        img.src = item.image || '';
        frame.appendChild(img);
        var name = document.createElement('span');
        name.className = 'tw-mt-3 tw-block tw-font-display tw-text-lg tw-text-vanta-text';
        name.textContent = item.name || '';
        var meta = document.createElement('span');
        meta.className = 'v-meta';
        meta.textContent = price;
        card.append(frame, name, meta);
        row.appendChild(card);
    });
})();
