@props(['status'])

@php
    $normalized = strtolower(\App\Support\OrderStatus::normalize($status ?? ''));
    $labelKey = 'account.status_'.$normalized;
    $label = __($labelKey);
    if ($label === $labelKey) {
        $label = $status;
    }
@endphp

<span {{ $attributes->merge(['class' => 'account-status-pill is-'.$normalized]) }}>
    {{ $label }}
</span>
