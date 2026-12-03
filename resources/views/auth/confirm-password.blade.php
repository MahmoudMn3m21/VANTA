<x-web.layout :title="__('auth.confirm_password_title')">
    <x-web.auth-card :title="__('auth.confirm')" :subtitle="__('auth.confirm_password_notice')">
        <form method="POST" action="{{ route('password.confirm') }}" class="tw-grid tw-gap-4">
            @csrf
            <x-web.field name="password" type="password" :label="__('auth.password')" autocomplete="current-password" required autofocus toggle />
            <x-web.button variant="solid" type="submit" class="v-btn-block">{{ __('auth.confirm') }}</x-web.button>
        </form>
    </x-web.auth-card>
</x-web.layout>
