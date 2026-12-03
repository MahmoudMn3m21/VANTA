<x-web.layout :title="__('auth.login_title')">
    <x-web.auth-card :title="__('auth.login')" :subtitle="__('auth.login_description')">
        <form method="POST" action="{{ route('login') }}" class="tw-grid tw-gap-4">
            @csrf
            <x-web.field name="email" type="email" :label="__('auth.email')" autocomplete="username" required autofocus />
            <x-web.field name="password" type="password" :label="__('auth.password')" autocomplete="current-password" required toggle />
            <div class="tw-flex tw-flex-wrap tw-items-center tw-justify-between tw-gap-3">
                <label class="v-check">
                    <input type="checkbox" name="remember" id="remember_me">
                    <span>{{ __('auth.remember_me') }}</span>
                </label>
                @if (Route::has('password.request'))
                    <a class="v-link" href="{{ route('password.request') }}">{{ __('auth.forgot_password') }}</a>
                @endif
            </div>
            <x-web.button variant="solid" type="submit" class="v-btn-block">{{ __('auth.login') }}</x-web.button>
            <p class="v-meta tw-text-center">
                {{ __('auth.no_account') }}
                <a href="{{ route('register') }}" class="v-link">{{ __('auth.register') }}</a>
            </p>
        </form>
    </x-web.auth-card>
</x-web.layout>
