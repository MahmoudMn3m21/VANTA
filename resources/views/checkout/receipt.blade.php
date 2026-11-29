<x-web.layout :title="__('confirmation.title')">
@php
    $statusLabel = isset($order)
        ? __('account.status_'.strtolower(\App\Support\OrderStatus::normalize($order->status)))
        : null;
    $discountTotal = isset($order)
        ? round((float) $order->orderDiscounts->sum(fn ($row) => (float) $row->discount_amount), 2)
        : 0.0;
    $lineSubtotal = isset($order) && $order->orderItems->isNotEmpty()
        ? round((float) $order->orderItems->sum(fn ($item) => (float) $item->price), 2)
        : null;
    $deliveryShown = round((float) $deliveryFees, 2);
    $totalShown = round((float) $totalPrice, 2);
    $shipTo = isset($order) ? $order->address : null;
    $cityName = isset($order) ? ($order->cities->name ?? null) : null;
    $recipient = $guestName ?? (isset($order) ? ($order->user->name ?? null) : null);
@endphp

<section class="bag-page checkout-page">
    <div class="bag-wrap">
        <x-web.checkout-stepper current="confirm" />

        <div class="receipt-card">
            <div class="receipt-mark" aria-hidden="true"><i class="bi bi-check-lg"></i></div>
            @if ($statusLabel)
                <div class="receipt-status">{{ $statusLabel }}</div>
            @endif
            <h1 class="bag-title">{{ __('confirmation.thank_you') }}</h1>
            <p class="bag-lead">{{ __('confirmation.description') }}</p>

            <div class="bag-summary bag-panel">
                <div class="bag-row">
                    <span>{{ __('confirmation.order_id') }}</span>
                    <span>#{{ $orderID }}</span>
                </div>
                @if ($lineSubtotal !== null)
                    <div class="bag-row">
                        <span>{{ __('checkout.subtotal') }}</span>
                        <span>LE {{ number_format($lineSubtotal, 2) }}</span>
                    </div>
                @endif
                @if ($discountTotal > 0)
                    <div class="bag-row text-success">
                        <span>{{ __('checkout.discount') }}</span>
                        <span>- LE {{ number_format($discountTotal, 2) }}</span>
                    </div>
                @endif
                <div class="bag-row">
                    <span>{{ __('confirmation.delivery_fees') }}</span>
                    <span>{{ number_format($deliveryShown, 2) }} LE</span>
                </div>
                <div class="bag-row bag-total">
                    <span>{{ __('confirmation.total_price') }}</span>
                    <span>{{ number_format($totalShown, 2) }} LE</span>
                </div>
            </div>

            @if (isset($order) && $order->orderItems->isNotEmpty())
                <div class="receipt-lines">
                    @foreach ($order->orderItems as $item)
                        <article class="bag-line">
                            <div class="bag-photo">
                                @if ($item->product)
                                    <x-branding.product-image :product="$item->product" />
                                @endif
                            </div>
                            <div class="bag-line-top">
                                <div>
                                    <h2 class="bag-name">{{ $item->product->name ?? '' }}</h2>
                                    <p class="bag-meta">
                                        {{ __('cart.size') }}: {{ $item->size }}
                                        · {{ __('web.quantity') }}: {{ $item->quantity }}
                                    </p>
                                </div>
                                <p class="bag-price">LE {{ number_format((float) $item->price, 2) }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            @if ($shipTo || $cityName || $recipient)
                <div class="bag-summary bag-panel">
                    <h2>{{ __('checkout.shipping_address') }}</h2>
                    @if ($recipient)
                        <p class="bag-note">{{ $recipient }}</p>
                    @endif
                    @if ($shipTo)
                        <p class="bag-note">{{ $shipTo->address_line1 }}</p>
                        @if (filled($shipTo->address_line2))
                            <p class="bag-note">{{ $shipTo->address_line2 }}</p>
                        @endif
                    @endif
                    @if ($cityName || ($shipTo && filled($shipTo->country)))
                        <p class="bag-note">{{ collect([$cityName, $shipTo->country ?? null])->filter()->implode(' · ') }}</p>
                    @endif
                    @if ($shipTo && filled($shipTo->phone_number))
                        <p class="bag-note">{{ $shipTo->phone_number }}</p>
                    @endif
                </div>
            @endif

            @if (!empty($emailSent))
                <p class="bag-note bag-panel">{{ __('confirmation.email_sent') }}</p>
            @elseif (!empty($emailPending))
                <p class="bag-note bag-panel">{{ __('confirmation.email_pending') }}</p>
            @endif

            <div class="receipt-actions">
                @auth
                    <a href="{{ route('account.orders.show', $orderID) }}" class="bag-primary">{{ __('account.view_in_account') }}</a>
                @else
                    @if (!empty($isGuestCheckout))
                        <p class="bag-note bag-span">{{ __('account.guest_checkout_hint') }}</p>
                        <a href="{{ route('register', array_filter(['email' => $guestEmail ?? null, 'name' => $guestName ?? null])) }}" class="bag-primary">{{ __('account.create_account_to_track') }}</a>
                        <a href="{{ route('login') }}" class="bag-ghost">{{ __('account.login') }}</a>
                    @endif
                @endauth

                @if (!empty($invoiceUrl))
                    <a href="{{ $invoiceUrl }}" class="bag-ghost" target="_blank">{{ __('confirmation.download_invoice') }}</a>
                @endif

                <a href="{{ route('product.List') }}" class="bag-ghost" data-return-back>{{ __('confirmation.back_shop') }}</a>
            </div>
        </div>
    </div>
</section>

<script>
    sessionStorage.removeItem('checkout-address-draft');
</script>

@if (!empty($metaPurchase))
<script>
    if (typeof window.trackMeta === 'function') {
        window.trackMeta('Purchase', @json($metaPurchase));
    }
</script>
@endif

@if (!empty($notifyUrl))
<script>
    window.addEventListener('load', function () {
        var url = @json($notifyUrl);
        var token = document.querySelector('meta[name="csrf-token"]');
        if (!url || !token) return;
        var body = new FormData();
        body.append('_token', token.getAttribute('content'));
        if (navigator.sendBeacon) {
            navigator.sendBeacon(url, body);
            return;
        }
        fetch(url, { method: 'POST', body: body, credentials: 'same-origin', keepalive: true });
    });
</script>
@endif

</x-web.layout>
