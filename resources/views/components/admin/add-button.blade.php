@props([
    'href',
    'label' => null,
])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'admin-btn-primary admin-add-button']) }}>
    <i class="bi bi-plus-lg" aria-hidden="true"></i>{{ $label ?? __('table.add') }}
</a>
