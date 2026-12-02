<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

@php $isRtl = app()->getLocale() === 'ar'; @endphp

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('catalog_filters.title')">
                <x-slot:under>
                    <p class="text-muted mb-0">{{ __('catalog_filters.intro') }}</p>
                </x-slot:under>
            </x-admin.page-header>

            @if (! $editor['ready'])
                <div class="admin-form-flash is-warning">{{ __('catalog_filters.missing_tables') }}</div>
            @endif
            @if (session('error'))
                <div class="admin-form-flash is-danger">{{ session('error') }}</div>
            @endif

            <div class="admin-form-page is-wide">
                <div class="admin-form-shell">
                    <form class="admin-form" action="{{ route('admin.catalogFilters.update') }}" method="POST" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
                        @csrf

                        <div class="admin-form-repeater">
                            @foreach ($editor['groups'] as $group)
                                <article class="admin-form-repeater-item">
                                    <div class="admin-form-section-head">
                                        <h2 class="admin-form-section-title">{{ __('catalog_filters.groups.'.$group['key']) }}</h2>
                                        <div class="admin-form-group-meta">
                                            <div class="form-check mb-0">
                                                <input class="form-check-input" type="checkbox"
                                                       name="groups[{{ $group['key'] }}][visible]" value="1"
                                                       id="visible-{{ $group['key'] }}"
                                                       @checked(old('groups.'.$group['key'].'.visible', $group['visible']))>
                                                <label class="form-check-label" for="visible-{{ $group['key'] }}">{{ __('catalog_filters.visible') }}</label>
                                            </div>
                                            <div class="admin-field admin-form-sort">
                                                <label class="form-label" for="sort-{{ $group['key'] }}">{{ __('catalog_filters.sort') }}</label>
                                                <input type="number" min="0" max="99" class="form-control admin-form-control"
                                                       id="sort-{{ $group['key'] }}"
                                                       name="groups[{{ $group['key'] }}][sort]"
                                                       value="{{ old('groups.'.$group['key'].'.sort', $group['sort']) }}">
                                            </div>
                                        </div>
                                    </div>

                                    @if ($group['choices'] !== [])
                                        <p class="admin-field-hint">{{ __('catalog_filters.empty_hint') }}</p>
                                        <div class="admin-form-options">
                                            @foreach ($group['choices'] as $choice)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                           name="options[{{ $group['key'] }}][]"
                                                           value="{{ $choice['value'] }}"
                                                           id="opt-{{ $group['key'] }}-{{ md5($choice['value']) }}"
                                                           @checked($choice['checked'])>
                                                    <label class="form-check-label" for="opt-{{ $group['key'] }}-{{ md5($choice['value']) }}">{{ $choice['label'] }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @elseif ($group['key'] === 'price')
                                        <p class="admin-field-hint">{{ __('catalog_filters.price_intro') }}</p>
                                        <div id="price-band-deletes"></div>
                                        <div class="admin-form-bands" id="price-bands">
                                            @foreach ($group['bands'] as $band)
                                                <div data-price-band>
                                                    <div class="admin-field">
                                                        <label class="form-label">{{ __('catalog_filters.price_en') }}</label>
                                                        <input type="text" class="form-control admin-form-control" name="bands[{{ $band->id }}][label_en]" value="{{ $band->label_en }}">
                                                    </div>
                                                    <div class="admin-field">
                                                        <label class="form-label">{{ __('catalog_filters.price_ar') }}</label>
                                                        <input type="text" class="form-control admin-form-control" name="bands[{{ $band->id }}][label_ar]" value="{{ $band->label_ar }}" dir="rtl">
                                                    </div>
                                                    <div class="admin-field">
                                                        <label class="form-label">{{ __('catalog_filters.price_min') }}</label>
                                                        <input type="number" min="0" step="0.01" class="form-control admin-form-control" name="bands[{{ $band->id }}][min_price]" value="{{ $band->min_price }}">
                                                    </div>
                                                    <div class="admin-field">
                                                        <label class="form-label">{{ __('catalog_filters.price_max') }}</label>
                                                        <input type="number" min="0" step="0.01" class="form-control admin-form-control" name="bands[{{ $band->id }}][max_price]" value="{{ $band->max_price }}">
                                                    </div>
                                                    <div class="admin-field">
                                                        <button type="button" class="admin-btn-secondary admin-form-band-remove price-band-remove" data-band-id="{{ $band->id }}">
                                                            {{ __('catalog_filters.price_delete') }}
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <template id="price-band-template">
                                            <div data-price-band>
                                                <div class="admin-field">
                                                    <label class="form-label">{{ __('catalog_filters.price_en') }}</label>
                                                    <input type="text" class="form-control admin-form-control" data-name="label_en">
                                                </div>
                                                <div class="admin-field">
                                                    <label class="form-label">{{ __('catalog_filters.price_ar') }}</label>
                                                    <input type="text" class="form-control admin-form-control" data-name="label_ar" dir="rtl">
                                                </div>
                                                <div class="admin-field">
                                                    <label class="form-label">{{ __('catalog_filters.price_min') }}</label>
                                                    <input type="number" min="0" step="0.01" class="form-control admin-form-control" data-name="min_price">
                                                </div>
                                                <div class="admin-field">
                                                    <label class="form-label">{{ __('catalog_filters.price_max') }}</label>
                                                    <input type="number" min="0" step="0.01" class="form-control admin-form-control" data-name="max_price">
                                                </div>
                                                <div class="admin-field">
                                                    <button type="button" class="admin-btn-secondary admin-form-band-remove price-band-remove">
                                                        {{ __('catalog_filters.price_delete') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </template>
                                        <button type="button" class="admin-btn-secondary mt-3" id="add-price-band">{{ __('catalog_filters.price_add') }}</button>
                                    @endif
                                </article>
                            @endforeach
                        </div>

                        <div class="admin-form-actions">
                            <button type="submit" class="admin-btn-primary" @disabled(! $editor['ready'])>{{ __('catalog_filters.save') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    (function () {
        const host = document.getElementById('price-bands');
        const deletes = document.getElementById('price-band-deletes');
        let newBandIndex = 0;

        document.getElementById('add-price-band')?.addEventListener('click', function () {
            const template = document.getElementById('price-band-template');
            if (!template || !host) return;
            const index = newBandIndex++;
            const row = template.content.firstElementChild.cloneNode(true);
            row.setAttribute('data-new-band', '1');
            row.querySelectorAll('[data-name]').forEach(function (input) {
                input.name = 'bands_new[' + index + '][' + input.getAttribute('data-name') + ']';
            });
            host.appendChild(row);
        });

        host?.addEventListener('click', function (event) {
            const button = event.target.closest('.price-band-remove');
            if (!button) return;
            const id = button.getAttribute('data-band-id');
            if (id && deletes) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'bands_delete[]';
                input.value = id;
                deletes.appendChild(input);
            }
            button.closest('[data-price-band]')?.remove();
        });
    })();
</script>

<x-admin.footer />
