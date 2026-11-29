<x-web.layout :title="__('web.terms_title')">
    <div class="info-page">
        <h1>{{ __('web.terms_title') }}</h1>
        <div class="info-prose">
            {!! $terms ?? '' !!}
        </div>
    </div>
</x-web.layout>
