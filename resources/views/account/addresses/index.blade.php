<x-account.layout :title="__('account.addresses')">
    <p class="text-muted mb-4">{{ __('account.addresses_hint') }}</p>

    <div class="account-card tw-mb-8 tw-border tw-border-vanta-line tw-bg-vanta-raised">
        <div class="card-header py-3 px-4">{{ __('account.add_address') }}</div>
        <div class="card-body p-4">
            <form action="{{ route('account.addresses.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('account.address_line1') }}</label>
                    <input type="text" name="address_line1" class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" value="{{ old('address_line1') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('account.address_line2') }}</label>
                    <input type="text" name="address_line2" class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" value="{{ old('address_line2') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('account.city') }}</label>
                    <select name="city" class="form-select tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" required>
                        <option value="" disabled {{ old('city') ? '' : 'selected' }}>{{ __('checkout.select_city') }}</option>
                        @foreach ($cities as $cityOption)
                            <option value="{{ $cityOption->id }}" {{ (string) old('city') === (string) $cityOption->id ? 'selected' : '' }}>
                                {{ $cityOption->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('account.state') }}</label>
                    <input type="text" name="state" class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" value="{{ old('state') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('account.postal_code') }}</label>
                    <input type="text" name="postal_code" class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" value="{{ old('postal_code') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('account.country') }}</label>
                    <input type="text" name="country" class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" value="{{ old('country', 'Egypt') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('account.phone') }}</label>
                    <input type="text" name="phone_number" class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" value="{{ old('phone_number') }}" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-dark">{{ __('account.save_address') }}</button>
                </div>
            </form>
        </div>
    </div>

    @if ($addresses->isEmpty())
        <div class="account-card account-empty tw-border tw-border-vanta-line tw-px-6 tw-py-12 tw-text-center tw-text-vanta-muted">
            <i class="fa-solid fa-location-dot d-block"></i>
            <p class="mb-0">{{ __('account.no_addresses') }}</p>
        </div>
    @else
        <div class="row g-3">
            @foreach ($addresses as $address)
                <div class="col-md-6">
                    <div class="account-card tw-h-full tw-border tw-border-vanta-line tw-bg-vanta-raised tw-p-5">
                        <div class="card-body p-4">
                            @if ($address->is_default)
                                <span class="account-default-badge">{{ __('account.default_address') }}</span>
                            @endif
                            <p class="mb-1 fw-semibold">{{ $address->address_line1 }}</p>
                            @if ($address->address_line2)
                                <p class="mb-1 text-muted small">{{ $address->address_line2 }}</p>
                            @endif
                            <p class="mb-1 small">{{ $address->cityName() }} {{ $address->postal_code }}</p>
                            <p class="mb-3 small">{{ $address->country }}</p>
                            <p class="mb-3 small"><i class="fa-solid fa-phone me-1"></i>{{ $address->phone_number }}</p>

                            <div class="account-address-actions">
                                @unless ($address->is_default)
                                    <form action="{{ route('account.addresses.default', $address->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="account-address-btn is-primary">{{ __('account.set_default') }}</button>
                                    </form>
                                @endunless
                                <button class="account-address-btn" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#edit-address-{{ $address->id }}">
                                    {{ __('account.edit_address') }}
                                </button>
                                @unless ($address->is_default)
                                    <form action="{{ route('account.addresses.destroy', $address->id) }}" method="POST"
                                        data-storefront-confirm="{{ __('account.delete_address') }}" data-storefront-confirm-danger>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="account-address-btn is-danger">{{ __('account.delete_address') }}</button>
                                    </form>
                                @endunless
                            </div>

                            <div class="collapse mt-3" id="edit-address-{{ $address->id }}">
                                <form action="{{ route('account.addresses.update', $address->id) }}" method="POST" class="row g-2">
                                    @csrf
                                    @method('PUT')
                                    <div class="col-12">
                                        <input type="text" name="address_line1" class="form-control form-control-sm tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-2 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent"
                                            value="{{ $address->address_line1 }}" required>
                                    </div>
                                    <div class="col-12">
                                        <input type="text" name="address_line2" class="form-control form-control-sm tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-2 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent"
                                            value="{{ $address->address_line2 }}">
                                    </div>
                                    <div class="col-6">
                                        <select name="city" class="form-select form-select-sm tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-2 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" required>
                                            @foreach ($cities as $cityOption)
                                                <option value="{{ $cityOption->id }}" {{ (string) $address->city === (string) $cityOption->id ? 'selected' : '' }}>
                                                    {{ $cityOption->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <input type="text" name="phone_number" class="form-control form-control-sm tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-2 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent"
                                            value="{{ $address->phone_number }}" required>
                                    </div>
                                    <div class="col-6">
                                        <input type="text" name="state" class="form-control form-control-sm tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-2 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent"
                                            value="{{ $address->state }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="text" name="postal_code" class="form-control form-control-sm tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-2 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent"
                                            value="{{ $address->postal_code }}">
                                    </div>
                                    <div class="col-12">
                                        <input type="text" name="country" class="form-control form-control-sm tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-2 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent"
                                            value="{{ $address->country }}">
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-sm btn-dark">{{ __('account.save_address') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-account.layout>
