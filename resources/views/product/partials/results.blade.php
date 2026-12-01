@php
    $pageTitle = $listTitle.' | '.$branding->siteName();
    $search = $search ?? null;
    $keepPath = $id && ! request()->has('category_id');
    $filterUrlWithout = function (string $key, string $value) use ($id, $keepPath, $search) {
        $params = request()->except(['page']);
        if (filled($search ?? null)) {
            $params['search'] = $search;
        } else {
            unset($params['search']);
        }
        $current = collect((array) ($params[$key] ?? []))
            ->filter(fn ($item) => is_scalar($item) && trim((string) $item) !== '')
            ->map(fn ($item) => trim((string) $item))
            ->reject(fn ($item) => $item === $value)
            ->values()
            ->all();
        unset($params[$key]);
        if ($current !== []) {
            $params[$key] = $current;
        }
        if ($key !== 'category_id' && $keepPath) {
            $params = ['id' => $id] + $params;
        }

        return route('product.List', $params);
    };
    $activeFilters = collect();
    foreach ($selectedCategories ?? [] as $category) {
        $activeFilters->push([
            'label' => $category->name,
            'url' => $filterUrlWithout('category_id', (string) $category->id),
        ]);
    }
    if (($priceBands ?? []) === []) {
        if ($minPrice) {
            $activeFilters->push([
                'label' => __('web.min_price').': '.$minPrice,
                'url' => $filterUrlWithout('min_price', (string) $minPrice),
            ]);
        }
        if ($maxPrice) {
            $activeFilters->push([
                'label' => __('web.max_price').': '.$maxPrice,
                'url' => $filterUrlWithout('max_price', (string) $maxPrice),
            ]);
        }
    }
    foreach ($priceBands ?? [] as $band) {
        $activeFilters->push([
            'label' => $band['label'],
            'url' => $filterUrlWithout('price_band', (string) $band['id']),
        ]);
    }
    foreach ($typeIds ?? [] as $selectedTypeId) {
        $activeFilters->push([
            'label' => optional($types->firstWhere('id', (int) $selectedTypeId))->name,
            'url' => $filterUrlWithout('type_id', (string) $selectedTypeId),
        ]);
    }
    foreach ($seasonIds ?? [] as $selectedSeasonId) {
        $activeFilters->push([
            'label' => optional($seasons->firstWhere('id', (int) $selectedSeasonId))->name,
            'url' => $filterUrlWithout('season_id', (string) $selectedSeasonId),
        ]);
    }
    foreach ($colors ?? [] as $selectedColor) {
        $activeFilters->push([
            'label' => $selectedColor,
            'url' => $filterUrlWithout('color', (string) $selectedColor),
        ]);
    }
    foreach ($sizes ?? [] as $selectedSize) {
        $activeFilters->push([
            'label' => $selectedSize,
            'url' => $filterUrlWithout('size', (string) $selectedSize),
        ]);
    }
    foreach ($stockStatuses ?? [] as $selectedStock) {
        $activeFilters->push([
            'label' => $selectedStock === 'in_stock' ? __('web.in_stock') : __('web.out_of_stock'),
            'url' => $filterUrlWithout('stock_status', (string) $selectedStock),
        ]);
    }
    if ($onSale ?? false) {
        $activeFilters->push([
            'label' => __('web.on_sale'),
            'url' => $filterUrlWithout('on_sale', '1'),
        ]);
    }
    $hasQueryFilters = $activeFilters->isNotEmpty();
    if (filled($search ?? null)) {
        $activeFilters->prepend([
            'label' => $search,
            'url' => $filterUrlWithout('search', (string) $search),
        ]);
    }
    $filterSide = app()->getLocale() === 'ar' ? 'offcanvas-start' : 'offcanvas-end';
@endphp
@php
    $hasSearch = filled($search ?? null);
    $hasFilters = $activeFilters->isNotEmpty();
    $emptyMessage = $hasSearch && ! $hasQueryFilters
        ? __('web.plp_empty_search', ['query' => $search])
        : ($hasFilters ? __('web.no_products_found') : __('web.plp_empty_catalog'));
    $emptyAction = $hasSearch && ! $hasFilters ? __('web.plp_clear_search') : __('web.clear_filters');
    $showReset = $hasSearch || $hasFilters;
    $showBrowse = $showReset || ! empty($id);
@endphp
<div id="plp-ajax-root" data-page-title="{{ $pageTitle }}">
    <header class="plp-intro">
        <h1 class="plp-title">{{ $listTitle }}</h1>
        <div class="plp-intro-meta">
            @if ($hasSearch)
                <p class="plp-lead">{{ __('web.plp_search_lead', ['query' => $search]) }}</p>
            @endif
            <p class="plp-count">{{ __('web.products_count', ['count' => $data->total()]) }}</p>
        </div>
    </header>

    <div class="plp-toolbar">
        <form method="GET" action="{{ $filterAction }}" class="plp-filter-bar d-none d-lg-flex">
            @if (request('sort') && request('sort') !== 'newest')
                <input type="hidden" name="sort" value="{{ request('sort') }}">
            @endif
            @if (filled($search ?? null))
                <input type="hidden" name="search" value="{{ $search }}">
            @endif
            @include('product.partials.filters', ['mode' => 'bar', 'idPrefix' => 'd'])
        </form>

        <div class="plp-toolbar-side">
            <form method="GET" action="{{ route('product.List', ($id && ! request()->has('category_id')) ? ['id' => $id] : []) }}" class="plp-sort-form">
                @if (filled($search ?? null))
                    <input type="hidden" name="search" value="{{ $search }}">
                @endif
                @foreach (request()->except('sort', 'page', 'search') as $key => $value)
                    @foreach ((array) $value as $item)
                        @if (is_scalar($item) && $item !== '')
                            <input type="hidden" name="{{ is_array($value) ? $key.'[]' : $key }}" value="{{ $item }}">
                        @endif
                    @endforeach
                @endforeach
                <label for="sort" class="plp-sort-label">{{ __('web.sort_by') }}</label>
                <select name="sort" id="sort" class="plp-sort-select" onchange="this.form.requestSubmit()">
                    <option value="newest" @selected(($sort ?? 'newest') === 'newest')>{{ __('web.sort_newest') }}</option>
                    <option value="price_asc" @selected(($sort ?? '') === 'price_asc')>{{ __('web.sort_price_asc') }}</option>
                    <option value="price_desc" @selected(($sort ?? '') === 'price_desc')>{{ __('web.sort_price_desc') }}</option>
                </select>
            </form>

            <button class="plp-filter-open d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileFilterPanel">
                <i class="bi bi-sliders" aria-hidden="true"></i>
                <span>{{ __('web.filter') }}</span>
                @if ($hasFilters)
                    <span class="plp-filter-count">{{ $activeFilters->count() }}</span>
                @endif
            </button>
        </div>
    </div>

    @if ($hasFilters)
        <div class="plp-active-filters">
            @foreach ($activeFilters as $filter)
                <a href="{{ $filter['url'] }}" class="plp-filter-chip" aria-label="{{ __('web.remove_filter', ['label' => $filter['label']]) }}">
                    <span>{{ $filter['label'] }}</span>
                    <i class="bi bi-x" aria-hidden="true"></i>
                </a>
            @endforeach
            <a href="{{ $clearUrl }}" class="plp-filter-chip plp-filter-clear">{{ __('web.clear_filters') }}</a>
        </div>
    @endif

    <div class="plp-stage">
        <div class="plp-product-grid">
            @forelse ($data as $product)
                <div class="plp-cell">
                    <x-web.product-card :product="$product" image-class="list-product-img" />
                </div>
            @empty
                <div class="plp-empty-state">
                    <p>{{ $emptyMessage }}</p>
                    @if ($showReset || $showBrowse)
                        <div class="plp-empty-actions">
                            @if ($showReset)
                                <a href="{{ $clearUrl }}" class="btn btn-dark">{{ $emptyAction }}</a>
                            @endif
                            @if ($showBrowse)
                                <a href="{{ route('product.List') }}" class="btn btn-outline-dark">{{ __('web.browse_all_products') }}</a>
                            @endif
                        </div>
                    @endif
                </div>
            @endforelse
        </div>
        <div class="plp-skeleton" aria-hidden="true">
            @for ($ghost = 0; $ghost < 8; $ghost++)
                <div class="plp-skeleton-card">
                    <span class="plp-skeleton-photo"></span>
                    <span class="plp-skeleton-line"></span>
                    <span class="plp-skeleton-line is-short"></span>
                </div>
            @endfor
        </div>
    </div>

    <div class="plp-pagination">
        {!! $data->links('pagination::bootstrap-5') !!}
    </div>

    <div class="offcanvas {{ $filterSide }} plp-mobile-filter" tabindex="-1" id="mobileFilterPanel" aria-labelledby="mobileFilterLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="mobileFilterLabel">{{ __('web.filter') }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="{{ __('guides.close') }}"></button>
        </div>
        <div class="offcanvas-body p-0">
            <form method="GET" action="{{ $filterAction }}" class="filter-form">
                @if (request('sort') && request('sort') !== 'newest')
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif
                @if (filled($search ?? null))
                    <input type="hidden" name="search" value="{{ $search }}">
                @endif
                @include('product.partials.filters', ['mode' => 'stack', 'idPrefix' => 'm'])
                <div class="filter-buttons p-3 border-top">
                    <button type="submit" class="btn-filter apply">{{ __('web.filter') }}</button>
                    <a href="{{ $clearUrl }}" class="btn-filter clear">{{ __('web.clear_filters') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>
