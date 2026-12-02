<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

@php
    $isRtl = app()->getLocale() === 'ar';
@endphp

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('discount_codes.title')">
                <x-slot:under>
                    <x-admin.return-button :href="\App\Support\AdminListReturn::href('discountCodes', 'discountCodes.list', optional($model)->id)" />
                </x-slot:under>
            </x-admin.page-header>

            <x-admin.discount-tabs />

            <div class="admin-form-page">
                <div class="admin-form-shell">
                    <form id="prevent" class="admin-form" action="{{ route('discountCodes.edit', $model->id ?? null) }}" method="POST" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
                        @csrf
                        <input type="hidden" name="return" value="{{ \App\Support\AdminListReturn::fieldValue('discountCodes') }}">

                        <div class="admin-form-section">
                            <div class="admin-field">
                                <label for="code" class="form-label">{{ __('discount_codes.code') }} <x-admin.required /></label>
                                <input type="text" name="code" id="code"
                                       class="form-control admin-form-control @error('code') is-invalid @enderror"
                                       placeholder="{{ __('discount_codes.code_placeholder') }}"
                                       value="{{ old('code', $model->code ?? '') }}" required>
                                @error('code')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="admin-field">
                                <label for="discount_percentage" class="form-label">{{ __('discount_codes.discount_percentage') }} <x-admin.required /></label>
                                <input type="number" name="discount_percentage" id="discount_percentage" min="1" max="100"
                                       class="form-control admin-form-control @error('discount_percentage') is-invalid @enderror"
                                       placeholder="{{ __('discount_codes.discount_percentage_placeholder') }}"
                                       value="{{ old('discount_percentage', $model->discount_percentage ?? '') }}" required>
                                @error('discount_percentage')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="admin-field">
                                <label for="expiry_date" class="form-label">{{ __('discount_codes.expiry_date') }} <x-admin.required /></label>
                                <input type="date" name="expiry_date" id="expiry_date"
                                       class="form-control admin-form-control @error('expiry_date') is-invalid @enderror"
                                       value="{{ old('expiry_date', $model->expiry_date ?? '') }}" required>
                                @error('expiry_date')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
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
