<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <div class="pagetitle mb-3">
                <h1 class="mb-1">{{ __('messages.title') }}</h1>
                <x-admin.return-button :href="\App\Support\AdminListReturn::href('messages', 'admin.contact.list')" />
            </div>

            <div class="card admin-card">
                <div class="card-body">
                    <dl class="admin-detail-list">
                        <div><dt>{{ __('messages.from') }}</dt><dd>{{ $message->name }}</dd></div>
                        <div><dt>{{ __('messages.email') }}</dt><dd>{{ $message->email }}</dd></div>
                        <div><dt>{{ __('messages.phone') }}</dt><dd>{{ $message->phone ?: __('users.not_available') }}</dd></div>
                        <div><dt>{{ __('messages.received') }}</dt><dd>{{ $message->created_at?->format('Y-m-d H:i') }}</dd></div>
                        <div>
                            <dt>{{ __('messages.body') }}</dt>
                            <dd style="white-space: pre-wrap;">{{ $message->message }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</main>

<x-admin.footer />
