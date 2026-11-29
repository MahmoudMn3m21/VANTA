@php $locale = app()->getLocale(); @endphp

<x-web.layout :seo="$seo ?? null" :title="__('checkout.shipping_address')">

<section id="cart-page" class="bag-page checkout-page">
    <div class="bag-wrap">
        <x-web.checkout-stepper current="details" />

        <header class="bag-head">
            <h1 class="bag-title">{{ __('checkout.shipping_address') }}</h1>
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
            @if (session('promo_code'))
                <input type="hidden" name="promo_code" value="{{ session('promo_code') }}">
            @endif
            <input type="hidden" name="saved_address_id" id="saved_address_id" value="{{ old('saved_address_id') }}">

            <div class="bag-layout">
                <div class="bag-fields">
                    @auth
                        @if (($savedAddresses ?? collect())->isNotEmpty())
                            <div>
                                <label for="saved_address" class="form-label">{{ __('checkout.select_saved_address') }}</label>
                                <select id="saved_address" class="form-select">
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
                                <label for="email" class="form-label">{{ __('checkout.email') }}</label>
                                <input type="email" name="email" id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" required>
                                @error('email')<div class="bag-error">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <label for="full_name" class="form-label">{{ __('checkout.full_name') }}</label>
                                <input type="text" name="full_name" id="full_name"
                                       class="form-control @error('full_name') is-invalid @enderror"
                                       value="{{ old('full_name') }}" required>
                                @error('full_name')<div class="bag-error">{{ $message }}</div>@enderror
                            </div>
                        @else
                            <div class="bag-span">
                                <label for="full_name" class="form-label">{{ __('checkout.full_name') }}</label>
                                <input type="text" name="full_name" id="full_name"
                                       class="form-control @error('full_name') is-invalid @enderror"
                                       value="{{ old('full_name', Auth::user()->name ?? '') }}" required>
                                @error('full_name')<div class="bag-error">{{ $message }}</div>@enderror
                            </div>
                        @endguest

                        <div class="bag-span">
                            <label for="address_line_1" class="form-label">{{ __('checkout.address_line1') }}</label>
                            <input type="text" name="address_line1" id="address_line_1"
                                   class="form-control @error('address_line1') is-invalid @enderror"
                                   value="{{ old('address_line1') }}" required>
                            @error('address_line1')<div class="bag-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="bag-span">
                            <label for="address_line_2" class="form-label">{{ __('checkout.address_line2') }}</label>
                            <input type="text" name="address_line2" id="address_line_2"
                                   class="form-control @error('address_line2') is-invalid @enderror"
                                   value="{{ old('address_line2') }}">
                            @error('address_line2')<div class="bag-error">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label for="city" class="form-label">{{ __('checkout.city') }}</label>
                            <select name="city" id="city" class="form-select @error('city') is-invalid @enderror" required>
                                <option value="" disabled {{ old('city') ? '' : 'selected' }}>{{ __('checkout.select_city') }}</option>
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
                            <label for="country" class="form-label">{{ __('checkout.country') }}</label>
                            <input type="text" name="country" id="country"
                                   class="form-control @error('country') is-invalid @enderror"
                                   value="{{ old('country') }}" required>
                            @error('country')<div class="bag-error">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label for="phone_number" class="form-label">{{ __('checkout.phone_number') }}</label>
                            <input type="text" name="phone_number" id="phone_number"
                                   class="form-control @error('phone_number') is-invalid @enderror"
                                   value="{{ old('phone_number') }}" required>
                            @error('phone_number')<div class="bag-error">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label for="promo_code" class="form-label">{{ __('checkout.promo_code') }}</label>
                            <input type="text" name="promo_code" id="promo_code"
                                   class="form-control @error('promo_code') is-invalid @enderror"
                                   value="{{ old('promo_code', session('promo_code')) }}" placeholder="{{ __('checkout.enter_promo') }}" />
                            @error('promo_code')<div class="bag-error">{{ $message }}</div>@enderror
                        </div>

                        @guest
                            <div class="bag-span">
                                <div class="bag-check">
                                    <input type="checkbox" name="create_account" value="1" id="create_account" {{ old('create_account') ? 'checked' : '' }}>
                                    <label for="create_account">{{ __('checkout.create_account_after') }}</label>
                                </div>
                            </div>
                        @endguest
                    </div>
                </div>

                <aside class="bag-summary checkout-summary-card">
                    <h2>{{ __('checkout.summary') }}</h2>
                    @foreach ($cartItems as $item)
                        @php
                            $product = $item->product ?? null;
                            $qty = $item->quantity ?? 1;
                            $unit = $product
                                ? ($product->price - ($product->price * ($product->sale ?? 0) / 100))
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
                    @if (($discountPercent ?? 0) > 0)
                        <div class="bag-row text-success">
                            <span>{{ __('checkout.discount') }} ({{ $discountPercent }}%)</span>
                            <span id="checkout-discount">- LE {{ number_format($discountAmount ?? 0, 2) }}</span>
                        </div>
                    @endif
                    <div class="bag-row">
                        <span>{{ __('checkout.delivery_fees') }}</span>
                        <span id="checkout-delivery">
                            @if (!empty($freeShippingQualifies))
                                {{ __('checkout.free_shipping') }}
                            @else
                                LE {{ number_format($deliveryFee ?? 0, 2) }}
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
                        <span>{{ __('checkout.total') }}</span>
                        <span id="checkout-total">LE {{ number_format($total, 2) }}</span>
                    </div>
                    <x-web.return-policy class="mt-3" />
                    <button type="submit" id="checkout-submit-btn">{{ __('checkout.confirm') }}</button>
                    <p class="bag-trust">{{ __('checkout.placing_hint') }}</p>
                </aside>
            </div>
        </form>
    </div>
</section>

<script>
    (function () {
        const citySelect = document.getElementById('city');
        const subtotal = {{ (float) $subtotal }};
        const discountPercent = {{ (float) ($discountPercent ?? 0) }};
        const threshold = {{ (float) ($freeShippingMin ?? 0) }};
        const freeLabel = @json(__('checkout.free_shipping'));
        const deliveryLabel = @json(__('checkout.delivery_fees'));
        const unlockedLabel = @json(__('checkout.free_shipping_unlocked'));
        const remainingTpl = @json(__('checkout.free_shipping_remaining', ['amount' => '__AMOUNT__']));
        const subtotalEl = document.getElementById('checkout-subtotal');
        const deliveryEl = document.getElementById('checkout-delivery');
        const totalEl = document.getElementById('checkout-total');
        const hintEl = document.getElementById('checkout-free-hint');
        const form = document.getElementById('checkout-order-form');
        const submitBtn = document.getElementById('checkout-submit-btn');

        function round2(n) {
            return Math.round((Number(n) + Number.EPSILON) * 100) / 100;
        }

        function format(n) {
            return 'LE ' + round2(n).toFixed(2);
        }

        function merchandise() {
            const discount = round2(subtotal * (discountPercent / 100));
            return round2(subtotal - discount);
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

        function recalc() {
            updateCityLabels();
            const base = round2(citySelect?.selectedOptions[0]?.dataset.baseFee || citySelect?.selectedOptions[0]?.dataset.fee || 0);
            const fee = qualifies() ? 0 : base;
            const total = round2(merchandise() + fee);
            if (deliveryEl) deliveryEl.textContent = fee === 0 && qualifies() ? freeLabel : format(fee);
            if (totalEl) totalEl.textContent = format(total);
            if (hintEl && threshold > 0) {
                hintEl.classList.remove('d-none');
                if (qualifies()) {
                    hintEl.classList.remove('text-muted');
                    hintEl.classList.add('text-success');
                    hintEl.textContent = unlockedLabel;
                } else {
                    hintEl.classList.remove('text-success');
                    hintEl.classList.add('text-muted');
                    hintEl.textContent = remainingTpl.replace('__AMOUNT__', round2(threshold - merchandise()).toFixed(2));
                }
            }
        }

        citySelect?.addEventListener('change', recalc);

        const draftKey = 'checkout-address-draft';
        const skipDraftRestore = @json(session()->hasOldInput());
        const draftFields = ['email', 'full_name', 'address_line_1', 'address_line_2', 'city', 'country', 'phone_number', 'promo_code', 'saved_address_id'];

        function collectDraft() {
            const data = {};
            draftFields.forEach(function (id) {
                const field = document.getElementById(id);
                if (field) data[id] = field.value;
            });
            const account = document.getElementById('create_account');
            if (account) data.create_account = account.checked;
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
                    const account = document.getElementById('create_account');
                    if (account && saved.create_account) account.checked = true;
                    recalc();
                }
            } catch (error) {}
        }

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
                recalc();
            }
        });

        form?.addEventListener('submit', function () {
            if (!submitBtn) return;
            submitBtn.disabled = true;
            submitBtn.classList.add('is-busy');
            submitBtn.textContent = @json(__('checkout.placing_order'));
        });
    })();
</script>

</x-web.layout>
