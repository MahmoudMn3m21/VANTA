@php
    $isArabic = app()->getLocale() === 'ar';
    $statusLabel = function (?string $status) {
        $normalized = \App\Support\OrderStatus::normalize($status);
        $key = 'table.status_'.strtolower($normalized);
        $label = __($key);

        return $label === $key ? $normalized : $label;
    };
@endphp

@php $hasIdPreview = false; @endphp
<div class="admin-table-shell" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <div class="table-responsive admin-table-wrap">
        <table class="table table-modern admin-table align-middle mb-0">
            <thead>
                <tr>
                    @foreach ($headers as $header)
                        @php
                            $headerKey = 'table.headers.' . strtolower($header);
                            $headerLabel = __($headerKey);
                            $headerLabel = $headerLabel === $headerKey ? $header : $headerLabel;
                            $colClass = 'admin-col-' . str_replace(' ', '-', strtolower($header));
                        @endphp
                        <th scope="col" class="{{ $colClass }}">{{ $headerLabel }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @if($rows->isEmpty())
                    <tr class="admin-table-empty-row">
                        <td colspan="{{ count($headers) }}">
                            <div class="admin-empty-state">
                                <i class="bi bi-inbox" aria-hidden="true"></i>
                                <p class="mb-0">{{ __('table.no_results') }}</p>
                            </div>
                        </td>
                    </tr>
                @else
                    @foreach ($rows as $row)
                        @php
                            $rowHref = $row['href'] ?? null;
                            if ($rowHref) {
                                $rowHref .= (str_contains($rowHref, '?') ? '&' : '?').http_build_query(['return' => url()->full()]);
                            }
                            $rowId = $row['ID'] ?? null;
                        @endphp
                        <tr @if ($rowId) id="admin-row-{{ $rowId }}" @endif class="{{ (string) session('highlight_id') === (string) $rowId ? 'is-highlighted' : '' }}">
                            @foreach ($headers as $header)
                                @php
                                    $headerKey = 'table.headers.' . strtolower($header);
                                    $headerLabel = __($headerKey);
                                    $headerLabel = $headerLabel === $headerKey ? $header : $headerLabel;
                                    $colClass = 'admin-col-' . str_replace(' ', '-', strtolower($header));
                                @endphp
                                <td class="{{ $colClass }}" data-label="{{ $headerLabel }}">
                                    @if ($header === 'Action')
                                        @php
                                            $actionsAlign = $isArabic ? 'justify-content-start' : 'justify-content-end';
                                            $actionCount = ($rowHref ? 1 : 0)
                                                + (isset($row['is_active']) ? 1 : 0)
                                                + (isset($row['is_highest']) ? 1 : 0);
                                        @endphp
                                        <div class="table-actions {{ $actionsAlign }} {{ $actionCount >= 3 ? 'table-actions--multi' : '' }}">
                                            @if ($rowHref)
                                                @php
                                                    $rowPath = parse_url($rowHref, PHP_URL_PATH) ?: '';
                                                    $isEditAction = (bool) preg_match('#^/admin/(products|categories|discountCodes|cities|type|guides)/edit|^/admin/edit/#', $rowPath);
                                                @endphp
                                                <x-admin.view-link :href="$rowHref" :label="$isEditAction ? __('table.edit') : __('table.view')" />
                                            @endif

                                            @if (isset($row['is_active']))
                                                <form method="POST" action="{{ $url }}/status/{{ $row['ID'] }}" class="table-actions-form">
                                                    @csrf
                                                    <button type="submit" class="admin-status-pill {{ $row['is_active'] == 1 ? 'is-on' : '' }}">
                                                        {{ $row['is_active'] == 1 ? __('table.status_active') : __('table.status_inactive') }}
                                                    </button>
                                                </form>
                                            @endif

                                            @if (isset($row['is_highest']))
                                                <form method="POST" action="{{ route('admin.products.toggleHighestStatus', $row['ID']) }}" class="table-actions-form">
                                                    @csrf
                                                    <button type="submit" class="admin-status-pill admin-status-featured {{ $row['is_highest'] == 1 ? 'is-on' : '' }}">
                                                        <i class="bi {{ $row['is_highest'] == 1 ? 'bi-star-fill' : 'bi-star' }}" aria-hidden="true"></i>
                                                        {{ $row['is_highest'] == 1 ? __('table.status_highest') : __('table.status_normal') }}
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @elseif ($header === 'ID')
                                        @php $preview = $row['preview'] ?? null; @endphp
                                        @if ($preview)
                                            @php $hasIdPreview = true; @endphp
                                        @endif
                                        @if ($rowHref)
                                            <a href="{{ $rowHref }}" class="text-decoration-none {{ $preview ? 'admin-id-preview' : '' }}"
                                               @if ($preview) data-preview="{{ $preview }}" data-preview-name="{{ $row['preview_name'] ?? '' }}" @endif>#{{ $row['ID'] }}</a>
                                        @elseif ($preview)
                                            <span class="admin-id-preview" data-preview="{{ $preview }}" data-preview-name="{{ $row['preview_name'] ?? '' }}">#{{ $row['ID'] }}</span>
                                        @else
                                            #{{ $row['ID'] }}
                                        @endif
                                    @elseif ($header === 'Status')
                                        @php
                                            $status = \App\Support\OrderStatus::normalize($row['Status'] ?? '');
                                            $statusClass = match (strtolower($status)) {
                                                'completed' => 'is-completed',
                                                'processing' => 'is-processing',
                                                'cancelled' => 'is-cancelled',
                                                default => 'is-pending',
                                            };
                                        @endphp
                                        @if (! empty($row['status_url']))
                                            <form method="POST" action="{{ $row['status_url'] }}" class="order-status-form d-inline">
                                                @csrf
                                                @method('PUT')
                                                <select name="status"
                                                    class="status-badge order-status-select {{ $statusClass }}"
                                                    data-original="{{ $status }}"
                                                    aria-label="{{ __('orders.change_status') }}">
                                                    @foreach (\App\Support\OrderStatus::all() as $option)
                                                        <option value="{{ $option }}" @selected($status === $option)>{{ $statusLabel($option) }}</option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        @else
                                            <span class="status-badge {{ $statusClass }}">{{ $statusLabel($status) }}</span>
                                        @endif
                                    @else
                                        {{ $row[$header] ?? '' }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>

@if ($hasIdPreview)
    <div id="admin-id-preview-card" class="admin-id-preview-card" hidden>
        <img alt="" width="140" height="140">
        <p></p>
    </div>
    <script>
        (function () {
            const card = document.getElementById('admin-id-preview-card');
            if (!card || card.dataset.bound === '1') return;
            card.dataset.bound = '1';
            const image = card.querySelector('img');
            const caption = card.querySelector('p');

            const place = function (event) {
                const pad = 16;
                card.hidden = false;
                const width = card.offsetWidth;
                const height = card.offsetHeight;
                let x = event.clientX + pad;
                let y = event.clientY + pad;
                if (x + width > window.innerWidth - 8) x = event.clientX - width - pad;
                if (y + height > window.innerHeight - 8) y = event.clientY - height - pad;
                card.style.left = Math.max(8, x) + 'px';
                card.style.top = Math.max(8, y) + 'px';
            };

            document.addEventListener('mouseover', function (event) {
                const trigger = event.target.closest('.admin-id-preview');
                if (!trigger || !trigger.dataset.preview) return;
                image.src = trigger.dataset.preview;
                image.alt = trigger.dataset.previewName || '';
                caption.textContent = trigger.dataset.previewName || '';
                place(event);
            });

            document.addEventListener('mousemove', function (event) {
                if (card.hidden || !event.target.closest('.admin-id-preview')) return;
                place(event);
            });

            document.addEventListener('mouseout', function (event) {
                const trigger = event.target.closest('.admin-id-preview');
                if (!trigger) return;
                if (event.relatedTarget && trigger.contains(event.relatedTarget)) return;
                card.hidden = true;
            });
        })();
    </script>
@endif
