@props([
    'href' => null,
    'type' => 'button',
    'variant' => 'line',
    'disabled' => false,
])

@php
    $variant = $variant === 'solid' ? 'solid' : 'line';
    $classes = 'v-btn v-btn-'.$variant;
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }} @disabled($disabled) @if ($disabled) aria-disabled="true" @endif>{{ $slot }}</button>
@endif
