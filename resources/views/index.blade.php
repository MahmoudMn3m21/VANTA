<x-web.layout :seo="$seo ?? null">

@php
    $departments = $branding->departmentMenus();
    $homeCards = $branding->homeCategoryTiles();
    $featuredProducts = $featuredProducts ?? collect();
    $latestProducts = $latestProducts ?? collect();
    $closeLine = $branding->tagline() ?: $branding->siteName();
    $story = $branding->heroLead() ?: $branding->collectionLead();
    $categoryIndex = collect($departments)
        ->flatMap(fn ($department) => collect($department['columns'] ?? [])->flatMap(fn ($column) => $column['links'] ?? []))
        ->unique('name')
        ->values();
    $categoryCovers = collect();
    $categoriesByName = collect();
    if (count($homeCards) === 0 && $categoryIndex->isNotEmpty()) {
        $categoriesByName = collect($categories ?? [])->keyBy(fn ($category) => mb_strtolower(trim((string) $category->name)));
        $categoryIds = $categoryIndex
            ->map(fn ($link) => optional($categoriesByName->get(mb_strtolower(trim((string) $link['name']))))->id)
            ->filter()
            ->unique()
            ->values();
        if ($categoryIds->isNotEmpty()) {
            $categoryCovers = \App\Models\products::query()
                ->sellable()
                ->with('productImages')
                ->whereIn('category_id', $categoryIds)
                ->orderByDesc('is_highest')
                ->orderByDesc('id')
                ->get()
                ->unique('category_id')
                ->keyBy('category_id');
        }
    }
    $kicker = 'tw-m-0 tw-font-sans tw-text-kicker tw-uppercase tw-text-vanta-accent rtl:tw-normal-case rtl:tw-text-sm rtl:tw-tracking-normal';
    $textLink = 'tw-inline-flex tw-items-center tw-font-sans tw-text-kicker tw-uppercase tw-text-vanta-text tw-underline tw-decoration-vanta-line tw-underline-offset-8 tw-transition tw-duration-300 hover:tw-decoration-vanta-accent focus-visible:tw-outline focus-visible:tw-outline-2 focus-visible:tw-outline-offset-4 focus-visible:tw-outline-vanta-accent rtl:tw-normal-case rtl:tw-text-sm rtl:tw-tracking-normal motion-reduce:tw-transition-none';
    $heroMobileUrl = $branding->heroImageMobileUrl();
@endphp

<div data-home>
    <section class="tw-relative tw-flex tw-min-h-[100svh] tw-items-end tw-overflow-hidden tw-bg-vanta-photo">
        <div class="tw-absolute tw-inset-0" data-hero-media>
            <img src="{{ $branding->heroImageUrl() }}" class="tw-h-full tw-w-full tw-object-cover {{ $heroMobileUrl ? 'tw-hidden md:tw-block' : '' }}" alt="{{ $branding->heroTitle() }}" fetchpriority="high" decoding="async" sizes="100vw">
            @if ($heroMobileUrl)
                <img src="{{ $heroMobileUrl }}" class="tw-h-full tw-w-full tw-object-cover md:tw-hidden" alt="" fetchpriority="high" decoding="async" sizes="100vw">
            @endif
            <div class="tw-pointer-events-none tw-absolute tw-inset-0 tw-bg-[linear-gradient(to_top,var(--bg)_0%,rgba(16,16,16,0.72)_38%,rgba(16,16,16,0.18)_100%)]"></div>
        </div>
        <div class="tw-relative tw-z-10 tw-w-full tw-px-5 tw-pb-14 tw-pt-32 md:tw-px-10 md:tw-pb-20 lg:tw-px-16 lg:tw-pb-24">
            <p class="{{ $kicker }}" data-hero-item>{{ $branding->tagline() ?: __('web.hero_tagline') }}</p>
            <h1 class="tw-mt-4 tw-max-w-5xl tw-font-display tw-text-[clamp(3.1rem,8vw,7.5rem)] tw-font-medium tw-leading-[0.92] tw-text-vanta-text" data-hero-item>{{ $branding->heroTitle() }}</h1>
            @if ($branding->heroLead())
                <p class="tw-mt-6 tw-max-w-xl tw-font-sans tw-text-base tw-leading-8 tw-text-vanta-text md:tw-text-lg" data-hero-item>{{ $branding->heroLead() }}</p>
            @endif
            <div class="tw-mt-8" data-hero-item>
                <x-web.button variant="solid" :href="route('product.List')">{{ __('web.shop_the_edit') }}</x-web.button>
            </div>
        </div>
    </section>

    @if (count($departments) > 0)
        <section class="tw-grid lg:tw-grid-cols-12" aria-label="{{ __('web.footer_shop') }}" data-reveal>
            @foreach ($departments as $department)
                @php
                    $span = count($departments) === 1
                        ? 'lg:tw-col-span-12'
                        : ($loop->first ? 'lg:tw-col-span-7' : 'lg:tw-col-span-5');
                @endphp
                <a href="{{ $department['url'] }}" class="tw-group tw-relative tw-block tw-min-h-[78vw] tw-overflow-hidden tw-bg-vanta-photo tw-no-underline lg:tw-min-h-[46rem] {{ $span }}">
                    @if (filled($department['image']))
                        <img src="{{ $department['image'] }}" alt="" class="tw-absolute tw-inset-0 tw-h-full tw-w-full tw-object-cover tw-transition tw-duration-700 group-hover:tw-scale-[1.04] motion-reduce:tw-transition-none motion-reduce:group-hover:tw-scale-100" loading="lazy" decoding="async" sizes="(min-width: 1024px) 60vw, 100vw">
                    @endif
                    <span class="tw-absolute tw-inset-0 tw-bg-gradient-to-t tw-from-black/75 tw-via-black/15 tw-to-transparent"></span>
                    <span class="tw-absolute tw-inset-x-0 tw-bottom-0 tw-flex tw-items-end tw-justify-between tw-gap-4 tw-p-6 md:tw-p-10">
                        <span>
                            <span class="{{ $kicker }}">0{{ $loop->iteration }}</span>
                            <span class="tw-mt-2 tw-block tw-font-display tw-text-5xl tw-leading-none tw-text-vanta-text md:tw-text-6xl">{{ $department['label'] }}</span>
                        </span>
                        <span class="{{ $textLink }} tw-mb-1 tw-text-vanta-text">{{ $department['shop_label'] }}</span>
                    </span>
                </a>
            @endforeach
        </section>
    @endif

    @php
        $pieceTiles = collect($homeCards);
        if ($pieceTiles->isEmpty()) {
            $pieceTiles = $categoryIndex->map(function ($link) use ($categoriesByName, $categoryCovers, $branding) {
                $categoryId = optional($categoriesByName->get(mb_strtolower(trim((string) $link['name']))))->id;
                $cover = $categoryId ? $categoryCovers->get($categoryId) : null;
                $coverPath = $cover?->productImages?->first()?->images;
                return [
                    'url' => $link['url'],
                    'name' => $link['name'],
                    'image' => filled($coverPath) ? $branding->publicImageUrl($coverPath) : null,
                ];
            });
        }
        $editProducts = $featuredProducts->isNotEmpty() ? $featuredProducts : $latestProducts;
        $editTitle = $featuredProducts->isNotEmpty() ? __('web.featured') : $branding->collectionTitle();
    @endphp

    @if ($pieceTiles->isNotEmpty())
        <section class="tw-px-5 tw-py-16 md:tw-px-10 lg:tw-px-16 lg:tw-py-24" aria-label="{{ __('web.shop_by_piece') }}" data-reveal>
            <h2 class="v-title tw-mb-8 lg:tw-mb-12">{{ __('web.shop_by_piece') }}</h2>
            <div class="-tw-mx-5 tw-flex tw-snap-x tw-snap-mandatory tw-gap-3 tw-overflow-x-auto tw-overscroll-x-contain tw-px-5 md:tw-mx-0 md:tw-grid md:tw-snap-none md:tw-grid-cols-3 md:tw-gap-4 md:tw-overflow-visible md:tw-px-0 lg:tw-grid-cols-4">
                @foreach ($pieceTiles as $tile)
                    <a href="{{ $tile['url'] }}" class="tw-group tw-relative tw-block tw-aspect-[3/4] tw-w-[72%] tw-shrink-0 tw-snap-start tw-overflow-hidden tw-bg-vanta-photo tw-no-underline md:tw-w-auto">
                        @if (filled($tile['image'] ?? null))
                            <img src="{{ $tile['image'] }}" alt="" class="tw-absolute tw-inset-0 tw-h-full tw-w-full tw-object-cover tw-transition tw-duration-700 group-hover:tw-scale-[1.04] motion-reduce:tw-transition-none" loading="lazy" decoding="async" sizes="(min-width: 1024px) 25vw, 72vw">
                        @endif
                        <span class="tw-absolute tw-inset-0 tw-bg-gradient-to-t tw-from-black/75 tw-to-transparent"></span>
                        <span class="tw-absolute tw-inset-x-0 tw-bottom-0 tw-p-5 tw-font-display tw-text-3xl tw-leading-none tw-text-vanta-text">{{ $tile['name'] }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($editProducts->isNotEmpty())
        <section class="tw-px-5 tw-py-16 md:tw-px-10 lg:tw-px-16 lg:tw-py-24" data-reveal>
            <div class="tw-mb-8 tw-flex tw-items-end tw-justify-between tw-gap-6 lg:tw-mb-12">
                <h2 class="v-title tw-m-0">{{ $editTitle }}</h2>
                <a href="{{ route('product.List') }}" class="v-link">{{ __('web.show_all') }}</a>
            </div>
            <div class="-tw-mx-5 tw-flex tw-snap-x tw-snap-mandatory tw-gap-4 tw-overflow-x-auto tw-overscroll-x-contain tw-px-5 md:tw-mx-0 md:tw-grid md:tw-snap-none md:tw-grid-cols-2 md:tw-gap-x-6 md:tw-gap-y-14 md:tw-overflow-visible md:tw-px-0 lg:tw-grid-cols-3">
                @foreach ($editProducts as $product)
                    <div class="tw-w-[84%] tw-shrink-0 tw-snap-start md:tw-w-auto">
                        <x-web.product-card :product="$product" class="tw-min-w-0" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="tw-px-5 tw-py-16 md:tw-px-10 lg:tw-px-16 lg:tw-py-24" data-recent hidden>
        <h2 class="v-title tw-mb-8">{{ __('web.recently_viewed') }}</h2>
        <div class="-tw-mx-5 tw-flex tw-snap-x tw-snap-mandatory tw-gap-4 tw-overflow-x-auto tw-px-5 md:tw-mx-0 md:tw-grid md:tw-snap-none md:tw-grid-cols-3 md:tw-gap-6 md:tw-overflow-visible md:tw-px-0 lg:tw-grid-cols-4" data-recent-row></div>
    </section>

    <nav class="v-trust" aria-label="{{ __('web.returns_title') }}">
        <a href="{{ route('legal') }}#returns">{{ __('web.trust_inspect') }}</a>
        <a href="{{ route('legal') }}#returns">{{ __('web.returns_title') }}</a>
        <a href="{{ route('guides.index') }}">{{ __('guides.size_guide') }}</a>
    </nav>

    <section class="tw-border-t tw-border-vanta-line tw-px-5 tw-py-16 md:tw-px-10 lg:tw-px-16 lg:tw-py-24" data-reveal>
        @if (filled($story))
            <p class="tw-m-0 tw-max-w-3xl tw-font-display tw-text-4xl tw-leading-tight tw-text-vanta-text md:tw-text-5xl">{{ $story }}</p>
        @endif
        <p class="tw-m-0 tw-mt-8 tw-font-display tw-text-[clamp(3rem,9vw,7.5rem)] tw-font-medium tw-leading-[0.9] tw-text-vanta-text">{{ $branding->siteName() }}</p>
    </section>
</div>

@push('scripts')
    @vite('resources/js/home-motion.js')
@endpush
</x-web.layout>
