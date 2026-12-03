<x-account.layout :title="__('account.addresses')">
    <p class="v-body v-muted tw-mb-8">{{ __('account.addresses_hint') }}</p>

    <form action="{{ route('account.addresses.store') }}" method="POST" class="tw-grid tw-gap-4 md:tw-grid-cols-2">
        @csrf
        <h2 class="v-kicker md:tw-col-span-2">{{ __('account.add_address') }}</h2>
        <x-web.field name="address_line1" :label="__('account.address_line1')" required />
        <x-web.field name="address_line2" :label="__('account.address_line2')" />
        <x-web.field name="city" type="select" :label="__('account.city')" required>
            <option value="" disabled {{ old('city') ? '' : 'selected' }}>{{ __('checkout.select_city') }}</option>
            @foreach ($cities as $cityOption)
                <option value="{{ $cityOption->id }}" {{ (string) old('city') === (string) $cityOption->id ? 'selected' : '' }}>{{ $cityOption->name }}</option>
            @endforeach
        </x-web.field>
        <x-web.field name="state" :label="__('account.state')" />
        <x-web.field name="postal_code" :label="__('account.postal_code')" />
        <x-web.field name="country" :label="__('account.country')" :value="old('country', 'Egypt')" />
        <x-web.field name="phone_number" :label="__('account.phone')" required />
        <div class="md:tw-col-span-2">
            <x-web.button variant="solid" type="submit">{{ __('account.save_address') }}</x-web.button>
        </div>
    </form>

    @if ($addresses->isEmpty())
        <p class="v-body v-muted tw-mt-12">{{ __('account.no_addresses') }}</p>
    @else
        <div class="tw-mt-12 tw-grid tw-gap-6 md:tw-grid-cols-2">
            @foreach ($addresses as $address)
                <article class="tw-border tw-border-vanta-line tw-p-5">
                    @if ($address->is_default)
                        <p class="v-kicker tw-mb-3">{{ __('account.default_address') }}</p>
                    @endif
                    <p class="tw-text-vanta-text">{{ $address->address_line1 }}</p>
                    @if ($address->address_line2)
                        <p class="v-meta">{{ $address->address_line2 }}</p>
                    @endif
                    <p class="v-meta">{{ $address->cityName() }} {{ $address->postal_code }}</p>
                    <p class="v-meta">{{ $address->country }}</p>
                    <p class="v-meta">{{ $address->phone_number }}</p>

                    <div class="tw-mt-4 tw-flex tw-flex-wrap tw-gap-4">
                        @unless ($address->is_default)
                            <form action="{{ route('account.addresses.default', $address->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="v-link">{{ __('account.set_default') }}</button>
                            </form>
                        @endunless
                        <button class="v-link" type="button" data-address-edit="edit-address-{{ $address->id }}">{{ __('account.edit_address') }}</button>
                        @unless ($address->is_default)
                            <form action="{{ route('account.addresses.destroy', $address->id) }}" method="POST"
                                data-storefront-confirm="{{ __('account.delete_address') }}" data-storefront-confirm-danger>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="v-link">{{ __('account.delete_address') }}</button>
                            </form>
                        @endunless
                    </div>

                    <form action="{{ route('account.addresses.update', $address->id) }}" method="POST" id="edit-address-{{ $address->id }}" class="tw-mt-4 tw-grid tw-gap-3" hidden>
                        @csrf
                        @method('PUT')
                        <input class="v-input" type="text" name="address_line1" value="{{ $address->address_line1 }}" required>
                        <input class="v-input" type="text" name="address_line2" value="{{ $address->address_line2 }}">
                        <select class="v-input" name="city" required>
                            @foreach ($cities as $cityOption)
                                <option value="{{ $cityOption->id }}" {{ (string) $address->city === (string) $cityOption->id ? 'selected' : '' }}>{{ $cityOption->name }}</option>
                            @endforeach
                        </select>
                        <input class="v-input" type="text" name="phone_number" value="{{ $address->phone_number }}" required>
                        <input class="v-input" type="text" name="state" value="{{ $address->state }}">
                        <input class="v-input" type="text" name="postal_code" value="{{ $address->postal_code }}">
                        <input class="v-input" type="text" name="country" value="{{ $address->country }}">
                        <x-web.button variant="solid" type="submit">{{ __('account.save_address') }}</x-web.button>
                    </form>
                </article>
            @endforeach
        </div>
    @endif
</x-account.layout>
