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
            <div class="tw-mt-8 tw-flex tw-flex-wrap tw-gap-3" data-hero-item>
                @forelse ($departments as $department)
                    <x-web.button :href="$department['url']">{{ $department['shop_label'] }}</x-web.button>
                @empty
                    <x-web.button :href="route('product.List')">{{ __('web.discover') }}</x-web.button>
                @endforelse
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

    @if ($featuredProducts->isNotEmpty())
        <section class="tw-mx-auto tw-max-w-page tw-px-5 tw-py-16 md:tw-px-10 md:tw-py-20 lg:tw-px-16 lg:tw-py-28" data-reveal>
            <div class="tw-mb-8 tw-flex tw-items-end tw-justify-between tw-gap-6 md:tw-mb-12 lg:tw-mb-16">
                <h2 class="tw-m-0 tw-font-display tw-text-4xl tw-font-medium tw-leading-none tw-text-vanta-text md:tw-text-5xl lg:tw-text-6xl">{{ __('web.featured') }}</h2>
                <a href="{{ route('product.List') }}" class="{{ $textLink }}">{{ __('web.show_all') }}</a>
            </div>
            <div class="-tw-mx-5 tw-flex tw-snap-x tw-snap-mandatory tw-gap-4 tw-overflow-x-auto tw-overscroll-x-contain tw-px-5 tw-scroll-ps-5 md:tw-mx-0 md:tw-grid md:tw-snap-none md:tw-grid-cols-2 md:tw-gap-x-6 md:tw-gap-y-14 md:tw-overflow-visible md:tw-px-0 lg:tw-grid-cols-3">
                @foreach ($featuredProducts as $product)
                    <div class="tw-w-[84%] tw-shrink-0 tw-snap-start md:tw-w-auto md:tw-shrink">
                        <x-web.product-card :product="$product" class="tw-min-w-0" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if (count($homeCards) > 0)
        <section class="tw-grid md:tw-grid-cols-2" aria-label="{{ __('web.category') }}" data-reveal>
            @foreach ($homeCards as $tile)
                <a href="{{ $tile['url'] }}" class="tw-group tw-relative tw-block tw-min-h-[70vw] tw-overflow-hidden tw-bg-vanta-photo tw-no-underline md:tw-min-h-[28rem] {{ $loop->first && count($homeCards) > 2 ? 'md:tw-col-span-2 md:tw-min-h-[36rem]' : '' }}">
                    <img src="{{ $tile['image'] }}" alt="" class="tw-absolute tw-inset-0 tw-h-full tw-w-full tw-object-cover tw-transition tw-duration-700 group-hover:tw-scale-[1.04] motion-reduce:tw-transition-none motion-reduce:group-hover:tw-scale-100" loading="lazy" decoding="async" sizes="(min-width: 768px) 50vw, 100vw">
                    <span class="tw-absolute tw-inset-0 tw-bg-gradient-to-t tw-from-black/70 tw-to-transparent"></span>
                    <span class="tw-absolute tw-inset-x-0 tw-bottom-0 tw-flex tw-items-end tw-justify-between tw-gap-4 tw-p-6 md:tw-p-10">
                        <span class="tw-font-display tw-text-4xl tw-leading-none tw-text-vanta-text md:tw-text-5xl">{{ $tile['name'] }}</span>
                        <span class="{{ $textLink }} tw-text-vanta-text">{{ __('web.see_details') }}</span>
                    </span>
                </a>
            @endforeach
        </section>
    @elseif ($categoryIndex->isNotEmpty())
        <section class="tw-mx-auto tw-max-w-page tw-px-5 tw-py-16 md:tw-px-10 lg:tw-px-16 lg:tw-py-24" aria-label="{{ __('web.category') }}" data-reveal>
            <div class="tw-mb-8 tw-flex tw-items-end tw-justify-between tw-gap-6 lg:tw-mb-12">
                <h2 class="tw-m-0 tw-font-display tw-text-4xl tw-font-medium tw-leading-none tw-text-vanta-text md:tw-text-5xl lg:tw-text-6xl">{{ __('web.category') }}</h2>
            </div>
            <div class="-tw-mx-5 tw-flex tw-snap-x tw-snap-mandatory tw-gap-3 tw-overflow-x-auto tw-overscroll-x-contain tw-px-5 tw-scroll-ps-5 md:tw-mx-0 md:tw-grid md:tw-snap-none md:tw-grid-cols-2 md:tw-gap-4 md:tw-overflow-visible md:tw-px-0 lg:tw-grid-cols-4">
                @foreach ($categoryIndex as $link)
                    @php
                        $categoryId = optional($categoriesByName->get(mb_strtolower(trim((string) $link['name']))))->id;
                        $cover = $categoryId ? $categoryCovers->get($categoryId) : null;
                        $coverPath = $cover?->productImages?->first()?->images;
                        $coverUrl = filled($coverPath) ? $branding->publicImageUrl($coverPath) : null;
                        $leadTile = $loop->first;
                    @endphp
                    <a href="{{ $link['url'] }}" class="tw-group tw-relative tw-block tw-aspect-[3/4] tw-w-[78%] tw-shrink-0 tw-snap-start tw-overflow-hidden tw-bg-vanta-photo tw-no-underline md:tw-w-auto md:tw-shrink {{ $leadTile ? 'lg:tw-col-span-2 lg:tw-row-span-2 lg:tw-aspect-auto lg:tw-h-full' : '' }}">
                        @if ($coverUrl)
                            <img src="{{ $coverUrl }}" alt="" class="tw-absolute tw-inset-0 tw-h-full tw-w-full tw-object-cover tw-transition tw-duration-700 group-hover:tw-scale-[1.04] motion-reduce:tw-transition-none motion-reduce:group-hover:tw-scale-100" loading="lazy" decoding="async" sizes="(min-width: 1024px) 25vw, 78vw">
                        @endif
                        <span class="tw-absolute tw-inset-0 tw-bg-gradient-to-t tw-from-black/75 tw-via-black/10 tw-to-transparent"></span>
                        <span class="tw-absolute tw-inset-x-0 tw-bottom-0 tw-p-5 md:tw-p-6">
                            <span class="tw-block tw-font-display tw-text-3xl tw-leading-none tw-text-vanta-text md:tw-text-4xl {{ $leadTile ? 'lg:tw-text-6xl' : 'lg:tw-text-3xl' }}">{{ $link['name'] }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($latestProducts->isNotEmpty())
        <section class="tw-py-16 lg:tw-py-24" data-reveal>
            <div class="tw-mx-auto tw-mb-10 tw-flex tw-max-w-page tw-items-end tw-justify-between tw-gap-6 tw-px-5 md:tw-px-10 lg:tw-mb-14 lg:tw-px-16">
                <div>
                    <h2 class="tw-m-0 tw-font-display tw-text-5xl tw-font-medium tw-leading-none tw-text-vanta-text md:tw-text-6xl">{{ $branding->collectionTitle() }}</h2>
                    @if ($branding->collectionLead())
                        <p class="tw-mt-4 tw-max-w-md tw-font-sans tw-text-sm tw-leading-7 tw-text-vanta-muted">{{ $branding->collectionLead() }}</p>
                    @endif
                </div>
                <a href="{{ route('product.List') }}" class="{{ $textLink }}">{{ __('web.show_all') }}</a>
            </div>
            <div class="collection-carousel-wrap tw-relative">
                <button type="button" class="custom-ctrl collection-ctrl collection-ctrl-prev" aria-label="{{ __('web.previous') }}">
                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                </button>
                <div id="newCollectionTrack" class="collection-track tw-flex tw-gap-4 tw-overflow-x-auto tw-scroll-px-5 tw-px-5 md:tw-scroll-px-10 md:tw-px-10 lg:tw-scroll-px-16 lg:tw-gap-6 lg:tw-px-16">
                    @foreach ($latestProducts as $product)
                        <div class="collection-slide tw-w-[74%] tw-shrink-0 tw-grow-0 tw-basis-[74%] tw-snap-start sm:tw-w-[46%] sm:tw-basis-[46%] lg:tw-w-[28%] lg:tw-basis-[28%]">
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

    @if (filled($story))
        <section class="tw-mx-auto tw-grid tw-max-w-page tw-items-end tw-gap-8 tw-px-5 tw-py-20 md:tw-px-10 lg:tw-grid-cols-12 lg:tw-px-16 lg:tw-py-28" data-reveal>
            <p class="{{ $kicker }} lg:tw-col-span-4">{{ $branding->siteName() }}</p>
            <div class="lg:tw-col-span-8">
                <p class="tw-m-0 tw-max-w-3xl tw-font-display tw-text-4xl tw-leading-tight tw-text-vanta-text md:tw-text-5xl">{{ $story }}</p>
                <div class="tw-mt-8 tw-flex tw-flex-wrap tw-items-center tw-gap-6">
                    <x-web.button :href="route('product.List')">{{ __('web.all_products') }}</x-web.button>
                    <a href="{{ route('contact.show') }}" class="{{ $textLink }}">{{ __('web.title_contact') }}</a>
                </div>
            </div>
        </section>
    @endif

    <section class="tw-border-t tw-border-vanta-line tw-px-5 tw-py-20 md:tw-px-10 lg:tw-px-16 lg:tw-py-28" data-reveal>
        <p class="tw-m-0 tw-max-w-5xl tw-font-display tw-text-[clamp(3rem,9vw,7.5rem)] tw-font-medium tw-leading-[0.9] tw-tracking-[0.06em] tw-text-vanta-text rtl:tw-tracking-normal">{{ $branding->siteName() }}</p>
        <p class="tw-mt-6 tw-max-w-xl tw-font-sans tw-text-base tw-leading-8 tw-text-vanta-muted">{{ $closeLine }}</p>
        <x-web.button class="tw-mt-10" :href="route('product.List')">{{ __('web.all_products') }}</x-web.button>
    </section>
</div>

@push('scripts')
    @vite('resources/js/home-motion.js')
@endpush
</x-web.layout>
