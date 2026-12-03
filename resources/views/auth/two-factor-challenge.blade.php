<x-web.layout :title="__('auth.2fa_title')">
    <x-web.auth-card :title="__('auth.2fa_title')" :subtitle="__('auth.2fa_description')">
        <p class="v-body v-muted" data-2fa-copy="auth">{{ __('auth.2fa_instruction') }}</p>
        <p class="v-body v-muted d-none" data-2fa-copy="recovery">{{ __('auth.2fa_recovery_instruction') }}</p>

        <form method="POST" action="{{ route('two-factor.login') }}" class="tw-grid tw-gap-4">
            @csrf
            <div data-2fa-field="auth">
                <x-web.field name="code" :label="__('auth.code')" autocomplete="one-time-code" autofocus />
            </div>
            <div class="d-none" data-2fa-field="recovery">
                <x-web.field name="recovery_code" :label="__('auth.recovery_code')" autocomplete="one-time-code" disabled />
            </div>
            <x-web.button variant="solid" type="submit" class="v-btn-block">{{ __('auth.login') }}</x-web.button>
            <button type="button" class="v-link" data-2fa-toggle>{{ __('auth.use_recovery_code') }}</button>
        </form>
    </x-web.auth-card>

    @push('scripts')
        <script>
            (function () {
                const toggle = document.querySelector('[data-2fa-toggle]');
                if (!toggle) return;
                let recovery = false;
                const labels = {
                    auth: @json(__('auth.use_recovery_code')),
                    recovery: @json(__('auth.use_auth_code')),
                };
                toggle.addEventListener('click', function () {
                    recovery = !recovery;
                    document.querySelectorAll('[data-2fa-copy]').forEach(function (el) {
                        el.classList.toggle('d-none', el.getAttribute('data-2fa-copy') !== (recovery ? 'recovery' : 'auth'));
                    });
                    document.querySelectorAll('[data-2fa-field]').forEach(function (el) {
                        const show = el.getAttribute('data-2fa-field') === (recovery ? 'recovery' : 'auth');
                        el.classList.toggle('d-none', !show);
                        const input = el.querySelector('input');
                        if (input) input.disabled = !show;
                    });
                    toggle.textContent = recovery ? labels.recovery : labels.auth;
                });
            })();
        </script>
    @endpush
</x-web.layout>
