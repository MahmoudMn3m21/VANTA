<x-web.layout :title="__('auth.login_title')">
    <x-web.auth-card :title="__('auth.login')" :subtitle="__('auth.login_description')">
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('auth.email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control form-control-lg tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent @error('email') is-invalid @enderror"
                       required autofocus autocomplete="username">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('auth.password') }}</label>
                <div class="input-group storefront-auth-password">
                    <input id="password" type="password" name="password"
                           class="form-control form-control-lg tw-min-w-0 tw-flex-1 tw-border-0 tw-bg-transparent tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent @error('password') is-invalid @enderror"
                           required autocomplete="current-password">
                    <button type="button" class="btn btn-outline-secondary tw-shrink-0 tw-border-0 tw-bg-transparent tw-px-3 tw-text-vanta-text" data-password-toggle="#password"
                            data-show-label="{{ __('auth.show_password') }}" data-hide-label="{{ __('auth.hide_password') }}"
                            aria-label="{{ __('auth.show_password') }}">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                    <label class="form-check-label" for="remember_me">{{ __('auth.remember_me') }}</label>
                </div>
                @if (Route::has('password.request'))
                    <a class="small" href="{{ route('password.request') }}">{{ __('auth.forgot_password') }}</a>
                @endif
            </div>

            <button type="submit" class="btn btn-dark btn-lg w-100 tw-inline-flex tw-min-h-12 tw-w-full tw-items-center tw-justify-center tw-border-0 tw-bg-vanta-text tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.16em] tw-text-vanta-bg rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('auth.login') }}</button>

            <p class="text-center text-muted small mt-4 mb-0">
                {{ __('auth.no_account') }}
                <a href="{{ route('register') }}" class="fw-semibold">{{ __('auth.register') }}</a>
            </p>
        </form>
    </x-web.auth-card>
</x-web.layout>
