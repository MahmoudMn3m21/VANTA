@props(['product' => null, 'class' => 'img-fluid'])

@php
    $fallback = $branding->placeholderProductUrl();
    $src = $branding->publicImageUrl($product?->productImages?->first()?->images);
    $alt = $product->name ?? $branding->logoAlt();
@endphp

<img src="{{ $src }}" alt="{{ $alt }}" {{ $attributes->merge(['class' => $class, 'loading' => 'lazy', 'decoding' => 'async']) }} data-fallback="{{ $fallback }}" onerror="if(this.dataset.fallback&&this.src!==this.dataset.fallback){this.src=this.dataset.fallback}">
