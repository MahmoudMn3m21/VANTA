<x-account.layout :title="__('account.dashboard')">
    <p class="v-body">{{ __('account.welcome', ['name' => $user->name]) }}</p>
    <p class="v-meta tw-mt-3">{{ __('account.total_orders') }} · {{ $orderCount }}</p>

    @if ($latestOrder)
        <article class="tw-mt-8 tw-flex tw-flex-wrap tw-items-center tw-justify-between tw-gap-4 tw-border-y tw-border-vanta-line tw-py-5">
            <div>
                <p class="v-meta">{{ __('account.latest_order') }}</p>
                <p class="tw-mt-2 tw-font-display tw-text-2xl tw-text-vanta-text">{{ __('account.order_number', ['id' => $latestOrder->id]) }}</p>
                <x-account.status-pill :status="$latestOrder->status" class="tw-mt-2" />
            </div>
            <x-web.button :href="route('account.orders.show', $latestOrder->id)">{{ __('account.view_order') }}</x-web.button>
        </article>
        <x-web.button class="tw-mt-8" :href="route('account.orders')">{{ __('account.view_all_orders') }}</x-web.button>
    @else
        <div class="tw-mt-10 tw-grid tw-max-w-sm tw-gap-4">
            <p class="v-body v-muted">{{ __('account.no_orders_yet') }}</p>
            <x-web.button variant="solid" :href="route('product.List')">{{ __('account.shop_now') }}</x-web.button>
        </div>
    @endif
</x-account.layout>
