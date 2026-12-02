@if ($errors->any())
    <div class="alert alert-danger tw-mb-6 tw-border tw-border-vanta-danger tw-bg-vanta-bg tw-px-4 tw-py-3 tw-text-sm tw-text-vanta-danger" role="alert">
        <ul class="tw-m-0 tw-list-disc tw-ps-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('status'))
    <div class="alert alert-success tw-mb-6 tw-border tw-border-vanta-accent tw-bg-vanta-bg tw-px-4 tw-py-3 tw-text-sm tw-text-vanta-accent" role="status">{{ session('status') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger tw-mb-6 tw-border tw-border-vanta-danger tw-bg-vanta-bg tw-px-4 tw-py-3 tw-text-sm tw-text-vanta-danger" role="alert">{{ session('error') }}</div>
@endif
