<x-admin.header />
<x-admin.aside />

<x-admin.navbar />

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('products.title')">
                <x-slot name="actions">
                    <x-admin.add-button :href="\App\Support\AdminListReturn::addUrl('products.edit', 'products')" :label="__('admin_sidebar.add_product')" />
                </x-slot>
            </x-admin.page-header>

            <div class="admin-filter filter-card mb-4">
                <div class="filter-header">
                    <h5>{{ __('table.filter') }}</h5>
                </div>
                <div class="filter-body">
                    <form method="GET" action="{{ route('products.list') }}" class="row g-2">
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <label class="form-label" for="product-filter-search">{{ __('table.search') }}</label>
                            <div class="admin-search-field">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <input type="text" name="search" id="product-filter-search" class="form-control" placeholder="{{ __('table.search_product_placeholder') }}" value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <label class="form-label" for="product-filter-category">{{ __('table.category') }}</label>
                            <select name="category_id" id="product-filter-category" class="form-select">
                                <option value="">{{ __('table.all') }}</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <label class="form-label" for="product-filter-type">{{ __('products.type') }}</label>
                            <select name="type_id" id="product-filter-type" class="form-select">
                                <option value="">{{ __('table.all') }}</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->id }}" {{ request('type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <label class="form-label" for="product-filter-season">{{ __('products.season') }}</label>
                            <select name="season_id" id="product-filter-season" class="form-select">
                                <option value="">{{ __('table.all') }}</option>
                                @foreach($seasons as $season)
                                    <option value="{{ $season->id }}" {{ request('season_id') == $season->id ? 'selected' : '' }}>{{ $season->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <label class="form-label" for="product-filter-color">{{ __('table.color') }}</label>
                            <select name="color" id="product-filter-color" class="form-select">
                                <option value="">{{ __('table.all') }}</option>
                                @foreach($colors as $c)
                                    <option value="{{ $c }}" {{ request('color') == $c ? 'selected' : '' }}>{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-1 col-md-4 col-sm-6">
                            <label class="form-label" for="product-filter-min">{{ __('table.min') }}</label>
                            <input type="number" name="min_price" id="product-filter-min" class="form-control" placeholder="0" value="{{ request('min_price') }}" min="0">
                        </div>

                        <div class="col-lg-1 col-md-4 col-sm-6">
                            <label class="form-label" for="product-filter-max">{{ __('table.max') }}</label>
                            <input type="number" name="max_price" id="product-filter-max" class="form-control" placeholder="999" value="{{ request('max_price') }}" min="0">
                        </div>

                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <label class="form-label" for="product-filter-stock">{{ __('table.stock') }}</label>
                            <select name="stock_status" id="product-filter-stock" class="form-select">
                                <option value="">{{ __('table.all') }}</option>
                                <option value="in_stock" {{ request('stock_status') == 'in_stock' ? 'selected' : '' }}>{{ __('table.in_stock') }}</option>
                                <option value="out_of_stock" {{ request('stock_status') == 'out_of_stock' ? 'selected' : '' }}>{{ __('table.out_of_stock') }}</option>
                            </select>
                        </div>

                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <label class="form-label" for="product-filter-highest">{{ __('table.status_highest') }}</label>
                            <select name="highest" id="product-filter-highest" class="form-select">
                                <option value="">{{ __('table.all') }}</option>
                                <option value="1" {{ request('highest') === '1' ? 'selected' : '' }}>{{ __('table.status_highest') }}</option>
                                <option value="0" {{ request('highest') === '0' ? 'selected' : '' }}>{{ __('table.status_normal') }}</option>
                            </select>
                            @if (request('highest') === '1')
                                <button type="submit" form="clear-highest-form" class="admin-btn-secondary btn-clear mt-2 w-100">
                                    {{ __('products.clear_highest') }}
                                </button>
                            @endif
                        </div>

                        <div class="col-12">
                            <div class="filter-buttons admin-filter-actions">
                                <button type="submit" class="admin-btn-primary btn-apply">{{ __('table.apply') }}</button>
                                <a href="{{ route('products.list') }}" class="admin-btn-secondary btn-clear">{{ __('table.clear') }}</a>
                            </div>
                        </div>
                    </form>
                    <form id="clear-highest-form"
                        method="POST"
                        action="{{ route('admin.products.clearHighest') }}"
                        data-admin-confirm-message="{{ __('products.confirm_clear_highest') }}">
                        @csrf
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
