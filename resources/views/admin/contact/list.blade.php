<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('messages.title')" />

            <div class="admin-filter filter-card mb-4">
                <div class="filter-header">
                    <h5>{{ __('table.filter') }}</h5>
                </div>
                <div class="filter-body">
                    <form method="GET" class="row g-2">
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label" for="contact-filter-search">{{ __('table.name') }}</label>
                            <div class="admin-search-field">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <input type="text" name="search" id="contact-filter-search" class="form-control" placeholder="{{ __('table.search_by_name') }}" value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label" for="contact-filter-email">{{ __('table.email') }}</label>
                            <input type="email" name="email" id="contact-filter-email" class="form-control" placeholder="{{ __('table.search_by_email') }}" value="{{ request('email') }}">
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label" for="contact-filter-phone">{{ __('table.phone') }}</label>
                            <input type="tel" name="phone" id="contact-filter-phone" class="form-control" placeholder="{{ __('table.search_by_phone') }}" value="{{ request('phone') }}">
                        </div>
                        <div class="col-12">
                            <div class="filter-buttons admin-filter-actions">
                                <button type="submit" class="admin-btn-primary btn-apply">{{ __('table.apply') }}</button>
                                <a href="{{ route('admin.contact.list') }}" class="admin-btn-secondary btn-clear">{{ __('table.clear') }}</a>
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
