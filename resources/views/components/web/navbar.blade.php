@php
    $departments = $branding->departmentMenus();
    $shopCategories = ($categories ?? collect())->take(8);
    $routeCategoryId = request()->route('id');
    $shopActive = request()->routeIs('product.List')
        && request('type_id') === null
        && ($routeCategoryId === null || $routeCategoryId === '');
    $homeActive = request()->routeIs('home');
    $otherLocale = app()->getLocale() === 'ar' ? 'en' : 'ar';
    $otherLocaleLabel = $otherLocale === 'ar' ? 'العربية' : 'English';
@endphp

<header class="vnav lux-header" data-vnav>
    @if ($branding->tagline())
        <div class="vnav-announce">
            <span>{{ $branding->tagline() }}</span>
        </div>
    @endif

    <div class="vnav-bar">
        <div class="vnav-side vnav-start">
            <button class="vnav-icon vnav-menu-open" type="button" data-vnav-open="drawer" aria-controls="mobileMenu" aria-expanded="false" aria-label="{{ __('web.menu') }}">
                <i class="fa-solid fa-bars-staggered" aria-hidden="true"></i>
            </button>

            <nav class="vnav-links" aria-label="{{ __('web.footer_shop') }}">
                <a href="{{ route('home') }}" class="vnav-link {{ $homeActive ? 'is-current' : '' }}" @if ($homeActive) aria-current="page" @endif>{{ __('web.home') }}</a>
                <a href="{{ route('product.List') }}" class="vnav-link {{ $shopActive ? 'is-current' : '' }}" @if ($shopActive) aria-current="page" @endif>{{ __('web.footer_shop') }}</a>

                @forelse ($departments as $department)
                    @php
                        $deptQuery = [];
                        parse_str((string) parse_url($department['url'], PHP_URL_QUERY), $deptQuery);
                        $deptActive = isset($deptQuery['type_id']) && (string) request('type_id') === (string) $deptQuery['type_id'];
                    @endphp
                    <div class="vnav-item" data-vnav-menu>
                        <a href="{{ $department['url'] }}" class="vnav-link {{ $deptActive ? 'is-current' : '' }}" aria-expanded="false" aria-haspopup="true" @if ($deptActive) aria-current="page" @endif>{{ $department['label'] }}</a>
                        @if (count($department['columns']) > 0)
                            <div class="vnav-drop" id="vnav-menu-{{ $department['key'] }}">
                                <a href="{{ $department['url'] }}" class="vnav-drop-all">{{ $department['shop_label'] }}</a>
                                @foreach ($department['columns'] as $column)
                                    <p class="vnav-kicker">{{ $column['title'] }}</p>
                                    @foreach ($column['links'] as $link)
                                        @php
                                            $linkCategoryId = null;
                                            if (preg_match('#/category/([^/?]+)#', (string) $link['url'], $linkMatch)) {
                                                $linkCategoryId = $linkMatch[1];
                                            }
                                            $linkActive = $routeCategoryId !== null && (string) $linkCategoryId === (string) $routeCategoryId;
                                        @endphp
                                        <a href="{{ $link['url'] }}" class="vnav-drop-link {{ $linkActive ? 'is-current' : '' }}" @if ($linkActive) aria-current="page" @endif>{{ $link['name'] }}</a>
                                    @endforeach
                                @endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    @foreach ($shopCategories as $category)
                        <a href="{{ route('product.List', ['id' => $category->id]) }}" class="vnav-link {{ (string) $routeCategoryId === (string) $category->id ? 'is-current' : '' }}" @if ((string) $routeCategoryId === (string) $category->id) aria-current="page" @endif>{{ $category->name }}</a>
                    @endforeach
                @endforelse
            </nav>
        </div>

        <a class="vnav-mark" href="{{ route('home') }}" aria-label="{{ $branding->siteName() }}">
            <x-branding.logo :link="false" dark />
        </a>

        <div class="vnav-side vnav-end">
            <a href="{{ url('/lang/'.$otherLocale) }}" class="vnav-icon vnav-locale" aria-label="{{ $otherLocaleLabel }}">
                <i class="bi bi-translate" aria-hidden="true"></i>
            </a>

            <button type="button" class="vnav-icon vnav-search-open" data-vnav-open="search" aria-controls="searchModal" aria-expanded="false" aria-label="{{ __('web.search') }}">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            </button>

            @auth
                <div class="vnav-account" data-vnav-account>
                    <button type="button" class="vnav-icon" data-vnav-account-btn aria-expanded="false" aria-label="{{ __('account.account_menu') }}">
                        <i class="fa-solid fa-user" aria-hidden="true"></i>
                    </button>
                    <div class="vnav-account-menu" hidden>
                        <p class="vnav-account-name">{{ Auth::user()->name }}</p>
                        <a href="{{ route('account.dashboard') }}">{{ __('account.dashboard') }}</a>
                        <a href="{{ route('account.orders') }}">{{ __('account.orders') }}</a>
                        <a href="{{ route('account.favorites') }}">{{ __('account.favorites') }}</a>
                        <a href="{{ route('account.profile') }}">{{ __('account.profile') }}</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit">{{ __('account.logout') }}</button>
                        </form>
                    </div>
                </div>
                <a href="{{ route('account.favorites') }}" class="vnav-icon vnav-fav" aria-label="{{ __('account.favorites') }}">
                    <i class="bi bi-heart" aria-hidden="true"></i>
                </a>
            @else
                <a href="{{ route('login') }}" class="vnav-icon vnav-account-link" title="{{ __('account.login') }}" aria-label="{{ __('account.login') }}">
                    <i class="fa-solid fa-user" aria-hidden="true"></i>
                </a>
                <a href="{{ route('login') }}" class="vnav-icon vnav-fav" aria-label="{{ __('account.favorites') }}">
                    <i class="bi bi-heart" aria-hidden="true"></i>
                </a>
            @endauth

            <a href="{{ route('cart.index') }}" class="vnav-icon vnav-cart lux-cart storefront-cart-btn" aria-label="{{ __('web.footer_cart') }}">
                <svg class="storefront-cart-svg" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .49.598l-1 5a.5.5 0 0 1-.465.401l-9.397.472L4.415 11H13a.5.5 0 0 1 0 1H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l.84 4.479 9.144-.459L13.89 4z"/>
                    <path d="M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                </svg>
                <span class="badge-cart cart-count">{{ $cartCount ?? 0 }}</span>
            </a>
        </div>
    </div>
</header>

<div class="vnav-drawer" id="mobileMenu" data-vnav-drawer hidden>
    <div class="vnav-drawer-head">
        <p id="mobileMenuLabel">{{ __('web.menu') }}</p>
        <button type="button" class="vnav-icon" data-vnav-close="drawer" aria-label="{{ __('guides.close') }}">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </div>
    <div class="vnav-drawer-body">
        <a href="{{ route('home') }}" class="vnav-drawer-main">{{ __('web.home') }}</a>
        <a href="{{ route('product.List') }}" class="vnav-drawer-main {{ $shopActive ? 'is-current' : '' }}" @if ($shopActive) aria-current="page" @endif>{{ __('web.footer_shop') }}</a>
        @forelse ($departments as $department)
            <div class="vnav-fold">
                <button type="button" class="vnav-fold-btn" aria-expanded="false">
                    <span>{{ $department['label'] }}</span>
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                </button>
                <div class="vnav-fold-panel" hidden>
                    <a href="{{ $department['url'] }}" class="vnav-fold-all">{{ $department['shop_label'] }}</a>
                    @foreach ($department['columns'] as $column)
                        <p class="vnav-kicker">{{ $column['title'] }}</p>
                        @foreach ($column['links'] as $link)
                            @php
                                $linkCategoryId = null;
                                if (preg_match('#/category/([^/?]+)#', (string) $link['url'], $linkMatch)) {
                                    $linkCategoryId = $linkMatch[1];
                                }
                                $linkActive = $routeCategoryId !== null && (string) $linkCategoryId === (string) $routeCategoryId;
                            @endphp
                            <a href="{{ $link['url'] }}" class="{{ $linkActive ? 'is-current' : '' }}" @if ($linkActive) aria-current="page" @endif>{{ $link['name'] }}</a>
                        @endforeach
                    @endforeach
                </div>
            </div>
        @empty
            @foreach ($shopCategories as $category)
                <a href="{{ route('product.List', ['id' => $category->id]) }}" class="vnav-drawer-link {{ (string) $routeCategoryId === (string) $category->id ? 'is-current' : '' }}" @if ((string) $routeCategoryId === (string) $category->id) aria-current="page" @endif>{{ $category->name }}</a>
            @endforeach
        @endforelse

        <div class="vnav-drawer-rule"></div>
        <button type="button" class="vnav-drawer-link vnav-drawer-btn" data-vnav-open="search">{{ __('web.search') }}</button>
        @auth
            <a href="{{ route('account.favorites') }}" class="vnav-drawer-link">{{ __('account.favorites') }}</a>
            <a href="{{ route('account.dashboard') }}" class="vnav-drawer-link">{{ __('account.dashboard') }}</a>
            <a href="{{ route('account.orders') }}" class="vnav-drawer-link">{{ __('account.orders') }}</a>
            <a href="{{ route('account.profile') }}" class="vnav-drawer-link">{{ __('account.profile') }}</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="vnav-drawer-link vnav-drawer-btn">{{ __('account.logout') }}</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="vnav-drawer-link">{{ __('account.favorites') }}</a>
            <a href="{{ route('login') }}" class="vnav-drawer-link">{{ __('account.login') }}</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="vnav-drawer-link">{{ __('account.register') }}</a>
            @endif
        @endauth
        <a href="{{ route('contact.show') }}" class="vnav-drawer-link">{{ __('web.title_contact') }}</a>
        <a href="{{ route('guides.index') }}" class="vnav-drawer-link">{{ __('web.footer_guides') }}</a>
        <a href="{{ route('legal') }}#returns" class="vnav-drawer-link">{{ __('web.returns_title') }}</a>

        <a href="{{ url('/lang/'.$otherLocale) }}" class="vnav-drawer-link" aria-label="{{ $otherLocaleLabel }}">
            <i class="bi bi-translate" aria-hidden="true"></i>
            {{ $otherLocaleLabel }}
        </a>
    </div>
</div>
<div class="vnav-shade" data-vnav-shade hidden></div>

<div class="vnav-search" id="searchModal" data-vnav-search hidden>
    <div class="vnav-search-bar">
        <p id="searchModalLabel">{{ __('web.search') }}</p>
        <button type="button" class="vnav-icon" data-vnav-close="search" aria-label="{{ __('guides.close') }}">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </div>
    <form method="GET" action="{{ route('product.List') }}" class="vnav-search-form">
        <label class="visually-hidden" for="storefront-search">{{ __('web.search') }}</label>
        <input id="storefront-search" type="search" name="search" class="search-input-full" placeholder="{{ __('web.search_placeholder') }}" autocomplete="off" maxlength="100" required>
        <button type="submit" class="vnav-search-submit">{{ __('web.search') }}</button>
    </form>
</div>
