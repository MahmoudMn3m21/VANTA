@props(['current' => 'details'])

@php
    $steps = [
        'cart' => ['label' => __('checkout.step_cart'), 'route' => route('cart.index')],
        'details' => ['label' => __('checkout.step_details'), 'route' => route('checkout')],
        'confirm' => ['label' => __('checkout.step_confirm'), 'route' => null],
    ];
    $keys = array_keys($steps);
    $currentIndex = array_search($current, $keys, true);
    if ($currentIndex === false) {
        $currentIndex = 1;
    }
@endphp

<nav class="checkout-stepper tw-mb-10 tw-flex tw-items-center tw-gap-3" aria-label="{{ __('checkout.progress') }}">
    @foreach ($steps as $key => $step)
        @php
            $index = $loop->index;
            $isDone = $index < $currentIndex;
            $isCurrent = $index === $currentIndex;
        @endphp
        <div class="checkout-step tw-flex tw-items-center tw-gap-2 {{ $isDone ? 'is-done' : '' }} {{ $isCurrent ? 'is-current' : '' }}">
            @if ($isDone && $step['route'])
                <a href="{{ $step['route'] }}" class="checkout-step-link tw-flex tw-items-center tw-gap-2 tw-text-vanta-muted tw-no-underline hover:tw-text-vanta-text">
                    <span class="checkout-step-dot tw-flex tw-h-7 tw-w-7 tw-items-center tw-justify-center tw-border tw-border-vanta-accent tw-font-sans tw-text-xs tw-text-vanta-accent">{{ $index + 1 }}</span>
                    <span class="checkout-step-label tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] rtl:tw-normal-case rtl:tw-tracking-normal">{{ $step['label'] }}</span>
                </a>
            @else
                <span class="checkout-step-dot tw-flex tw-h-7 tw-w-7 tw-items-center tw-justify-center tw-border {{ $isCurrent ? 'tw-border-vanta-text tw-text-vanta-text' : 'tw-border-vanta-line tw-text-vanta-muted' }} tw-font-sans tw-text-xs" aria-hidden="true">{{ $index + 1 }}</span>
                <span class="checkout-step-label tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] {{ $isCurrent ? 'tw-text-vanta-text' : 'tw-text-vanta-muted' }} rtl:tw-normal-case rtl:tw-tracking-normal">{{ $step['label'] }}</span>
            @endif
        </div>
        @if (! $loop->last)
            <div class="checkout-step-line tw-h-px tw-min-w-8 tw-flex-1 {{ $index < $currentIndex ? 'is-done tw-bg-vanta-accent' : 'tw-bg-vanta-line' }}"></div>
        @endif
    @endforeach
</nav>
