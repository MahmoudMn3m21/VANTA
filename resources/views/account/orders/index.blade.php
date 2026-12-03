<x-account.layout :title="__('account.orders')">
    @if ($orders->isEmpty())
        <div class="account-card account-empty tw-border tw-border-vanta-line tw-px-6 tw-py-16 tw-text-center">
            <i class="fa-solid fa-box-open d-block"></i>
            <h5 class="fw-bold">{{ __('account.no_orders_yet') }}</h5>
            <x-web.button variant="solid" class="tw-mt-4" :href="route('product.List')">{{ __('account.shop_now') }}</x-web.button>
        </div>
    @else
        <div class="account-orders">
            @foreach ($orders as $order)
                <article class="account-order tw-grid tw-items-center tw-gap-3 tw-border-b tw-border-vanta-line tw-py-5 sm:tw-grid-cols-[minmax(0,1.4fr)_auto_auto_auto]">
                    <div>
                        <h2>{{ __('account.order_number', ['id' => $order->id]) }}</h2>
                        <p>{{ $order->created_at?->format('Y-m-d H:i') }}</p>
                    </div>
                    <x-account.status-pill :status="$order->status" />
                    <p class="account-order-total"><x-web.money :amount="$order->total_amount" /></p>
                    <a href="{{ route('account.orders.show', $order->id) }}" class="account-text-btn">{{ __('account.view_order') }}</a>
                </article>
            @endforeach
        </div>

        <div class="mt-3">
            {{ $orders->links() }}
        </div>
    @endif
</x-account.layout>
