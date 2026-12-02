@php
    $navItems = [
        ['route' => 'account.dashboard', 'label' => 'account.dashboard', 'icon' => 'fa-gauge-high', 'active' => request()->routeIs('account.dashboard')],
        ['route' => 'account.orders', 'label' => 'account.orders', 'icon' => 'fa-box', 'active' => request()->routeIs('account.orders*')],
        ['route' => 'account.addresses', 'label' => 'account.addresses', 'icon' => 'fa-location-dot', 'active' => request()->routeIs('account.addresses*')],
        ['route' => 'account.profile', 'label' => 'account.profile', 'icon' => 'fa-user', 'active' => request()->routeIs('account.profile*')],
        ['route' => 'account.favorites', 'label' => 'account.favorites', 'icon' => 'fa-heart', 'active' => request()->routeIs('account.favorites')],
        ['route' => 'account.reviews', 'label' => 'account.reviews', 'icon' => 'fa-star', 'active' => request()->routeIs('account.reviews')],
    ];
@endphp

<aside class="account-sidebar tw-border tw-border-vanta-line tw-bg-vanta-raised tw-p-5 lg:tw-sticky lg:tw-top-28">
    <div class="account-sidebar-user tw-mb-6 tw-flex tw-items-center tw-gap-3">
        <div class="account-avatar tw-flex tw-h-11 tw-w-11 tw-shrink-0 tw-items-center tw-justify-center tw-border tw-border-vanta-accent tw-font-display tw-text-lg tw-text-vanta-accent">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
        <div class="tw-min-w-0">
            <div class="tw-truncate tw-font-display tw-text-xl tw-text-vanta-text">{{ Auth::user()->name }}</div>
            <div class="tw-truncate tw-font-sans tw-text-xs tw-text-vanta-muted">{{ Auth::user()->email }}</div>
        </div>
    </div>

    <nav class="account-nav tw-flex tw-flex-col tw-gap-1" aria-label="{{ __('account.title') }}">
        @foreach ($navItems as $item)
            <a href="{{ route($item['route']) }}"
                class="account-nav-link tw-flex tw-items-center tw-gap-3 tw-px-2 tw-py-2.5 tw-font-sans tw-text-sm tw-text-vanta-muted tw-no-underline hover:tw-text-vanta-text {{ $item['active'] ? 'active tw-text-vanta-text' : '' }}"
                @if ($item['active']) aria-current="page" @endif>
                <i class="fa-solid {{ $item['icon'] }} tw-w-4 tw-text-center tw-text-vanta-accent" aria-hidden="true"></i>
                <span>{{ __($item['label']) }}</span>
            </a>
        @endforeach

        <form action="{{ route('logout') }}" method="POST" class="tw-mt-4 tw-border-t tw-border-vanta-line tw-pt-3">
            @csrf
            <button type="submit" class="account-nav-link account-nav-logout tw-flex tw-w-full tw-items-center tw-gap-3 tw-border-0 tw-bg-transparent tw-px-2 tw-py-2.5 tw-text-start tw-font-sans tw-text-sm tw-text-vanta-muted hover:tw-text-vanta-text">
                <i class="fa-solid fa-right-from-bracket tw-w-4 tw-text-center" aria-hidden="true"></i>
                <span>{{ __('account.logout') }}</span>
            </button>
        </form>
    </nav>
</aside>
