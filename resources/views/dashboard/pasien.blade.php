@php
    $recordPagination = [
        'current_page' => $rekamMedis->currentPage(),
        'last_page' => $rekamMedis->lastPage(),
        'per_page' => $rekamMedis->perPage(),
        'total' => $rekamMedis->total(),
        'from' => $rekamMedis->firstItem(),
        'to' => $rekamMedis->lastItem(),
    ];
    $complaintPagination = [
        'current_page' => $riwayatKeluhan->currentPage(),
        'last_page' => $riwayatKeluhan->lastPage(),
        'per_page' => $riwayatKeluhan->perPage(),
        'total' => $riwayatKeluhan->total(),
        'from' => $riwayatKeluhan->firstItem(),
        'to' => $riwayatKeluhan->lastItem(),
    ];
    $latestRecord = $rekamMedis->first();
    $latestComplaint = $riwayatKeluhan->first();
@endphp

<x-role-shell title="Dashboard Pasien" page-title="Dashboard" active="dashboard">
    <x-slot:headerActions>
        <button type="button" class="notice-pill" id="notifBtn" onclick="openPopup()">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>
            <span>Notifikasi</span>
        </button>
    </x-slot:headerActions>

    @push('styles')
        <style>
            .patient-welcome-panel {
                position: relative;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between;
                gap: 24px;
                overflow: hidden;
                min-height: 184px;
                padding: 28px 32px;
                border-color: #cfe3dc;
                background:
                    linear-gradient(135deg, rgba(223, 243, 239, 0.76), rgba(255, 255, 255, 0.98) 58%, rgba(239, 246, 255, 0.82)) !important;
            }
            .patient-welcome-panel::before {
                position: absolute;
                inset: 0 auto 0 0;
                width: 5px;
                background: #0f766e;
                content: '';
            }
            .patient-welcome-copy {
                display: grid;
                gap: 10px;
                padding-left: 4px;
                max-width: 620px;
            }
            .patient-welcome-copy h2 {
                margin-bottom: 0;
            }
            .patient-welcome-kicker {
                margin: 0;
                color: #0f766e;
                font-size: 0.76rem;
                font-weight: 700;
                text-transform: uppercase;
            }
            .patient-welcome-meta {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }
            .patient-meta-pill {
                min-height: 30px;
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 0 11px;
                border: 1px solid rgba(15, 118, 110, 0.14);
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.78);
                color: #17312f;
                font-size: 0.8rem;
                font-weight: 600;
            }
            .patient-meta-pill span {
                color: #60716e;
                font-weight: 500;
            }
            .patient-quick-actions {
                display: flex;
                gap: 10px;
                flex-wrap: wrap;
                justify-content: flex-end;
            }
            .patient-quick-actions .btn {
                gap: 8px;
            }
            .patient-stat-card {
                position: relative;
                overflow: hidden;
                min-height: 118px;
                border-color: #d7e6df;
            }
            .patient-stat-card::before {
                position: absolute;
                inset: 0 0 auto;
                height: 4px;
                content: '';
            }
            .patient-stat-card--records::before {
                background: #0f766e;
            }
            .patient-stat-card--complaints::before {
                background: #2563eb;
            }
            .patient-stat-card--access::before {
                background: #b45309;
            }
            .patient-stat-card--complaints .icon {
                background: #dbeafe;
                color: #2563eb;
            }
            .patient-stat-card--access .icon {
                background: #fef3c7;
                color: #b45309;
            }
            .patient-stat-card .stat-label {
                margin-top: 3px !important;
                font-size: 0.8rem !important;
                font-weight: 700 !important;
                text-transform: uppercase;
            }
            .patient-action-icon {
                width: 16px;
                height: 16px;
                fill: none;
                stroke: currentColor;
                stroke-width: 2;
                stroke-linecap: round;
                stroke-linejoin: round;
            }
            .patient-panel {
                display: grid;
                gap: 0;
                overflow: hidden;
                padding: 0;
            }
            .patient-panel-heading {
                margin-bottom: 0;
                padding: 24px 24px 20px;
            }
            .patient-panel-heading-copy {
                display: grid;
                gap: 2px;
            }
            .patient-panel-heading-copy p {
                margin: 0;
                color: #60716e;
                font-size: 0.78rem;
                font-weight: 600;
                text-transform: uppercase;
            }
            .patient-summary-pill {
                min-height: 30px;
                display: inline-flex;
                align-items: center;
                padding: 0 11px;
                border-radius: 999px;
                background: #f7f9f8;
                color: #60716e;
                font-size: 0.8rem;
                font-weight: 600;
            }
            .patient-table th,
            .patient-table td {
                padding: 16px 24px;
                text-align: left;
            }
            .patient-table td:first-child {
                font-weight: 500;
            }
            .patient-table {
                table-layout: fixed;
            }
            .patient-visits-table col:nth-child(1) {
                width: 34%;
            }
            .patient-visits-table col:nth-child(2) {
                width: 28%;
            }
            .patient-visits-table col:nth-child(3) {
                width: 20%;
            }
            .patient-visits-table col:nth-child(4) {
                width: 18%;
            }
            .patient-complaints-table col:nth-child(1) {
                width: 23%;
            }
            .patient-complaints-table col:nth-child(2) {
                width: 64%;
            }
            .patient-complaints-table col:nth-child(3) {
                width: 13%;
            }
            .patient-panel .ajax-pagination-wrap {
                margin-top: 0;
                padding: 16px 24px;
                border-top: 1px solid #d9e3df;
                background: #fbfcfc;
            }
            .patient-dashboard-overview {
                grid-template-columns: 1fr;
                gap: 18px;
            }
            .patient-dashboard-overview .metric-grid {
                align-content: initial;
            }
            .patient-dashboard-records-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .patient-dashboard-stack {
                gap: 20px;
            }
            .notice-pill {
                position: relative;
            }
            .notice-count {
                min-width: 18px;
                height: 18px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0 5px;
                border-radius: 999px;
                background: #dcfce7;
                color: #15803d;
                font-size: 0.72rem;
                font-weight: 700;
            }
            .notification-modal {
                align-items: flex-start;
                justify-content: flex-end;
                padding-top: 82px;
            }
            .notification-panel {
                width: min(440px, 100%);
                max-height: min(620px, calc(100vh - 106px));
                overflow: hidden;
            }
            .notification-header-copy {
                display: grid;
                gap: 2px;
            }
            .notification-header-copy small {
                color: #60716e;
            }
            .notification-body {
                max-height: calc(min(620px, calc(100vh - 106px)) - 74px);
                overflow-y: auto;
            }
            .notification-note {
                margin: 0;
                padding: 14px 20px;
                border-bottom: 1px solid #d9e3df;
                color: #60716e;
                font-size: 0.84rem;
            }
            .notification-list {
                display: grid;
            }
            .notification-item {
                display: grid;
                grid-template-columns: 42px minmax(0, 1fr);
                gap: 12px;
                padding: 16px 20px;
                border-bottom: 1px solid #d9e3df;
            }
            .notification-item:last-child {
                border-bottom: 0;
            }
            .notification-avatar {
                width: 42px;
                height: 42px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 999px;
                background: #dff3ef;
                color: #115e59;
                font-weight: 700;
            }
            .notification-copy {
                display: grid;
                gap: 6px;
            }
            .notification-copy p {
                margin: 0;
            }
            .notification-title {
                color: #17312f;
                line-height: 1.45;
            }
            .notification-meta {
                color: #60716e;
                font-size: 0.82rem;
            }
            .notification-preview {
                color: #60716e;
                font-size: 0.88rem;
                line-height: 1.5;
            }
            .notification-actions {
                display: flex;
                gap: 10px;
                flex-wrap: wrap;
                margin-top: 6px;
            }
            .notification-empty {
                padding: 34px 20px;
            }
            @media (max-width: 640px) {
                .patient-welcome-panel {
                    align-items: flex-start !important;
                    flex-direction: column;
                    gap: 16px;
                    padding: 22px;
                }
                .patient-quick-actions {
                    display: grid;
                    width: 100%;
                }
                .patient-quick-actions .btn {
                    width: 100%;
                }
                .patient-panel-heading {
                    align-items: flex-start;
                    flex-direction: column;
                }
                .patient-table th,
                .patient-table td {
                    padding-inline: 16px;
                }
                .patient-panel .ajax-pagination-wrap {
                    padding-inline: 16px;
                }
                .notification-modal {
                    justify-content: center;
                    padding: 82px 14px 14px;
                }
                .notification-panel {
                    width: 100%;
                }
            }
        </style>
    @endpush

    <div class="patient-dashboard-stack">
        <div class="patient-dashboard-overview">
            <section class="surface-panel patient-welcome-panel">
                <div class="patient-welcome-copy">
                    <p class="patient-welcome-kicker">Ringkasan hari ini</p>
                    <h2>Selamat datang, {{ auth()->user()->name ?? 'Pasien' }}</h2>
                    <p class="muted">Lihat perkembangan kunjungan, keluhan terbaru, dan akses dokter dari satu tempat.</p>
                    <div class="patient-welcome-meta">
                        <span class="patient-meta-pill">
                            <span>Kunjungan terakhir</span>
                            {{ $latestRecord?->tanggal_pemeriksaan?->format('d/m/Y') ?? '-' }}
                        </span>
                        <span class="patient-meta-pill">
                            <span>Status keluhan</span>
                            {{ $latestComplaint?->status === 'menunggu' ? 'Menunggu' : ($latestComplaint?->status === 'diproses' ? 'Diproses' : ($latestComplaint?->status === 'selesai' ? 'Selesai' : '-')) }}
                        </span>
                    </div>
                </div>
                <div class="patient-quick-actions">
                    <a href="{{ route('keluhan.create') }}" class="btn btn-primary">
                        <svg viewBox="0 0 24 24" class="patient-action-icon" aria-hidden="true">
                            <path d="M12 5v14"></path>
                            <path d="M5 12h14"></path>
                        </svg>
                        Buat Keluhan Baru
                    </a>
                    <a href="{{ route('rekam-medis.my') }}" class="btn btn-secondary">
                        <svg viewBox="0 0 24 24" class="patient-action-icon" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"></path>
                            <path d="M14 2v6h6"></path>
                        </svg>
                        Lihat Rekam Medis
                    </a>
                </div>
            </section>

            <section class="metric-grid" aria-label="Ringkasan pasien">
                <article class="stat-card patient-stat-card patient-stat-card--records">
                    <div class="stat-card-copy">
                        <strong class="stat-number" id="patientTotalKunjungan">{{ $rekamMedis->total() }}</strong>
                        <span class="stat-label">Total Kunjungan</span>
                    </div>
                    <span class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"></path>
                            <path d="M14 2v6h6"></path>
                            <path d="M16 13H8"></path>
                            <path d="M16 17H8"></path>
                        </svg>
                    </span>
                </article>
                <article class="stat-card patient-stat-card patient-stat-card--complaints">
                    <div class="stat-card-copy">
                        <strong class="stat-number" id="patientKeluhanAktif">{{ $keluhanAktif }}</strong>
                        <span class="stat-label">Keluhan Aktif</span>
                    </div>
                    <span class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                        </svg>
                    </span>
                </article>
                <article class="stat-card patient-stat-card patient-stat-card--access">
                    <div class="stat-card-copy">
                        <strong class="stat-number" id="patientPermintaanAkses">{{ count($aksesRequests ?? []) }}</strong>
                        <span class="stat-label">Permintaan Akses</span>
                    </div>
                    <span class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="10" rx="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </span>
                </article>
            </section>
        </div>

        <div class="patient-dashboard-records-grid">
            <section class="surface-panel patient-panel">
                <div class="section-heading patient-panel-heading">
                    <div class="patient-panel-heading-copy">
                        <p>Rekam medis</p>
                        <h2>Daftar Kunjungan</h2>
                    </div>
                    <span class="patient-summary-pill">{{ $rekamMedis->total() }} kunjungan</span>
                </div>
                <div class="table-scroll">
                    <table class="patient-table patient-visits-table">
                        <colgroup>
                            <col>
                            <col>
                            <col>
                            <col>
                        </colgroup>
                        <thead>
                            <tr>
                                <th>Tanggal Pemeriksaan</th>
                                <th>Rumah Sakit</th>
                                <th>Dokter</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="recordsBody">
                            @forelse($rekamMedis as $record)
                                <tr>
                                    <td>{{ optional($record->tanggal_pemeriksaan)->format('d F Y') ?? '-' }}</td>
                                    <td>{{ $record->rumah_sakit }}</td>
                                    <td>{{ $record->dokter->name ?? '-' }}</td>
                                    <td><a href="{{ route('rekam-medis.show', $record->id) }}" class="btn btn-primary">Detail</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="empty-state">Belum ada riwayat kunjungan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="ajax-pagination-wrap">
                    <p class="ajax-pagination-summary" id="recordPaginationSummary"></p>
                    <div class="ajax-pagination" id="recordPagination"></div>
                </div>
            </section>

            <section class="surface-panel patient-panel">
                <div class="section-heading patient-panel-heading">
                    <div class="patient-panel-heading-copy">
                        <p>Konsultasi</p>
                        <h2>Riwayat Keluhan</h2>
                    </div>
                    <span class="patient-summary-pill">{{ $riwayatKeluhan->total() }} keluhan</span>
                </div>
                <div class="table-scroll">
                    <table class="dashboard-complaint-table patient-table patient-complaints-table">
                        <colgroup>
                            <col>
                            <col>
                            <col>
                        </colgroup>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Keluhan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="complaintsBody">
                            @forelse($riwayatKeluhan as $complaint)
                                <tr>
                                    <td>{{ $complaint->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit((string) $complaint->keluhan, 50) }}</td>
                                    <td><span class="status-badge status-{{ $complaint->status }}">{{ $complaint->status === 'menunggu' ? 'Menunggu' : ($complaint->status === 'diproses' ? 'Diproses' : 'Selesai') }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="empty-state">Belum ada riwayat keluhan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="ajax-pagination-wrap">
                    <p class="ajax-pagination-summary" id="complaintPaginationSummary"></p>
                    <div class="ajax-pagination" id="complaintPagination"></div>
                </div>
            </section>
        </div>
    </div>

    <div id="popupAkses" class="modal notification-modal" role="dialog" aria-modal="true" aria-labelledby="notificationTitle" aria-hidden="true">
        <div class="modal-content notification-panel">
            <div class="modal-header">
                <div class="notification-header-copy">
                    <h3 id="notificationTitle">Notifikasi</h3>
                    <small id="notificationSubtitle">Permintaan akses rekam medis</small>
                </div>
                <button type="button" class="close-modal" onclick="closePopup()" aria-label="Tutup modal">&times;</button>
            </div>
            <div class="notification-body">
                <p class="notification-note">Akses yang disetujui akan aktif selama 30 menit.</p>
                <div id="popupAksesContent">
                    <p class="empty-state notification-empty">Memuat...</p>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const initialRecordPagination = @json($recordPagination);
            const initialComplaintPagination = @json($complaintPagination);
            let currentRecordPage = initialRecordPagination.current_page || 1;
            let currentComplaintPage = initialComplaintPagination.current_page || 1;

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

            function renderAjaxPagination(summaryId, paginationId, pagination, noun) {
                const summary = document.getElementById(summaryId);
                const paginationContainer = document.getElementById(paginationId);
                summary.textContent = `Menampilkan ${pagination.from ?? 0}-${pagination.to ?? 0} dari ${pagination.total} ${noun}`;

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

            function loadAksesRequests() {
                fetch('/api/akses-requests', {
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                })
                    .then(response => response.json())
                    .then(requests => {
                        updatePopupContent(requests);
                        updateBadges(requests.length);
                        document.getElementById('patientPermintaanAkses').textContent = requests.length;
                    })
                    .catch(error => {
                        console.error(error);
                        document.getElementById('popupAksesContent').innerHTML = '<p class="empty-state">Gagal memuat permintaan akses.</p>';
                    });
            }

            function updatePopupContent(requests) {
                const popupContent = document.getElementById('popupAksesContent');
                const subtitle = document.getElementById('notificationSubtitle');
                const requestCount = requests?.length ?? 0;

                subtitle.textContent = requestCount > 0
                    ? `${requestCount} permintaan akses rekam medis`
                    : 'Permintaan akses rekam medis';

                if (!requests?.length) {
                    popupContent.innerHTML = '<p class="empty-state notification-empty">Tidak ada permintaan akses.</p>';
                    return;
                }

                popupContent.innerHTML = `
                    <div class="notification-list">
                        ${requests.map(request => {
                            const doctorName = request.dokter?.name || '-';
                            const doctorInitial = doctorName.trim().charAt(0).toUpperCase() || 'D';
                            const poli = request.dokter?.poli || 'Umum';
                            const createdAt = new Date(request.created_at).toLocaleString('id-ID');
                            const complaint = (request.pasien?.keluhan || '-').slice(0, 90);

                            return `
                                <article class="notification-item">
                                    <span class="notification-avatar" aria-hidden="true">${escapeHtml(doctorInitial)}</span>
                                    <div class="notification-copy">
                                        <p class="notification-title"><strong>dr. ${escapeHtml(doctorName)}</strong> meminta akses rekam medis Anda.</p>
                                        <p class="notification-meta">${escapeHtml(poli)} &middot; ${escapeHtml(createdAt)}</p>
                                        <p class="notification-preview">${escapeHtml(complaint)}</p>
                                        <div class="notification-actions">
                                            <form method="POST" action="/akses/approve/${Number(request.id)}">
                                                @csrf
                                                <button type="submit" class="btn btn-approve" onclick="return confirm('Setujui akses ini? Akses akan aktif selama 30 menit.')">Setujui</button>
                                            </form>
                                            <form method="POST" action="/akses/deny/${Number(request.id)}">
                                                @csrf
                                                <button type="submit" class="btn btn-deny" onclick="return confirm('Tolak akses ini?')">Tolak</button>
                                            </form>
                                        </div>
                                    </div>
                                </article>
                            `;
                        }).join('')}
                    </div>
                `;
            }

            function updateBadges(count) {
                const notifBtn = document.getElementById('notifBtn');

                notifBtn.innerHTML = `
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <span>Notifikasi</span>
                    ${count > 0 ? `<span class="notice-count">${count}</span>` : ''}
                `;
            }

            function openPopup() {
                const modal = document.getElementById('popupAkses');
                modal.style.display = 'flex';
                modal.setAttribute('aria-hidden', 'false');
                loadAksesRequests();
            }

            function closePopup() {
                const modal = document.getElementById('popupAkses');
                modal.style.display = 'none';
                modal.setAttribute('aria-hidden', 'true');
            }

            async function fetchPatientRecords(page = currentRecordPage) {
                const response = await fetch(`/api/dashboard/pasien/records?page=${page}`, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error('Gagal memuat rekam medis.');
                const payload = await response.json();
                currentRecordPage = payload.pagination.current_page;
                renderRecordRows(payload.data || []);
                renderAjaxPagination('recordPaginationSummary', 'recordPagination', payload.pagination, 'kunjungan');
            }

            async function fetchPatientComplaints(page = currentComplaintPage) {
                const response = await fetch(`/api/dashboard/pasien/complaints?page=${page}`, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error('Gagal memuat keluhan.');
                const payload = await response.json();
                currentComplaintPage = payload.pagination.current_page;
                renderComplaintRows(payload.data || []);
                renderAjaxPagination('complaintPaginationSummary', 'complaintPagination', payload.pagination, 'keluhan');
            }

            function renderRecordRows(records) {
                const body = document.getElementById('recordsBody');
                body.innerHTML = records.length
                    ? records.map(record => `
                        <tr>
                            <td>${escapeHtml(record.tanggal_pemeriksaan ? new Date(record.tanggal_pemeriksaan).toLocaleDateString('id-ID') : '-')}</td>
                            <td>${escapeHtml(record.rumah_sakit || '-')}</td>
                            <td>${escapeHtml(record.dokter || '-')}</td>
                            <td><a href="/rekam-medis/${Number(record.id)}" class="btn btn-primary">Detail</a></td>
                        </tr>
                    `).join('')
                    : '<tr><td colspan="4" class="empty-state">Belum ada riwayat kunjungan.</td></tr>';
            }

            function renderComplaintRows(complaints) {
                const body = document.getElementById('complaintsBody');
                body.innerHTML = complaints.length
                    ? complaints.map(complaint => `
                        <tr>
                            <td>${escapeHtml(new Date(complaint.created_at).toLocaleString('id-ID'))}</td>
                            <td>${escapeHtml(complaint.keluhan || '-')}</td>
                            <td><span class="status-badge status-${escapeHtml(complaint.status || 'menunggu')}">${complaint.status === 'menunggu' ? 'Menunggu' : (complaint.status === 'diproses' ? 'Diproses' : 'Selesai')}</span></td>
                        </tr>
                    `).join('')
                    : '<tr><td colspan="3" class="empty-state">Belum ada riwayat keluhan.</td></tr>';
            }

            function refreshPasienSummary() {
                fetch('/api/dashboard/pasien')
                    .then(response => response.json())
                    .then(data => {
                        const summary = data.summary || {};
                        document.getElementById('patientTotalKunjungan').textContent = summary.totalKunjungan ?? 0;
                        document.getElementById('patientKeluhanAktif').textContent = summary.keluhanAktif ?? 0;
                        document.getElementById('patientPermintaanAkses').textContent = summary.permintaanAkses ?? 0;
                    })
                    .catch(error => console.error('Gagal memuat ringkasan pasien:', error));
            }

            document.getElementById('recordPagination').addEventListener('click', event => {
                const button = event.target.closest('[data-page]');
                if (!button || button.disabled) return;
                fetchPatientRecords(Number(button.dataset.page)).catch(error => console.error(error));
            });

            document.getElementById('complaintPagination').addEventListener('click', event => {
                const button = event.target.closest('[data-page]');
                if (!button || button.disabled) return;
                fetchPatientComplaints(Number(button.dataset.page)).catch(error => console.error(error));
            });

            window.addEventListener('click', event => {
                if (event.target === document.getElementById('popupAkses')) {
                    closePopup();
                }
            });

            window.addEventListener('keydown', event => {
                if (event.key === 'Escape' && document.getElementById('popupAkses').style.display === 'flex') {
                    closePopup();
                }
            });

            renderAjaxPagination('recordPaginationSummary', 'recordPagination', initialRecordPagination, 'kunjungan');
            renderAjaxPagination('complaintPaginationSummary', 'complaintPagination', initialComplaintPagination, 'keluhan');
            loadAksesRequests();
            refreshPasienSummary();

            window.addEventListener('realtime:data-changed', event => {
                if (!event.detail?.scopes?.includes('patient-dashboard')) return;
                loadAksesRequests();
                refreshPasienSummary();
                fetchPatientRecords(currentRecordPage).catch(error => console.error(error));
                fetchPatientComplaints(currentComplaintPage).catch(error => console.error(error));
            });
        </script>
    @endpush
</x-role-shell>
