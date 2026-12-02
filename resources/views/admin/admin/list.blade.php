<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('admin_list.title')">
                <x-slot name="actions">
                    <x-admin.add-button :href="\App\Support\AdminListReturn::addUrl('admin.create', 'admins')" :label="__('admin_sidebar.add_admin')" />
                </x-slot>
            </x-admin.page-header>

            <div class="admin-filter filter-card mb-4">
                <div class="filter-header">
                    <h5>{{ __('table.filter') }}</h5>
                </div>
                <div class="filter-body">
                    <form method="GET" class="row g-2">
                        <div class="col-lg-3 col-md-6">
                            <label class="form-label" for="admin-filter-search">{{ __('table.name_email') }}</label>
                            <div class="admin-search-field">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <input type="text" name="search" id="admin-filter-search" class="form-control" placeholder="{{ __('table.search_name_email_placeholder') }}" value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="filter-buttons admin-filter-actions">
                                <button type="submit" class="admin-btn-primary btn-apply">{{ __('table.apply') }}</button>
                                <a href="{{ route('admin.list') }}" class="admin-btn-secondary btn-clear">{{ __('table.clear') }}</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <x-data-table :headers="$headers" :rows="$rows" :url="$url" />

            <div class="mt-4">
                {{ $admins->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</main>

<x-admin.footer />
