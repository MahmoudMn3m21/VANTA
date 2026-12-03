@props([
    'amount' => 0,
    'decimals' => 2,
])

<span {{ $attributes->merge(['class' => 'v-money']) }}>{{ number_format((float) $amount, (int) $decimals) }} <abbr class="v-money-unit">{{ __('web.currency') }}</abbr></span>
