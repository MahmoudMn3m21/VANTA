<x-web.layout :title="__('web.privacy_title')">
    <div class="info-page">
        <h1>{{ __('web.privacy_title') }}</h1>
        <div class="info-prose">
            {!! $policy ?? '' !!}
        </div>
    </div>
</x-web.layout>
