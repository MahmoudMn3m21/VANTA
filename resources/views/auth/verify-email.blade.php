<x-web.layout :title="__('auth.verify_email_title')">
    <x-web.auth-card :title="__('auth.verify_email_title')" :subtitle="__('auth.verify_email_message')">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-web.button variant="solid" type="submit" class="v-btn-block">{{ __('auth.resend_verification_email') }}</x-web.button>
        </form>
        <div class="tw-mt-6 tw-flex tw-flex-wrap tw-justify-center tw-gap-6">
            <a href="{{ route('account.profile') }}" class="v-link">{{ __('auth.edit_profile') }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="v-link">{{ __('auth.logout') }}</button>
            </form>
        </div>
    </x-web.auth-card>
</x-web.layout>
