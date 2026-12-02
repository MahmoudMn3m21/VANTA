@if ($group['kind'] === 'price_range')
    <div class="price-inputs">
        <input type="number" name="min_price" placeholder="{{ __('web.min_price') }}" value="{{ request('min_price') }}" min="0">
        <span class="price-separator">-</span>
        <input type="number" name="max_price" placeholder="{{ __('web.max_price') }}" value="{{ request('max_price') }}" min="0">
    </div>
@else
    @php
        $field = match (true) {
            $group['kind'] === 'price_bands' => 'price_band',
            $group['kind'] === 'stock' => 'stock_status',
            $group['key'] === 'category' => 'category_id',
            $group['key'] === 'type' => 'type_id',
            $group['key'] === 'season' => 'season_id',
            default => $group['key'],
        };
        $isSize = ($group['key'] ?? '') === 'size';
        $selected = $isSize
            ? array_map('strval', $selectedValues[$field] ?? [])
            : array_slice($selectedValues[$field] ?? [], 0, 1);
        $choices = $group['kind'] === 'stock'
            ? [
                ['value' => 'in_stock', 'label' => __('web.in_stock')],
                ['value' => 'out_of_stock', 'label' => __('web.out_of_stock')],
            ]
            : $group['choices'];

        if ($isSize) {
            $known = collect($choices)->pluck('value')->map(fn ($value) => (string) $value)->all();
            foreach ($selected as $value) {
                if (! in_array((string) $value, $known, true)) {
                    $choices[] = ['value' => (string) $value, 'label' => (string) $value];
                    $known[] = (string) $value;
                }
            }
        }
    @endphp
    @foreach ($choices as $choice)
        @php $isSelected = in_array((string) $choice['value'], $selected, true); @endphp
        <label class="plp-filter-option tw-flex tw-cursor-pointer tw-items-center tw-gap-2 tw-py-1.5 tw-font-sans tw-text-sm tw-text-vanta-muted">
            <input class="plp-filter-option-input tw-accent-vanta-accent" type="{{ $isSize ? 'checkbox' : 'radio' }}"
                   name="{{ $isSize ? 'size[]' : $field }}" value="{{ $choice['value'] }}" @checked($isSelected)>
            <span>{{ $choice['label'] }}</span>
        </label>
    @endforeach
@endif
