<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

<link rel="stylesheet" href="{{ asset('admin/assets/css/admin-dashboard.css') }}?v={{ filemtime(public_path('admin/assets/css/admin-dashboard.css')) }}">

@php
    $locale = app()->getLocale();
    $dashDate = \Illuminate\Support\Carbon::now()->locale($locale);
    $changeBadge = function ($pct) {
        if ($pct === null) {
            return '';
        }
        $value = abs($pct);
        if ($pct > 0) {
            $cls = 'is-up';
            $label = __('dashboard.change_up', ['value' => $value]);
        } elseif ($pct < 0) {
            $cls = 'is-down';
            $label = __('dashboard.change_down', ['value' => $value]);
        } else {
            $cls = 'is-flat';
            $label = __('dashboard.change_flat');
        }

        return '<span class="vanta-dash-delta '.$cls.'">'.$label.'</span>';
    };
@endphp

<main id="main">
    <div class="container-fluid admin-page pt-3 pt-md-4">
        <div class="vanta-dash">
            <header class="vanta-dash-head">
                <div>
                    <p class="vanta-dash-kicker">{{ __('dashboard.home') }}</p>
                    <h1>{{ __('dashboard.dashboard') }}</h1>
                    <p class="vanta-dash-lead">{{ __('dashboard.lead') }}</p>
                </div>
                <div class="vanta-dash-head-meta">
                    <time class="vanta-dash-date" datetime="{{ $dashDate->toDateString() }}">{{ $dashDate->translatedFormat('l j F Y') }}</time>
                    <span class="visually-hidden">
                        {{ __('dashboard.live_now') }}:
                        <span id="live-count">{{ $liveCount }}</span>
                    </span>
                </div>
            </header>

            <section class="vanta-dash-kpis" aria-label="{{ __('dashboard.dashboard') }}">
                <article class="vanta-dash-card vanta-dash-kpi">
                    <div>
                        <h2 class="vanta-dash-kpi-label">{{ __('dashboard.live_now') }}</h2>
                        <p class="vanta-dash-kpi-value" id="live-count-card">{{ $liveCount }}</p>
                    </div>
                    <span class="vanta-dash-kpi-icon" aria-hidden="true"><i class="bi bi-broadcast"></i></span>
                </article>
                <article class="vanta-dash-card vanta-dash-kpi">
                    <div>
                        <h2 class="vanta-dash-kpi-label">{{ __('dashboard.today_revenue') }}</h2>
                        <p class="vanta-dash-kpi-value" id="today-revenue">{{ number_format($todaySales['revenue'], 0) }}</p>
                        <p class="vanta-dash-kpi-meta">
                            <span>{{ __('dashboard.currency') }}</span>
                            {!! $changeBadge($todayKpis['change']['revenue'] ?? null) !!}
                            @if (($todayKpis['change']['revenue'] ?? null) !== null)
                                <span>{{ __('dashboard.vs_previous') }}</span>
                            @endif
                        </p>
                    </div>
                    <span class="vanta-dash-kpi-icon" aria-hidden="true"><i class="bi bi-cash"></i></span>
                </article>
                <article class="vanta-dash-card vanta-dash-kpi">
                    <div>
                        <h2 class="vanta-dash-kpi-label">{{ __('dashboard.today_orders') }}</h2>
                        <p class="vanta-dash-kpi-value" id="today-orders">{{ $todaySales['orders'] }}</p>
                        <p class="vanta-dash-kpi-meta">
                            {!! $changeBadge($todayKpis['change']['orders'] ?? null) !!}
                            @if (($todayKpis['change']['orders'] ?? null) !== null)
                                <span>{{ __('dashboard.vs_previous') }}</span>
                            @endif
                        </p>
                    </div>
                    <span class="vanta-dash-kpi-icon" aria-hidden="true"><i class="bi bi-bag-check"></i></span>
                </article>
                <a class="vanta-dash-card vanta-dash-kpi vanta-dash-kpi-link" href="{{ route('order.list') }}?status=Pending" aria-label="{{ __('dashboard.open_pending_orders') }}">
                    <div>
                        <h2 class="vanta-dash-kpi-label">{{ __('dashboard.pending_orders') }}</h2>
                        <p class="vanta-dash-kpi-value" id="pending-count-card" data-admin-notify="pending_orders">{{ $pendingOrders }}</p>
                        <span class="visually-hidden" id="pending-count" data-admin-notify="pending_orders">{{ $pendingOrders }}</span>
                    </div>
                    <span class="vanta-dash-kpi-icon" aria-hidden="true"><i class="bi bi-hourglass-split"></i></span>
                </a>
            </section>

            <section class="vanta-dash-charts">
                <article class="vanta-dash-card">
                    <div class="vanta-dash-card-head">
                        <h2>{{ __('dashboard.revenue_chart') }}</h2>
                        <span class="vanta-dash-card-note">{{ __('dashboard.last_7_days') }}</span>
                    </div>
                    <div class="vanta-dash-chart">
                        <canvas id="chartRevenue" aria-label="{{ __('dashboard.revenue_chart') }}"></canvas>
                    </div>
                </article>
                <article class="vanta-dash-card">
                    <div class="vanta-dash-card-head">
                        <h2>{{ __('dashboard.traffic_chart') }}</h2>
                        <span class="vanta-dash-card-note">{{ __('dashboard.last_7_days') }}</span>
                    </div>
                    <div class="vanta-dash-chart is-compact">
                        <canvas id="chartTraffic" aria-label="{{ __('dashboard.traffic_chart') }}"></canvas>
                    </div>
                    <dl class="vanta-dash-facts">
                        <div>
                            <dt>{{ __('dashboard.page_views_today') }}</dt>
                            <dd>{{ number_format($todayKpis['current']['page_views']) }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('dashboard.orders_last_7_days') }}</dt>
                            <dd>{{ $weekSales['orders'] }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('dashboard.total_registered_users') }}</dt>
                            <dd>{{ number_format($totalUsers) }}</dd>
                        </div>
                    </dl>
                </article>
            </section>

            <section class="vanta-dash-lower">
                <article class="vanta-dash-card">
                    <div class="vanta-dash-card-head">
                        <h2>{{ __('dashboard.activity_feed') }}</h2>
                        <a href="{{ route('order.list') }}">{{ __('dashboard.view_all_orders') }}</a>
                    </div>
                    <ul class="vanta-dash-feed" id="activity-feed">
                        @forelse ($activityFeed as $entry)
                            <li class="vanta-dash-feed-item">
                                <a href="{{ $entry['url'] }}" class="vanta-dash-feed-link">
                                    <span class="vanta-dash-feed-icon" aria-hidden="true">
                                        <i class="bi {{ $entry['icon'] }}"></i>
                                    </span>
                                    <span class="vanta-dash-feed-copy">
                                        <span class="vanta-dash-feed-title">{{ $entry['title'] }}</span>
                                        <span class="vanta-dash-feed-meta">{{ $entry['subtitle'] }}</span>
                                    </span>
                                    <time class="vanta-dash-feed-time" @if ($entry['at']) datetime="{{ $entry['at']->toIso8601String() }}" @endif>{{ $entry['at']?->diffForHumans() }}</time>
                                </a>
                            </li>
                        @empty
                            <li class="vanta-dash-empty">{{ __('dashboard.no_activity') }}</li>
                        @endforelse
                    </ul>
                </article>

                <article class="vanta-dash-card">
                    <div class="vanta-dash-card-head">
                        <h2>{{ __('dashboard.quick_actions') }}</h2>
                    </div>
                    <nav class="vanta-dash-actions" aria-label="{{ __('dashboard.quick_actions') }}">
                        <a class="vanta-dash-action" href="{{ route('admin.contact.list') }}">
                            <i class="bi bi-envelope" aria-hidden="true"></i>
                            <span>{{ __('dashboard.unread_messages') }}</span>
                            <span class="vanta-dash-count" id="unread-messages-count" data-admin-notify="unread_messages">{{ $notify['unread_messages'] ?? 0 }}</span>
                        </a>
                        <a class="vanta-dash-action" href="{{ \App\Support\AdminListReturn::addUrl('products.edit', 'products') }}">
                            <i class="bi bi-plus-lg" aria-hidden="true"></i>
                            <span>{{ __('dashboard.quick_add_product') }}</span>
                        </a>
                        <a class="vanta-dash-action" href="{{ route('admin.analytics') }}">
                            <i class="bi bi-graph-up" aria-hidden="true"></i>
                            <span>{{ __('dashboard.full_analytics') }}</span>
                        </a>
                        <a class="vanta-dash-action" href="{{ route('admin.settings.branding') }}#home-tiles">
                            <i class="bi bi-palette" aria-hidden="true"></i>
                            <span>{{ __('dashboard.manage_home_images') }}</span>
                        </a>
                        <a class="vanta-dash-action" href="{{ \App\Support\AdminListReturn::addUrl('discountCodes.edit', 'discountCodes') }}">
                            <i class="bi bi-percent" aria-hidden="true"></i>
                            <span>{{ __('dashboard.quick_add_discount') }}</span>
                        </a>
                        <a class="vanta-dash-action" href="{{ route('users.list') }}?new=1">
                            <i class="bi bi-people" aria-hidden="true"></i>
                            <span>{{ __('dashboard.view_users') }}</span>
                            <span class="vanta-dash-count" id="new-users-count" data-admin-notify="new_users">{{ $notify['new_users'] ?? 0 }}</span>
                        </a>
                        <a class="vanta-dash-action" href="{{ route('admin.guest.list') }}?new=1">
                            <i class="bi bi-person-badge" aria-hidden="true"></i>
                            <span>{{ __('dashboard.view_guests') }}</span>
                            <span class="vanta-dash-count" id="new-guests-count" data-admin-notify="new_guests">{{ $notify['new_guests'] ?? 0 }}</span>
                        </a>
                    </nav>
                </article>
            </section>
        </div>
    </div>
</main>

<x-admin.footer />

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const revenue = @json($chartRevenue);
    const traffic = @json($chartViews);
    const pageLabel = @json(__('dashboard.chart_pages'));
    const productLabel = @json(__('dashboard.chart_products'));

    let revenueChart = null;
    let trafficChart = null;

    function chartScaleColors() {
        if (window.AdminTheme && typeof window.AdminTheme.chartColors === 'function') {
            return window.AdminTheme.chartColors();
        }

        return {
            grid: 'rgba(0,0,0,0.08)',
            text: '#6b7280',
            revenueLine: '#198754',
            revenueFill: 'rgba(25,135,84,0.1)',
            barPrimary: '#0d6efd',
            barSecondary: '#6c757d',
        };
    }

    function buildCharts() {
        if (typeof Chart === 'undefined') {
            return;
        }

        const c = chartScaleColors();
        const revenueCanvas = document.getElementById('chartRevenue');
        const trafficCanvas = document.getElementById('chartTraffic');

        if (revenueCanvas) {
            if (revenueChart) {
                revenueChart.destroy();
            }
            revenueChart = new Chart(revenueCanvas, {
                type: 'line',
                data: {
                    labels: revenue.labels,
                    datasets: [{
                        label: @json(__('dashboard.revenue_chart')),
                        data: revenue.revenue,
                        borderColor: c.revenueLine,
                        backgroundColor: c.revenueFill,
                        fill: true,
                        tension: 0.3,
                        pointRadius: 2,
                        pointHoverRadius: 4,
                        borderWidth: 1.5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#191919',
                            titleColor: '#f5f5f5',
                            bodyColor: '#f5f5f5',
                            borderColor: '#c8b8a2',
                            borderWidth: 1,
                            displayColors: false
                        }
                    },
                    scales: {
                        x: { ticks: { color: c.text, maxRotation: 0, autoSkip: true }, grid: { color: c.grid } },
                        y: { beginAtZero: true, ticks: { color: c.text }, grid: { color: c.grid } }
                    }
                }
            });
        }

        if (trafficCanvas) {
            if (trafficChart) {
                trafficChart.destroy();
            }
            trafficChart = new Chart(trafficCanvas, {
                type: 'bar',
                data: {
                    labels: traffic.labels,
                    datasets: [
                        { label: pageLabel, data: traffic.pageViews, backgroundColor: c.barPrimary, borderRadius: 1, maxBarThickness: 18 },
                        { label: productLabel, data: traffic.productViews, backgroundColor: c.barSecondary, borderRadius: 1, maxBarThickness: 18 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { color: c.text, boxWidth: 10, font: { family: 'Cairo', size: 11 } } },
                        tooltip: {
                            backgroundColor: '#191919',
                            titleColor: '#f5f5f5',
                            bodyColor: '#f5f5f5',
                            borderColor: '#c8b8a2',
                            borderWidth: 1
                        }
                    },
                    scales: {
                        x: { ticks: { color: c.text, maxRotation: 0, autoSkip: true }, grid: { color: c.grid } },
                        y: { beginAtZero: true, ticks: { color: c.text }, grid: { color: c.grid } }
                    }
                }
            });
        }
    }

    buildCharts();
    window.addEventListener('admin-theme-changed', buildCharts);

    const liveRefreshMs = {{ (int) config('analytics.live_refresh_seconds', 15) * 1000 }};
    function pollLiveCount() {
        fetch(@json(route('admin.dashboard.stats')), {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                const count = data.live_count;
                if (count === undefined || count === null) return;
                const badge = document.getElementById('live-count');
                const card = document.getElementById('live-count-card');
                if (badge) badge.textContent = count;
                if (card) card.textContent = count;
            })
            .catch(function () {});
    }
    setInterval(pollLiveCount, liveRefreshMs);
})();
</script>
