<x-web.layout :seo="$seo ?? null" :title="$product->name ?? null">
@php
    $sizeChartUrl = $branding->sizeChartUrl();
    $gallery = $product->productImages->filter(fn ($image) => filled($image->images))->values();
    $fallbackImage = $branding->placeholderProductUrl();
    $photoUrl = function (?string $path) use ($branding) {
        return $branding->publicImageUrl($path);
    };
    $salePrice = $product->sale
        ? $product->discountedUnitPrice()
        : null;
    $discountAmount = $salePrice !== null ? $product->price - $salePrice : 0;
    $discountLabel = abs($discountAmount - round($discountAmount)) < 0.001
        ? number_format($discountAmount, 0)
        : number_format($discountAmount, 2);
    $totalQuantity = $product->productItems->sum('quantity');
    $catalogMeta = collect([
        $product->category->name ?? null,
        $product->type->name ?? null,
        $product->season->name ?? null,
    ])->filter()->implode(' · ');
    $linkedGuide = $product->guide;
    $showGuide = $linkedGuide
        && $linkedGuide->is_active
        && (empty($linkedGuide->published_at) || $linkedGuide->published_at->lte(now()));
    $slides = $gallery->isNotEmpty() ? $gallery : collect([null]);
@endphp

<section id="oneProduct" class="pdp-page tw-bg-vanta-bg tw-pb-24 tw-text-vanta-text">
    <div class="pdp-wrap tw-mx-auto tw-w-full tw-max-w-page tw-px-5 md:tw-px-10 lg:tw-px-16">
        <x-web.breadcrumb :items="[
            ['label' => __('web.home_breadcrumb'), 'url' => route('home')],
            ['label' => $product->category->name ?? __('web.category'), 'url' => route('product.List', ['id' => $product->category_id])],
            ['label' => $product->name, 'url' => ''],
        ]" />

        <div class="pdp-layout tw-grid tw-items-start tw-gap-10 lg:tw-grid-cols-[minmax(0,1.2fr)_minmax(20rem,0.8fr)] lg:tw-gap-14">
            <div class="pdp-gallery tw-min-w-0" id="pdpGallery">
                @foreach ($slides as $slide)
                    <input class="pdp-slide" type="radio" name="pdp_slide" id="pdp-slide-{{ $loop->iteration }}"
                           aria-label="{{ $product->name }} {{ $loop->iteration }}" @checked($loop->first)>
                @endforeach

                <div class="pdp-stage">
                    @if ($product->sale)
                        <span class="pdp-sale">-{{ $product->sale }}%</span>
                    @endif
                    @foreach ($slides as $slide)
                        @php $src = $photoUrl(is_object($slide) ? $slide->images : null); @endphp
                        <figure class="pdp-frame">
                            <img @if ($loop->first) id="mainImage" @endif
                                 class="img-oneProduct pdp-photo"
                                 src="{{ $src }}"
                                 alt="{{ $product->name }}"
                                 @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                                 decoding="async"
                                 data-fallback="{{ $fallbackImage }}"
                                 onerror="if(this.dataset.fallback&&this.src!==this.dataset.fallback){this.src=this.dataset.fallback}">
                            <button type="button" class="pdp-zoom" onclick="openImage(this.previousElementSibling)" aria-label="{{ __('web.view_image') }}">
                                <i class="bi bi-arrows-fullscreen" aria-hidden="true"></i>
                            </button>
                        </figure>
                    @endforeach
                </div>

                @if ($gallery->count() > 1)
                    <div class="pdp-thumbs">
                        @foreach ($gallery as $image)
                            <label class="pdp-thumb" for="pdp-slide-{{ $loop->iteration }}">
                                <img class="img-oneProduct-sub {{ $loop->first ? 'img-selected' : '' }}"
                                     src="{{ $photoUrl($image->images) }}"
                                     alt=""
                                     loading="lazy"
                                     decoding="async"
                                     data-fallback="{{ $fallbackImage }}"
                                     onerror="if(this.dataset.fallback&&this.src!==this.dataset.fallback){this.src=this.dataset.fallback}"
                                     onclick="changeMainImage(this)">
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="pdp-info tw-top-28 lg:tw-sticky">
                @php $awaitingSize = $product->productItems->isNotEmpty() && $totalQuantity > 0; @endphp
                <span class="stock-badge tw-sr-only {{ !$awaitingSize && $totalQuantity <= 0 ? 'is-out' : '' }}"
                      id="stock-badge"
                      data-in-stock="{{ __('web.in_stock') }}"
                      data-out-of-stock="{{ __('web.out_of_stock') }}"
                      data-select-size="{{ __('web.select_size') }}"
                      data-only="{{ __('web.only_in_stock') }}"
                      data-threshold="5"
                      data-total="{{ $totalQuantity }}">
                    @if ($awaitingSize)
                        {{ __('web.select_size') }}
                    @else
                        {{ $totalQuantity > 0 ? __('web.in_stock') : __('web.out_of_stock') }}
                    @endif
                </span>

                <h1 class="v-title">{{ $product->name }}</h1>
                @if ($catalogMeta !== '')
                    <p class="v-meta tw-mt-3">{{ $catalogMeta }}</p>
                @endif
                @if ($totalQuantity <= 0)
                    <p class="v-meta tw-mt-2 tw-text-vanta-danger">{{ __('web.out_of_stock') }}</p>
                @endif

                <div class="pdp-price tw-mt-6 tw-flex tw-flex-wrap tw-items-baseline tw-gap-3 tw-font-display tw-text-2xl">
                    @if ($salePrice !== null)
                        <x-web.money class="price-current" :amount="$salePrice" />
                        <span class="pdp-price-was tw-font-sans tw-text-sm tw-text-vanta-muted tw-line-through"><x-web.money :amount="$product->price" /></span>
                    @else
                        <x-web.money :amount="$product->price" />
                    @endif
                </div>
                @if ($discountAmount > 0)
                    <div class="product-save-amount">{{ __('web.save_amount', ['amount' => $discountLabel, 'currency' => __('web.currency')]) }}</div>
                @endif

                @if ($product->productItems->isNotEmpty())
                    <div class="pdp-block">
                        <div class="tw-mb-2 tw-flex tw-items-center tw-justify-between tw-gap-3">
                            <p class="v-kicker" id="pdp-size-label">{{ __('web.size') }}</p>
                            @if ($sizeChartUrl)
                                <button type="button" class="v-link" data-size-chart>
                                    {{ __('guides.size_guide') }}
                                </button>
                            @endif
                        </div>
                        <div class="pdp-sizes tw-flex tw-flex-wrap tw-gap-2" id="pdp-sizes" role="radiogroup" tabindex="-1" aria-labelledby="pdp-size-label" aria-describedby="size-error">
                            @foreach ($product->productItems as $productItem)
                                <input type="radio" class="btn-check tw-peer" name="productItem_id" id="size_{{ $productItem->id }}"
                                       value="{{ $productItem->id }}" data-qty="{{ (int) $productItem->quantity }}"
                                       {{ $productItem->quantity <= 0 ? 'disabled' : '' }}>
                                <label class="selector-label tw-inline-flex tw-min-h-11 tw-min-w-11 tw-cursor-pointer tw-items-center tw-justify-center tw-border tw-border-vanta-line tw-px-3 tw-font-sans tw-text-sm tw-text-vanta-text peer-checked:tw-border-vanta-text peer-checked:tw-bg-vanta-text peer-checked:tw-text-vanta-bg peer-disabled:tw-cursor-not-allowed peer-disabled:tw-line-through peer-disabled:tw-opacity-35" for="size_{{ $productItem->id }}">{{ $productItem->size }}</label>
                            @endforeach
                        </div>
                        <p id="size-error" class="pdp-size-error" role="alert" hidden></p>
                    </div>
                @endif

                <div class="pdp-block">
                    <p class="pdp-kicker">{{ __('web.quantity') }}</p>
                    <div class="qty-group tw-inline-flex tw-items-center tw-border tw-border-vanta-line">
                        <button id="qty-minus" class="tw-h-11 tw-w-11 tw-border-0 tw-bg-transparent tw-text-vanta-text" type="button" onclick="changeQuantity(-1)" aria-label="-">-</button>
                        <input type="text" id="quantity" class="tw-h-11 tw-w-14 tw-border-0 tw-bg-transparent tw-text-center tw-font-semibold tw-text-vanta-text" value="1" readonly>
                        <button id="qty-plus" class="tw-h-11 tw-w-11 tw-border-0 tw-bg-transparent tw-text-vanta-text" type="button" onclick="changeQuantity(1)" aria-label="+">+</button>
                    </div>
                </div>

                <div class="pdp-buy tw-mt-8 tw-flex tw-items-center tw-gap-3">
                    <x-web.button variant="solid" type="button" class="js-add-to-cart tw-min-h-12 tw-flex-1" onclick="addToCart({{ $product->id }})" :disabled="$totalQuantity <= 0">
                        {{ __('web.add_to_cart') }}
                    </x-web.button>
                    @php $isFavorite = collect($favoriteProductIds ?? [])->contains($product->id); @endphp
                    @auth
                        <form action="{{ route('favorites.toggle', $product) }}" method="POST" class="product-fav-form" data-no-debounce="1">
                            @csrf
                            <button type="submit" class="product-page-fav tw-inline-flex tw-h-12 tw-w-12 tw-items-center tw-justify-center tw-border tw-border-vanta-line tw-bg-transparent tw-text-vanta-text {{ $isFavorite ? 'is-active tw-text-vanta-accent' : '' }}" data-product-id="{{ $product->id }}" aria-label="{{ $isFavorite ? __('web.remove_from_favorites') : __('web.add_to_favorites') }}">
                                <i class="bi {{ $isFavorite ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="product-page-fav tw-inline-flex tw-h-12 tw-w-12 tw-items-center tw-justify-center tw-border tw-border-vanta-line tw-text-vanta-text tw-no-underline" aria-label="{{ __('web.add_to_favorites') }}">
                            <i class="bi bi-heart"></i>
                        </a>
                    @endauth
                </div>

                @if (filled($product->description))
                    <div class="pdp-block">
                        <p class="v-kicker">{{ __('web.description') }}</p>
                        <p class="v-body v-muted pdp-description">{{ $product->description }}</p>
                    </div>
                @endif

                @if ($product->color)
                    <div class="pdp-block">
                        <p class="v-kicker">{{ __('web.color') }}</p>
                        <p class="v-body">{{ $product->color }}</p>
                    </div>
                @endif

                <div class="pdp-notes">
                    <x-web.return-policy variant="compact" />
                    @if ($showGuide)
                        <a class="pdp-guide-link" href="{{ route('guides.download', $linkedGuide->slug) }}">{{ $linkedGuide->title() }}</a>
                    @endif
                </div>
            </div>
        </div>

        <section class="pdp-reviews" aria-labelledby="pdp-reviews-title">
            <h2 id="pdp-reviews-title">{{ __('web.customer_reviews') }}</h2>
            @if (($reviewCount ?? 0) > 0)
                <p class="pdp-review-summary">
                    <span class="pdp-stars" aria-hidden="true">
                        @for ($star = 1; $star <= 5; $star++)
                            <i class="bi {{ $star <= round($avgRating) ? 'bi-star-fill' : 'bi-star' }}"></i>
                        @endfor
                    </span>
                    <span>{{ number_format((float) $avgRating, 1) }}</span>
                    <span>{{ __('web.reviews_count', ['count' => $reviewCount]) }}</span>
                    <span class="visually-hidden">{{ __('web.rating_value', ['rating' => number_format((float) $avgRating, 1)]) }}</span>
                </p>
                <div class="pdp-review-list">
                    @foreach ($product->reviews->sortByDesc('created_at') as $review)
                        @php $stars = max(0, min(5, (int) round((float) $review->rating))); @endphp
                        <article class="pdp-review">
                            <div class="pdp-review-meta">
                                @if (filled($review->user->name ?? null))
                                    <span>{{ $review->user->name }}</span>
                                @endif
                                <span class="pdp-stars" aria-hidden="true">
                                    @for ($star = 1; $star <= 5; $star++)
                                        <i class="bi {{ $star <= $stars ? 'bi-star-fill' : 'bi-star' }}"></i>
                                    @endfor
                                </span>
                                <span class="visually-hidden">{{ __('web.rating_value', ['rating' => $stars]) }}</span>
                                @if ($review->created_at)
                                    <time datetime="{{ $review->created_at->toDateString() }}">{{ $review->created_at->locale(app()->getLocale())->translatedFormat('j M Y') }}</time>
                                @endif
                            </div>
                            @if (filled($review->comment))
                                <p class="pdp-copy">{{ $review->comment }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <p class="pdp-copy">{{ __('web.no_reviews_yet') }}</p>
            @endif
        </section>

        @if (($relatedProducts ?? collect())->isNotEmpty())
            <div class="pdp-related tw-mt-20">
                <h2 class="tw-mb-10 tw-font-display tw-text-4xl tw-font-medium tw-text-vanta-text">{{ __('web.related_products') }}</h2>
                <div class="pdp-related-grid tw-grid tw-grid-cols-2 tw-gap-x-4 tw-gap-y-12 lg:tw-grid-cols-4">
                    @foreach ($relatedProducts as $related)
                        <div class="pdp-related-card">
                            <x-web.product-card :product="$related" />
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

@if ($sizeChartUrl && $product->productItems->isNotEmpty())
    <dialog class="v-sheet" id="sizeChartModal" aria-labelledby="sizeChartTitle">
        <div class="v-sheet-head">
            <h2 class="v-title" id="sizeChartTitle">{{ __('guides.size_guide') }}</h2>
            <button type="button" class="vnav-drawer-close" data-size-chart-close aria-label="{{ __('guides.close') }}">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>
        <div class="tw-overflow-auto tw-p-5">
            <img src="{{ $sizeChartUrl }}" alt="{{ __('guides.size_guide') }}" class="tw-mx-auto tw-block tw-max-h-[80vh] tw-w-auto tw-max-w-full">
        </div>
    </dialog>
@endif

<div class="pdp-sticky-bar tw-fixed tw-inset-x-0 tw-bottom-0 tw-z-40 tw-border-t tw-border-vanta-line tw-bg-vanta-bg tw-px-4 tw-py-3 lg:tw-hidden">
    <div class="tw-mx-auto tw-flex tw-max-w-page tw-items-center tw-justify-between tw-gap-3">
        <div class="pdp-sticky-meta">
            @if ($salePrice !== null)
                <x-web.money class="price-current" :amount="$salePrice" />
            @else
                <x-web.money class="tw-font-semibold" :amount="$product->price" />
            @endif
            @if ($product->productItems->isNotEmpty())
                <span class="pdp-sticky-size" aria-live="polite" aria-atomic="true">
                    <span class="visually-hidden">{{ __('web.size') }}: </span>
                    <span data-selected-size-value data-select-size="{{ __('web.select_size') }}">{{ __('web.select_size') }}</span>
                </span>
            @endif
        </div>
        <x-web.button variant="solid" type="button" class="js-add-to-cart" onclick="addToCart({{ $product->id }})" :disabled="$totalQuantity <= 0">
            {{ __('web.add_to_cart') }}
        </x-web.button>
    </div>
</div>

@php
    $recentPayload = [
        'id' => $product->id,
        'name' => $product->name,
        'url' => url()->current(),
        'image' => $photoUrl($gallery->first()?->images),
        'price' => trim(number_format($salePrice ?? $product->price, 2).' '.__('web.currency')),
    ];
@endphp
<script type="application/json" id="v-recent-product">@json($recentPayload)</script>

@push('scripts')
<script>
    document.querySelectorAll('[data-size-chart]').forEach(function (button) {
        button.addEventListener('click', function () {
            var dialog = document.getElementById('sizeChartModal');
            if (dialog && dialog.showModal) dialog.showModal();
        });
    });
    document.querySelectorAll('[data-size-chart-close]').forEach(function (button) {
        button.addEventListener('click', function () {
            var dialog = document.getElementById('sizeChartModal');
            if (dialog && dialog.close) dialog.close();
        });
    });

    @if (!empty($metaViewContent))
    if (typeof window.trackMeta === 'function') {
        window.trackMeta('ViewContent', @json($metaViewContent));
    }
    @endif

    document.documentElement.classList.add('pdp-js');
    document.querySelectorAll('.pdp-frame, .pdp-related .image-wrapper').forEach(function (frame) {
        var img = frame.querySelector('img');
        var done = function () { frame.classList.add('is-ready'); };
        if (!img || img.complete) done();
        else {
            img.addEventListener('load', done, { once: true });
            img.addEventListener('error', done, { once: true });
        }
    });

    function syncGallery() {
        var inputs = Array.prototype.slice.call(document.querySelectorAll('.pdp-slide'));
        var index = inputs.findIndex(function (input) { return input.checked; });
        document.querySelectorAll('.pdp-frame img.pdp-photo').forEach(function (img, i) {
            if (i === index) img.id = 'mainImage';
            else if (img.id === 'mainImage') img.removeAttribute('id');
        });
        document.querySelectorAll('.img-oneProduct-sub').forEach(function (el, i) {
            el.classList.toggle('img-selected', i === index);
        });
    }

    document.querySelectorAll('.pdp-slide').forEach(function (input) {
        input.addEventListener('change', syncGallery);
    });

    (function () {
        var stage = document.querySelector('.pdp-stage');
        if (!stage) return;
        var startX = 0;
        var startY = 0;
        stage.addEventListener('touchstart', function (event) {
            startX = event.changedTouches[0].clientX;
            startY = event.changedTouches[0].clientY;
        }, { passive: true });
        stage.addEventListener('touchend', function (event) {
            var dx = event.changedTouches[0].clientX - startX;
            var dy = event.changedTouches[0].clientY - startY;
            if (Math.abs(dx) < 42 || Math.abs(dx) < Math.abs(dy)) return;
            var rtl = document.documentElement.getAttribute('dir') === 'rtl';
            var forward = rtl ? dx > 0 : dx < 0;
            var inputs = Array.prototype.slice.call(document.querySelectorAll('.pdp-slide'));
            var index = inputs.findIndex(function (input) { return input.checked; });
            var next = inputs[forward ? index + 1 : index - 1];
            if (!next) return;
            next.checked = true;
            next.dispatchEvent(new Event('change', { bubbles: true }));
        }, { passive: true });
    })();

    function changeMainImage(img) {
        var label = img.closest ? img.closest('label') : null;
        var input = label ? document.getElementById(label.htmlFor) : null;
        if (!input) return;
        input.checked = true;
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }

    function openImage(img) {
        if (!img || !img.src) return;
        var overlay = document.createElement('div');
        overlay.className = 'pdp-lightbox';
        var largeImg = document.createElement('img');
        largeImg.src = img.src;
        largeImg.alt = img.alt || '';
        overlay.appendChild(largeImg);
        var close = function () {
            document.removeEventListener('keydown', onKey);
            if (overlay.parentNode) overlay.parentNode.removeChild(overlay);
        };
        var onKey = function (event) {
            if (event.key === 'Escape') close();
        };
        overlay.addEventListener('click', close);
        document.addEventListener('keydown', onKey);
        document.body.appendChild(overlay);
    }

    function selectedStock() {
        const sizes = document.querySelector('input[name="productItem_id"]');
        const selected = document.querySelector('input[name="productItem_id"]:checked');
        if (selected) {
            return parseInt(selected.getAttribute('data-qty'), 10) || 0;
        }
        if (sizes) {
            return 0;
        }
        const badge = document.getElementById('stock-badge');
        return parseInt(badge?.getAttribute('data-total'), 10) || 0;
    }

    function updateStockBadge() {
        const badge = document.getElementById('stock-badge');
        if (!badge) return;
        const hasSizes = document.querySelector('input[name="productItem_id"]') !== null;
        const selected = document.querySelector('input[name="productItem_id"]:checked');
        badge.classList.remove('is-low', 'is-out');
        if (hasSizes && !selected) {
            const total = parseInt(badge.getAttribute('data-total'), 10) || 0;
            if (total <= 0) {
                badge.textContent = badge.getAttribute('data-out-of-stock') || '';
                badge.classList.add('is-out');
                syncAddToCartButtons(true);
            } else {
                badge.textContent = badge.getAttribute('data-select-size') || '';
                syncAddToCartButtons(false);
            }
            syncQtyButtons();
            return;
        }
        const qty = selectedStock();
        const threshold = parseInt(badge.getAttribute('data-threshold'), 10) || 5;
        if (qty <= 0) {
            badge.textContent = badge.getAttribute('data-out-of-stock') || '';
            badge.classList.add('is-out');
            syncAddToCartButtons(true);
            syncQtyButtons();
            return;
        }
        if (qty <= threshold) {
            const template = badge.getAttribute('data-only') || 'Only :count in stock!!';
            badge.textContent = template.replace(':count', String(qty));
            badge.classList.add('is-low');
            syncAddToCartButtons(false);
            syncQtyButtons();
            return;
        }
        badge.textContent = badge.getAttribute('data-in-stock') || '';
        syncAddToCartButtons(false);
        syncQtyButtons();
    }

    function syncAddToCartButtons(outOfStock) {
        document.querySelectorAll('.js-add-to-cart').forEach(function (btn) {
            if (btn.classList.contains('is-busy')) return;
            btn.disabled = !!outOfStock;
            btn.setAttribute('aria-disabled', outOfStock ? 'true' : 'false');
        });
    }

    function maxQuantity() {
        const stock = selectedStock();
        if (stock <= 0) {
            return 0;
        }

        return Math.min(10, stock);
    }

    function syncQtyButtons() {
        const hasSizes = document.querySelector('input[name="productItem_id"]') !== null;
        const selected = document.querySelector('input[name="productItem_id"]:checked');
        const qty = parseInt(document.getElementById('quantity')?.value, 10) || 1;
        const minus = document.getElementById('qty-minus');
        const plus = document.getElementById('qty-plus');
        if (hasSizes && !selected) {
            const total = parseInt(document.getElementById('stock-badge')?.getAttribute('data-total'), 10) || 0;
            if (minus) minus.disabled = true;
            if (plus) plus.disabled = total <= 0;
            return;
        }
        const stock = selectedStock();
        const outOfStock = stock <= 0;
        const cap = maxQuantity();
        if (minus) {
            minus.disabled = outOfStock || qty <= 1;
        }
        if (plus) {
            plus.disabled = outOfStock || qty >= cap;
        }
    }

    function changeQuantity(val) {
        const hasSizes = document.querySelector('input[name="productItem_id"]') !== null;
        const selected = document.querySelector('input[name="productItem_id"]:checked');
        if (hasSizes && !selected) {
            if (val > 0) showSizeError();
            syncQtyButtons();
            return;
        }
        const stock = selectedStock();
        if (stock <= 0) {
            document.getElementById('quantity').value = 1;
            syncQtyButtons();
            if (document.activeElement && typeof document.activeElement.blur === 'function') {
                document.activeElement.blur();
            }
            return;
        }

        let qty = parseInt(document.getElementById('quantity').value, 10) || 1;
        const max = maxQuantity();
        const next = qty + val;
        if (next >= 1 && next <= max) document.getElementById('quantity').value = next;
        syncQtyButtons();
        if (document.activeElement && typeof document.activeElement.blur === 'function') {
            document.activeElement.blur();
        }
    }

    function clearSizeError() {
        var error = document.getElementById('size-error');
        var sizes = document.getElementById('pdp-sizes');
        if (error) {
            error.hidden = true;
            error.textContent = '';
        }
        if (sizes) sizes.removeAttribute('aria-invalid');
    }

    function showSizeError() {
        var error = document.getElementById('size-error');
        var sizes = document.getElementById('pdp-sizes');
        if (error) {
            error.hidden = false;
            error.textContent = @json(__('web.select_size_first'));
        }
        if (sizes) {
            sizes.setAttribute('aria-invalid', 'true');
            sizes.focus();
        }
    }

    function updateSelectedSizeSummary() {
        var target = document.querySelector('[data-selected-size-value]');
        if (!target) return;
        var selected = document.querySelector('input[name="productItem_id"]:checked');
        var label = null;
        if (selected) {
            label = selected.labels && selected.labels.length
                ? selected.labels[0]
                : document.querySelector('label[for="' + selected.id + '"]');
        }
        var value = label ? label.textContent.trim() : '';
        target.textContent = value || target.dataset.selectSize || '';
    }

    document.querySelectorAll('input[name="productItem_id"]').forEach(function (input) {
        input.addEventListener('change', function () {
            if (input.checked && !input.disabled) clearSizeError();
            const max = maxQuantity();
            const current = parseInt(document.getElementById('quantity').value, 10) || 1;
            if (max <= 0) {
                document.getElementById('quantity').value = 1;
            } else if (current > max) {
                document.getElementById('quantity').value = max;
            }
            updateStockBadge();
            updateSelectedSizeSummary();
        });
    });
    updateStockBadge();
    updateSelectedSizeSummary();
    window.addEventListener('pageshow', updateSelectedSizeSummary);

    document.querySelectorAll('#submitStars i').forEach(function (star) {
        star.addEventListener('click', function () {
            var rating = Number(star.dataset.value);
            var input = document.getElementById('ratingInput');
            if (input) input.value = rating;
            document.querySelectorAll('#submitStars i').forEach(function (icon) {
                var on = Number(icon.dataset.value) <= rating;
                icon.classList.toggle('bi-star-fill', on);
                icon.classList.toggle('bi-star', !on);
            });
        });
    });

    function setCartBusy(busy) {
        document.querySelectorAll('.js-add-to-cart').forEach(function (btn) {
            btn.classList.toggle('is-busy', busy);
            btn.setAttribute('aria-busy', busy ? 'true' : 'false');
            if (busy) {
                btn.dataset.wasDisabled = btn.disabled ? '1' : '0';
                btn.disabled = true;
                return;
            }
            btn.disabled = btn.dataset.wasDisabled === '1';
            btn.setAttribute('aria-disabled', btn.disabled ? 'true' : 'false');
        });
    }

    function addToCart(productId) {
        if (document.querySelector('.js-add-to-cart.is-busy')) {
            return;
        }

        const hasSizes = document.querySelector('input[name="productItem_id"]') !== null;
        let selectedSize = document.querySelector('input[name="productItem_id"]:checked');
        selectedSize = selectedSize ? selectedSize.value : null;
        if (hasSizes && !selectedSize) {
            showSizeError();
            if (window.vantaToast) window.vantaToast(@json(__('web.select_size_first')), 'error');
            return;
        }
        if (selectedStock() <= 0) {
            return;
        }

        setCartBusy(true);
        fetch('/cart/add', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
            body: JSON.stringify({
                product_id: productId,
                size_id: selectedSize,
                quantity: parseInt(document.getElementById('quantity').value, 10)
            })
        })
            .then(async (res) => {
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    throw new Error(data.message || @json(__('web.unable_to_add_to_cart')));
                }
                return data;
            })
            .then(data => {
                if (data.success) {
                    document.querySelectorAll('.cart-Notify, .cart-count').forEach(function (node) {
                        node.textContent = data.cartCount;
                    });
                    if (typeof window.trackMeta === 'function' && data.meta) {
                        window.trackMeta('AddToCart', data.meta);
                    }
                    if (window.vantaToast) window.vantaToast(data.message || @json(__('web.added_to_cart')), 'success');
                } else if (data.redirect) {
                    window.location.href = data.redirect;
                    return;
                } else if (window.vantaToast) {
                    window.vantaToast(data.message || @json(__('web.unable_to_add_to_cart')), 'error');
                }
                setCartBusy(false);
            })
            .catch(err => {
                setCartBusy(false);
                if (window.vantaToast) window.vantaToast(err.message || @json(__('web.unable_to_add_to_cart')), 'error');
            });
    }

    var reviewButton = document.getElementById('ajaxSubmitReview');
    if (reviewButton) {
        reviewButton.addEventListener('click', function () {
            var rating = document.getElementById('ratingInput');
            rating = rating ? rating.value : 0;
            if (rating == 0) {
                if (window.vantaToast) window.vantaToast(@json(__('web.select_rating')), 'error');
                return;
            }
            var comment = document.getElementById('commentInput');
            var body = new URLSearchParams();
            body.set('_token', "{{ csrf_token() }}");
            body.set('product_id', "{{ $product->id }}");
            body.set('rating', rating);
            body.set('comment', comment ? comment.value : '');
            fetch('/reviews', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
                body: body,
            }).then(function (response) {
                if (!response.ok) {
                    return response.json().catch(function () { return {}; }).then(function (data) {
                        throw new Error(data.message || @json(__('web.review_requires_purchase')));
                    });
                }
                location.reload();
            }).catch(function (error) {
                if (window.vantaToast) window.vantaToast(error.message, 'error');
            });
        });
    }
</script>
@endpush

</x-web.layout>
