@props(['status'])

@php
    $normalized = strtolower(\App\Support\OrderStatus::normalize($status ?? ''));
    $labelKey = 'account.status_'.$normalized;
    $label = __($labelKey);
    if ($label === $labelKey) {
        $label = $status;
    }
@endphp

<span {{ $attributes->merge(['class' => 'account-status-pill is-'.$normalized.' tw-inline-flex tw-border tw-border-vanta-line tw-px-2 tw-py-1 tw-font-sans tw-text-[0.68rem] tw-uppercase tw-tracking-[0.12em] tw-text-vanta-accent rtl:tw-normal-case rtl:tw-tracking-normal']) }}>
    {{ $label }}
</span>
