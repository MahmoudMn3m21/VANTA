<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('discount_codes.title')">
                <x-slot name="actions">
                    <x-admin.add-button :href="\App\Support\AdminListReturn::addUrl('discountCodes.edit', 'discountCodes')" :label="__('admin_sidebar.add_discount_code')" />
                </x-slot>
            </x-admin.page-header>

            <x-admin.discount-tabs />

            <div class="admin-filter filter-card mb-4">
                <div class="filter-header">
                    <h5>{{ __('table.filter') }}</h5>
                </div>
                <div class="filter-body">
                    <form method="GET" class="row g-2">
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label" for="discount-filter-search">{{ __('table.code') }}</label>
                            <div class="admin-search-field">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <input type="text" name="search" id="discount-filter-search" class="form-control" placeholder="{{ __('table.search_code_placeholder') }}" value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label" for="discount-filter-min">{{ __('table.min_discount') }}</label>
                            <input type="number" name="min_discount" id="discount-filter-min" class="form-control" placeholder="0" value="{{ request('min_discount') }}">
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label" for="discount-filter-max">{{ __('table.max_discount') }}</label>
                            <input type="number" name="max_discount" id="discount-filter-max" class="form-control" placeholder="100" value="{{ request('max_discount') }}">
                        </div>
                        <div class="col-12">
                            <div class="filter-buttons admin-filter-actions">
                                <button type="submit" class="admin-btn-primary btn-apply">{{ __('table.apply') }}</button>
                                <a href="{{ route('discountCodes.list') }}" class="admin-btn-secondary btn-clear">{{ __('table.clear') }}</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <x-data-table :headers="$headers" :rows="$rows" :url="$url" />
        </div>

        <div class="mt-4">
            {{ $data->links('vendor.pagination.bootstrap-5') }}
        </div>
    </div>
</main>

<x-admin.footer />
