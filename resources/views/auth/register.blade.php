<x-web.layout :title="__('auth.register_title')">
    <x-web.auth-card :title="__('auth.register')" :subtitle="__('auth.register_description')">
        <form method="POST" action="{{ route('register') }}" class="tw-grid tw-gap-4">
            @csrf
            <x-web.field name="name" :label="__('auth.name')" :value="old('name', request('name'))" autocomplete="name" required autofocus />
            <x-web.field name="email" type="email" :label="__('auth.email')" :value="old('email', request('email'))" autocomplete="username" required />
            <x-web.field name="password" type="password" :label="__('auth.password')" autocomplete="new-password" required toggle />
            <x-web.field name="password_confirmation" type="password" :label="__('auth.confirm_password')" autocomplete="new-password" required />
            <label class="v-check">
                <input type="checkbox" id="terms" required>
                <span>
                    {!! __('auth.agree_terms', [
                        'terms_of_service' => '<a href="'.e(route('legal')).'">'.e(__('auth.terms')).'</a>',
                        'privacy_policy' => '<a href="'.e(route('legal')).'#privacy">'.e(__('auth.privacy')).'</a>',
                    ]) !!}
                </span>
            </label>
            <x-web.button variant="solid" type="submit" class="v-btn-block">{{ __('auth.register') }}</x-web.button>
            <p class="v-meta tw-text-center">
                {{ __('auth.already_registered') }}
                <a href="{{ route('login') }}" class="v-link">{{ __('auth.login') }}</a>
            </p>
        </form>
    </x-web.auth-card>
</x-web.layout>
