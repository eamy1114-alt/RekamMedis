@php
    $historyPagination = [
        'current_page' => $riwayat->currentPage(),
        'last_page' => $riwayat->lastPage(),
        'per_page' => $riwayat->perPage(),
        'total' => $riwayat->total(),
        'from' => $riwayat->firstItem(),
        'to' => $riwayat->lastItem(),
    ];
    $currentFilter = $status ?? 'semua';
@endphp

<x-role-shell title="Riwayat Keluhan" page-title="Riwayat Keluhan" active="complaint-history">
    <x-slot:pageActions>
        <a href="{{ route('keluhan.create') }}" class="btn btn-primary complaint-history-create">
            <span aria-hidden="true">+</span>
            <span>Buat Keluhan Baru</span>
        </a>
    </x-slot:pageActions>

    @push('styles')
        <style>
            .complaint-history-page {
                display: grid;
                gap: 16px;
            }
            .complaint-history-create {
                gap: 8px;
            }
            .complaint-summary-panel {
                display: grid;
                grid-template-columns: minmax(180px, 0.7fr) repeat(3, minmax(0, 1fr));
                gap: 0;
                overflow: hidden;
                padding: 0;
            }
            .complaint-summary-intro,
            .complaint-summary-item {
                min-height: 126px;
                display: grid;
                align-content: center;
                gap: 4px;
                padding: 22px 24px;
            }
            .complaint-summary-intro {
                background: #f8fbfa;
            }
            .complaint-summary-intro h2 {
                margin: 0;
                font-size: 1rem;
            }
            .complaint-summary-intro p,
            .complaint-summary-item span,
            .complaint-summary-item small {
                margin: 0;
                color: #60716e;
            }
            .complaint-summary-item {
                position: relative;
                border-left: 1px solid #d9e3df;
            }
            .complaint-summary-item::before {
                position: absolute;
                inset: 0 0 auto;
                height: 3px;
                content: '';
            }
            .complaint-summary-item--total::before {
                background: #0f766e;
            }
            .complaint-summary-item--active::before {
                background: #b45309;
            }
            .complaint-summary-item--completed::before {
                background: #15803d;
            }
            .complaint-summary-item span {
                font-size: 0.8rem;
                font-weight: 700;
                text-transform: uppercase;
            }
            .complaint-summary-item strong {
                color: #17312f;
                font-size: 2rem;
                line-height: 1;
            }
            .complaint-summary-item--active strong {
                color: #b45309;
            }
            .complaint-summary-item--completed strong {
                color: #15803d;
            }
            .complaint-history-panel {
                overflow: hidden;
                padding: 0;
            }
            .complaint-filter-row {
                min-height: 64px;
                display: flex;
                align-items: center;
                gap: 10px;
                flex-wrap: wrap;
                padding: 16px 24px;
                border-bottom: 1px solid #d9e3df;
            }
            .complaint-filter-label {
                margin-right: 4px;
                color: #60716e;
                font-size: 0.82rem;
                font-weight: 700;
                text-transform: uppercase;
            }
            .complaint-filter-button {
                min-height: 34px;
                display: inline-flex;
                align-items: center;
                gap: 7px;
                padding: 0 13px;
                border: 1px solid #d9e3df;
                border-radius: 999px !important;
                background: #fff !important;
                color: #17312f !important;
                cursor: pointer;
                font: inherit;
                font-weight: 500 !important;
            }
            .complaint-filter-button::before {
                width: 5px;
                height: 5px;
                border-radius: 999px;
                background: currentColor;
                content: '';
            }
            .complaint-filter-button.is-active {
                border-color: rgba(15, 118, 110, 0.32);
                background: #f4fbf9 !important;
                font-weight: 700 !important;
            }
            .complaint-filter-button[data-status="menunggu"] {
                color: #b45309 !important;
            }
            .complaint-filter-button[data-status="diproses"] {
                color: #2563eb !important;
            }
            .complaint-filter-button[data-status="selesai"] {
                color: #15803d !important;
            }
            .complaint-filter-button[data-status="semua"] {
                color: #17312f !important;
            }
            .complaint-history-table {
                min-width: 1040px;
                table-layout: fixed;
            }
            .complaint-history-table th,
            .complaint-history-table td {
                padding: 16px 20px;
                vertical-align: middle;
            }
            .complaint-history-table th {
                text-align: left;
            }
            .complaint-history-table td:first-child {
                font-weight: 600;
            }
            .complaint-history-table th:nth-child(3),
            .complaint-history-table td:nth-child(3) {
                min-width: 0;
            }
            .complaint-poli-pill,
            .complaint-reading-pill {
                min-height: 30px;
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 0 10px;
                border: 1px solid #d9e3df;
                border-radius: 7px;
                background: #f7f9f8;
                white-space: nowrap;
            }
            .complaint-poli-pill {
                border-color: #cfe8e4;
                background: #eef8f6;
                color: #0f766e;
                font-weight: 600;
            }
            .complaint-history-footer {
                padding: 16px 24px 18px;
                border-top: 1px solid #d9e3df;
            }
            .complaint-history-footer .ajax-pagination-wrap {
                margin-top: 0;
            }
            @media (max-width: 900px) {
                .complaint-summary-panel {
                    grid-template-columns: 1fr;
                }
                .complaint-summary-item {
                    border-left: 0;
                    border-top: 1px solid #d9e3df;
                }
            }
            @media (max-width: 640px) {
                .complaint-summary-intro,
                .complaint-summary-item,
                .complaint-filter-row,
                .complaint-history-footer {
                    padding-left: 18px;
                    padding-right: 18px;
                }
            }
        </style>
    @endpush

    <div class="complaint-history-page">
        <section class="surface-panel complaint-summary-panel" aria-label="Ringkasan keluhan">
            <div class="complaint-summary-intro">
                <h2>Ringkasan</h2>
                <p>Rekap semua keluhan</p>
            </div>
            <article class="complaint-summary-item complaint-summary-item--total">
                <span>Total Keluhan</span>
                <strong id="complaintSummaryTotal">{{ $summary['total'] }}</strong>
                <small>Semua waktu</small>
            </article>
            <article class="complaint-summary-item complaint-summary-item--active">
                <span>Masih Aktif</span>
                <strong id="complaintSummaryActive">{{ $summary['active'] }}</strong>
                <small>Menunggu &amp; Diproses</small>
            </article>
            <article class="complaint-summary-item complaint-summary-item--completed">
                <span>Selesai</span>
                <strong id="complaintSummaryCompleted">{{ $summary['completed'] }}</strong>
                <small>Telah ditangani</small>
            </article>
        </section>

        <section class="surface-panel complaint-history-panel">
            <div class="complaint-filter-row" role="group" aria-label="Filter status keluhan">
                <span class="complaint-filter-label">Filter</span>
                <button type="button" class="complaint-filter-button {{ $currentFilter === 'semua' ? 'is-active' : '' }}" data-status="semua">Semua</button>
                <button type="button" class="complaint-filter-button {{ $currentFilter === 'menunggu' ? 'is-active' : '' }}" data-status="menunggu">Menunggu</button>
                <button type="button" class="complaint-filter-button {{ $currentFilter === 'diproses' ? 'is-active' : '' }}" data-status="diproses">Diproses</button>
                <button type="button" class="complaint-filter-button {{ $currentFilter === 'selesai' ? 'is-active' : '' }}" data-status="selesai">Selesai</button>
            </div>

            <div class="table-scroll">
                <table class="complaint-history-table">
                    <colgroup>
                        <col style="width: 16%">
                        <col style="width: 13%">
                        <col style="width: 24%">
                        <col style="width: 14%">
                        <col style="width: 10%">
                        <col style="width: 12%">
                        <col style="width: 11%">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Poli</th>
                            <th>Keluhan</th>
                            <th>Tekanan Darah</th>
                            <th>Suhu</th>
                            <th>Status</th>
                            <th>Dokter</th>
                        </tr>
                    </thead>
                    <tbody id="complaintHistoryBody">
                        @forelse($riwayat as $item)
                            <tr>
                                <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($item->poli_tujuan)
                                        <span class="complaint-poli-pill">{{ $item->poli_tujuan }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ Str::limit((string) $item->keluhan, 60) }}</td>
                                <td>
                                    @if($item->tekanan_darah)
                                        <span class="complaint-reading-pill">{{ $item->tekanan_darah }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($item->suhu)
                                        <span class="complaint-reading-pill">{{ $item->suhu }} C</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $item->status }}">
                                        {{ $item->status === 'menunggu' ? 'Menunggu' : ($item->status === 'diproses' ? 'Diproses' : 'Selesai') }}
                                    </span>
                                </td>
                                <td>{{ $item->dokter->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="empty-state">Belum ada keluhan yang dikirim.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="complaint-history-footer">
                <div class="ajax-pagination-wrap">
                    <p class="ajax-pagination-summary" id="complaintHistoryPaginationSummary"></p>
                    <div class="ajax-pagination" id="complaintHistoryPagination"></div>
                </div>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            const initialHistoryPagination = @json($historyPagination);
            let currentHistoryPage = initialHistoryPagination.current_page || 1;
            let currentHistoryFilter = @json($currentFilter);

            function escapeHtml(value) {
                const div = document.createElement('div');
                div.textContent = value ?? '';
                return div.innerHTML;
            }

            function paginationPages(currentPage, lastPage) {
                if (lastPage <= 7) return Array.from({ length: lastPage }, (_, index) => index + 1);

                const pages = [1];
                if (currentPage > 3) pages.push('...');
                for (let page = Math.max(2, currentPage - 1); page <= Math.min(lastPage - 1, currentPage + 1); page++) pages.push(page);
                if (currentPage < lastPage - 2) pages.push('...');
                pages.push(lastPage);
                return pages;
            }

            function renderAjaxPagination(pagination) {
                const summary = document.getElementById('complaintHistoryPaginationSummary');
                const paginationContainer = document.getElementById('complaintHistoryPagination');
                summary.textContent = `Menampilkan ${pagination.from ?? 0}-${pagination.to ?? 0} dari ${pagination.total} keluhan`;

                if (pagination.last_page <= 1) {
                    paginationContainer.innerHTML = '';
                    return;
                }

                paginationContainer.innerHTML = [
                    `<button type="button" class="btn-secondary ajax-page-button" data-page="${pagination.current_page - 1}" ${pagination.current_page === 1 ? 'disabled' : ''}>Sebelumnya</button>`,
                    ...paginationPages(pagination.current_page, pagination.last_page).map(page => page === '...'
                        ? '<span class="ajax-page-ellipsis">...</span>'
                        : `<button type="button" class="btn-secondary ajax-page-button ${page === pagination.current_page ? 'is-active' : ''}" data-page="${page}">${page}</button>`),
                    `<button type="button" class="btn-secondary ajax-page-button" data-page="${pagination.current_page + 1}" ${pagination.current_page === pagination.last_page ? 'disabled' : ''}>Berikutnya</button>`,
                ].join('');
            }

            function statusLabel(status) {
                return status === 'menunggu' ? 'Menunggu' : (status === 'diproses' ? 'Diproses' : 'Selesai');
            }

            function renderHistoryRows(items) {
                const body = document.getElementById('complaintHistoryBody');
                body.innerHTML = items.length
                    ? items.map(item => `
                        <tr>
                            <td>${escapeHtml(item.created_at_label || '-')}</td>
                            <td>${item.poli_tujuan ? `<span class="complaint-poli-pill">${escapeHtml(item.poli_tujuan)}</span>` : '-'}</td>
                            <td>${escapeHtml(item.keluhan || '-')}</td>
                            <td>${item.tekanan_darah ? `<span class="complaint-reading-pill">${escapeHtml(item.tekanan_darah)}</span>` : '-'}</td>
                            <td>${item.suhu ? `<span class="complaint-reading-pill">${escapeHtml(item.suhu)} C</span>` : '-'}</td>
                            <td><span class="status-badge status-${escapeHtml(item.status || 'menunggu')}">${statusLabel(item.status)}</span></td>
                            <td>${escapeHtml(item.dokter || '-')}</td>
                        </tr>
                    `).join('')
                    : '<tr><td colspan="7" class="empty-state">Belum ada keluhan yang dikirim.</td></tr>';
            }

            function syncFilterButtons() {
                document.querySelectorAll('.complaint-filter-button').forEach(button => {
                    button.classList.toggle('is-active', button.dataset.status === currentHistoryFilter);
                });
            }

            function updateSummary(summary) {
                document.getElementById('complaintSummaryTotal').textContent = summary.total ?? 0;
                document.getElementById('complaintSummaryActive').textContent = summary.active ?? 0;
                document.getElementById('complaintSummaryCompleted').textContent = summary.completed ?? 0;
            }

            async function fetchComplaintHistory(page = currentHistoryPage, filter = currentHistoryFilter) {
                const params = new URLSearchParams({ page });
                if (filter !== 'semua') params.set('status', filter);

                const response = await fetch(`/keluhan/riwayat?${params.toString()}`, {
                    headers: { Accept: 'application/json' },
                });
                if (!response.ok) throw new Error('Gagal memuat riwayat keluhan.');

                const payload = await response.json();
                currentHistoryPage = payload.pagination.current_page;
                currentHistoryFilter = payload.filter || 'semua';
                renderHistoryRows(payload.data || []);
                renderAjaxPagination(payload.pagination);
                updateSummary(payload.summary || {});
                syncFilterButtons();

                const nextUrl = new URL(window.location.href);
                nextUrl.search = params.toString();
                window.history.replaceState({}, '', nextUrl);
            }

            document.querySelector('.complaint-filter-row').addEventListener('click', event => {
                const button = event.target.closest('[data-status]');
                if (!button) return;
                fetchComplaintHistory(1, button.dataset.status).catch(error => console.error(error));
            });

            document.getElementById('complaintHistoryPagination').addEventListener('click', event => {
                const button = event.target.closest('[data-page]');
                if (!button || button.disabled) return;
                fetchComplaintHistory(Number(button.dataset.page)).catch(error => console.error(error));
            });

            renderAjaxPagination(initialHistoryPagination);

            window.addEventListener('realtime:data-changed', event => {
                if (!event.detail?.scopes?.includes('complaint-history')) return;
                fetchComplaintHistory(currentHistoryPage, currentHistoryFilter).catch(error => console.error(error));
            });
        </script>
    @endpush
</x-role-shell>
