<x-admin.confirm-dialog />

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src={{ asset("admin/assets/js/bootstrap.bundle.min.js")}}></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="{{ asset('admin/assets/js/admin-theme.js') }}?v={{ filemtime(public_path('admin/assets/js/admin-theme.js')) }}"></script>
<script src="{{ asset('admin/assets/js/admin-confirm.js') }}?v={{ filemtime(public_path('admin/assets/js/admin-confirm.js')) }}"></script>
<script src="{{ asset('admin/assets/js/main-Dashboard.js') }}?v={{ filemtime(public_path('admin/assets/js/main-Dashboard.js')) }}"></script>
@auth('admin')
@php
    $broadcastConn = config('broadcasting.connections.'.config('broadcasting.default'), config('broadcasting.connections.pusher'));
    $adminNotifyConfig = [
        'enabled' => in_array(config('broadcasting.default'), ['pusher', 'reverb'], true),
        'key' => $broadcastConn['key'] ?? '',
        'cluster' => data_get($broadcastConn, 'options.cluster', 'mt1'),
        'host' => data_get($broadcastConn, 'options.host', '127.0.0.1'),
        'port' => (int) data_get($broadcastConn, 'options.port', 6001),
        'forceTLS' => data_get($broadcastConn, 'options.scheme') === 'https',
        'authEndpoint' => url('/broadcasting/auth'),
        'countsUrl' => route('admin.notifications.counts'),
        'feedUrl' => route('admin.notifications.feed'),
        'emptyText' => __('dashboard.no_activity'),
    ];
@endphp
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
<script>
    window.AdminNotifyConfig = @json($adminNotifyConfig);
</script>
<script src="{{ asset('admin/assets/js/admin-notifications.js') }}?v={{ filemtime(public_path('admin/assets/js/admin-notifications.js')) }}"></script>
@endauth

<style>
	/* Global Toastr Styling */
	#toast-container > .toast {
		background-color: #191919 !important;
		color: #f5f5f5 !important;
		opacity: 1 !important;
		box-shadow: 0 8px 24px rgba(0,0,0,0.25) !important;
		border-radius: 2px !important;
		background-image: none !important;
	}

	#toast-container > .toast-success {
		background-color: #6b7d62 !important;
		background-image: none !important;
	}

	#toast-container > .toast-error {
		background-color: #c45c4a !important;
		background-image: none !important;
	}

	#toast-container > .toast-warning {
		background-color: #c8b8a2 !important;
		color: #101010 !important;
		background-image: none !important;
	}

	#toast-container > .toast-info {
		background-color: #292929 !important;
		background-image: none !important;
	}

	#toast-container > .toast .toast-message {
		color: #fff !important;
	}

	#toast-container > .toast .toast-close-button {
		color: #fff !important;
		opacity: 0.8 !important;
	}
</style>

<script>
	$(document).ready(function() {
		if (typeof toastr === "undefined") return;

		toastr.options = {
			closeButton: true,
			progressBar: true,
			newestOnTop: true,
			positionClass: "toast-top-center",
			timeOut: 4000
		};

		window.__flashShown = window.__flashShown || {};

		@if(session('success'))
			if (!window.__flashShown.success) {
				toastr.success("{{ session('success') }}");
				window.__flashShown.success = true;
			}
		@endif

		@if(session('error'))
			if (!window.__flashShown.error) {
				toastr.error("{{ session('error') }}");
				window.__flashShown.error = true;
			}
		@endif
	});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var id = @json(session('highlight_id'));
        if (!id) {
            var match = String(window.location.hash || '').match(/^#admin-row-(\d+)$/);
            id = match ? match[1] : null;
        }
        if (!id) return;
        var row = document.getElementById('admin-row-' + id);
        if (!row) return;
        row.classList.add('is-highlighted');
        row.scrollIntoView({ behavior: 'smooth', block: 'center' });
        window.setTimeout(function () {
            row.classList.remove('is-highlighted');
        }, 4000);
    });
</script>
