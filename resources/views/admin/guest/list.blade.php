<x-admin.header />
<x-admin.aside />
<x-admin.navbar />
@php $isRtl = app()->getLocale() === 'ar'; @endphp

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('guest.guest_title')" />

            <div class="admin-filter filter-card mb-4">
                <div class="filter-header">
                    <h5>{{ __('table.filter') }}</h5>
                </div>
                <div class="filter-body">
                    <form method="GET" class="row g-3">
                        <div class="col-lg-4 col-md-6">
                            <label class="form-label" for="guest-filter-search">{{ __('guest.filter_search') }}</label>
                            <div class="admin-search-field">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <input type="text" name="search" id="guest-filter-search" class="form-control"
                                    placeholder="{{ __('guest.filter_search_placeholder') }}"
                                    value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="has_orders" value="1" id="guest_has_orders"
                                    @checked(request()->boolean('has_orders'))>
                                <label class="form-check-label" for="guest_has_orders">{{ __('guest.filter_has_orders') }}</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="new" value="1" id="guest_new"
                                    @checked(request()->boolean('new'))>
                                <label class="form-check-label" for="guest_new">{{ __('guest.filter_new') }}</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="filter-buttons admin-filter-actions">
                                <button type="submit" class="admin-btn-primary btn-apply">{{ __('guest.apply_filters') }}</button>
                                <a href="{{ route('admin.guest.list') }}" class="admin-btn-secondary btn-clear">{{ __('guest.clear_filters') }}</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="admin-table-shell" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
            <div class="table-responsive admin-table-wrap">
                <table class="table table-modern admin-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('table.headers.id') }}</th>
                            <th>{{ __('guest.name') }}</th>
                            <th>{{ __('guest.email') }}</th>
                            <th>{{ __('guest.kpi_orders') }}</th>
                            <th>{{ __('guest.kpi_last_order') }}</th>
                            <th>{{ __('guest.joined') }}</th>
                            <th>{{ __('guest.type') }}</th>
                            <th class="admin-col-action">{{ __('table.headers.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($guests as $guest)
                            <tr>
                                <td data-label="{{ __('table.headers.id') }}">{{ $guest->id }}</td>
                                <td data-label="{{ __('guest.name') }}">
                                    {{ $guest->name }}
                                    @if ($guest->created_at && $guest->created_at->gte(now()->subDays(7)))
                                        <span class="admin-badge is-accent">{{ __('guest.badge_new') }}</span>
                                    @endif
                                </td>
                                <td data-label="{{ __('guest.email') }}">{{ $guest->email }}</td>
                                <td data-label="{{ __('guest.kpi_orders') }}">{{ $guest->orders_count }}</td>
                                <td data-label="{{ __('guest.kpi_last_order') }}">
                                    @if ($guest->last_order_at)
                                        {{ \Carbon\Carbon::parse($guest->last_order_at)->format('M d, Y') }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td data-label="{{ __('guest.joined') }}">{{ $guest->created_at->format('M d, Y') }}</td>
                                <td data-label="{{ __('guest.type') }}"><span class="admin-badge">{{ __('guest.badge_guest') }}</span></td>
                                <td class="admin-col-action" data-label="{{ __('table.headers.action') }}">
                                    @php $actionsAlign = $isRtl ? 'justify-content-start' : 'justify-content-end'; @endphp
                                    <div class="table-actions {{ $actionsAlign }}">
                                        <x-admin.view-link :href="route('admin.guest.show', $guest->id)" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="admin-table-empty-row">
                                <td colspan="8">
                                    <div class="admin-empty-state">
                                        <i class="bi bi-inbox" aria-hidden="true"></i>
                                        <p class="mb-0">{{ __('table.no_results') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            </div>

            <div class="mt-4">
                {{ $guests->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</main>

<x-admin.footer />
