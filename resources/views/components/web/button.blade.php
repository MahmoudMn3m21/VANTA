@props([
    'href' => null,
    'type' => 'button',
])

@php
    $classes = 'tw-inline-flex tw-min-h-11 tw-items-center tw-justify-center tw-border tw-border-vanta-text tw-bg-transparent tw-px-7 tw-font-sans tw-text-kicker tw-uppercase tw-text-vanta-text tw-no-underline tw-transition tw-duration-300 hover:tw-bg-vanta-text hover:tw-text-vanta-bg focus-visible:tw-outline focus-visible:tw-outline-2 focus-visible:tw-outline-offset-4 focus-visible:tw-outline-vanta-accent disabled:tw-cursor-not-allowed disabled:tw-opacity-40 rtl:tw-normal-case rtl:tw-text-sm rtl:tw-tracking-normal motion-reduce:tw-transition-none';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
