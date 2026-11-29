<x-web.layout :seo="$seo ?? null" :title="__('web.title_contact')">

<div class="info-page">
    <p class="info-kicker">{{ $branding->siteName() }}</p>
    <h1>{{ __('web.title_contact') }}</h1>
    <p class="info-lead">{{ __('web.location') }}: Cairo, Egypt</p>

    <x-web.social-links class="d-inline-flex gap-3" />

    <div class="info-form">
        <x-alert-success />

        <form action="{{ route('contact.send') }}" method="post">
            @csrf
            <label>
                {{ __('web.name_placeholder') }}
                <input type="text" name="name" value="{{ old('name') }}" placeholder="{{ __('web.name_placeholder') }}" required>
            </label>
            <label>
                {{ __('web.email_placeholder') }}
                <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ __('web.email_placeholder') }}" required>
            </label>
            <label>
                {{ __('web.phone') }}
                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="{{ __('web.phone') }}" required>
            </label>
            <label>
                {{ __('web.message_placeholder') }}
                <textarea name="message" rows="5" placeholder="{{ __('web.message_placeholder') }}" required>{{ old('message') }}</textarea>
            </label>
            @if ($errors->any())
                <p style="color:#c45c4a;margin:0;">{{ $errors->first() }}</p>
            @endif
            <button type="submit">{{ __('web.send_button') }}</button>
        </form>
    </div>
</div>

</x-web.layout>
