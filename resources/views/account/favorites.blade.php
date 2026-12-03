<x-account.layout :title="__('account.favorites')">
    <div id="account-favorites">
        <div class="tw-grid tw-max-w-sm tw-gap-4 {{ $favorites->isNotEmpty() ? 'd-none' : '' }}" data-favorites-empty>
            <p class="v-body v-muted">{{ __('account.no_favorites') }}</p>
            <x-web.button variant="solid" :href="route('product.List')">{{ __('account.shop_now') }}</x-web.button>
        </div>

        <div class="tw-grid tw-grid-cols-2 tw-gap-4 md:tw-grid-cols-3 {{ $favorites->isEmpty() ? 'd-none' : '' }}" data-favorites-grid>
            @foreach ($favorites as $product)
                <div data-favorite-item data-product-id="{{ $product->id }}">
                    <x-web.product-card :product="$product" />
                </div>
            @endforeach
        </div>
    </div>
</x-account.layout>
