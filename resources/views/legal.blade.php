<x-web.layout :seo="$seo ?? null" :title="__('web.returns_title')">

<div class="v-page">
    <x-web.page-header :kicker="$branding->siteName()" :title="__('web.returns_title')" />
    <div class="info-prose">
        <x-web.return-policy anchor />
    </div>
</div>

</x-web.layout>
