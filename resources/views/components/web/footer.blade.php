<footer class="storefront-footer">
    <div class="container">
        <div class="lux-footer-grid">
            <div>
                <p class="footer-heading">{{ __('web.footer_shop') }}</p>
                <a href="{{ route('product.List') }}" class="footer-link">{{ __('web.all_products') }}</a>
                @foreach ($categories->take(6) as $category)
                    <a href="{{ route('product.List', ['id' => $category->id]) }}" class="footer-link">{{ $category->name }}</a>
                @endforeach
            </div>

            <div>
                <p class="footer-heading">{{ __('web.footer_help') }}</p>
                <a href="{{ route('contact.show') }}" class="footer-link">{{ __('web.title_contact') }}</a>
                <a href="{{ route('guides.index') }}" class="footer-link">{{ __('web.footer_guides') }}</a>
                <a href="{{ route('cart.index') }}" class="footer-link">{{ __('web.footer_cart') }}</a>
                @auth
                    <a href="{{ route('account.orders') }}" class="footer-link">{{ __('account.orders') }}</a>
                @else
                    <a href="{{ route('login') }}" class="footer-link">{{ __('account.login') }}</a>
                @endauth
            </div>

            <div>
                <p class="footer-heading">{{ __('web.footer_legal') }}</p>
                <a href="{{ route('legal') }}#returns" class="footer-link">{{ __('web.returns_title') }}</a>
            </div>

            <div class="lux-footer-brand">
                @if ($branding->tagline())
                    <p class="lux-footer-tagline">{{ $branding->tagline() }}</p>
                @endif
                @if ($branding->supportEmail())
                    <a href="mailto:{{ $branding->supportEmail() }}" class="footer-link">{{ $branding->supportEmail() }}</a>
                @endif
                @if ($branding->supportPhone())
                    <a href="tel:{{ preg_replace('/\s+/', '', $branding->supportPhone()) }}" class="footer-link">{{ $branding->supportPhone() }}</a>
                @endif
                <p class="lux-footer-copy">{!! __('web.footer_rights') !!}</p>
            </div>
        </div>

        @if (count($branding->socialLinks()) > 0)
            <div class="footer-social-bar">
                <p class="footer-heading">{{ __('web.footer_social') }}</p>
                <x-web.social-links class="footer-social-links" />
            </div>
        @endif
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>

<script>
    $(document).ready(function() {
        toastr.options = {
            closeButton: true,
            progressBar: true,
            newestOnTop: true,
            positionClass: "toast-top-center",
            timeOut: 4000
        };
        window.__flashShown = window.__flashShown || {};
        @if(session('success'))
            if (!window.__flashShown.success) {
                toastr.success(@json(session('success')));
                window.__flashShown.success = true;
            }
        @endif

        @if(session('error'))
            if (!window.__flashShown.error) {
                toastr.error(@json(session('error')));
                window.__flashShown.error = true;
            }
        @endif

        @if($errors->any() && ! request()->routeIs('contact.show'))
            @foreach ($errors->all() as $error)
                if (!window.__flashShown['err_{{ md5($error) }}']) {
                    toastr.error(@json($error));
                    window.__flashShown['err_{{ md5($error) }}'] = true;
                }
            @endforeach
        @endif
    });
</script>
