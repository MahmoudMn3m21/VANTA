@props([
    'product',
    'showCartOverlay' => true,
    'imageClass' => 'product-img',
])

@php
    $images = $product->relationLoaded('productImages') ? $product->productImages : collect();
    $imagePath = $images->first()?->images ?? $product->productImages?->first()?->images;
    $secondPath = $images->get(1)?->images;
    $fallbackImage = $branding->placeholderProductUrl();
    $image = $branding->publicImageUrl($imagePath);
    $secondImage = filled($secondPath) ? $branding->publicImageUrl($secondPath) : null;
    $salePrice = $product->sale
        ? $product->discountedUnitPrice()
        : null;
    $discountAmount = $salePrice !== null ? $product->price - $salePrice : 0;
    $discountLabel = abs($discountAmount - round($discountAmount)) < 0.001
        ? number_format($discountAmount, 0)
        : number_format($discountAmount, 2);
    $productUrl = filled($product->slug ?? null)
        ? route('product.slug', $product->slug)
        : route('product.show', $product->id);
    $availableSizes = $product->productItems
        ->filter(fn ($item) => (int) $item->quantity > 0)
        ->pluck('size')
        ->filter(fn ($size) => $size !== null && trim((string) $size) !== '')
        ->unique()
        ->values();
    $isFavorite = collect($favoriteProductIds ?? [])->contains($product->id);
@endphp

<div {{ $attributes->merge(['class' => 'product-card tw-group tw-flex tw-h-full tw-flex-col tw-bg-transparent tw-text-vanta-text']) }}>
    <div class="image-wrapper tw-relative tw-aspect-[3/4] tw-overflow-hidden tw-bg-vanta-photo">
        @if ($product->sale)
            <div class="sale-badge tw-absolute tw-start-3 tw-top-3 tw-z-10 tw-border tw-border-vanta-accent tw-bg-vanta-bg tw-px-2 tw-py-1 tw-font-sans tw-text-[0.68rem] tw-font-semibold tw-uppercase tw-tracking-[0.14em] tw-text-vanta-accent rtl:tw-tracking-normal">-{{ $product->sale }}%</div>
        @endif

        <a href="{{ $productUrl }}" class="product-card-image-link tw-block tw-h-full">
            <img src="{{ $image }}" class="{{ $imageClass }} tw-h-full tw-w-full tw-object-cover tw-transition tw-duration-700 group-hover:tw-scale-105 motion-reduce:tw-transition-none motion-reduce:group-hover:tw-scale-100" alt="{{ $product->name }}" loading="lazy" decoding="async" data-fallback="{{ $fallbackImage }}" onerror="if(this.dataset.fallback&&this.src!==this.dataset.fallback){this.src=this.dataset.fallback}">
            @if ($secondImage)
                <img src="{{ $secondImage }}" alt="" class="tw-absolute tw-inset-0 tw-h-full tw-w-full tw-object-cover tw-opacity-0 tw-transition tw-duration-700 group-hover:tw-opacity-100 motion-reduce:tw-transition-none" loading="lazy" decoding="async">
            @endif
        </a>

        @if ($showCartOverlay)
            <a href="{{ $productUrl }}" class="btn-cart-overlay tw-absolute tw-bottom-3 tw-end-3 tw-z-10 tw-inline-flex tw-h-11 tw-w-11 tw-items-center tw-justify-center tw-border tw-border-vanta-line tw-bg-vanta-bg tw-text-vanta-text tw-no-underline tw-opacity-0 tw-transition tw-duration-300 group-hover:tw-opacity-100 hover:tw-bg-vanta-text hover:tw-text-vanta-bg focus-visible:tw-opacity-100 motion-reduce:tw-transition-none" aria-label="{{ __('web.view_product', ['name' => $product->name]) }}">
                <i class="bi bi-bag-plus-fill"></i>
            </a>
        @endif

        @auth
            <form action="{{ route('favorites.toggle', $product) }}" method="POST" class="product-fav-form tw-m-0" data-no-debounce="1">
                @csrf
                <button type="submit" class="product-fav-btn tw-absolute tw-end-3 tw-top-3 tw-z-10 tw-inline-flex tw-h-11 tw-w-11 tw-items-center tw-justify-center tw-border-0 tw-bg-vanta-bg tw-text-lg tw-text-vanta-text tw-opacity-0 tw-transition tw-duration-300 group-hover:tw-opacity-100 focus-visible:tw-opacity-100 max-lg:tw-opacity-100 {{ $isFavorite ? 'is-active tw-text-vanta-accent tw-opacity-100' : '' }}" data-product-id="{{ $product->id }}" aria-label="{{ $isFavorite ? __('web.remove_from_favorites') : __('web.add_to_favorites') }}">
                    <i class="bi {{ $isFavorite ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="product-fav-btn tw-absolute tw-end-3 tw-top-3 tw-z-10 tw-inline-flex tw-h-11 tw-w-11 tw-items-center tw-justify-center tw-bg-vanta-bg tw-text-lg tw-text-vanta-text tw-no-underline tw-opacity-0 tw-transition tw-duration-300 group-hover:tw-opacity-100 focus-visible:tw-opacity-100 max-lg:tw-opacity-100" aria-label="{{ __('web.add_to_favorites') }}">
                <i class="bi bi-heart"></i>
            </a>
        @endauth
    </div>

    <div class="product-card-meta tw-pt-4">
        <h6 class="product-card-title tw-m-0 tw-mb-1 tw-font-display tw-text-lg tw-font-medium tw-leading-tight">
            <a href="{{ $productUrl }}" class="product-card-name tw-text-vanta-text tw-no-underline">{{ $product->name }}</a>
        </h6>
        <p class="product-card-sizes tw-m-0 tw-font-sans tw-text-xs tw-tracking-[0.08em] tw-text-vanta-muted rtl:tw-tracking-normal{{ $availableSizes->isEmpty() ? ' is-out-of-stock tw-text-vanta-danger' : '' }}">
            @if ($availableSizes->isNotEmpty())
                <span class="tw-sr-only">{{ __('web.available_sizes') }}:</span>
                {{ $availableSizes->implode(' · ') }}
            @else
                {{ __('web.out_of_stock') }}
            @endif
        </p>
        <div class="tw-mt-2 tw-flex tw-flex-wrap tw-items-baseline tw-gap-2">
            @if ($salePrice !== null)
                <span class="price-current tw-font-sans tw-text-sm tw-font-semibold tw-text-vanta-text">{{ number_format($salePrice, 2) }} LE</span>
                <span class="tw-font-sans tw-text-xs tw-text-vanta-muted tw-line-through">{{ number_format($product->price, 2) }}</span>
            @else
                <span class="tw-font-sans tw-text-sm tw-font-semibold">{{ number_format($product->price, 2) }} LE</span>
            @endif
        </div>
        @if ($discountAmount > 0)
            <div class="product-save-amount tw-mt-1 tw-font-sans tw-text-xs tw-text-vanta-accent">{{ __('web.save_amount', ['amount' => $discountLabel]) }}</div>
        @endif
    </div>
</div>
