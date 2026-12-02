@props([
    'href',
    'label' => null,
])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'admin-btn-secondary admin-table-view']) }}>
    {{ $label ?? __('table.view') }}
</a>
