@php
    $departments = $branding->departmentMenus();
    $shopCategories = ($categories ?? collect())->take(8);
    $routeCategoryId = request()->route('id');
    $shopActive = request()->routeIs('product.List')
        && request('type_id') === null
        && ($routeCategoryId === null || $routeCategoryId === '');
    $otherLocale = app()->getLocale() === 'ar' ? 'en' : 'ar';
    $otherLocaleLabel = $otherLocale === 'ar' ? 'العربية' : 'English';
    $navLink = 'tw-inline-flex tw-h-full tw-items-center tw-bg-transparent tw-font-sans tw-text-kicker tw-uppercase tw-text-vanta-text tw-no-underline tw-transition tw-duration-300 hover:tw-text-vanta-accent focus-visible:tw-text-vanta-accent focus-visible:tw-outline focus-visible:tw-outline-2 focus-visible:tw-outline-offset-4 focus-visible:tw-outline-vanta-accent rtl:tw-normal-case rtl:tw-text-sm rtl:tw-tracking-normal motion-reduce:tw-transition-none';
    $iconBtn = 'tw-relative tw-inline-flex tw-h-11 tw-w-11 tw-shrink-0 tw-items-center tw-justify-center tw-border-0 tw-bg-transparent tw-p-0 tw-text-base tw-text-vanta-text tw-no-underline tw-transition tw-duration-300 hover:tw-text-vanta-accent focus-visible:tw-outline focus-visible:tw-outline-2 focus-visible:tw-outline-offset-2 focus-visible:tw-outline-vanta-accent motion-reduce:tw-transition-none';
    $dropLink = 'tw-block tw-py-1.5 tw-font-sans tw-text-sm tw-text-vanta-muted tw-no-underline tw-transition tw-duration-300 hover:tw-text-vanta-text focus-visible:tw-text-vanta-text focus-visible:tw-outline-none motion-reduce:tw-transition-none';
@endphp

<header class="tw-sticky tw-top-0 tw-z-header tw-border-b tw-border-transparent tw-bg-vanta-bg tw-text-vanta-text tw-transition tw-duration-menu scrolled:tw-border-vanta-line motion-reduce:tw-transition-none" data-vnav>
    @if ($branding->tagline())
        <p class="tw-m-0 tw-truncate tw-border-b tw-border-vanta-line tw-px-5 tw-py-2 tw-text-center tw-font-sans tw-text-[0.68rem] tw-font-semibold tw-uppercase tw-tracking-[0.18em] tw-text-vanta-muted rtl:tw-text-xs rtl:tw-normal-case rtl:tw-tracking-normal">{{ $branding->tagline() }}</p>
    @endif

    <div class="tw-relative tw-flex tw-min-h-[4.75rem] tw-items-stretch tw-px-4 md:tw-px-8">
        <div class="tw-flex tw-min-w-0 tw-flex-1 tw-items-stretch tw-gap-2">
            <button class="{{ $iconBtn }} lg:tw-hidden" type="button" data-vnav-open="drawer" aria-controls="mobileMenu" aria-expanded="false" aria-label="{{ __('web.menu') }}">
                <i class="fa-solid fa-bars-staggered" aria-hidden="true"></i>
            </button>

            <nav class="tw-hidden tw-h-full tw-items-stretch tw-gap-7 lg:tw-flex" aria-label="{{ __('web.footer_shop') }}">
                <a href="{{ route('product.List') }}" class="{{ $navLink }} {{ $shopActive ? 'tw-text-vanta-accent' : '' }}" @if ($shopActive) aria-current="page" @endif>{{ __('web.footer_shop') }}</a>

                @forelse ($departments as $department)
                    @php
                        $deptQuery = [];
                        parse_str((string) parse_url($department['url'], PHP_URL_QUERY), $deptQuery);
                        $deptActive = isset($deptQuery['type_id']) && (string) request('type_id') === (string) $deptQuery['type_id'];
                        $columnCount = count($department['columns']);
                    @endphp
                    <div class="tw-group tw-relative tw-flex tw-h-full tw-items-center" data-vnav-menu>
                        <a href="{{ $department['url'] }}" class="{{ $navLink }} {{ $deptActive ? 'tw-text-vanta-accent' : '' }}" data-vnav-link aria-expanded="false" @if ($columnCount > 0) aria-haspopup="true" aria-controls="vnav-menu-{{ $department['key'] }}" @endif @if ($deptActive) aria-current="page" @endif>{{ $department['label'] }}</a>
                        @if ($columnCount > 0)
                            <div class="tw-pointer-events-none tw-invisible tw-absolute tw-start-0 tw-top-full tw-z-50 tw-pt-3 tw-opacity-0 tw-transition tw-duration-menu tw-ease-out tw-delay-150 group-hover:tw-pointer-events-auto group-hover:tw-visible group-hover:tw-opacity-100 group-hover:tw-delay-0 group-focus-within:tw-pointer-events-auto group-focus-within:tw-visible group-focus-within:tw-opacity-100 group-focus-within:tw-delay-0 menu-open:tw-pointer-events-auto menu-open:tw-visible menu-open:tw-opacity-100 menu-open:tw-delay-0 motion-reduce:tw-transition-none {{ $columnCount > 1 ? 'tw-w-[min(34rem,72vw)]' : 'tw-w-72' }}" id="vnav-menu-{{ $department['key'] }}" data-vnav-drop>
                                <div class="tw-border tw-border-vanta-line tw-bg-vanta-raised tw-p-6 tw-shadow-[0_24px_60px_rgba(0,0,0,0.35)]">
                                    <a href="{{ $department['url'] }}" class="tw-mb-4 tw-inline-flex tw-font-sans tw-text-kicker tw-uppercase tw-text-vanta-accent tw-no-underline rtl:tw-normal-case rtl:tw-text-sm rtl:tw-tracking-normal">{{ $department['shop_label'] }}</a>
                                    <div class="{{ $columnCount > 1 ? 'tw-grid tw-grid-cols-2 tw-gap-x-8' : '' }}">
                                        @foreach ($department['columns'] as $column)
                                            <div class="tw-min-w-0">
                                                <p class="tw-mb-2 tw-mt-3 tw-font-sans tw-text-[0.68rem] tw-font-semibold tw-uppercase tw-tracking-[0.16em] tw-text-vanta-text rtl:tw-normal-case rtl:tw-tracking-normal">{{ $column['title'] }}</p>
                                                @foreach ($column['links'] as $link)
                                                    @php
                                                        $linkCategoryId = null;
                                                        if (preg_match('#/category/([^/?]+)#', (string) $link['url'], $linkMatch)) {
                                                            $linkCategoryId = $linkMatch[1];
                                                        }
                                                        $linkActive = $routeCategoryId !== null && (string) $linkCategoryId === (string) $routeCategoryId;
                                                    @endphp
                                                    <a href="{{ $link['url'] }}" class="{{ $dropLink }} {{ $linkActive ? 'tw-text-vanta-text' : '' }}" @if ($linkActive) aria-current="page" @endif>{{ $link['name'] }}</a>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    @foreach ($shopCategories as $category)
                        <a href="{{ route('product.List', ['id' => $category->id]) }}" class="{{ $navLink }} {{ (string) $routeCategoryId === (string) $category->id ? 'tw-text-vanta-accent' : '' }}" @if ((string) $routeCategoryId === (string) $category->id) aria-current="page" @endif>{{ $category->name }}</a>
                    @endforeach
                @endforelse
            </nav>
        </div>

        <a class="vnav-logo tw-absolute tw-left-1/2 tw-top-1/2 tw--translate-x-1/2 tw--translate-y-1/2 tw-leading-none tw-no-underline" href="{{ route('home') }}" aria-label="{{ $branding->siteName() }}">
            <x-branding.logo :link="false" dark />
        </a>

        <div class="tw-flex tw-flex-1 tw-items-center tw-justify-end tw-gap-0.5">
            <a href="{{ url('/lang/'.$otherLocale) }}" class="{{ $iconBtn }} vnav-desktop-only" aria-label="{{ $otherLocaleLabel }}">
                <i class="bi bi-translate" aria-hidden="true"></i>
            </a>

            <button type="button" class="{{ $iconBtn }}" data-vnav-open="search" aria-controls="searchModal" aria-expanded="false" aria-label="{{ __('web.search') }}">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            </button>

            @auth
                <div class="vnav-desktop-only tw-relative tw-flex tw-items-center" data-vnav-account>
                    <button type="button" class="{{ $iconBtn }}" data-vnav-account-btn aria-expanded="false" aria-label="{{ __('account.account_menu') }}">
                        <i class="fa-solid fa-user" aria-hidden="true"></i>
                    </button>
                    <div class="tw-absolute tw-end-0 tw-top-full tw-z-50 tw-w-56 tw-border tw-border-vanta-line tw-bg-vanta-raised tw-p-4" data-vnav-account-menu hidden>
                        <p class="tw-mb-3 tw-font-display tw-text-lg tw-text-vanta-text">{{ Auth::user()->name }}</p>
                        <a href="{{ route('account.dashboard') }}" class="{{ $dropLink }}">{{ __('account.dashboard') }}</a>
                        <a href="{{ route('account.orders') }}" class="{{ $dropLink }}">{{ __('account.orders') }}</a>
                        <a href="{{ route('account.favorites') }}" class="{{ $dropLink }}">{{ __('account.favorites') }}</a>
                        <a href="{{ route('account.profile') }}" class="{{ $dropLink }}">{{ __('account.profile') }}</a>
                        <form action="{{ route('logout') }}" method="POST" class="tw-mt-2">
                            @csrf
                            <button type="submit" class="{{ $dropLink }} tw-w-full tw-border-0 tw-bg-transparent tw-p-0 tw-text-start">{{ __('account.logout') }}</button>
                        </form>
                    </div>
                </div>
                <a href="{{ route('account.favorites') }}" class="{{ $iconBtn }} vnav-desktop-only" aria-label="{{ __('account.favorites') }}">
                    <i class="bi bi-heart" aria-hidden="true"></i>
                </a>
            @else
                <a href="{{ route('login') }}" class="{{ $iconBtn }} vnav-desktop-only" title="{{ __('account.login') }}" aria-label="{{ __('account.login') }}">
                    <i class="fa-solid fa-user" aria-hidden="true"></i>
                </a>
                <a href="{{ route('login') }}" class="{{ $iconBtn }} vnav-desktop-only" aria-label="{{ __('account.favorites') }}">
                    <i class="bi bi-heart" aria-hidden="true"></i>
                </a>
            @endauth

            <a href="{{ route('cart.index') }}" class="{{ $iconBtn }} storefront-cart-btn" aria-label="{{ __('web.footer_cart') }}">
                <svg class="tw-h-[18px] tw-w-[18px]" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .49.598l-1 5a.5.5 0 0 1-.465.401l-9.397.472L4.415 11H13a.5.5 0 0 1 0 1H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l.84 4.479 9.144-.459L13.89 4z"/>
                    <path d="M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                </svg>
                <span class="badge-cart cart-count">{{ $cartCount ?? 0 }}</span>
            </a>
        </div>
    </div>
</header>

<div class="vnav-drawer" id="mobileMenu" data-vnav-drawer role="dialog" aria-modal="true" aria-labelledby="mobileMenuLabel" hidden>
    <div class="vnav-drawer-head">
        <a href="{{ route('home') }}" class="vnav-drawer-brand" id="mobileMenuLabel">{{ $branding->siteName() }}</a>
        <button type="button" class="vnav-drawer-close" data-vnav-close="drawer" aria-label="{{ __('guides.close') }}">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </div>
    <div class="vnav-drawer-body">
        <button type="button" class="vnav-drawer-search" data-vnav-open="search">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <span>{{ __('web.search') }}</span>
        </button>
        <a href="{{ route('product.List') }}" class="vnav-drawer-link {{ $shopActive ? 'is-current' : '' }}" @if ($shopActive) aria-current="page" @endif>{{ __('web.footer_shop') }}</a>
        @forelse ($departments as $department)
            <div class="vnav-fold" data-vnav-fold>
                <button type="button" class="vnav-drawer-link" data-vnav-fold-btn aria-expanded="false">
                    <span>{{ $department['label'] }}</span>
                    <i class="fa-solid fa-plus vnav-fold-icon" data-vnav-fold-icon aria-hidden="true"></i>
                </button>
                <div class="vnav-fold-panel tw-grid tw-grid-rows-[0fr] tw-transition-[grid-template-rows] tw-duration-menu fold-open:tw-grid-rows-[1fr] motion-reduce:tw-transition-none" data-vnav-fold-panel inert>
                    <div class="vnav-fold-panel-inner">
                        <a href="{{ $department['url'] }}" class="vnav-shopall">{{ $department['shop_label'] }}</a>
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
                                <a href="{{ $link['url'] }}" class="vnav-sublink {{ $linkActive ? 'is-current' : '' }}" @if ($linkActive) aria-current="page" @endif>{{ $link['name'] }}</a>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            @foreach ($shopCategories as $category)
                <a href="{{ route('product.List', ['id' => $category->id]) }}" class="vnav-drawer-link {{ (string) $routeCategoryId === (string) $category->id ? 'is-current' : '' }}" @if ((string) $routeCategoryId === (string) $category->id) aria-current="page" @endif>{{ $category->name }}</a>
            @endforeach
        @endforelse
    </div>
    <div class="vnav-drawer-foot">
        @auth
            <a href="{{ route('account.favorites') }}"><i class="bi bi-heart" aria-hidden="true"></i>{{ __('account.favorites') }}</a>
            <a href="{{ route('account.dashboard') }}"><i class="fa-solid fa-user" aria-hidden="true"></i>{{ __('account.dashboard') }}</a>
            <a href="{{ route('account.orders') }}"><i class="bi bi-bag" aria-hidden="true"></i>{{ __('account.orders') }}</a>
            <a href="{{ route('account.profile') }}"><i class="bi bi-person-gear" aria-hidden="true"></i>{{ __('account.profile') }}</a>
            <form action="{{ route('logout') }}" method="POST" class="vnav-drawer-form">
                @csrf
                <button type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i>{{ __('account.logout') }}</button>
            </form>
        @else
            <a href="{{ route('login') }}"><i class="fa-solid fa-user" aria-hidden="true"></i>{{ __('account.login') }}</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}"><i class="bi bi-person-plus" aria-hidden="true"></i>{{ __('account.register') }}</a>
            @endif
            <a href="{{ route('login') }}"><i class="bi bi-heart" aria-hidden="true"></i>{{ __('account.favorites') }}</a>
        @endauth
        <a href="{{ route('contact.show') }}"><i class="bi bi-envelope" aria-hidden="true"></i>{{ __('web.title_contact') }}</a>
        <a href="{{ route('guides.index') }}"><i class="bi bi-journal-text" aria-hidden="true"></i>{{ __('web.footer_guides') }}</a>
        <a href="{{ route('legal') }}#returns"><i class="bi bi-arrow-return-left" aria-hidden="true"></i>{{ __('web.returns_title') }}</a>
        <a href="{{ url('/lang/'.$otherLocale) }}" aria-label="{{ $otherLocaleLabel }}"><i class="bi bi-translate" aria-hidden="true"></i>{{ $otherLocaleLabel }}</a>
    </div>
</div>
<div class="tw-fixed tw-inset-0 tw-z-shade tw-bg-black/65" data-vnav-shade hidden></div>

<div class="tw-fixed tw-inset-x-0 tw-top-0 tw-z-search tw-border-b tw-border-vanta-line tw-bg-vanta-bg tw-px-5 tw-py-6 tw-text-vanta-text tw-opacity-0 tw-transition tw-duration-menu opened:!tw-opacity-100 motion-reduce:tw-transition-none md:tw-px-10" id="searchModal" data-vnav-search hidden>
    <div class="tw-mx-auto tw-flex tw-max-w-page tw-items-center tw-justify-between tw-gap-4">
        <p id="searchModalLabel" class="tw-m-0 tw-font-sans tw-text-kicker tw-uppercase tw-text-vanta-muted rtl:tw-normal-case rtl:tw-text-sm rtl:tw-tracking-normal">{{ __('web.search') }}</p>
        <button type="button" class="{{ $iconBtn }}" data-vnav-close="search" aria-label="{{ __('guides.close') }}">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </div>
    <form method="GET" action="{{ route('product.List') }}" class="tw-mx-auto tw-mt-6 tw-flex tw-max-w-page tw-items-end tw-gap-6">
        <label class="tw-sr-only" for="storefront-search">{{ __('web.search') }}</label>
        <input id="storefront-search" data-vnav-search-input type="search" name="search" class="tw-w-full tw-border-0 tw-border-b tw-border-vanta-line tw-bg-transparent tw-py-3 tw-font-display tw-text-4xl tw-text-vanta-text tw-outline-none placeholder:tw-text-vanta-muted focus:tw-border-vanta-accent md:tw-text-5xl" placeholder="{{ __('web.search_placeholder') }}" autocomplete="off" maxlength="100" required>
        <button type="submit" class="tw-mb-3 tw-shrink-0 tw-border-0 tw-border-b tw-border-vanta-accent tw-bg-transparent tw-px-1 tw-pb-1 tw-font-sans tw-text-kicker tw-uppercase tw-text-vanta-text rtl:tw-normal-case rtl:tw-text-sm rtl:tw-tracking-normal">{{ __('web.search') }}</button>
    </form>
</div>
