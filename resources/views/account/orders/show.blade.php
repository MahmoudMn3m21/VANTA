<x-account.layout :title="__('account.order_details')">
    <div class="tw-mb-6">
        <a href="{{ route('account.orders') }}" class="v-link" data-return-back>{{ __('account.back_to_orders') }}</a>
    </div>

    <div class="tw-mb-8 tw-border tw-border-vanta-line tw-bg-vanta-raised tw-p-6">
        <div class="tw-mb-6 tw-flex tw-flex-wrap tw-items-center tw-justify-between tw-gap-3">
            <span class="tw-font-display tw-text-2xl">{{ __('account.order_number', ['id' => $order->id]) }}</span>
            <x-web.button :href="route('account.orders.invoice', $order->id)" target="_blank">{{ __('account.download_invoice') }}</x-web.button>
        </div>
        <div>
            <x-account.order-stepper :status="$order->status" />

            <div class="tw-mt-6 tw-grid tw-gap-4 md:tw-grid-cols-3">
                <div>
                    <div class="v-meta">{{ __('account.order_date') }}</div>
                    <div>{{ $order->created_at?->format('Y-m-d H:i') }}</div>
                </div>
                <div>
                    <div class="v-meta">{{ __('account.delivery_city') }}</div>
                    <div>{{ $order->cities->name ?? '—' }}</div>
                </div>
                <div>
                    <div class="v-meta">{{ __('account.order_total') }}</div>
                    <div><x-web.money :amount="$order->total_amount" /></div>
                </div>
            </div>

            @php
                $discountAmount = round((float) $order->orderDiscounts->sum(
                    fn ($row) => (float) ($row->discount_amount ?? 0)
                ), 2);
                if ($discountAmount < 0) {
                    $discountAmount = 0.0;
                }
            @endphp
            @if ($discountAmount > 0)
                <p class="mb-0 small text-muted">
                    {{ __('account.discount') }}
                    @if ($order->discountCodes)
                        ({{ $order->discountCodes->code }})
                    @endif
                    : <strong>-<x-web.money :amount="$discountAmount" /></strong>
                </p>
            @endif
        </div>
    </div>

    <div class="tw-grid tw-gap-8 lg:tw-grid-cols-[minmax(0,1.4fr)_minmax(16rem,0.8fr)]">
        <div>
            <div class="tw-border tw-border-vanta-line tw-bg-vanta-raised tw-p-5">
                <h2 class="v-kicker tw-mb-4">{{ __('account.order_items') }}</h2>
                <div class="tw-grid">
                    @foreach ($order->orderItems as $item)
                        @php
                            $quantity = (int) $item->quantity;
                            $lineTotal = (float) $item->price;
                        @endphp
                        <article class="tw-grid tw-gap-2 tw-border-t tw-border-vanta-line tw-py-4 sm:tw-grid-cols-[minmax(0,1fr)_auto]">
                            <div>
                                <p class="tw-text-vanta-text">{{ $item->product->name ?? '—' }}</p>
                                <p class="v-meta">{{ __('account.size') }} {{ $item->size ?? '—' }} · {{ __('account.quantity') }} {{ $quantity }}</p>
                            </div>
                            <p class="tw-text-vanta-text"><x-web.money :amount="$lineTotal" /></p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
        <div>
            <div class="tw-border tw-border-vanta-line tw-bg-vanta-raised tw-p-5">
                <h2 class="v-kicker tw-mb-4">{{ __('account.shipping_address') }}</h2>
                <div>
                    @if ($order->address)
                        <p class="mb-1">{{ $order->address->address_line1 }}</p>
                        @if ($order->address->address_line2)
                            <p class="mb-1 text-muted">{{ $order->address->address_line2 }}</p>
                        @endif
                        @php
                            $storedCity = trim((string) ($order->address->city ?? ''));
                            $addressCityName = null;
                            if ($order->cities && $storedCity !== '' && $storedCity === (string) $order->cities->id) {
                                $addressCityName = $order->cities->name;
                            } else {
                                $addressCityName = $order->address->cityRecord()?->name;
                                if (! $addressCityName && $storedCity !== '' && ! is_numeric($storedCity)) {
                                    $addressCityName = $storedCity;
                                }
                            }
                        @endphp
                        <p class="mb-1">{{ $addressCityName ?: '—' }}@if (filled($order->address->postal_code)) {{ $order->address->postal_code }}@endif</p>
                        <p class="mb-1">{{ $order->address->country }}</p>
                        <p class="mb-0"><i class="fa-solid fa-phone me-1"></i>{{ $order->address->phone_number }}</p>
                    @else
                        <p class="text-muted mb-0">—</p>
                    @endif

                    @if ($order->cities)
                        <hr>
                        <p class="mb-0 small text-muted">
                            {{ __('account.delivery_fee') }}:
                            <strong><x-web.money :amount="$order->resolvedDeliveryFee()" /></strong>
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-account.layout>
