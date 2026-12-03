@php
    $footerLink = 'tw-block tw-py-1 tw-font-sans tw-text-sm tw-leading-7 tw-text-vanta-muted tw-no-underline tw-transition tw-duration-300 hover:tw-text-vanta-text focus-visible:tw-text-vanta-text focus-visible:tw-outline-none motion-reduce:tw-transition-none';
    $footerLabel = 'tw-m-0 tw-mb-4 tw-font-sans tw-text-kicker tw-uppercase tw-text-vanta-text rtl:tw-normal-case rtl:tw-text-sm rtl:tw-tracking-normal';
@endphp

<footer class="tw-bg-vanta-bg tw-text-vanta-text">
    <div class="tw-mx-auto tw-grid tw-max-w-page tw-gap-12 tw-px-5 tw-py-16 md:tw-grid-cols-2 md:tw-px-10 lg:tw-grid-cols-12 lg:tw-px-16 lg:tw-py-24">
        <div class="lg:tw-col-span-4">
            <p class="tw-m-0 tw-font-display tw-text-4xl tw-tracking-[0.18em] rtl:tw-tracking-normal">{{ $branding->siteName() }}</p>
            @if ($branding->tagline())
                <p class="tw-mt-4 tw-max-w-xs tw-font-sans tw-text-sm tw-leading-7 tw-text-vanta-muted">{{ $branding->tagline() }}</p>
            @endif
            @if ($branding->supportEmail())
                <a href="mailto:{{ $branding->supportEmail() }}" class="{{ $footerLink }} tw-mt-6">{{ $branding->supportEmail() }}</a>
            @endif
            @if ($branding->supportPhone())
                <a href="tel:{{ preg_replace('/\s+/', '', $branding->supportPhone()) }}" class="{{ $footerLink }}">{{ $branding->supportPhone() }}</a>
            @endif
        </div>

        <div class="lg:tw-col-span-3">
            <p class="{{ $footerLabel }}">{{ __('web.footer_shop') }}</p>
            <a href="{{ route('product.List') }}" class="{{ $footerLink }}">{{ __('web.all_products') }}</a>
            @foreach ($categories->take(6) as $category)
                <a href="{{ route('product.List', ['id' => $category->id]) }}" class="{{ $footerLink }}">{{ $category->name }}</a>
            @endforeach
        </div>

        <div class="lg:tw-col-span-2">
            <p class="{{ $footerLabel }}">{{ __('web.footer_help') }}</p>
            <a href="{{ route('contact.show') }}" class="{{ $footerLink }}">{{ __('web.title_contact') }}</a>
            <a href="{{ route('guides.index') }}" class="{{ $footerLink }}">{{ __('web.footer_guides') }}</a>
            <a href="{{ route('cart.index') }}" class="{{ $footerLink }}">{{ __('web.footer_cart') }}</a>
            @auth
                <a href="{{ route('account.orders') }}" class="{{ $footerLink }}">{{ __('account.orders') }}</a>
            @else
                <a href="{{ route('login') }}" class="{{ $footerLink }}">{{ __('account.login') }}</a>
            @endauth
        </div>

        <div class="lg:tw-col-span-3">
            <p class="{{ $footerLabel }}">{{ __('web.footer_legal') }}</p>
            <a href="{{ route('legal') }}#returns" class="{{ $footerLink }}">{{ __('web.returns_title') }}</a>
            @if (count($branding->socialLinks()) > 0)
                <p class="{{ $footerLabel }} tw-mt-8">{{ __('web.footer_social') }}</p>
                <x-web.social-links class="tw-flex tw-flex-wrap tw-gap-2" link-class="tw-inline-flex tw-h-11 tw-w-11 tw-items-center tw-justify-center tw-text-lg tw-text-vanta-muted tw-no-underline tw-transition tw-duration-300 hover:tw-text-vanta-text motion-reduce:tw-transition-none" />
            @endif
        </div>
    </div>

    <div class="tw-border-t tw-border-vanta-line">
        <p class="tw-mx-auto tw-max-w-page tw-px-5 tw-py-5 tw-font-sans tw-text-xs tw-text-vanta-muted md:tw-px-10 lg:tw-px-16">{!! __('web.footer_rights') !!}</p>
    </div>
</footer>

<script src="{{ asset('assets/js/storefront-toast.js') }}?v={{ filemtime(public_path('assets/js/storefront-toast.js')) }}"></script>
<script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>
<script src="{{ asset('assets/js/storefront-recent.js') }}?v={{ filemtime(public_path('assets/js/storefront-recent.js')) }}"></script>
<script>
    document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.querySelector(btn.getAttribute('data-password-toggle'));
            if (!input) return;
            var hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            btn.setAttribute('aria-label', hidden ? btn.dataset.hideLabel : btn.dataset.showLabel);
            var icon = btn.querySelector('i');
            if (icon) {
                icon.classList.toggle('bi-eye', !hidden);
                icon.classList.toggle('bi-eye-slash', hidden);
            }
        });
    });
    document.querySelectorAll('[data-address-edit]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var panel = document.getElementById(btn.getAttribute('data-address-edit'));
            if (panel) panel.hidden = !panel.hidden;
        });
    });
</script>

<script>
    window.__flashShown = window.__flashShown || {};
    @if(session('success'))
        if (!window.__flashShown.success && window.vantaToast) {
            window.vantaToast(@json(session('success')), 'success');
            window.__flashShown.success = true;
        }
    @endif

    @if(session('error'))
        if (!window.__flashShown.error && window.vantaToast) {
            window.vantaToast(@json(session('error')), 'error');
            window.__flashShown.error = true;
        }
    @endif

    @if($errors->any() && ! request()->routeIs('contact.show'))
        @foreach ($errors->all() as $error)
            if (!window.__flashShown['err_{{ md5($error) }}'] && window.vantaToast) {
                window.vantaToast(@json($error), 'error');
                window.__flashShown['err_{{ md5($error) }}'] = true;
            }
        @endforeach
    @endif
</script>
