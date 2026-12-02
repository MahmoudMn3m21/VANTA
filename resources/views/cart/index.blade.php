@php
    $locale = app()->getLocale();

    // Guarded: a Blade view may be rendered more than once per PHP process
    // (notably in feature tests), and redeclaring these helpers is fatal.
    if (! function_exists('getProductFromCartItem')) {
        function getProductFromCartItem($item)
        {
            if ($item instanceof \App\Models\shoppingCart) {
                return $item->product;
            } elseif (is_array($item)) {
                return \App\Models\products::find($item['product_id']);
            } elseif (is_object($item)) {
                return \App\Models\products::find($item->product->id ?? null);
            }

            return null;
        }

        function getProductItemSize($item) {
            $sizeId = is_array($item) ? ($item['size_id'] ?? null) : ($item->size_id ?? null);
            $productItem = \App\Models\productItems::find($sizeId);
            return $productItem?->size ?? '-';
        }

        function getCartQuantity($item) {
            return $item instanceof \App\Models\shoppingCart
                ? $item->quantity
                : ($item->quantity ?? 1);
        }

        function getCartStock($item) {
            if ($item instanceof \App\Models\shoppingCart) {
                return max(0, (int) ($item->productItems->quantity ?? 0));
            }

            $sizeId = is_array($item) ? ($item['size_id'] ?? null) : ($item->size_id ?? null);
            $productItem = \App\Models\productItems::find($sizeId);

            return max(0, (int) ($productItem->quantity ?? 0));
        }

        function getCartItemPrice($product, $quantity) {
            return $product->discountedUnitPrice() * $quantity;
        }
    }

    $isGuestCart = ! auth()->check();
@endphp

<x-web.layout :seo="$seo ?? null" :title="__('cart.title')">

<section id="cart-page" class="bag-page tw-bg-vanta-bg tw-pb-20 tw-text-vanta-text">
    <div class="bag-wrap tw-mx-auto tw-w-full tw-max-w-page tw-px-5 tw-pt-8 md:tw-px-10 lg:tw-px-16">
        <x-web.checkout-stepper current="cart" />

        @php $hasUnavailable = $cartItems->contains(fn ($item) => ! empty($item->isUnavailable)); @endphp

        @if ($isGuestCart && count($cartItems) > 0)
            <div class="bag-guest">
                {{ __('cart.guest_cart_hint') }}
                <a href="{{ route('login') }}">{{ __('cart.login_to_save') }}</a>
            </div>
        @endif

        @if ($hasUnavailable)
            <p class="bag-unavailable">{{ __('cart.unavailable_checkout') }}</p>
        @endif

        <header class="bag-head">
            @if (count($cartItems) > 0)
                <h1 class="bag-title tw-m-0 tw-font-display tw-text-5xl tw-font-medium tw-leading-none tw-text-vanta-text md:tw-text-6xl">{{ __('cart.your_cart') }}</h1>
                <p class="bag-count tw-mt-3 tw-font-sans tw-text-kicker tw-uppercase tw-text-vanta-muted rtl:tw-normal-case rtl:tw-text-sm rtl:tw-tracking-normal">{{ $purchasableCount ?? 0 }} {{ __('cart.items') }}</p>
            @else
                <div class="bag-empty">
                    <h1 class="bag-title tw-m-0 tw-font-display tw-text-5xl tw-font-medium tw-leading-none tw-text-vanta-text">{{ __('cart.empty') }}</h1>
                    <p class="bag-lead tw-mt-4 tw-max-w-md tw-font-sans tw-text-sm tw-leading-7 tw-text-vanta-muted">{{ __('cart.empty_cta') }}</p>
                    <a href="{{ route('product.List') }}" class="bag-primary tw-mt-6 tw-inline-flex tw-min-h-12 tw-items-center tw-justify-center tw-border tw-border-vanta-text tw-px-8 tw-font-sans tw-text-kicker tw-uppercase tw-text-vanta-text tw-no-underline hover:tw-bg-vanta-text hover:tw-text-vanta-bg rtl:tw-normal-case rtl:tw-text-sm rtl:tw-tracking-normal">{{ __('web.shop_now') }}</a>
                </div>
            @endif
        </header>

        <div class="bag-layout tw-grid tw-items-start tw-gap-10 lg:tw-grid-cols-[minmax(0,1.4fr)_minmax(18rem,0.7fr)] lg:tw-gap-16">
            <div>
                @foreach ($cartItems as $key => $item)
                    @php
                        $isGuestItem = !($item instanceof \App\Models\shoppingCart);
                        $unavailable = ! empty($item->isUnavailable);
                        $product = getProductFromCartItem($item);
                        $quantity = getCartQuantity($item);
                        $stock = $unavailable ? 0 : getCartStock($item);
                        $priceTotal = $product ? getCartItemPrice($product, $quantity) : 0;
                        $size = getProductItemSize($item);
                        $meta = collect([
                            filled($product->color ?? null) ? __('cart.color').': '.$product->color : null,
                            $size !== '-' ? __('cart.size').': '.$size : null,
                        ])->filter()->implode(' · ');
                        $lineName = $product->name ?? ($item->name ?? __('cart.unavailable'));
                    @endphp
                    <article class="bag-line tw-grid tw-grid-cols-[6.5rem_1fr] tw-gap-4 tw-border-b tw-border-vanta-line tw-py-6 sm:tw-grid-cols-[8rem_1fr] {{ $unavailable ? 'is-unavailable tw-opacity-60' : '' }}">
                        <div class="bag-photo tw-aspect-[3/4] tw-overflow-hidden tw-bg-vanta-photo">
                            @if ($product)
                                <x-branding.product-image :product="$product" />
                            @endif
                        </div>
                        <div>
                            <div class="bag-line-top">
                                <div>
                                    <h2 class="bag-name tw-m-0 tw-font-display tw-text-2xl tw-font-medium tw-text-vanta-text">{{ $lineName }}</h2>
                                    @if ($meta !== '')
                                        <p class="bag-meta">{{ $meta }}</p>
                                    @endif
                                    @if ($unavailable)
                                        <p class="bag-unavailable">{{ __('cart.unavailable') }}</p>
                                    @endif
                                </div>
                                @if ($product && ! $unavailable)
                                    <p class="bag-price">LE {{ number_format($priceTotal, 2) }}</p>
                                @endif
                            </div>
                            <div class="bag-line-actions tw-mt-4 tw-flex tw-flex-wrap tw-items-center tw-gap-4">
                                @if ($unavailable)
                                    @if (!$isGuestItem)
                                        <form action="{{ route('cart.delete', $item->id) }}" method="POST" class="cart-delete-form" data-storefront-confirm="{{ __('cart.remove_confirm') }}" data-storefront-confirm-danger>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bag-remove tw-border-0 tw-bg-transparent tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted tw-underline rtl:tw-normal-case rtl:tw-tracking-normal" aria-label="{{ __('cart.delete') }}">{{ __('cart.delete') }}</button>
                                        </form>
                                    @else
                                        <form action="{{ route('cart.guest.delete', $item->key) }}" method="POST" class="cart-delete-form" data-storefront-confirm="{{ __('cart.remove_confirm') }}" data-storefront-confirm-danger>
                                            @csrf
                                            <button type="submit" class="bag-remove tw-border-0 tw-bg-transparent tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted tw-underline rtl:tw-normal-case rtl:tw-tracking-normal" aria-label="{{ __('cart.delete') }}">{{ __('cart.delete') }}</button>
                                        </form>
                                    @endif
                                @elseif (!$isGuestItem)
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="qty-update-form tw-inline-flex tw-items-center tw-border tw-border-vanta-line">
                                        @csrf
                                        <button type="button" class="cart-qty-btn qty-minus tw-h-11 tw-w-11 tw-border-0 tw-bg-transparent tw-text-vanta-text" data-target="qty-{{ $item->id }}" aria-label="-">−</button>
                                        <input type="number" name="quantity" id="qty-{{ $item->id }}" class="tw-h-11 tw-w-12 tw-border-0 tw-bg-transparent tw-text-center tw-text-vanta-text" value="{{ $quantity }}" min="1" max="{{ $stock }}" data-stock-message="{{ __('cart.stock_limit', ['count' => $stock]) }}">
                                        <button type="button" class="cart-qty-btn qty-plus tw-h-11 tw-w-11 tw-border-0 tw-bg-transparent tw-text-vanta-text" data-target="qty-{{ $item->id }}" aria-label="+">+</button>
                                        <button type="submit" class="bag-update tw-border-0 tw-bg-transparent tw-px-3 tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-accent rtl:tw-normal-case rtl:tw-tracking-normal" formnovalidate>{{ __('cart.update') }}</button>
                                    </form>
                                    <form action="{{ route('cart.delete', $item->id) }}" method="POST" class="cart-delete-form" data-storefront-confirm="{{ __('cart.remove_confirm') }}" data-storefront-confirm-danger>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bag-remove tw-border-0 tw-bg-transparent tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted tw-underline rtl:tw-normal-case rtl:tw-tracking-normal" aria-label="{{ __('cart.delete') }}">{{ __('cart.delete') }}</button>
                                    </form>
                                @else
                                    <form action="{{ route('cart.guest.update', $item->key) }}" method="POST" class="qty-update-form tw-inline-flex tw-items-center tw-border tw-border-vanta-line">
                                        @csrf
                                        <button type="button" class="cart-qty-btn qty-minus tw-h-11 tw-w-11 tw-border-0 tw-bg-transparent tw-text-vanta-text" data-target="qty-g-{{ $loop->index }}" aria-label="-">−</button>
                                        <input type="number" name="quantity" id="qty-g-{{ $loop->index }}" class="tw-h-11 tw-w-12 tw-border-0 tw-bg-transparent tw-text-center tw-text-vanta-text" value="{{ $quantity }}" min="1" max="{{ $stock }}" data-stock-message="{{ __('cart.stock_limit', ['count' => $stock]) }}">
                                        <button type="button" class="cart-qty-btn qty-plus tw-h-11 tw-w-11 tw-border-0 tw-bg-transparent tw-text-vanta-text" data-target="qty-g-{{ $loop->index }}" aria-label="+">+</button>
                                        <button type="submit" class="bag-update tw-border-0 tw-bg-transparent tw-px-3 tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-accent rtl:tw-normal-case rtl:tw-tracking-normal" formnovalidate>{{ __('cart.update') }}</button>
                                    </form>
                                    <form action="{{ route('cart.guest.delete', $item->key) }}" method="POST" class="cart-delete-form" data-storefront-confirm="{{ __('cart.remove_confirm') }}" data-storefront-confirm-danger>
                                        @csrf
                                        <button type="submit" class="bag-remove tw-border-0 tw-bg-transparent tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted tw-underline rtl:tw-normal-case rtl:tw-tracking-normal" aria-label="{{ __('cart.delete') }}">{{ __('cart.delete') }}</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach

                @if (count($cartItems) === 0 && ($featuredProducts ?? collect())->isNotEmpty())
                    <div class="bag-related">
                        <div class="bag-related-grid">
                            @foreach ($featuredProducts as $product)
                                <x-web.product-card :product="$product" />
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            @if ($total > 0 || $hasUnavailable)
                <aside class="bag-summary tw-border tw-border-vanta-line tw-bg-vanta-raised tw-p-6 lg:tw-sticky lg:tw-top-28">
                    <h2>{{ __('cart.summary') }}</h2>
                    <form action="{{ route('cart.promo') }}" method="POST">
                        @csrf
                        <label class="bag-kicker" for="cart-promo">{{ __('cart.promo_code') }}</label>
                        <div class="bag-promo">
                            <input type="text" id="cart-promo" name="promo_code" value="{{ $appliedPromo ?? '' }}" placeholder="{{ __('checkout.enter_promo') }}">
                            <button type="submit">{{ __('cart.apply_promo') }}</button>
                        </div>
                    </form>
                    <div class="bag-row">
                        <span>{{ __('cart.subtotal') }}</span>
                        <span>LE {{ number_format($subtotal, 2) }}</span>
                    </div>
                    @if (($discountPercent ?? 0) > 0)
                        <div class="bag-row text-success">
                            <span>{{ __('checkout.discount') }} ({{ $discountPercent }}%)</span>
                            <span>- LE {{ number_format($discountAmount ?? 0, 2) }}</span>
                        </div>
                    @endif
                    @if (!empty($freeShippingMin))
                        <p class="bag-note {{ !empty($freeShippingQualifies) ? 'text-success' : '' }}">
                            @if (!empty($freeShippingQualifies))
                                {{ __('cart.free_shipping_unlocked') }}
                            @else
                                {{ __('cart.free_shipping_remaining', ['amount' => number_format($freeShippingRemaining ?? 0, 2)]) }}
                            @endif
                        </p>
                    @endif
                    <div class="bag-row bag-total">
                        <span>{{ !empty($freeShippingQualifies) ? __('cart.total') : __('checkout.total_before_delivery') }}</span>
                        <span>LE {{ number_format($total, 2) }}</span>
                    </div>
                    @if (empty($freeShippingQualifies))
                        <p class="bag-note">{{ __('checkout.total_after_city') }}</p>
                    @endif
                    @if ($hasUnavailable)
                        <p class="bag-unavailable">{{ __('cart.unavailable_checkout') }}</p>
                    @else
                        <a href="{{ route('checkout') }}" class="bag-primary tw-mt-6 tw-flex tw-min-h-12 tw-items-center tw-justify-center tw-bg-vanta-text tw-font-sans tw-text-kicker tw-uppercase tw-text-vanta-bg tw-no-underline rtl:tw-normal-case rtl:tw-text-sm rtl:tw-tracking-normal">{{ __('cart.checkout') }}</a>
                    @endif
                    <p class="bag-trust">{{ __('cart.trust_line') }}</p>
                </aside>
            @endif
        </div>

        <x-web.return-policy class="mt-4" tone="inverse" />
    </div>
</section>

@push('scripts')
<script>
    document.querySelectorAll('.qty-update-form').forEach(function (form) {
        const input = form.querySelector('input[name="quantity"]');
        if (!input) return;
        const max = parseInt(input.getAttribute('max'), 10);
        const message = input.getAttribute('data-stock-message') || '';

        function warnStock() {
            if (window.toastr && message) toastr.error(message);
        }

        function clamp(showWarning) {
            let value = parseInt(input.value, 10) || 1;
            if (value < 1) value = 1;
            if (Number.isFinite(max) && value > max) {
                value = Math.max(1, max);
                if (showWarning) warnStock();
            }
            input.value = value;
        }

        form.querySelectorAll('.qty-minus, .qty-plus').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const value = parseInt(input.value, 10) || 1;
                if (btn.classList.contains('qty-plus')) {
                    if (Number.isFinite(max) && value >= max) {
                        input.value = Math.max(1, max);
                        warnStock();
                        return;
                    }
                    input.value = value + 1;
                    return;
                }
                input.value = Math.max(1, value - 1);
            });
        });

        input.addEventListener('change', function () {
            clamp(true);
        });
        form.addEventListener('submit', function () {
            clamp(parseInt(input.value, 10) > max);
        });
    });

    document.querySelectorAll('.cart-delete-form').forEach(function (form) {
        form.addEventListener('submit', function () {
            var line = form.closest('.bag-line');
            if (line && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                line.classList.add('is-leaving');
            }
        });
    });
</script>
@endpush

</x-web.layout>
