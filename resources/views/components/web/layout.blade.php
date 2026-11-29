@props([
    'title' => null,
    'seo' => null,
])

@php
    $isRtl = app()->getLocale() === 'ar';
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Language" content="ar, en">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <x-seo.meta :seo="$seo ?? null" />

    @if ($title && empty($seo))
        <title>{{ $title }} | {{ $branding->siteName() }}</title>
    @endif

    @if ($branding->faviconUrl())
        <link rel="icon" href="{{ $branding->faviconUrl() }}" type="image/png">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset($isRtl ? 'assets/css/bootstrap.rtl.min.css' : 'assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>
    <link rel="stylesheet" href="{{ asset('assets/css/storefront-shell.css') }}?v={{ filemtime(public_path('assets/css/storefront-shell.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/css/navbar.css') }}?v={{ filemtime(public_path('assets/css/navbar.css')) }}">
    @if (request()->routeIs('home'))
        <link rel="stylesheet" href="{{ asset('assets/css/home.css') }}?v={{ filemtime(public_path('assets/css/home.css')) }}">
    @endif
    @if (request()->routeIs('product.List'))
        <link rel="stylesheet" href="{{ asset('assets/css/plp.css') }}?v={{ filemtime(public_path('assets/css/plp.css')) }}">
    @endif
    @if (request()->routeIs('product.show', 'product.slug'))
        <link rel="stylesheet" href="{{ asset('assets/css/pdp.css') }}?v={{ filemtime(public_path('assets/css/pdp.css')) }}">
    @endif
    @if (request()->routeIs('cart.index', 'checkout', 'checkout.index', 'checkout.receipt'))
        <link rel="stylesheet" href="{{ asset('assets/css/checkout.css') }}?v={{ filemtime(public_path('assets/css/checkout.css')) }}">
    @endif
    @if (request()->is('account', 'account/*'))
        <link rel="stylesheet" href="{{ asset('assets/css/account.css') }}?v={{ filemtime(public_path('assets/css/account.css')) }}">
    @endif
    @if (request()->routeIs('login', 'register', 'password.request', 'password.reset', 'password.confirm', 'verification.notice', 'two-factor.login'))
        <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}?v={{ filemtime(public_path('assets/css/auth.css')) }}">
    @endif
    <script src="{{ asset('assets/js/storefront-theme.js') }}?v={{ filemtime(public_path('assets/js/storefront-theme.js')) }}"></script>

    @if (filled(config('meta.pixel_id')))
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', @json(config('meta.pixel_id')));
    fbq('track', 'PageView');
    window.trackMeta = function (eventName, payload) {
        if (typeof fbq !== 'function' || !payload) return;
        var data = {};
        Object.keys(payload).forEach(function (key) {
            if (key !== 'event_id') data[key] = payload[key];
        });
        fbq('track', eventName, data, payload.event_id ? {eventID: payload.event_id} : {});
    };
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id={{ config('meta.pixel_id') }}&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->
    @endif
</head>
<body class="storefront-body">
    <a class="skip-to-content" href="#storefront-main">{{ __('web.skip_to_content') }}</a>
    <x-web.navbar />

    <div class="storefront-main" id="storefront-main">
        {{ $slot }}
    </div>

    @stack('styles')

    <x-web.footer />
    <x-web.confirm-dialog />
    <script src="{{ asset('assets/js/storefront-confirm.js') }}?v={{ filemtime(public_path('assets/js/storefront-confirm.js')) }}"></script>
    @stack('scripts')
    <script src="{{ asset('assets/js/storefront-return.js') }}?v={{ filemtime(public_path('assets/js/storefront-return.js')) }}"></script>
    <script src="{{ asset('assets/js/navbar.js') }}?v={{ filemtime(public_path('assets/js/navbar.js')) }}"></script>
    <script src="{{ asset('assets/js/storefront-forms.js') }}?v={{ filemtime(public_path('assets/js/storefront-forms.js')) }}"></script>
    <script>
        window.StorefrontFavorites = {
            addLabel: @json(__('web.add_to_favorites')),
            removeLabel: @json(__('web.remove_from_favorites')),
        };
    </script>
    <script src="{{ asset('assets/js/favorites.js') }}?v={{ filemtime(public_path('assets/js/favorites.js')) }}"></script>
    <script>
        window.StorefrontPresence = {
            pingUrl: @json(route('analytics.presence')),
            leaveUrl: @json(route('analytics.presence.leave')),
            intervalSeconds: {{ (int) config('analytics.presence_heartbeat_seconds', 15) }},
        };
    </script>
    <script src="{{ asset('assets/js/storefront-presence.js') }}?v={{ filemtime(public_path('assets/js/storefront-presence.js')) }}"></script>
</body>
</html>