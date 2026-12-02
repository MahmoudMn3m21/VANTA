@props([
    'title',
    'subtitle' => null,
])

<section class="storefront-auth tw-bg-vanta-bg tw-px-5 tw-py-16 tw-text-vanta-text md:tw-px-10 md:tw-py-24">
    <div class="tw-mx-auto tw-w-full tw-max-w-md">
        <div class="storefront-auth-card tw-border tw-border-vanta-line tw-bg-vanta-raised tw-px-6 tw-py-10 md:tw-px-10">
            <div class="storefront-auth-brand tw-mb-8 tw-flex tw-justify-center">
                <a href="{{ route('home') }}" class="tw-text-vanta-text tw-no-underline">
                    <x-branding.logo
                        compact
                        dark
                        :link="false"
                        style="width: auto; height: auto; max-height: 48px; max-width: 180px; object-fit: contain;"
                    />
                </a>
            </div>
            <div class="storefront-auth-form-wrap">
                <h1 class="storefront-auth-title tw-m-0 tw-text-center tw-font-display tw-text-4xl tw-font-medium tw-leading-none tw-text-vanta-text">{{ $title }}</h1>
                @if ($subtitle)
                    <p class="storefront-auth-subtitle tw-mb-8 tw-mt-3 tw-text-center tw-font-sans tw-text-sm tw-leading-7 tw-text-vanta-muted">{{ $subtitle }}</p>
                @endif

                <x-web.auth-errors />

                {{ $slot }}
            </div>
        </div>
    </div>
</section>

@once
    @push('scripts')
        <script>
            document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const input = document.querySelector(btn.getAttribute('data-password-toggle'));
                    if (!input) return;
                    const hidden = input.type === 'password';
                    input.type = hidden ? 'text' : 'password';
                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.className = hidden ? 'bi bi-eye-slash' : 'bi bi-eye';
                    }
                    const nextLabel = hidden ? btn.getAttribute('data-hide-label') : btn.getAttribute('data-show-label');
                    if (nextLabel) btn.setAttribute('aria-label', nextLabel);
                });
            });
        </script>
    @endpush
@endonce
