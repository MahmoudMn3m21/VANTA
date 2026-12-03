<x-web.layout :seo="$seo ?? null" :title="__('guides.title')">

<div class="v-page" style="width: min(1080px, calc(100% - 2.5rem));">
    <x-web.page-header :kicker="$branding->siteName()" :title="__('guides.title')" :lead="__('guides.meta_description')" />

    @if ($guides->isEmpty())
        <p>{{ __('guides.empty') }}</p>
    @else
        <div class="info-grid">
            @foreach ($guides as $guide)
                <article class="info-card">
                    <h2>{{ $guide->title() }}</h2>
                    @if ($guide->description())
                        <p>{{ $guide->description() }}</p>
                    @endif
                    <x-web.button variant="solid" :href="route('guides.download', $guide->slug)">{{ __('guides.download') }}</x-web.button>
                </article>
            @endforeach
        </div>
    @endif
</div>

</x-web.layout>
