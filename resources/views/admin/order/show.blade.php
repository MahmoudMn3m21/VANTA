<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

<main id="main">
    <div class="container-fluid">
        <div class="row pt-4">
            @php
                $isRtl = app()->getLocale() === 'ar';
                $currentStatus = \App\Support\OrderStatus::normalize($order->status);
                $statusMod = 'is-'.strtolower($currentStatus);
                $statusLabel = __('table.status_'.strtolower($currentStatus));
                $empty = __('users.not_available');
                $currency = __('dashboard.currency');
            @endphp
            <div class="pagetitle mb-3">
                <h1 class="mb-1">{{ __('orders.title') }}</h1>
                <x-admin.return-button :href="\App\Support\AdminListReturn::href('orders', 'order.list', $order->id)" />
            </div>
        </div>

        <div class="container admin-record" id="receipt">
            <div class="row">
                <div class="col-12 d-flex gap-2 justify-content-end flex-wrap">
                    <a href="{{ route('order.invoice', $order->id) }}" class="btn admin-btn-primary" target="_blank">
                        {{ __('pdf.download_invoice') }}
                    </a>
                    <button id="printButton" class="btn admin-btn-secondary" onclick="printReceipt()">
                        {{ __('orders.print_receipt') }}
                    </button>
                </div>
            </div>

            <h1>{{ __('orders.order_details') }}</h1>
            <div class="card admin-card mb-3">
                <div class="card-header">
                    {{ __('orders.order_number') }} #{{ $order->id }}
                </div>
                <div class="card-body">
                    <dl class="admin-detail-list">
                        <div><dt>{{ __('orders.user') }}</dt><dd>{{ $order->user->name ?? $order->guestUser->name ?? $empty }}</dd></div>
                        <div><dt>{{ __('orders.city') }}</dt><dd>{{ $order->cities->name ?? $empty }}</dd></div>
                        <div><dt>{{ __('orders.delivery_fees') }}</dt><dd>{{ number_format($order->resolvedDeliveryFee(), 2) }} {{ $currency }}</dd></div>
                        <div><dt>{{ __('orders.total_amount') }}</dt><dd>{{ $order->total_amount }} {{ $currency }}</dd></div>
                        <div><dt>{{ __('orders.discount_code') }}</dt><dd>{{ $order->discountCodes->code ?? $empty }}</dd></div>
                        <div><dt>{{ __('orders.date') }}</dt><dd>{{ $order->created_at->format('Y-m-d H:i') }}</dd></div>
                        <div><dt>{{ __('orders.status') }}</dt><dd><span class="status-badge {{ $statusMod }}">{{ $statusLabel }}</span></dd></div>
                    </dl>
                </div>
            </div>

            <h2>{{ __('orders.address') }}</h2>
            <div class="card admin-card mb-3">
                <div class="card-body">
                    @if ($order->address)
                        <dl class="admin-detail-list">
                            <div><dt>{{ __('orders.address_line1') }}</dt><dd>{{ $order->address->address_line1 ?? $empty }}</dd></div>
                            <div><dt>{{ __('orders.address_line2') }}</dt><dd>{{ $order->address->address_line2 ?? $empty }}</dd></div>
                            <div><dt>{{ __('orders.phone') }}</dt><dd>{{ $order->address->phone_number ?? $empty }}</dd></div>
                            <div><dt>{{ __('checkout.country') }}</dt><dd>{{ $order->address->country ?? $empty }}</dd></div>
                        </dl>
                    @else
                        <p class="mb-0 text-muted">{{ $empty }}</p>
                    @endif
                </div>
            </div>


            <h2>{{ __('orders.order_items') }}</h2>
            <div class="card admin-card mb-3"><div class="table-responsive"><table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('orders.product') }}</th>
                        <th>{{ __('orders.size') }}</th>
                        <th>{{ __('orders.quantity') }}</th>
                        <th>{{ __('orders.price') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($order->orderItems as $item)
                        <tr>
                            <td>{{ $item->products_id  }}</td>
                            <td>{{ $item->product->name ?? $empty }}</td>
                            <td>{{ $item->size ?? $empty }}</td>
                            <td>{{ $item->quantity ?? 0 }}</td>
                            <td>
                                    {{ number_format(($item->quantity ?? 1) > 0 ? $item->price / $item->quantity : $item->price, 2) }} {{ $currency }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">{{ __('orders.no_items') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table></div></div>

            <h2>{{ __('orders.payments') }}</h2>
            <div class="card admin-card mb-3"><div class="table-responsive"><table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('orders.amount') }}</th>
                        <th>{{ __('orders.date') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($order->payments as $payment)
                        <tr>
                            <td>{{ $payment->id }}</td>
                            <td>{{ $payment->amount }} {{ $currency }}</td>
                            <td>{{ $payment->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">{{ __('orders.no_payments') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table></div></div>

            {{-- Status Update --}}
            <div class="admin-form-page is-compact mt-4">
                <div class="admin-form-shell">
                    <form class="admin-form" action="{{ route('order.changeStatus', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="admin-form-section">
                            <div class="admin-form-section-head">
                                <h2 class="admin-form-section-title">{{ __('orders.change_status') }}</h2>
                                <span class="status-badge {{ $statusMod }}">{{ $statusLabel }}</span>
                            </div>

                            <div class="admin-field">
                                <label for="status" class="form-label">{{ __('orders.status') }}</label>
                                <select name="status" id="status" class="form-select admin-form-control @error('status') is-invalid @enderror">
                                    <option value="Pending" @selected(old('status', $currentStatus) === 'Pending')>{{ __('table.status_pending') }}</option>
                                    <option value="Processing" @selected(old('status', $currentStatus) === 'Processing')>{{ __('table.status_processing') }}</option>
                                    <option value="Completed" @selected(old('status', $currentStatus) === 'Completed')>{{ __('table.status_completed') }}</option>
                                    <option value="Cancelled" @selected(old('status', $currentStatus) === 'Cancelled')>{{ __('table.status_cancelled') }}</option>
                                </select>
                                @error('status')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="admin-form-actions">
                            <button type="submit" class="admin-btn-primary">{{ __('orders.update') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

{{-- Print Styles --}}
<style>
    @media print {

        #navbar,
        #sidebar,
        #printButton,
        form,
        .btn,
        .pagetitle,
        .admin-return-link {
            display: none;
        }

        #receipt,
        #receipt * {
            visibility: visible;
        }

        #receipt {
            position: absolute;
            top: 10%;
            left: 10%;
            width: 100%;
        }
    }
</style>

{{-- Print Logic --}}
<script>
    function printReceipt() {
        window.print();
    }
</script>

<x-admin.footer />