@if ($errors->any())
    <div class="v-note v-note-danger" role="alert">
        <ul class="tw-m-0 tw-list-disc tw-ps-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('status'))
    <div class="v-note" role="status">{{ session('status') }}</div>
@endif

@if (session('error'))
    <div class="v-note v-note-danger" role="alert">{{ session('error') }}</div>
@endif
