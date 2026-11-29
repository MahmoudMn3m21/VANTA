<x-web.layout :seo="$seo ?? null" :title="__('guides.title')">

<div class="info-page" style="width: min(1080px, calc(100% - 2rem));">
    <p class="info-kicker">{{ $branding->siteName() }}</p>
    <h1>{{ __('guides.title') }}</h1>
    <p class="info-lead">{{ __('guides.meta_description') }}</p>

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
                    <a href="{{ route('guides.download', $guide->slug) }}" class="btn btn-dark">
                        {{ __('guides.download') }}
                    </a>
                </article>
            @endforeach
        </div>
    @endif
</div>

</x-web.layout>
