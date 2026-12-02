@props(['title' => null])

<x-web.layout :title="$title ?? __('account.title')">
    <section class="account-page tw-bg-vanta-bg tw-pb-20 tw-text-vanta-text">
        <div class="account-wrap tw-mx-auto tw-w-full tw-max-w-page tw-px-5 tw-pt-8 md:tw-px-10 lg:tw-px-16">
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show tw-mb-6 tw-border tw-border-vanta-danger tw-bg-vanta-bg tw-px-4 tw-py-3 tw-text-sm tw-text-vanta-danger" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('guides.close') }}"></button>
                </div>
            @endif

            <div class="tw-grid tw-items-start tw-gap-10 lg:tw-grid-cols-[16rem_minmax(0,1fr)] lg:tw-gap-16">
                <x-account.sidebar />
                <div class="tw-min-w-0">
                    @if ($title)
                        <div class="account-page-header tw-mb-8">
                            <h1 class="tw-m-0 tw-font-display tw-text-4xl tw-font-medium tw-leading-none tw-text-vanta-text md:tw-text-5xl">{{ $title }}</h1>
                        </div>
                    @endif
                    {{ $slot }}
                </div>
            </div>
        </div>
    </section>
</x-web.layout>
