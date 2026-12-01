@props([
    'product',
    'showCartOverlay' => true,
    'imageClass' => 'product-img',
])

@php
    $imagePath = $product->productImages?->first()?->images;
    $fallbackImage = $branding->placeholderProductUrl();
    $image = $branding->publicImageUrl($imagePath);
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
@endphp

<div {{ $attributes->merge(['class' => 'product-card h-100']) }}>
    <div class="image-wrapper">
        @if ($product->sale)
            <div class="sale-badge">-{{ $product->sale }}%</div>
        @endif

        <a href="{{ $productUrl }}" class="product-card-image-link">
            <img src="{{ $image }}" class="{{ $imageClass }}" alt="{{ $product->name }}" loading="lazy" decoding="async" data-fallback="{{ $fallbackImage }}" onerror="if(this.dataset.fallback&&this.src!==this.dataset.fallback){this.src=this.dataset.fallback}">
        </a>

        @if ($showCartOverlay)
            <a href="{{ $productUrl }}" class="btn-cart-overlay" aria-label="{{ __('web.view_product', ['name' => $product->name]) }}">
                <i class="bi bi-bag-plus-fill"></i>
            </a>
        @endif

        @php $isFavorite = collect($favoriteProductIds ?? [])->contains($product->id); @endphp
        @auth
            <form action="{{ route('favorites.toggle', $product) }}" method="POST" class="product-fav-form" data-no-debounce="1">
                @csrf
                <button type="submit" class="product-fav-btn {{ $isFavorite ? 'is-active' : '' }}" data-product-id="{{ $product->id }}" aria-label="{{ $isFavorite ? __('web.remove_from_favorites') : __('web.add_to_favorites') }}">
                    <i class="bi {{ $isFavorite ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="product-fav-btn" aria-label="{{ __('web.add_to_favorites') }}">
                <i class="bi bi-heart"></i>
            </a>
        @endauth
    </div>

    <div class="pt-3 product-card-meta">
        <h6 class="fw-bold mb-1 product-card-title">
            <a href="{{ $productUrl }}" class="product-card-name">{{ $product->name }}</a>
        </h6>
        <p class="product-card-sizes{{ $availableSizes->isEmpty() ? ' is-out-of-stock' : '' }}">
            @if ($availableSizes->isNotEmpty())
                <span class="visually-hidden">{{ __('web.available_sizes') }}:</span>
                {{ $availableSizes->implode(' · ') }}
            @else
                {{ __('web.out_of_stock') }}
            @endif
        </p>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            @if ($salePrice !== null)
                <span class="price-current">{{ number_format($salePrice, 2) }} LE</span>
                <span class="text-muted text-decoration-line-through small">{{ number_format($product->price, 2) }}</span>
            @else
                <span class="fw-bold">{{ number_format($product->price, 2) }} LE</span>
            @endif
        </div>
        @if ($discountAmount > 0)
            <div class="product-save-amount">{{ __('web.save_amount', ['amount' => $discountLabel]) }}</div>
        @endif
    </div>
</div>
