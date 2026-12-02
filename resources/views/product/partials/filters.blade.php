@php
    $mode = $mode ?? 'stack';
    $idPrefix = $idPrefix ?? 'd';
    $groups = $filterBar['groups'] ?? [];
    $selectedValues = [
        'category_id' => collect((array) request('category_id'))
            ->filter(fn ($value) => is_scalar($value) && trim((string) $value) !== '')
            ->map(fn ($value) => (string) $value)
            ->values()
            ->all(),
        'type_id' => collect((array) request('type_id'))
            ->filter(fn ($value) => is_scalar($value) && trim((string) $value) !== '')
            ->map(fn ($value) => (string) $value)
            ->values()
            ->all(),
        'season_id' => collect((array) request('season_id'))
            ->filter(fn ($value) => is_scalar($value) && trim((string) $value) !== '')
            ->map(fn ($value) => (string) $value)
            ->values()
            ->all(),
        'color' => collect((array) request('color'))
            ->filter(fn ($value) => is_scalar($value) && trim((string) $value) !== '')
            ->map(fn ($value) => (string) $value)
            ->values()
            ->all(),
        'size' => collect((array) request('size'))
            ->filter(fn ($value) => is_scalar($value) && trim((string) $value) !== '')
            ->map(fn ($value) => (string) $value)
            ->values()
            ->all(),
        'price_band' => collect((array) request('price_band'))
            ->filter(fn ($value) => is_scalar($value) && trim((string) $value) !== '')
            ->map(fn ($value) => (string) $value)
            ->values()
            ->all(),
        'stock_status' => collect((array) request('stock_status'))
            ->filter(fn ($value) => is_scalar($value) && trim((string) $value) !== '')
            ->map(fn ($value) => (string) $value)
            ->values()
            ->all(),
    ];
    if ($selectedValues['category_id'] === [] && ! request()->has('category_id') && ! empty($id)) {
        $selectedValues['category_id'] = [(string) $id];
    }

    $selectedValues['size'] = array_values(array_unique(array_map(
        fn ($value) => trim((string) $value),
        $selectedValues['size']
    )));
@endphp

@foreach ($groups as $group)
    @php
        $menuId = $idPrefix.'-filter-'.$group['key'];
        $field = match (true) {
            ($group['kind'] ?? '') === 'price_bands' => 'price_band',
            ($group['kind'] ?? '') === 'stock' => 'stock_status',
            $group['key'] === 'category' => 'category_id',
            $group['key'] === 'type' => 'type_id',
            $group['key'] === 'season' => 'season_id',
            default => $group['key'],
        };
        $choiceList = ($group['kind'] ?? '') === 'stock'
            ? [
                ['value' => 'in_stock', 'label' => __('web.in_stock')],
                ['value' => 'out_of_stock', 'label' => __('web.out_of_stock')],
            ]
            : ($group['choices'] ?? []);
        $chosenValue = $selectedValues[$field][0] ?? null;
        $chosen = $chosenValue === null
            ? null
            : collect($choiceList)->first(fn ($choice) => (string) $choice['value'] === (string) $chosenValue);
        $sizeCount = count($selectedValues['size']);
        if ($group['key'] === 'size') {
            if ($sizeCount > 1) {
                $buttonLabel = trans_choice('web.sizes_selected', $sizeCount);
            } elseif ($sizeCount === 1) {
                $buttonLabel = is_array($chosen) ? $chosen['label'] : (string) $selectedValues['size'][0];
            } else {
                $buttonLabel = __('catalog_filters.groups.size');
            }
        } else {
            $buttonLabel = is_array($chosen) ? $chosen['label'] : __('catalog_filters.groups.'.$group['key']);
        }
        $active = match ($group['key']) {
            'category' => $selectedValues['category_id'] !== [],
            'price' => $group['kind'] === 'price_bands'
                ? $selectedValues['price_band'] !== []
                : (request()->filled('min_price') || request()->filled('max_price')),
            'type' => $selectedValues['type_id'] !== [],
            'season' => $selectedValues['season_id'] !== [],
            'color' => $selectedValues['color'] !== [],
            'size' => $selectedValues['size'] !== [],
            'stock' => $selectedValues['stock_status'] !== [],
            'on_sale' => (bool) ($onSale ?? false),
            default => false,
        };
    @endphp

    @if ($mode === 'bar' && $group['key'] === 'on_sale')
        <label class="plp-filter-check {{ $active ? 'is-active' : '' }}">
            <input type="checkbox" name="on_sale" value="1" @checked($active)>
            <span>{{ __('web.on_sale') }}</span>
        </label>
        @continue
    @endif

    @if ($mode === 'bar')
        <div class="dropdown">
            <button class="plp-filter-btn dropdown-toggle tw-inline-flex tw-min-h-11 tw-items-center tw-border tw-border-vanta-line tw-bg-transparent tw-px-4 tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-text rtl:tw-normal-case rtl:tw-tracking-normal {{ $active ? 'is-active tw-border-vanta-accent tw-text-vanta-accent' : '' }}" type="button"
                    data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                    data-empty-label="{{ __('catalog_filters.groups.'.$group['key']) }}"
                    @if ($group['key'] === 'size')
                        data-size-label-one="{{ trans_choice('web.sizes_selected', 1) }}"
                        data-size-label-two="{{ trans_choice('web.sizes_selected', 2) }}"
                        data-size-label-many="{{ __('web.sizes_selected_template') }}"
                        data-size-label-eleven="{{ __('web.sizes_selected_many_template') }}"
                    @endif>
                <span class="plp-filter-btn-label">{{ $buttonLabel }}</span>
            </button>
            <div class="dropdown-menu plp-filter-menu tw-min-w-[14rem] tw-border tw-border-vanta-line tw-bg-vanta-raised tw-p-3 tw-text-vanta-text">
                @include('product.partials.filter-options', ['group' => $group, 'idPrefix' => $idPrefix, 'selectedValues' => $selectedValues])
                @if (($group['kind'] ?? '') === 'price_range')
                    <button type="submit" class="plp-price-apply">{{ __('web.apply') }}</button>
                @endif
                @if ($group['key'] === 'size')
                    <button type="submit" class="plp-size-apply">{{ __('web.apply') }}</button>
                @endif
            </div>
        </div>
    @else
        <div class="filter-section">
            @if ($group['key'] === 'on_sale')
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="on_sale" value="1" id="{{ $idPrefix }}-on-sale" @checked($active)>
                    <label class="form-check-label" for="{{ $idPrefix }}-on-sale">{{ __('web.on_sale') }}</label>
                </div>
            @else
                <button class="filter-section-toggle tw-flex tw-w-full tw-items-center tw-justify-between tw-border-0 tw-border-b tw-border-vanta-line tw-bg-transparent tw-py-4 tw-text-start tw-font-sans tw-text-sm tw-uppercase tw-tracking-[0.12em] tw-text-vanta-text rtl:tw-normal-case rtl:tw-tracking-normal" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $menuId }}"
                        aria-expanded="{{ $active ? 'true' : 'false' }}"
                        data-empty-label="{{ __('catalog_filters.groups.'.$group['key']) }}"
                        @if ($group['key'] === 'size')
                            data-size-label-one="{{ trans_choice('web.sizes_selected', 1) }}"
                            data-size-label-two="{{ trans_choice('web.sizes_selected', 2) }}"
                            data-size-label-many="{{ __('web.sizes_selected_template') }}"
                            data-size-label-eleven="{{ __('web.sizes_selected_many_template') }}"
                        @endif>
                    <span class="filter-chosen-label">{{ $buttonLabel }}</span>
                    <i class="bi bi-chevron-down" aria-hidden="true"></i>
                </button>
                <div class="collapse {{ $active ? 'show' : '' }}" id="{{ $menuId }}">
                    @include('product.partials.filter-options', ['group' => $group, 'idPrefix' => $idPrefix, 'selectedValues' => $selectedValues])
                </div>
            @endif
        </div>
    @endif
@endforeach
