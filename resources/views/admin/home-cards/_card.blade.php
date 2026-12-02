@php
    $type = $row['filter_type'] ?? 'all';
    $value = (string) ($row['filter_value'] ?? '');
    $imageUrl = $row['image_url'] ?? '';
    $field = 'home-card-'.$index;
@endphp
<article class="home-card-editor">
    <div class="admin-home-card-media">
        <div class="admin-field">
            <label class="form-label" for="{{ $field }}-image">{{ __('home_cards.image') }}</label>
            <div class="home-card-preview" @if ($imageUrl === '') hidden @endif>
                <img src="{{ $imageUrl }}" alt="">
            </div>
            <input type="file" name="cards[{{ $index }}][image]" id="{{ $field }}-image" class="form-control admin-form-control js-card-image" accept="image/*">
            <p class="admin-field-hint">{{ __('home_cards.image_hint') }}</p>
            @error('cards.'.$index.'.image')
                <div class="admin-field-error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="admin-home-card-body">
        <div class="admin-home-card-head">
            <button type="button" class="admin-btn-secondary" data-remove-card>{{ __('home_cards.remove') }}</button>
        </div>
        @if (! empty($row['id']))
            <input type="hidden" name="cards[{{ $index }}][id]" value="{{ $row['id'] }}">
        @endif
        <div class="admin-form-grid is-2" dir="ltr">
            <div class="admin-field">
                <label class="form-label" for="{{ $field }}-title-en">{{ __('home_cards.name_en') }}</label>
                <input type="text" name="cards[{{ $index }}][title_en]" id="{{ $field }}-title-en" class="form-control admin-form-control" maxlength="80"
                       value="{{ $row['title_en'] ?? '' }}">
            </div>
            <div class="admin-field">
                <label class="form-label" for="{{ $field }}-title-ar">{{ __('home_cards.name_ar') }}</label>
                <input type="text" name="cards[{{ $index }}][title_ar]" id="{{ $field }}-title-ar" class="form-control admin-form-control" maxlength="80" dir="rtl"
                       value="{{ $row['title_ar'] ?? '' }}">
            </div>
            <div class="admin-field">
                <label class="form-label" for="{{ $field }}-filter">{{ __('home_cards.filter') }}</label>
                <select name="cards[{{ $index }}][filter_type]" id="{{ $field }}-filter" class="form-select admin-form-control js-filter-type">
                    @foreach (\App\Models\HomeCard::FILTER_TYPES as $filterType)
                        <option value="{{ $filterType }}" @selected($type === $filterType)>{{ __('home_cards.filters.'.$filterType) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="admin-field">
                <label class="form-label" for="{{ $field }}-value">{{ __('home_cards.filter_value') }}</label>
                <select name="cards[{{ $index }}][filter_value]" id="{{ $field }}-value" class="form-select admin-form-control js-filter-value"
                        data-selected="{{ $value }}"
                        @if ($type === 'all') hidden disabled @endif>
                    @if ($type !== 'all')
                        <option value="">{{ __('home_cards.choose_value') }}</option>
                        @foreach ($choices[$type] ?? [] as $option)
                            <option value="{{ $option['value'] }}" @selected($value === (string) $option['value'])>{{ $option['label'] }}</option>
                        @endforeach
                    @endif
                </select>
                @error('cards.'.$index.'.filter_value')
                    <div class="admin-field-error">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</article>
