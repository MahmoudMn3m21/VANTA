<x-admin.header />
<x-admin.aside />
<x-admin.navbar />
@php $isRtl = app()->getLocale() === 'ar'; @endphp

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('users.users_title')" />

            <div class="admin-filter filter-card mb-4">
                <div class="filter-header">
                    <h5>{{ __('table.filter') }}</h5>
                </div>
                <div class="filter-body">
                    <form method="GET" class="row g-3">
                        <div class="col-lg-4 col-md-6">
                            <label class="form-label" for="user-filter-search">{{ __('users.filter_search') }}</label>
                            <div class="admin-search-field">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <input type="text" name="search" id="user-filter-search" class="form-control"
                                    placeholder="{{ __('users.filter_search_placeholder') }}"
                                    value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label" for="user-filter-status">{{ __('users.status') }}</label>
                            <select name="status" id="user-filter-status" class="form-select">
                                <option value="">{{ __('users.filter_all') }}</option>
                                <option value="active" @selected(request('status') === 'active')>{{ __('users.status_active') }}</option>
                                <option value="inactive" @selected(request('status') === 'inactive')>{{ __('users.status_inactive') }}</option>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-4 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="has_orders" value="1" id="has_orders"
                                    @checked(request()->boolean('has_orders'))>
                                <label class="form-check-label" for="has_orders">{{ __('users.filter_has_orders') }}</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="new" value="1" id="new_users"
                                    @checked(request()->boolean('new'))>
                                <label class="form-check-label" for="new_users">{{ __('users.filter_new') }}</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="filter-buttons admin-filter-actions">
                                <button type="submit" class="admin-btn-primary btn-apply">{{ __('users.apply_filters') }}</button>
                                <a href="{{ route('users.list') }}" class="admin-btn-secondary btn-clear">{{ __('users.clear_filters') }}</a>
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
                            <th>{{ __('users.name') }}</th>
                            <th>{{ __('users.email') }}</th>
                            <th>{{ __('users.kpi_orders') }}</th>
                            <th>{{ __('users.kpi_last_order') }}</th>
                            <th>{{ __('users.joined') }}</th>
                            <th>{{ __('users.status') }}</th>
                            <th class="admin-col-action">{{ __('table.headers.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td data-label="{{ __('table.headers.id') }}">{{ $user->id }}</td>
                                <td data-label="{{ __('users.name') }}">
                                    {{ $user->name }}
                                    @if ($user->created_at && $user->created_at->gte(now()->subDays(7)))
                                        <span class="admin-badge is-accent">{{ __('users.badge_new') }}</span>
                                    @endif
                                </td>
                                <td data-label="{{ __('users.email') }}">{{ $user->email }}</td>
                                <td data-label="{{ __('users.kpi_orders') }}">{{ $user->order_count }}</td>
                                <td data-label="{{ __('users.kpi_last_order') }}">
                                    @if ($user->last_order_at)
                                        {{ \Carbon\Carbon::parse($user->last_order_at)->format('M d, Y') }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td data-label="{{ __('users.joined') }}">{{ $user->created_at->format('M d, Y') }}</td>
                                <td data-label="{{ __('users.status') }}">
                                    <span class="admin-status-pill {{ $user->is_active ? 'is-on' : '' }}">
                                        {{ $user->is_active ? __('users.status_active') : __('users.status_inactive') }}
                                    </span>
                                </td>
                                <td class="admin-col-action" data-label="{{ __('table.headers.action') }}">
                                    @php $actionsAlign = $isRtl ? 'justify-content-start' : 'justify-content-end'; @endphp
                                    <div class="table-actions {{ $actionsAlign }} table-actions--multi">
                                        <x-admin.view-link :href="route('user.show', $user->id)" />
                                        <form method="POST" action="{{ route('admin.users.toggleStatus', $user->id) }}" class="table-actions-form">
                                            @csrf
                                            <button type="submit" class="admin-status-pill {{ $user->is_active ? 'is-on' : '' }}">
                                                {{ $user->is_active ? __('table.status_active') : __('table.status_inactive') }}
                                            </button>
                                        </form>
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
                {{ $users->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</main>

<x-admin.footer />
