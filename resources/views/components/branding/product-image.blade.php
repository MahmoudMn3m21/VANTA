@props(['product' => null, 'class' => 'img-fluid'])

@php
    $src = $branding->publicImageUrl($product?->productImages?->first()?->images);
    $alt = $product->name ?? $branding->logoAlt();
@endphp

<img src="{{ $src }}" alt="{{ $alt }}" {{ $attributes->merge(['class' => $class, 'loading' => 'lazy', 'decoding' => 'async']) }}>
