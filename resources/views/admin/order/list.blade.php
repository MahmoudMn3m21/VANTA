<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('orders.title')" />

            <div class="admin-filter filter-card mb-4">
                <div class="filter-header">
                    <h5>{{ __('table.filter') }}</h5>
                </div>
                <div class="filter-body">
                    <form method="GET" class="row g-2">
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label" for="order-filter-id">{{ __('table.order_id') }}</label>
                            <input type="number" name="id" id="order-filter-id" class="form-control" placeholder="{{ __('table.order_id_placeholder') }}" value="{{ request('id') }}">
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label" for="order-filter-search">{{ __('table.search') }}</label>
                            <div class="admin-search-field">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <input type="text" name="search" id="order-filter-search" class="form-control" placeholder="{{ __('table.search_order_placeholder') }}" value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label" for="order-filter-status">{{ __('table.status') }}</label>
                            <select name="status" id="order-filter-status" class="form-select">
                                <option value="">{{ __('table.all_status') }}</option>
                                <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>{{ __('table.status_pending') }}</option>
                                <option value="Processing" {{ request('status') === 'Processing' ? 'selected' : '' }}>{{ __('table.status_processing') }}</option>
                                <option value="Completed" {{ request('status') === 'Completed' ? 'selected' : '' }}>{{ __('table.status_completed') }}</option>
                                <option value="Cancelled" {{ request('status') === 'Cancelled' ? 'selected' : '' }}>{{ __('table.status_cancelled') }}</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <div class="filter-buttons admin-filter-actions">
                                <button type="submit" class="admin-btn-primary btn-apply">{{ __('table.apply') }}</button>
                                <a href="{{ route('order.list') }}" class="admin-btn-secondary btn-clear">{{ __('table.clear') }}</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <x-data-table :headers="$headers" :rows="$rows" :url="$url"/>

            <div class="mt-4">
{{ $data->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</main>

<x-admin.footer />
