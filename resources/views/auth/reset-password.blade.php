<x-web.layout :title="__('auth.reset_password_title')">
    <x-web.auth-card :title="__('auth.reset_password')" :subtitle="__('auth.reset_password_description')">
        <form method="POST" action="{{ route('password.update') }}" class="tw-grid tw-gap-4">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <x-web.field name="email" type="email" :label="__('auth.email')" :value="old('email', $request->email)" autocomplete="username" required autofocus />
            <x-web.field name="password" type="password" :label="__('auth.password')" autocomplete="new-password" required toggle />
            <x-web.field name="password_confirmation" type="password" :label="__('auth.confirm_password')" autocomplete="new-password" required />
            <x-web.button variant="solid" type="submit" class="v-btn-block">{{ __('auth.reset_password') }}</x-web.button>
        </form>
    </x-web.auth-card>
</x-web.layout>
