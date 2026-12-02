<x-account.layout :title="__('account.order_details')">
    <div class="mb-3">
        <a href="{{ route('account.orders') }}" class="account-back" data-return-back>{{ __('account.back_to_orders') }}</a>
    </div>

    <div class="account-card tw-mb-8 tw-border tw-border-vanta-line tw-bg-vanta-raised tw-p-6">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3 px-4">
            <span class="fw-bold">{{ __('account.order_number', ['id' => $order->id]) }}</span>
            <div class="d-flex gap-2">
                <a href="{{ route('account.orders.invoice', $order->id) }}" class="btn btn-sm btn-dark" target="_blank">
                    <i class="fa-solid fa-file-pdf me-1"></i>{{ __('account.download_invoice') }}
                </a>
            </div>
        </div>
        <div class="card-body p-4">
            <x-account.order-stepper :status="$order->status" />

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="small text-muted">{{ __('account.order_date') }}</div>
                    <div class="fw-semibold">{{ $order->created_at?->format('Y-m-d H:i') }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">{{ __('account.delivery_city') }}</div>
                    <div class="fw-semibold">{{ $order->cities->name ?? '—' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">{{ __('account.order_total') }}</div>
                    <div class="fw-bold fs-5">{{ number_format($order->total_amount, 2) }} {{ __('account.currency') }}</div>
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
                    : <strong>-{{ number_format($discountAmount, 2) }} {{ __('account.currency') }}</strong>
                </p>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="account-card tw-border tw-border-vanta-line tw-bg-vanta-raised">
                <div class="card-header py-3 px-4">{{ __('account.order_items') }}</div>
                <div class="table-responsive">
                    <table class="table account-table mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('account.product') }}</th>
                                <th>{{ __('account.size') }}</th>
                                <th>{{ __('account.quantity') }}</th>
                                <th>{{ __('pdf.unit_price') }}</th>
                                <th>{{ __('pdf.line_total') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->orderItems as $item)
                                @php
                                    $quantity = (int) $item->quantity;
                                    $lineTotal = (float) $item->price;
                                    $unitPrice = round($lineTotal / max(1, $quantity), 2);
                                @endphp
                                <tr>
                                    <td>{{ $item->product->name ?? '—' }}</td>
                                    <td>{{ $item->size ?? '—' }}</td>
                                    <td>{{ $quantity }}</td>
                                    <td>{{ number_format($unitPrice, 2) }} {{ __('account.currency') }}</td>
                                    <td class="fw-semibold">{{ number_format($lineTotal, 2) }} {{ __('account.currency') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="account-card tw-border tw-border-vanta-line tw-bg-vanta-raised">
                <div class="card-header py-3 px-4">{{ __('account.shipping_address') }}</div>
                <div class="card-body p-4">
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
                            <strong>{{ number_format($order->resolvedDeliveryFee(), 2) }} {{ __('account.currency') }}</strong>
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-account.layout>
