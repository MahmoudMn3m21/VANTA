<x-web.layout :seo="$seo ?? null" :title="__('web.returns_title')">

<div class="info-page">
    <p class="info-kicker">{{ $branding->siteName() }}</p>
    <h1>{{ __('web.returns_title') }}</h1>
    <div class="info-prose">
        <x-web.return-policy anchor />
    </div>
</div>

</x-web.layout>
