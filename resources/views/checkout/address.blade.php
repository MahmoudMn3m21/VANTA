@php $locale = app()->getLocale(); @endphp

<x-web.layout :seo="$seo ?? null" :title="__('checkout.shipping_address')">

<section id="cart-page" class="bag-page checkout-page tw-bg-vanta-bg tw-pb-20 tw-text-vanta-text">
    <div class="bag-wrap tw-mx-auto tw-w-full tw-max-w-page tw-px-5 tw-pt-8 md:tw-px-10 lg:tw-px-16">
        <x-web.checkout-stepper current="details" />

        <header class="bag-head">
            <h1 class="bag-title tw-m-0 tw-font-display tw-text-5xl tw-font-medium tw-leading-none tw-text-vanta-text md:tw-text-6xl">{{ __('checkout.shipping_address') }}</h1>
        </header>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('checkout.order') }}" method="POST" id="checkout-order-form">
            @csrf
            <input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">
            <input type="hidden" name="promo_code" id="applied_promo_code" value="{{ session('promo_code') }}">
            <input type="hidden" name="saved_address_id" id="saved_address_id" value="{{ old('saved_address_id') }}">

            <div class="bag-layout tw-grid tw-items-start tw-gap-10 lg:tw-grid-cols-[minmax(0,1.3fr)_minmax(18rem,0.7fr)] lg:tw-gap-16">
                <div class="bag-fields">
                    @auth
                        @if (($savedAddresses ?? collect())->isNotEmpty())
                            <div>
                                <label for="saved_address" class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('checkout.select_saved_address') }}</label>
                                <select id="saved_address" class="form-select tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent"">
                                    <option value="">{{ __('checkout.saved_address') }}…</option>
                                    @foreach ($savedAddresses as $address)
                                        <option value="{{ $address->id }}"
                                            data-line1="{{ $address->address_line1 }}"
                                            data-line2="{{ $address->address_line2 }}"
                                            data-city="{{ $address->city }}"
                                            data-country="{{ $address->country }}"
                                            data-phone="{{ $address->phone_number }}"
                                            {{ (string) old('saved_address_id') === (string) $address->id ? 'selected' : '' }}>
                                            {{ $address->address_line1 }}@if($address->is_default) ★@endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    @endauth

                    <div class="bag-split">
                        @guest
                            <div>
                                <label for="email" class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('checkout.email') }}</label>
                                <input type="email" name="email" id="email"
                                       class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" required>
                                @error('email')<div class="bag-error">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <label for="full_name" class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('checkout.full_name') }}</label>
                                <input type="text" name="full_name" id="full_name"
                                       class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" @error('full_name') is-invalid @enderror"
                                       value="{{ old('full_name') }}" required>
                                @error('full_name')<div class="bag-error">{{ $message }}</div>@enderror
                            </div>
                        @else
                            <div class="bag-span">
                                <label for="full_name" class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('checkout.full_name') }}</label>
                                <input type="text" name="full_name" id="full_name"
                                       class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" @error('full_name') is-invalid @enderror"
                                       value="{{ old('full_name', Auth::user()->name ?? '') }}" required>
                                @error('full_name')<div class="bag-error">{{ $message }}</div>@enderror
                            </div>
                        @endguest

                        <div class="bag-span">
                            <label for="address_line_1" class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('checkout.address_line1') }}</label>
                            <input type="text" name="address_line1" id="address_line_1"
                                   class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" @error('address_line1') is-invalid @enderror"
                                   value="{{ old('address_line1') }}" required>
                            @error('address_line1')<div class="bag-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="bag-span">
                            <label for="address_line_2" class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('checkout.address_line2') }}</label>
                            <input type="text" name="address_line2" id="address_line_2"
                                   class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" @error('address_line2') is-invalid @enderror"
                                   value="{{ old('address_line2') }}">
                            @error('address_line2')<div class="bag-error">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label for="city" class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('checkout.city') }}</label>
                            <select name="city" id="city" class="form-select tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" @error('city') is-invalid @enderror" required>
                                <option value="" {{ old('city') ? '' : 'selected' }}>{{ __('checkout.select_city') }}</option>
                                @foreach ($cities as $cityOption)
                                    <option value="{{ $cityOption->id }}"
                                        data-fee="{{ $cityOption->price }}"
                                        data-base-fee="{{ $cityOption->price }}"
                                        data-name="{{ $cityOption->name }}"
                                        {{ old('city') == $cityOption->id ? 'selected' : '' }}>
                                        @if (!empty($freeShippingQualifies))
                                            {{ $cityOption->name . ' - ' . __('checkout.free_shipping') }}
                                        @else
                                            {{ $cityOption->name . ' - ' . $cityOption->price . ' LE ' . __('checkout.delivery_fees') }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('city')<div class="bag-error">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label for="country" class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('checkout.country') }}</label>
                            <input type="text" name="country" id="country"
                                   class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" @error('country') is-invalid @enderror"
                                   value="{{ old('country') }}" required>
                            @error('country')<div class="bag-error">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label for="phone_number" class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('checkout.phone_number') }}</label>
                            <input type="text" name="phone_number" id="phone_number"
                                   class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" @error('phone_number') is-invalid @enderror"
                                   value="{{ old('phone_number') }}" required>
                            @error('phone_number')<div class="bag-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="bag-span">
                            <label for="promo_code" class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('checkout.promo_code') }}</label>
                            <div class="bag-promo" id="checkout-promo">
                                <input type="text" id="promo_code"
                                       class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" @error('promo_code') is-invalid @enderror"
                                       value="{{ old('promo_code', session('promo_code')) }}"
                                       placeholder="{{ __('checkout.enter_promo') }}"
                                       autocomplete="off" />
                                <button type="button" class="bag-text-btn" id="checkout-promo-apply">
                                    {{ __('checkout.apply_promo') }}
                                </button>
                                <button type="button" class="bag-text-btn d-none" id="checkout-promo-remove">
                                    {{ __('checkout.remove_promo') }}
                                </button>
                            </div>
                            <p id="checkout-promo-message" class="bag-note mt-2 d-none"
                               role="status" aria-live="polite"></p>
                            @error('promo_code')<div class="bag-error" id="checkout-promo-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <aside class="bag-summary checkout-summary-card tw-border tw-border-vanta-line tw-bg-vanta-raised tw-p-6 lg:tw-sticky lg:tw-top-28">
                    <h2>{{ __('checkout.summary') }}</h2>
                    @foreach ($cartItems as $item)
                        @php
                            $product = $item->product ?? null;
                            $qty = $item->quantity ?? 1;
                            $unit = $product
                                ? $product->discountedUnitPrice()
                                : 0;
                        @endphp
                        @if ($product)
                            <div class="bag-row">
                                <span>{{ $product->name }} × {{ $qty }}</span>
                                <span>LE {{ number_format($unit * $qty, 2) }}</span>
                            </div>
                        @endif
                    @endforeach
                    <div class="bag-row">
                        <span>{{ __('checkout.subtotal') }}</span>
                        <span id="checkout-subtotal">LE {{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="bag-row text-success {{ ($discountPercent ?? 0) > 0 ? '' : 'd-none' }}" id="checkout-discount-row">
                        <span id="checkout-discount-label">{{ __('checkout.discount') }} ({{ (float) ($discountPercent ?? 0) }}%)</span>
                        <span id="checkout-discount">- LE {{ number_format($discountAmount ?? 0, 2) }}</span>
                    </div>
                    <div class="bag-row">
                        <span>{{ __('checkout.delivery_fees') }}</span>
                        <span id="checkout-delivery">
                            @if (!empty($freeShippingQualifies))
                                {{ __('checkout.free_shipping') }}
                            @elseif (old('city'))
                                LE {{ number_format($deliveryFee ?? 0, 2) }}
                            @else
                                {{ __('checkout.select_city') }}
                            @endif
                        </span>
                    </div>
                    <p id="checkout-free-hint" class="bag-note {{ !empty($freeShippingMin) ? '' : 'd-none' }} {{ !empty($freeShippingQualifies) ? 'text-success' : '' }}">
                        @if (!empty($freeShippingQualifies))
                            {{ __('checkout.free_shipping_unlocked') }}
                        @elseif (!empty($freeShippingMin))
                            {{ __('checkout.free_shipping_remaining', ['amount' => number_format($freeShippingRemaining ?? 0, 2)]) }}
                        @endif
                    </p>
                    <div class="bag-row bag-total">
                        <span id="checkout-total-label">
                            @if (!empty($freeShippingQualifies) || old('city'))
                                {{ __('checkout.total') }}
                            @else
                                {{ __('checkout.total_before_delivery') }}
                            @endif
                        </span>
                        <span id="checkout-total">LE {{ number_format($total, 2) }}</span>
                    </div>
                    <p id="checkout-total-note" class="bag-note mt-2 {{ (!empty($freeShippingQualifies) || old('city')) ? 'd-none' : '' }}">{{ __('checkout.total_after_city') }}</p>
                    <p class="bag-note tw-mt-4 tw-border tw-border-vanta-line tw-px-3 tw-py-3 tw-font-sans tw-text-sm tw-text-vanta-text">{{ __('checkout.cash_on_delivery') }}</p>
                    <x-web.return-policy class="mt-3" />
                    <button type="submit" id="checkout-submit-btn" class="tw-mt-6 tw-inline-flex tw-min-h-12 tw-w-full tw-items-center tw-justify-center tw-border-0 tw-bg-vanta-text tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.16em] tw-text-vanta-bg disabled:tw-opacity-40 rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('checkout.confirm') }}</button>
                    <p class="bag-trust">{{ __('checkout.placing_hint') }}</p>
                </aside>
            </div>
        </form>
    </div>
</section>

<script>
    (function () {
        const citySelect = document.getElementById('city');
        let subtotal = {{ (float) $subtotal }};
        let discountPercent = {{ (float) ($discountPercent ?? 0) }};
        let discountAmount = {{ (float) ($discountAmount ?? 0) }};
        let threshold = {{ (float) ($freeShippingMin ?? 0) }};
        const freeLabel = @json(__('checkout.free_shipping'));
        const selectCityLabel = @json(__('checkout.select_city'));
        const totalLabelText = @json(__('checkout.total'));
        const provisionalLabel = @json(__('checkout.total_before_delivery'));
        const deliveryLabel = @json(__('checkout.delivery_fees'));
        const unlockedLabel = @json(__('checkout.free_shipping_unlocked'));
        const remainingTpl = @json(__('checkout.free_shipping_remaining', ['amount' => '__AMOUNT__']));
        const subtotalEl = document.getElementById('checkout-subtotal');
        const deliveryEl = document.getElementById('checkout-delivery');
        const totalEl = document.getElementById('checkout-total');
        const totalLabelEl = document.getElementById('checkout-total-label');
        const totalNoteEl = document.getElementById('checkout-total-note');
        const hintEl = document.getElementById('checkout-free-hint');
        const form = document.getElementById('checkout-order-form');
        const submitBtn = document.getElementById('checkout-submit-btn');
        const discountLabel = @json(__('checkout.discount'));
        const promoUrl = @json(route('checkout.promo'));
        const promoCheckingLabel = @json(__('checkout.promo_checking'));
        const promoEnterLabel = @json(__('checkout.promo_enter_code'));
        const promoFailedLabel = @json(__('checkout.promo_apply_failed'));
        const promoSessionExpiredLabel = @json(__('checkout.promo_session_expired'));
        const promoTooManyLabel = @json(__('checkout.promo_too_many'));
        const PROMO_TIMEOUT_MS = 10000;
        const promoInput = document.getElementById('promo_code');
        const appliedPromoInput = document.getElementById('applied_promo_code');
        const promoApplyBtn = document.getElementById('checkout-promo-apply');
        const promoRemoveBtn = document.getElementById('checkout-promo-remove');
        const promoMessageEl = document.getElementById('checkout-promo-message');
        const promoErrorEl = document.getElementById('checkout-promo-error');
        const discountRow = document.getElementById('checkout-discount-row');
        const discountLabelEl = document.getElementById('checkout-discount-label');
        const discountValueEl = document.getElementById('checkout-discount');
        const csrfToken = form ? (form.querySelector('input[name="_token"]')?.value || '') : '';
        let appliedCode = @json(($discountPercent ?? 0) > 0 ? session('promo_code') : null);

        function round2(n) {
            return Math.round((Number(n) + Number.EPSILON) * 100) / 100;
        }

        function format(n) {
            return 'LE ' + round2(n).toFixed(2);
        }

        function merchandise() {
            return round2(subtotal - discountAmount);
        }

        function qualifies() {
            return threshold > 0 && merchandise() >= threshold;
        }

        function updateCityLabels() {
            if (!citySelect) return;
            const free = qualifies();
            citySelect.querySelectorAll('option[data-name]').forEach(function (opt) {
                const name = opt.dataset.name;
                const base = round2(opt.dataset.baseFee || opt.dataset.fee || 0);
                opt.textContent = free
                    ? (name + ' - ' + freeLabel)
                    : (name + ' - ' + base + ' LE ' + deliveryLabel);
            });
        }

        function selectedCity() {
            const option = citySelect?.selectedOptions[0];
            if (!option || option.value === '') {
                return null;
            }

            return option;
        }

        function recalc() {
            updateCityLabels();
            const option = selectedCity();
            const goods = merchandise();
            const pendingDelivery = !option && !qualifies();
            let fee = 0;
            if (totalLabelEl) totalLabelEl.textContent = pendingDelivery ? provisionalLabel : totalLabelText;
            if (totalNoteEl) totalNoteEl.classList.toggle('d-none', !pendingDelivery);
            if (!option) {
                if (deliveryEl) deliveryEl.textContent = qualifies() ? freeLabel : selectCityLabel;
            } else {
                fee = qualifies() ? 0 : round2(option.dataset.baseFee || option.dataset.fee || 0);
                if (deliveryEl) deliveryEl.textContent = fee === 0 && qualifies() ? freeLabel : format(fee);
            }
            if (totalEl) totalEl.textContent = format(round2(goods + fee));
            if (hintEl && threshold > 0) {
                hintEl.classList.remove('d-none');
                if (qualifies()) {
                    hintEl.classList.remove('text-muted');
                    hintEl.classList.add('text-success');
                    hintEl.textContent = unlockedLabel;
                } else {
                    hintEl.classList.remove('text-success');
                    hintEl.classList.add('text-muted');
                    hintEl.textContent = remainingTpl.replace('__AMOUNT__', round2(threshold - goods).toFixed(2));
                }
            }
        }

        citySelect?.addEventListener('change', recalc);

        let promoBusy = false;
        let promoSequence = 0;
        let promoController = null;

        function clearServerPromoError() {
            if (promoErrorEl) promoErrorEl.classList.add('d-none');
            if (promoInput) promoInput.classList.remove('is-invalid');
        }

        function setCheckoutSubmitLocked(locked) {
            if (!submitBtn) return;

            if (locked) {
                if (submitBtn.dataset.promoLocked === undefined) {
                    submitBtn.dataset.promoLocked = submitBtn.disabled ? '1' : '0';
                }
                submitBtn.disabled = true;

                return;
            }

            const wasDisabled = submitBtn.dataset.promoLocked === '1';
            delete submitBtn.dataset.promoLocked;
            submitBtn.disabled = wasDisabled;
        }

        function setPromoBusy(busy) {
            promoBusy = busy;
            if (promoApplyBtn) {
                promoApplyBtn.disabled = busy;
                promoApplyBtn.setAttribute('aria-busy', busy ? 'true' : 'false');
            }
            if (promoRemoveBtn) promoRemoveBtn.disabled = busy;
            setCheckoutSubmitLocked(busy);
        }

        function setPromoMessage(text, state) {
            if (!promoMessageEl) return;
            promoMessageEl.textContent = text || '';
            promoMessageEl.classList.toggle('d-none', !text);
            promoMessageEl.classList.remove('text-danger', 'text-success');
            if (text && state === 'error') promoMessageEl.classList.add('text-danger');
            if (text && state === 'success') promoMessageEl.classList.add('text-success');
        }

        function hasPromo() {
            return discountAmount > 0 && discountPercent > 0 && !!appliedCode;
        }

        function renderPromoState() {
            const active = hasPromo();
            if (discountRow) discountRow.classList.toggle('d-none', !active);
            if (discountLabelEl) {
                discountLabelEl.textContent = discountLabel + ' (' + round2(discountPercent) + '%)';
            }
            if (discountValueEl) {
                discountValueEl.textContent = '- LE ' + round2(discountAmount).toFixed(2);
            }
            if (promoRemoveBtn) promoRemoveBtn.classList.toggle('d-none', !active);
            if (appliedPromoInput) appliedPromoInput.value = active ? appliedCode : '';
        }

        function adoptPromoState(data) {
            if (!data) return;
            subtotal = round2(data.subtotal ?? subtotal);
            discountPercent = round2(data.discount_percent ?? 0);
            discountAmount = round2(data.discount_amount ?? 0);
            appliedCode = data.code || null;
            if (data.free_shipping) {
                threshold = round2(data.free_shipping.threshold ?? threshold);
            }
            renderPromoState();
            recalc();
        }

        async function requestPromo(code) {
            if (promoBusy) return;

            const sequence = ++promoSequence;
            const controller = new AbortController();
            promoController = controller;

            setPromoBusy(true);
            setPromoMessage(promoCheckingLabel, 'muted');

            let payload = null;
            let status = 0;
            let timedOut = false;
            const timeoutId = window.setTimeout(function () {
                timedOut = true;
                controller.abort();
            }, PROMO_TIMEOUT_MS);

            try {
                const response = await fetch(promoUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        promo_code: code,
                        city: citySelect && citySelect.value !== '' ? citySelect.value : null,
                    }),
                    signal: controller.signal,
                });

                status = response.status;

                try {
                    payload = await response.json();
                } catch (error) {
                    payload = null;
                }
            } catch (error) {
                payload = null;
            } finally {
                window.clearTimeout(timeoutId);
            }

            if (sequence !== promoSequence) return;

            promoController = null;
            setPromoBusy(false);

            if (timedOut) {
                setPromoMessage(promoFailedLabel, 'error');
                return;
            }

            if (status === 419) {
                setPromoMessage(promoSessionExpiredLabel, 'error');
                return;
            }

            if (status === 429) {
                setPromoMessage(promoTooManyLabel, 'error');
                return;
            }

            if (payload && payload.errors) {
                const first = Object.values(payload.errors)[0];
                setPromoMessage(Array.isArray(first) ? first[0] : String(first), 'error');
                return;
            }

            if (!payload || typeof payload.ok !== 'boolean') {
                setPromoMessage(promoFailedLabel, 'error');
                return;
            }

            if (payload.ok && payload.state_valid) adoptPromoState(payload);

            if (payload.ok) {
                if (promoInput) promoInput.value = payload.code || '';
                clearServerPromoError();
                setPromoMessage(payload.message || '', 'success');
                saveDraft();
                return;
            }

            setPromoMessage(payload.message || promoFailedLabel, 'error');
        }

        promoApplyBtn?.addEventListener('click', function () {
            const code = (promoInput?.value || '').trim();
            if (code === '') {
                setPromoMessage(promoEnterLabel, 'error');
                promoInput?.focus();
                return;
            }
            requestPromo(code);
        });

        promoRemoveBtn?.addEventListener('click', function () {
            if (promoInput) promoInput.value = '';
            requestPromo('');
        });

        promoInput?.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                promoApplyBtn?.click();
            }
        });

        promoInput?.addEventListener('input', function () {
            clearServerPromoError();
            setPromoMessage('', '');
        });

        const draftKey = 'checkout-address-draft';
        const skipDraftRestore = @json(session()->hasOldInput());
        const draftFields = ['email', 'full_name', 'address_line_1', 'address_line_2', 'city', 'country', 'phone_number', 'saved_address_id'];

        function collectDraft() {
            const data = {};
            draftFields.forEach(function (id) {
                const field = document.getElementById(id);
                if (field) data[id] = field.value;
            });
            const savedAddress = document.getElementById('saved_address');
            if (savedAddress) data.saved_address = savedAddress.value;
            return data;
        }

        function saveDraft() {
            sessionStorage.setItem(draftKey, JSON.stringify(collectDraft()));
        }

        if (!skipDraftRestore) {
            try {
                const saved = JSON.parse(sessionStorage.getItem(draftKey) || 'null');
                if (saved) {
                    draftFields.forEach(function (id) {
                        const field = document.getElementById(id);
                        if (!field || saved[id] == null || saved[id] === '') return;
                        field.value = saved[id];
                    });
                    const savedAddress = document.getElementById('saved_address');
                    if (savedAddress && saved.saved_address) savedAddress.value = saved.saved_address;
                }
            } catch (error) {}
        }

        if (promoInput) promoInput.value = appliedCode || '';

        renderPromoState();
        recalc();

        form?.addEventListener('input', saveDraft);
        form?.addEventListener('change', saveDraft);

        const savedSelect = document.getElementById('saved_address');
        const savedIdInput = document.getElementById('saved_address_id');
        savedSelect?.addEventListener('change', () => {
            const opt = savedSelect.selectedOptions[0];
            if (!opt || !opt.value) {
                if (savedIdInput) savedIdInput.value = '';
                return;
            }
            if (savedIdInput) savedIdInput.value = opt.value;
            document.getElementById('address_line_1').value = opt.dataset.line1 || '';
            document.getElementById('address_line_2').value = opt.dataset.line2 || '';
            document.getElementById('country').value = opt.dataset.country || '';
            document.getElementById('phone_number').value = opt.dataset.phone || '';
            if (opt.dataset.city && citySelect) {
                citySelect.value = opt.dataset.city;
            }
            recalc();
        });

        form?.addEventListener('submit', function (event) {
            if (promoBusy) {
                event.preventDefault();
                return;
            }

            if (!submitBtn) return;
            submitBtn.disabled = true;
            submitBtn.classList.add('is-busy');
            submitBtn.textContent = @json(__('checkout.placing_order'));
        });
    })();
</script>

</x-web.layout>
