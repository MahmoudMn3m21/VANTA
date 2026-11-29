<x-web.layout :seo="$seo ?? null">

@php
    $departments = $branding->departmentMenus();
    $homeCards = $branding->homeCategoryTiles();
    $featuredProducts = $featuredProducts ?? collect();
    $latestProducts = $latestProducts ?? collect();
    $closeLine = $branding->tagline() ?: $branding->siteName();
    $categoryIndex = collect($departments)
        ->flatMap(fn ($department) => collect($department['columns'] ?? [])->flatMap(fn ($column) => $column['links'] ?? []))
        ->unique('name')
        ->values();
@endphp

<div class="home-page">
    <section class="home-hero" id="home">
        <div class="home-hero-media">
            @php $heroMobileUrl = $branding->heroImageMobileUrl(); @endphp
            <img src="{{ $branding->heroImageUrl() }}" class="{{ $heroMobileUrl ? 'd-none d-md-block' : '' }}" alt="{{ $branding->siteName() }}" fetchpriority="high" decoding="async">
            @if ($heroMobileUrl)
                <img src="{{ $heroMobileUrl }}" class="d-md-none" alt="" fetchpriority="high" decoding="async">
            @endif
            <div class="home-hero-scrim" aria-hidden="true"></div>
        </div>
        <div class="home-hero-copy">
            <p class="home-kicker home-hero-item">{{ $branding->tagline() ?: __('web.hero_tagline') }}</p>
            <h1 class="home-hero-item">{{ $branding->heroTitle() }}</h1>
            @if ($branding->heroLead())
                <p class="home-hero-lead home-hero-item">{{ $branding->heroLead() }}</p>
            @endif
            <div class="home-hero-actions home-hero-item">
                @forelse ($departments as $department)
                    <a href="{{ $department['url'] }}" class="{{ $loop->first ? 'home-btn' : 'home-text-link' }}">{{ $department['shop_label'] }}</a>
                @empty
                    <a href="{{ route('product.List') }}" class="home-btn">{{ __('web.discover') }}</a>
                @endforelse
            </div>
        </div>
    </section>

    @if (count($departments) > 0)
        <section class="home-departments home-reveal" aria-label="{{ __('web.footer_shop') }}">
            <div class="home-department-grid" data-count="{{ count($departments) }}">
                @foreach ($departments as $department)
                    <a href="{{ $department['url'] }}" class="home-panel home-stagger">
                        <span class="home-panel-media">
                            <img src="{{ $department['image'] }}" alt="" loading="lazy" decoding="async">
                        </span>
                        <span class="home-panel-copy">
                            <span class="home-panel-name">{{ $department['label'] }}</span>
                            <span class="home-text-link">{{ $department['shop_label'] }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($featuredProducts->isNotEmpty())
        <section class="home-block home-reveal">
            <div class="home-block-head">
                <h2>{{ __('web.featured') }}</h2>
                <a href="{{ route('product.List') }}" class="home-text-link">{{ __('web.show_all') }}</a>
            </div>
            <div class="home-feature-grid" data-count="{{ $featuredProducts->count() }}">
                @foreach ($featuredProducts as $product)
                    <div class="home-stagger">
                        <x-web.product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if (count($homeCards) > 0)
        <section class="home-tiles home-reveal" aria-label="{{ __('web.category') }}">
            <div class="home-tile-grid" data-count="{{ count($homeCards) }}">
                @foreach ($homeCards as $tile)
                    <a href="{{ $tile['url'] }}" class="home-panel home-stagger">
                        <span class="home-panel-media">
                            <img src="{{ $tile['image'] }}" alt="" loading="lazy" decoding="async">
                        </span>
                        <span class="home-panel-copy">
                            <span class="home-panel-name">{{ $tile['name'] }}</span>
                            <span class="home-text-link">{{ __('web.see_details') }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @elseif ($categoryIndex->count() >= 2)
        <section class="home-index home-reveal" aria-label="{{ __('web.category') }}">
            <p class="home-kicker">{{ __('web.category') }}</p>
            <nav class="home-index-row">
                @foreach ($categoryIndex as $link)
                    <a href="{{ $link['url'] }}">{{ $link['name'] }}</a>
                @endforeach
            </nav>
        </section>
    @endif

    @if ($latestProducts->isNotEmpty())
        <section class="home-block home-latest home-reveal">
            <div class="home-block-head">
                <div>
                    <h2>{{ $branding->collectionTitle() }}</h2>
                    @if ($branding->collectionLead())
                        <p class="home-lead">{{ $branding->collectionLead() }}</p>
                    @endif
                </div>
                <a href="{{ route('product.List') }}" class="home-text-link">{{ __('web.show_all') }}</a>
            </div>
            <div class="collection-carousel-wrap">
                <button type="button" class="custom-ctrl collection-ctrl collection-ctrl-prev" aria-label="{{ __('web.previous') }}">
                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                </button>
                <div id="newCollectionTrack" class="collection-track" tabindex="0">
                    @foreach ($latestProducts as $product)
                        <div class="collection-slide home-stagger">
                            <x-web.product-card :product="$product" />
                        </div>
                    @endforeach
                </div>
                <button type="button" class="custom-ctrl collection-ctrl collection-ctrl-next" aria-label="{{ __('web.next') }}">
                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
        </section>
    @endif

    <section class="home-close home-reveal">
        <p class="home-close-line">{{ $closeLine }}</p>
        <a href="{{ route('product.List') }}" class="home-btn">{{ __('web.all_products') }}</a>
    </section>
</div>

@push('scripts')
    <script src="{{ asset('assets/js/home.js') }}?v={{ filemtime(public_path('assets/js/home.js')) }}"></script>
@endpush
</x-web.layout>
