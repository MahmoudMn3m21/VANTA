<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

@php
    $isRtl = app()->getLocale() === 'ar';
    $enabled = (float) ($settings->free_shipping_min_amount ?? 0) > 0;
    $amountValue = old('free_shipping_min_amount', $enabled ? $settings->free_shipping_min_amount : '');
@endphp

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('discount_codes.free_shipping_title')">
                <x-slot:under>
                    <x-admin.return-button :href="\App\Support\AdminListReturn::href('discountCodes', 'discountCodes.list')" />
                </x-slot:under>
            </x-admin.page-header>

            <x-admin.discount-tabs />

            @if (session('success'))
                <div class="admin-form-flash is-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="admin-form-flash is-danger">{{ session('error') }}</div>
            @endif

            <div class="admin-form-page is-compact">
                <div class="admin-form-shell">
                    <form class="admin-form" action="{{ route('discountCodes.freeShipping.update') }}" method="POST" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
                        @csrf

                        <div class="admin-form-section">
                            <div class="admin-form-section-head">
                                <div>
                                    <h2 class="admin-form-section-title">{{ __('discount_codes.free_shipping_heading') }}</h2>
                                    <p class="admin-form-section-desc">{{ __('discount_codes.free_shipping_intro') }}</p>
                                </div>
                                <span class="admin-form-status {{ $enabled ? 'is-on' : '' }}">
                                    {{ $enabled ? __('discount_codes.free_shipping_enabled') : __('discount_codes.free_shipping_disabled') }}
                                </span>
                            </div>

                            <div class="admin-field">
                                <label for="free_shipping_min_amount" class="form-label">
                                    {{ __('discount_codes.free_shipping_amount') }}
                                    <span class="admin-field-optional">{{ __('table.optional') }}</span>
                                </label>
                                <div class="input-group">
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           name="free_shipping_min_amount"
                                           id="free_shipping_min_amount"
                                           class="form-control admin-form-control @error('free_shipping_min_amount') is-invalid @enderror"
                                           value="{{ $amountValue }}"
                                           placeholder="0">
                                    <span class="input-group-text">LE</span>
                                </div>
                                @error('free_shipping_min_amount')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                                <p class="admin-field-hint">{{ __('discount_codes.free_shipping_hint') }}</p>
                            </div>
                        </div>

                        <div class="admin-form-actions">
                            <button type="submit" class="admin-btn-primary">{{ __('discount_codes.submit') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<x-admin.footer />
