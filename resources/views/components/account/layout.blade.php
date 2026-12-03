@props(['title' => null])

<x-web.layout :title="$title ?? __('account.title')">
    <section class="account-page tw-bg-vanta-bg tw-pb-20 tw-text-vanta-text">
        <div class="account-wrap tw-mx-auto tw-w-full tw-max-w-page tw-px-5 tw-pt-8 md:tw-px-10 lg:tw-px-16">
            @if (session('error'))
                <div class="v-note v-note-danger tw-mb-6" role="alert">{{ session('error') }}</div>
            @endif

            <div class="tw-grid tw-items-start tw-gap-10 lg:tw-grid-cols-[16rem_minmax(0,1fr)] lg:tw-gap-16">
                <x-account.sidebar />
                <div class="tw-min-w-0">
                    @if ($title)
                        <x-web.page-header class="tw-mb-8" :title="$title" />
                    @endif
                    {{ $slot }}
                </div>
            </div>
        </div>
    </section>
</x-web.layout>
