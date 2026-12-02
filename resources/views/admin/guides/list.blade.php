<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('guides.chart_page_title')">
                <x-slot:under>
                    <p class="text-muted mb-0">{{ __('guides.chart_intro') }}</p>
                </x-slot:under>
            </x-admin.page-header>

            @if (session('error'))
                <div class="admin-form-flash is-danger">{{ session('error') }}</div>
            @endif

            <div class="admin-form-page">
                <div class="admin-form-shell">
                    <form class="admin-form" action="{{ route('guides.admin.sizeChart') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="admin-form-section">
                            <div class="admin-form-preview">
                                @if ($chartUrl)
                                    <p class="admin-form-preview-kicker">{{ __('guides.chart_current') }}</p>
                                    <img src="{{ $chartUrl }}" alt="{{ __('guides.size_guide') }}">
                                @else
                                    <div class="admin-form-preview-empty">
                                        <i class="bi bi-rulers" aria-hidden="true"></i>
                                        <p class="mb-0">{{ __('guides.chart_empty') }}</p>
                                    </div>
                                @endif
                            </div>

                            <div class="admin-field">
                                <label for="size_chart" class="form-label">{{ __('guides.chart_label') }}</label>
                                <input type="file"
                                       name="size_chart"
                                       id="size_chart"
                                       class="form-control admin-form-control @error('size_chart') is-invalid @enderror"
                                       accept="image/jpeg,image/png,image/webp">
                                @error('size_chart')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                                <p class="admin-field-hint">{{ __('guides.chart_hint') }}</p>
                            </div>
                        </div>

                        <div class="admin-form-actions">
                            <button type="submit" class="admin-btn-primary">{{ __('guides.chart_save') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<x-admin.footer />
