@props([
    'title',
    'subtitle' => null,
])

<section class="storefront-auth tw-bg-vanta-bg tw-px-5 tw-py-16 tw-text-vanta-text md:tw-px-10 md:tw-py-24">
    <div class="tw-mx-auto tw-grid tw-w-full tw-max-w-md tw-gap-8">
        <a href="{{ route('home') }}" class="tw-justify-self-center tw-text-vanta-text tw-no-underline">
            <x-branding.logo compact dark :link="false" style="width: auto; height: auto; max-height: 48px; max-width: 160px; object-fit: contain;" />
        </a>
        <x-web.page-header :title="$title" :lead="$subtitle" class="tw-text-center" />
        <x-web.auth-errors />
        {{ $slot }}
    </div>
</section>
