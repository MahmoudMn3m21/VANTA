<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('city_list.title')">
                <x-slot name="actions">
                    <x-admin.add-button :href="\App\Support\AdminListReturn::addUrl('cities.edit', 'cities')" :label="__('admin_sidebar.add_city')" />
                </x-slot>
            </x-admin.page-header>

            <div class="admin-filter filter-card mb-4">
                <div class="filter-header">
                    <h5>{{ __('table.filter') }}</h5>
                </div>
                <div class="filter-body">
                    <form method="GET" class="row g-2">
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label" for="city-filter-search">{{ __('table.name') }}</label>
                            <div class="admin-search-field">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <input type="text" name="search" id="city-filter-search" class="form-control" placeholder="{{ __('table.search_by_name') }}" value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label" for="city-filter-min">{{ __('table.min_price') }}</label>
                            <input type="number" name="min_price" id="city-filter-min" class="form-control" placeholder="0" value="{{ request('min_price') }}" step="0.01">
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label" for="city-filter-max">{{ __('table.max_price') }}</label>
                            <input type="number" name="max_price" id="city-filter-max" class="form-control" placeholder="999" value="{{ request('max_price') }}" step="0.01">
                        </div>
                        <div class="col-12">
                            <div class="filter-buttons admin-filter-actions">
                                <button type="submit" class="admin-btn-primary btn-apply">{{ __('table.apply') }}</button>
                                <a href="{{ route('cities.list') }}" class="admin-btn-secondary btn-clear">{{ __('table.clear') }}</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <x-data-table :headers="$headers" :rows="$rows" :url="$url" />

            <div class="mt-4">
                {{ $data->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</main>

<x-admin.footer />
