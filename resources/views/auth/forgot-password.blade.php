<x-web.layout :title="__('auth.forgot_password_title')">
    <x-web.auth-card :title="__('auth.forgot_password')" :subtitle="__('auth.forgot_password_description')">
        <p class="v-body v-muted">{{ __('auth.forgot_password_message') }}</p>
        <form method="POST" action="{{ route('password.email') }}" class="tw-grid tw-gap-4">
            @csrf
            <x-web.field name="email" type="email" :label="__('auth.email')" autocomplete="username" required autofocus />
            <x-web.button variant="solid" type="submit" class="v-btn-block">{{ __('auth.send_reset_link') }}</x-web.button>
            <p class="v-meta tw-text-center">
                <a href="{{ route('login') }}" class="v-link">{{ __('auth.login') }}</a>
            </p>
        </form>
    </x-web.auth-card>
</x-web.layout>
