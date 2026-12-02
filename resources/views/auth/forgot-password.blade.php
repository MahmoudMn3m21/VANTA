<x-web.layout :title="__('auth.forgot_password_title')">
    <x-web.auth-card :title="__('auth.forgot_password')" :subtitle="__('auth.forgot_password_description')">
        <p class="text-muted mb-4">{{ __('auth.forgot_password_message') }}</p>
        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-4">
                <label for="email" class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('auth.email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control form-control-lg tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent @error('email') is-invalid @enderror"
                       required autofocus autocomplete="username">
            </div>

            <button type="submit" class="btn btn-dark btn-lg w-100 tw-inline-flex tw-min-h-12 tw-w-full tw-items-center tw-justify-center tw-border-0 tw-bg-vanta-text tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.16em] tw-text-vanta-bg rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('auth.send_reset_link') }}</button>

            <p class="text-center text-muted small mt-4 mb-0">
                <a href="{{ route('login') }}" class="fw-semibold">{{ __('auth.login') }}</a>
            </p>
        </form>
    </x-web.auth-card>
</x-web.layout>
