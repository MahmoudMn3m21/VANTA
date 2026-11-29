@props(['title' => null])

<x-web.layout :title="$title ?? __('account.title')">
    <section class="account-page">
        <div class="account-wrap">
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('guides.close') }}"></button>
                </div>
            @endif

            <div class="row g-4">
                <div class="col-lg-3">
                    <x-account.sidebar />
                </div>
                <div class="col-lg-9">
                    @if ($title)
                        <div class="account-page-header mb-4">
                            <h1 class="h3 fw-bold mb-0">{{ $title }}</h1>
                        </div>
                    @endif
                    {{ $slot }}
                </div>
            </div>
        </div>
    </section>
</x-web.layout>
