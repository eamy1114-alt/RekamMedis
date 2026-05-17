@php
    $nursePagination = [
        'current_page' => $pasiens->currentPage(),
        'last_page' => $pasiens->lastPage(),
        'per_page' => $pasiens->perPage(),
        'total' => $pasiens->total(),
        'from' => $pasiens->firstItem(),
        'to' => $pasiens->lastItem(),
    ];
@endphp

<x-role-shell title="Dashboard Perawat" page-title="Dashboard Perawat" active="dashboard">
    @push('styles')
        <style>
            .nurse-dashboard-stack {
                display: grid;
                gap: 16px;
            }
            .nurse-toolbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                flex-wrap: wrap;
            }
            .nurse-content-stack {
                display: grid;
                gap: 16px;
            }
            .nurse-list-panel {
                overflow: hidden;
                padding: 0;
            }
            .nurse-list-heading {
                margin-bottom: 0;
                padding: 20px 20px 18px;
                border-bottom: 1px solid #d9e3df;
            }
            .nurse-list-heading-copy {
                display: grid;
                gap: 3px;
            }
            .nurse-list-heading-copy p {
                margin: 0;
                color: #60716e;
                font-size: 0.78rem;
                font-weight: 700;
                text-transform: uppercase;
            }
            .nurse-list-heading-copy h2 {
                margin: 0;
            }
            .nurse-list-count {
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
            .nurse-patient-table {
                min-width: 1120px;
                table-layout: fixed;
            }
            .nurse-patient-table th,
            .nurse-patient-table td {
                padding: 14px 16px;
                text-align: left;
                vertical-align: middle;
            }
            .nurse-patient-table th:first-child,
            .nurse-patient-table td:first-child {
                padding-left: 20px;
            }
            .nurse-patient-table th:last-child,
            .nurse-patient-table td:last-child {
                padding-right: 20px;
            }
            .nurse-patient-table .nurse-col-date {
                width: 92px;
            }
            .nurse-patient-table .nurse-col-patient {
                width: 150px;
            }
            .nurse-patient-table .nurse-col-age {
                width: 86px;
            }
            .nurse-patient-table .nurse-col-poli {
                width: 120px;
            }
            .nurse-patient-table .nurse-col-status {
                width: 102px;
            }
            .nurse-patient-table .nurse-col-actions {
                width: 360px;
            }
            .nurse-patient-name {
                display: grid;
                gap: 2px;
            }
            .nurse-patient-name small,
            .nurse-patient-time {
                color: #60716e;
            }
            .nurse-patient-complaint {
                overflow: hidden;
                color: #17312f;
                text-overflow: ellipsis;
                white-space: nowrap;
            }
            .nurse-patient-actions {
                display: flex;
                align-items: center;
                gap: 8px;
                flex-wrap: wrap;
            }
            .nurse-list-footer {
                padding: 0 20px 18px;
            }
            .patient-search-results {
                position: absolute;
                top: calc(100% + 6px);
                left: 0;
                right: 0;
                z-index: 30;
                overflow: hidden;
                border: 1px solid #bfd8cf;
                border-radius: 8px;
                background: #fff;
                box-shadow: 0 18px 40px rgba(15, 23, 42, 0.14);
            }
            .patient-search-results[hidden] {
                display: none;
            }
            .patient-search-option,
            .patient-search-empty {
                width: 100%;
                display: grid;
                gap: 3px;
                padding: 11px 12px;
                border: 0;
                border-bottom: 1px solid #eef4f2;
                background: #fff;
                color: #17312f;
                text-align: left;
            }
            .patient-search-option {
                cursor: pointer;
            }
            .patient-search-option:hover,
            .patient-search-option:focus {
                background: #eef4f2;
            }
            .patient-search-option:last-child,
            .patient-search-empty:last-child {
                border-bottom: 0;
            }
            .patient-search-option span,
            .patient-search-empty {
                color: #60716e;
                font-size: 0.8rem;
            }
            .selected-patient-hint {
                color: #0f766e;
                font-size: 0.82rem;
                font-weight: 600;
            }
            .patient-lookup {
                position: relative;
            }
            .form-subsection {
                display: grid;
                gap: 16px;
                padding: 18px;
                border: 1px solid #d9e3df;
                border-radius: 8px;
                background: #f7f9f8;
            }
            .form-subsection h3 {
                margin: 0;
            }
            .info-row {
                display: flex;
                gap: 12px;
                padding: 10px 0;
                border-bottom: 1px solid #d9e3df;
            }
            .info-row:last-child {
                border-bottom: 0;
            }
            .info-label {
                width: 150px;
                color: #60716e;
                font-weight: 600;
            }
            .info-value {
                flex: 1;
            }
            .nurse-create-modal {
                padding: 24px;
            }
            .nurse-create-dialog {
                width: min(860px, 100%);
                max-height: min(820px, calc(100vh - 48px));
                display: grid;
                grid-template-rows: auto minmax(0, 1fr) auto;
                overflow: hidden;
            }
            .nurse-create-header {
                padding: 20px 22px;
            }
            .nurse-create-header-copy {
                display: grid;
                gap: 3px;
            }
            .nurse-create-header-copy small {
                color: #60716e;
                font-size: 0.78rem;
                font-weight: 700;
                text-transform: uppercase;
            }
            .nurse-create-body {
                display: grid;
                gap: 16px;
                overflow-y: auto;
                padding: 20px 22px;
            }
            .nurse-create-footer {
                display: flex;
                justify-content: flex-end;
                gap: 10px;
                padding: 16px 22px;
                border-top: 1px solid #d9e3df;
                background: #fff;
            }
            .nurse-detail-modal {
                padding: 24px;
            }
            .nurse-detail-dialog {
                width: min(760px, 100%);
                max-height: min(760px, calc(100vh - 48px));
                display: grid;
                grid-template-rows: auto minmax(0, 1fr) auto;
                overflow: hidden;
            }
            .nurse-detail-header {
                padding: 20px 22px;
            }
            .nurse-detail-header-copy {
                display: grid;
                gap: 3px;
            }
            .nurse-detail-header-copy small,
            .nurse-detail-section-heading p,
            .nurse-detail-field span,
            .nurse-detail-note span {
                color: #60716e;
                font-size: 0.78rem;
                font-weight: 700;
                text-transform: uppercase;
            }
            .nurse-detail-body {
                display: grid;
                gap: 16px;
                overflow-y: auto;
                padding: 20px 22px;
            }
            .nurse-detail-hero {
                display: grid;
                grid-template-columns: 48px minmax(0, 1fr);
                gap: 14px;
                padding: 16px;
                border: 1px solid #d9e3df;
                border-radius: 8px;
                background: #f8fbfa;
            }
            .nurse-detail-avatar {
                width: 48px;
                height: 48px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 999px;
                background: #0f766e;
                color: #fff;
                font-weight: 700;
            }
            .nurse-detail-hero-copy {
                min-width: 0;
                display: grid;
                gap: 8px;
            }
            .nurse-detail-hero-copy h4 {
                margin: 0;
                font-size: 1rem;
            }
            .nurse-detail-meta {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }
            .nurse-detail-meta-pill {
                min-height: 28px;
                display: inline-flex;
                align-items: center;
                padding: 0 10px;
                border: 1px solid #d9e3df;
                border-radius: 999px;
                background: #fff;
                color: #17312f;
                font-size: 0.78rem;
                font-weight: 600;
            }
            .nurse-detail-section {
                display: grid;
                gap: 14px;
                padding: 16px;
                border: 1px solid #d9e3df;
                border-radius: 8px;
                background: #fff;
            }
            .nurse-detail-section-heading {
                display: grid;
                gap: 3px;
            }
            .nurse-detail-section-heading p,
            .nurse-detail-section-heading h4 {
                margin: 0;
            }
            .nurse-detail-section-heading h4 {
                color: #17312f;
                font-size: 1rem;
            }
            .nurse-detail-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }
            .nurse-detail-field {
                min-height: 72px;
                display: grid;
                align-content: center;
                gap: 5px;
                padding: 14px;
                border-radius: 8px;
                background: #f7f9f8;
            }
            .nurse-detail-field strong {
                min-width: 0;
                overflow-wrap: anywhere;
            }
            .nurse-detail-note {
                display: grid;
                gap: 8px;
            }
            .nurse-detail-note-box {
                min-height: 64px;
                max-height: 150px;
                overflow-y: auto;
                padding: 14px;
                border: 1px solid #d9e3df;
                border-radius: 8px;
                background: #f7f9f8;
                color: #17312f;
                line-height: 1.55;
                white-space: pre-line;
            }
            .nurse-detail-footer {
                display: flex;
                justify-content: flex-end;
                padding: 16px 22px;
                border-top: 1px solid #d9e3df;
                background: #fff;
            }
            .nurse-edit-modal {
                padding: 24px;
            }
            .nurse-edit-dialog {
                width: min(760px, 100%);
                max-height: min(760px, calc(100vh - 48px));
                display: grid;
                grid-template-rows: auto minmax(0, 1fr) auto;
                overflow: hidden;
            }
            .nurse-edit-header {
                padding: 20px 22px;
            }
            .nurse-edit-header-copy {
                display: grid;
                gap: 3px;
            }
            .nurse-edit-header-copy small,
            .nurse-edit-section-heading p,
            .nurse-edit-complaint span {
                color: #60716e;
                font-size: 0.78rem;
                font-weight: 700;
                text-transform: uppercase;
            }
            .nurse-edit-body {
                display: grid;
                gap: 16px;
                overflow-y: auto;
                padding: 20px 22px;
            }
            .nurse-edit-patient-card {
                display: grid;
                grid-template-columns: 46px minmax(0, 1fr);
                gap: 14px;
                padding: 16px;
                border: 1px solid #d9e3df;
                border-radius: 8px;
                background: #f8fbfa;
            }
            .nurse-edit-avatar {
                width: 46px;
                height: 46px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 999px;
                background: #0f766e;
                color: #fff;
                font-weight: 700;
            }
            .nurse-edit-patient-copy {
                min-width: 0;
                display: grid;
                gap: 8px;
            }
            .nurse-edit-patient-copy h4 {
                margin: 0;
                font-size: 1rem;
            }
            .nurse-edit-meta {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }
            .nurse-edit-meta-pill {
                min-height: 28px;
                display: inline-flex;
                align-items: center;
                padding: 0 10px;
                border: 1px solid #d9e3df;
                border-radius: 999px;
                background: #fff;
                color: #17312f;
                font-size: 0.78rem;
                font-weight: 600;
            }
            .nurse-edit-complaint {
                grid-column: 1 / -1;
                display: grid;
                gap: 8px;
                padding-top: 14px;
                border-top: 1px solid #d9e3df;
            }
            .nurse-edit-complaint p {
                max-height: 110px;
                overflow-y: auto;
                margin: 0;
                color: #17312f;
                line-height: 1.55;
                white-space: pre-line;
            }
            .nurse-edit-section {
                display: grid;
                gap: 14px;
                padding: 16px;
                border: 1px solid #d9e3df;
                border-radius: 8px;
                background: #fff;
            }
            .nurse-edit-section-heading {
                display: grid;
                gap: 3px;
            }
            .nurse-edit-section-heading p,
            .nurse-edit-section-heading h4 {
                margin: 0;
            }
            .nurse-edit-section-heading h4 {
                color: #17312f;
                font-size: 1rem;
            }
            .nurse-edit-footer {
                display: flex;
                justify-content: flex-end;
                gap: 10px;
                padding: 16px 22px;
                border-top: 1px solid #d9e3df;
                background: #fff;
            }
            @media (max-width: 720px) {
                .info-row {
                    flex-direction: column;
                }
                .info-label {
                    width: auto;
                }
                .nurse-edit-modal {
                    padding: 14px;
                }
                .nurse-create-modal {
                    padding: 14px;
                }
                .nurse-detail-modal {
                    padding: 14px;
                }
                .nurse-create-body,
                .nurse-create-header,
                .nurse-create-footer {
                    padding-left: 16px;
                    padding-right: 16px;
                }
                .nurse-detail-body,
                .nurse-detail-header,
                .nurse-detail-footer {
                    padding-left: 16px;
                    padding-right: 16px;
                }
                .nurse-detail-hero,
                .nurse-detail-grid {
                    grid-template-columns: 1fr;
                }
                .nurse-edit-body,
                .nurse-edit-header,
                .nurse-edit-footer {
                    padding-left: 16px;
                    padding-right: 16px;
                }
                .nurse-edit-patient-card {
                    grid-template-columns: 1fr;
                }
                .nurse-edit-footer {
                    flex-direction: column-reverse;
                }
                .nurse-create-footer {
                    flex-direction: column-reverse;
                }
                .nurse-create-footer .btn {
                    width: 100%;
                }
                .nurse-edit-footer .btn {
                    width: 100%;
                }
            }
        </style>
    @endpush

    <div class="nurse-dashboard-stack">
        <section class="surface-panel nurse-toolbar">
            <div>
                <h2>Selamat datang, {{ auth()->user()->name ?? 'Perawat' }}</h2>
                <p class="muted">Kelola pasien masuk dan pemeriksaan awal dari satu halaman.</p>
            </div>
            <button type="button" class="btn btn-primary" onclick="showFormPasien()">Tambah Pasien</button>
        </section>

        <section class="metric-grid" id="nurseStats">
            <article class="stat-card">
                <div class="stat-card-copy">
                    <strong class="stat-number" id="nurseTotalPasien">{{ $pasiens->total() }}</strong>
                    <span class="stat-label">Total Pasien</span>
                </div>
                <span class="icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </span>
            </article>
            <article class="stat-card">
                <div class="stat-card-copy">
                    <strong class="stat-number" id="nurseWaiting">{{ $totalPasienMenunggu }}</strong>
                    <span class="stat-label">Menunggu</span>
                </div>
                <span class="icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 6v6l4 2"></path>
                    </svg>
                </span>
            </article>
            <article class="stat-card">
                <div class="stat-card-copy">
                    <strong class="stat-number" id="nurseProcessing">{{ $totalPasienDiproses }}</strong>
                    <span class="stat-label">Diproses</span>
                </div>
                <span class="icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M20 7h-9"></path>
                        <path d="M14 17H5"></path>
                        <circle cx="17" cy="17" r="3"></circle>
                        <circle cx="7" cy="7" r="3"></circle>
                    </svg>
                </span>
            </article>
            <article class="stat-card">
                <div class="stat-card-copy">
                    <strong class="stat-number" id="nurseCompleted">{{ $totalPasienSelesai }}</strong>
                    <span class="stat-label">Selesai</span>
                </div>
                <span class="icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M20 6 9 17l-5-5"></path>
                    </svg>
                </span>
            </article>
        </section>

        <div id="contentArea" class="nurse-content-stack">
            <section class="surface-panel nurse-list-panel">
                <div class="section-heading nurse-list-heading">
                    <div class="nurse-list-heading-copy">
                        <p>Pasien Masuk</p>
                        <h2>Daftar Pasien dan Keluhan</h2>
                    </div>
                    <span class="nurse-list-count" id="nurseListCount">{{ $pasiens->total() }} pasien</span>
                </div>
                <div class="table-scroll">
                    <table class="nurse-patient-table">
                        <colgroup>
                            <col class="nurse-col-date">
                            <col class="nurse-col-patient">
                            <col class="nurse-col-age">
                            <col class="nurse-col-poli">
                            <col>
                            <col class="nurse-col-status">
                            <col class="nurse-col-actions">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama Pasien</th>
                                <th>Usia</th>
                                <th>Poli Tujuan</th>
                                <th>Keluhan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="nursePatientTableBody">
                            @forelse($pasiens as $pasien)
                                <tr>
                                    <td>{{ $pasien->created_at->format('d/m/Y') }}<br><small class="nurse-patient-time">{{ $pasien->created_at->format('H:i') }}</small></td>
                                    <td>
                                        <span class="nurse-patient-name">
                                            <strong>{{ $pasien->nama_lengkap }}</strong>
                                            <small>{{ $pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</small>
                                        </span>
                                    </td>
                                    <td>{{ $pasien->usia }} tahun</td>
                                    <td>{{ $pasien->poli_tujuan ?: '-' }}</td>
                                    <td class="nurse-patient-complaint" title="{{ $pasien->keluhan }}">{{ \Illuminate\Support\Str::limit((string) $pasien->keluhan, 60) }}</td>
                                    <td><span class="status-badge status-{{ $pasien->status }}">{{ $pasien->status === 'menunggu' ? 'Menunggu' : ($pasien->status === 'diproses' ? 'Diproses' : 'Selesai') }}</span></td>
                                    <td>
                                        <div class="nurse-patient-actions">
                                            <button type="button" class="btn btn-warning btn-sm" onclick="updateStatus({{ $pasien->id }}, '{{ $pasien->status }}', this)">Proses</button>
                                            <button type="button" class="btn btn-info btn-sm" onclick="editDataMedis({{ $pasien->id }}, this)">Edit Medis</button>
                                            <a href="{{ route('pasien.edit-keluhan', $pasien->id) }}" class="btn btn-purple btn-sm">Edit Keluhan</a>
                                            <button type="button" class="btn btn-primary btn-sm" onclick="lihatDetail({{ $pasien->id }}, this)">Detail</button>
                                            @if($pasien->status === 'menunggu')
                                                <button type="button" class="btn btn-secondary btn-sm" onclick="kirimKeDokter({{ $pasien->id }}, this)">Kirim ke Dokter</button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="empty-state">Belum ada data pasien.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="ajax-pagination-wrap nurse-list-footer">
                    <p class="ajax-pagination-summary" id="nursePaginationSummary"></p>
                    <div class="ajax-pagination" id="nursePagination"></div>
                </div>
            </section>
        </div>
    </div>

    @push('scripts')
        <script>
            const initialNursePagination = @json($nursePagination);
            let pasienData = [];
            let currentPatientPage = initialNursePagination.current_page || 1;
            let currentEditId = null;
            let currentView = 'dashboard';
            let patientLookupTimer = null;
            let patientLookupAbortController = null;
            let registeredPatientMatches = [];
            let daftarDokter = [];

            function escapeHtml(text) {
                return String(text ?? '')
                    .replaceAll('&', '&amp;')
                    .replaceAll('<', '&lt;')
                    .replaceAll('>', '&gt;')
                    .replaceAll('"', '&quot;')
                    .replaceAll("'", '&#039;');
            }

            function icon(name) {
                const icons = {
                    user: '<svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"></circle><path d="M4 21a8 8 0 0 1 16 0"></path></svg>',
                    users: '<svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
                    phone: '<svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.78.62 2.63a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.45-1.19a2 2 0 0 1 2.11-.45c.85.29 1.73.5 2.63.62A2 2 0 0 1 22 16.92Z"></path></svg>',
                    map: '<svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"></path><circle cx="12" cy="10" r="3"></circle></svg>',
                    note: '<svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"></path><path d="M14 2v6h6"></path><path d="M16 13H8"></path><path d="M16 17H8"></path></svg>',
                    activity: '<svg viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"></path></svg>',
                    thermometer: '<svg viewBox="0 0 24 24"><path d="M14 14.76V5a2 2 0 0 0-4 0v9.76a4 4 0 1 0 4 0Z"></path></svg>',
                    scale: '<svg viewBox="0 0 24 24"><path d="M6 20h12"></path><path d="M12 4v16"></path><path d="m6 8 6-4 6 4"></path></svg>',
                    ruler: '<svg viewBox="0 0 24 24"><path d="m16 3 5 5L8 21H3v-5Z"></path><path d="m15 4 5 5"></path><path d="m14 7 3 3"></path><path d="m11 10 3 3"></path><path d="m8 13 3 3"></path></svg>',
                    doctor: '<svg viewBox="0 0 24 24"><path d="M8 2v4"></path><path d="M16 2v4"></path><path d="M6 4h12"></path><path d="M12 14a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"></path><path d="M5 22a7 7 0 0 1 14 0"></path></svg>',
                    clipboard: '<svg viewBox="0 0 24 24"><rect x="5" y="4" width="14" height="18" rx="2"></rect><path d="M9 4a3 3 0 0 1 6 0"></path><path d="M9 12h6"></path><path d="M9 16h6"></path></svg>',
                };
                return icons[name] || icons.note;
            }

            function nurseStatusLabel(status) {
                return status === 'selesai' ? 'Selesai' : (status === 'diproses' ? 'Diproses' : 'Menunggu');
            }

            function nurseGenderLabel(gender) {
                return gender === 'L' ? 'Laki-laki' : (gender === 'P' ? 'Perempuan' : '-');
            }

            function nurseInitial(name) {
                return String(name || 'P').trim().charAt(0).toUpperCase() || 'P';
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

            function loadData(page = currentPatientPage) {
                return fetch(`/api/dashboard/perawat/patients?page=${page}`, {
                    headers: { Accept: 'application/json' },
                })
                    .then(response => {
                        if (!response.ok) throw new Error('Gagal memuat data pasien.');
                        return response.json();
                    })
                    .then(payload => {
                        pasienData = payload.data || [];
                        currentPatientPage = payload.pagination.current_page;
                        updateNurseStats(payload.summary || {});
                        const patientCount = document.getElementById('nurseListCount');
                        if (patientCount) patientCount.textContent = `${payload.pagination.total ?? 0} pasien`;

                        if (currentView === 'dashboard') {
                            renderDashboardTable();
                            renderAjaxPagination('nursePaginationSummary', 'nursePagination', payload.pagination, 'pasien');
                        }
                    })
                    .catch(error => {
                        console.error(error);
                        document.getElementById('contentArea').innerHTML = `
                            <section class="surface-panel">
                                <p class="empty-state">Gagal memuat data pasien.</p>
                                <div class="inline-actions">
                                    <button type="button" class="btn btn-primary" onclick="loadData()">Coba Lagi</button>
                                </div>
                            </section>
                        `;
                    });
            }

            function updateNurseStats(summary) {
                document.getElementById('nurseTotalPasien').textContent = summary.total ?? 0;
                document.getElementById('nurseWaiting').textContent = summary.waiting ?? 0;
                document.getElementById('nurseProcessing').textContent = summary.processing ?? 0;
                document.getElementById('nurseCompleted').textContent = summary.completed ?? 0;
            }

            function loadDokter() {
                fetch('/api/dokters', { headers: { Accept: 'application/json' } })
                    .then(response => response.json())
                    .then(data => daftarDokter = data)
                    .catch(error => console.error('Gagal memuat daftar dokter:', error));
            }

            function renderDashboardTable() {
                currentView = 'dashboard';
                const body = document.getElementById('nursePatientTableBody');

                if (!body) {
                    showDashboard();
                    return;
                }

                body.innerHTML = pasienData.length
                    ? pasienData.map(patient => {
                        const statusText = patient.status === 'menunggu' ? 'Menunggu' : (patient.status === 'diproses' ? 'Diproses' : 'Selesai');
                        const statusClass = `status-${patient.status}`;
                        const date = new Date(patient.created_at);
                        const actions = `
                            <button type="button" class="btn btn-warning btn-sm" onclick="updateStatus(${Number(patient.id)}, '${escapeHtml(patient.status)}', this)">Proses</button>
                            <button type="button" class="btn btn-info btn-sm" onclick="editDataMedis(${Number(patient.id)}, this)">Edit Medis</button>
                            <a href="/pasien/${Number(patient.id)}/edit-keluhan" class="btn btn-purple btn-sm">Edit Keluhan</a>
                            <button type="button" class="btn btn-primary btn-sm" onclick="lihatDetail(${Number(patient.id)}, this)">Detail</button>
                            ${patient.status === 'menunggu' ? `<button type="button" class="btn btn-secondary btn-sm" onclick="kirimKeDokter(${Number(patient.id)}, this)">Kirim ke Dokter</button>` : ''}
                        `;

                        return `
                            <tr>
                                <td>${escapeHtml(date.toLocaleDateString('id-ID'))}<br><small class="nurse-patient-time">${escapeHtml(date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }))}</small></td>
                                <td>
                                    <span class="nurse-patient-name">
                                        <strong>${escapeHtml(patient.nama_lengkap)}</strong>
                                        <small>${escapeHtml(nurseGenderLabel(patient.jenis_kelamin))}</small>
                                    </span>
                                </td>
                                <td>${escapeHtml(patient.usia)} tahun</td>
                                <td>${escapeHtml(patient.poli_tujuan || '-')}</td>
                                <td class="nurse-patient-complaint" title="${escapeHtml(patient.keluhan || '')}">${escapeHtml(patient.keluhan ? `${patient.keluhan.slice(0, 60)}${patient.keluhan.length > 60 ? '...' : ''}` : '-')}</td>
                                <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                                <td><div class="nurse-patient-actions">${actions}</div></td>
                            </tr>
                        `;
                    }).join('')
                    : '<tr><td colspan="7" class="empty-state">Belum ada data pasien.</td></tr>';
            }

            function showDashboard() {
                currentView = 'dashboard';
                document.getElementById('contentArea').innerHTML = `
                    <section class="surface-panel nurse-list-panel">
                        <div class="section-heading nurse-list-heading">
                            <div class="nurse-list-heading-copy">
                                <p>Pasien Masuk</p>
                                <h2>Daftar Pasien dan Keluhan</h2>
                            </div>
                            <span class="nurse-list-count" id="nurseListCount">${escapeHtml(document.getElementById('nurseTotalPasien')?.textContent || '0')} pasien</span>
                        </div>
                        <div class="table-scroll">
                            <table class="nurse-patient-table">
                                <colgroup>
                                    <col class="nurse-col-date">
                                    <col class="nurse-col-patient">
                                    <col class="nurse-col-age">
                                    <col class="nurse-col-poli">
                                    <col>
                                    <col class="nurse-col-status">
                                    <col class="nurse-col-actions">
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Nama Pasien</th>
                                        <th>Usia</th>
                                        <th>Poli Tujuan</th>
                                        <th>Keluhan</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="nursePatientTableBody"></tbody>
                            </table>
                        </div>
                        <div class="ajax-pagination-wrap nurse-list-footer">
                            <p class="ajax-pagination-summary" id="nursePaginationSummary"></p>
                            <div class="ajax-pagination" id="nursePagination"></div>
                        </div>
                    </section>
                `;
                renderDashboardTable();
                bindNursePagination();
                loadData(currentPatientPage);
            }

            function bindNursePagination() {
                const pagination = document.getElementById('nursePagination');

                if (!pagination || pagination.dataset.bound) return;

                pagination.dataset.bound = 'true';
                pagination.addEventListener('click', event => {
                    const button = event.target.closest('[data-page]');
                    if (!button || button.disabled) return;
                    loadData(Number(button.dataset.page));
                });
            }

            function updateStatus(id, currentStatus, button) {
                const nextStatus = currentStatus === 'menunggu' ? 'diproses' : (currentStatus === 'diproses' ? 'selesai' : null);
                if (!nextStatus || !confirm(`Ubah status pasien menjadi "${nextStatus === 'diproses' ? 'Diproses' : 'Selesai'}"?`)) return;

                const request = () => fetch(`/pasien/${id}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ status: nextStatus }),
                })
                    .then(async response => {
                        const data = await response.json();
                        if (!response.ok) throw new Error(data.message || 'Gagal mengubah status pasien.');
                        return data;
                    })
                    .then(data => {
                        if (data.success) return loadData();
                    });

                (window.AppLoading
                    ? window.AppLoading.run(button, request, {
                        label: 'Memproses...',
                        message: 'Memperbarui status pasien...',
                    })
                    : request())
                    .catch(error => alert(error.message));
            }

            function kirimKeDokter(id, button) {
                if (!confirm('Kirim data pasien ini ke dokter? Periksa kembali data medis pasien sebelum mengirim.')) return;

                const request = () => fetch(`/pasien/${id}/kirim-ke-dokter`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                })
                    .then(async response => {
                        const data = await response.json();
                        if (!response.ok) throw new Error(data.message || 'Gagal mengirim data ke dokter.');
                        return data;
                    })
                    .then(data => {
                        if (data.success) {
                            alert('Data berhasil dikirim ke dokter.');
                            return loadData();
                        }
                    });

                (window.AppLoading
                    ? window.AppLoading.run(button, request, {
                        label: 'Mengirim...',
                        message: 'Mengirim data ke dokter...',
                    })
                    : request())
                    .catch(error => alert(error.message || 'Terjadi kesalahan saat mengirim data.'));
            }

            function field(label, id, fieldName, type, iconName, extra = '') {
                return `
                    <div class="form-group">
                        <label for="${id}">${label}</label>
                        <div class="field-control ${type === 'textarea' ? 'is-textarea' : ''}">
                            <span class="field-icon" aria-hidden="true">${icon(iconName)}</span>
                            ${type === 'textarea'
                                ? `<textarea id="${id}" name="${fieldName}" ${extra}></textarea>`
                                : `<input id="${id}" type="${type}" name="${fieldName}" ${extra}>`}
                        </div>
                    </div>
                `;
            }

            function showFormPasien() {
                const dokterOptions = daftarDokter.map(dokter => `<option value="${escapeHtml(dokter.id)}">dr. ${escapeHtml(dokter.name)} (${formatPoliLabel(dokter.poli)})</option>`).join('');

                closeModal('createPatientModal');
                document.body.insertAdjacentHTML('beforeend', `
                    <div class="modal nurse-create-modal" id="createPatientModal">
                        <form method="POST" action="{{ url('/pasien') }}" class="modal-content nurse-create-dialog">
                            @csrf
                            <div class="modal-header nurse-create-header">
                                <div class="nurse-create-header-copy">
                                    <small>Pasien Baru</small>
                                    <h3>Tambah Pasien</h3>
                                </div>
                                <button type="button" class="close-modal" onclick="closeModal('createPatientModal')" aria-label="Tutup modal">&times;</button>
                            </div>
                            <div class="nurse-create-body">
                                <div class="form-subsection">
                                    <h3>Data Pasien</h3>
                                    <div class="form-grid two">
                                        <div class="form-group patient-lookup">
                                            <label for="patientNameInput">Nama Lengkap Pasien</label>
                                            <input type="hidden" name="user_id" id="registeredPatientUserId">
                                            <div class="field-control">
                                                <span class="field-icon" aria-hidden="true">${icon('user')}</span>
                                                <input id="patientNameInput" type="text" name="nama_lengkap" autocomplete="off" required>
                                            </div>
                                            <div id="patientSearchResults" class="patient-search-results" hidden></div>
                                            <small id="selectedPatientHint" class="selected-patient-hint" hidden></small>
                                        </div>
                                        <div class="form-group">
                                            <label for="patientGenderInput">Jenis Kelamin</label>
                                            <div class="field-control">
                                                <span class="field-icon" aria-hidden="true">${icon('users')}</span>
                                                <select id="patientGenderInput" name="jenis_kelamin" required>
                                                    <option value="">Pilih</option>
                                                    <option value="L">Laki-laki</option>
                                                    <option value="P">Perempuan</option>
                                                </select>
                                            </div>
                                        </div>
                                        ${field('Usia (Tahun)', 'patientAgeInput', 'usia', 'number', 'activity', 'required')}
                                        ${field('No. Telepon', 'patientPhoneInput', 'no_telp', 'text', 'phone', 'placeholder="081234567890"')}
                                    </div>
                                    ${field('Alamat', 'patientAddressInput', 'alamat', 'textarea', 'map', 'rows="2"')}
                                    ${field('Keluhan Utama', 'patientComplaintInput', 'keluhan', 'textarea', 'note', 'rows="3" required')}
                                </div>
                                <div class="form-subsection">
                                    <h3>Data Pemeriksaan Awal</h3>
                                    <div class="form-grid two">
                                        ${field('Tensi Darah', 'patientBloodPressureInput', 'tekanan_darah', 'text', 'activity', 'placeholder="120/80"')}
                                        ${field('Suhu Tubuh', 'patientTemperatureInput', 'suhu', 'number', 'thermometer', 'step="0.1" placeholder="36.5"')}
                                        ${field('Berat Badan', 'patientWeightInput', 'berat_badan', 'number', 'scale', 'step="0.1" placeholder="65"')}
                                        ${field('Tinggi Badan', 'patientHeightInput', 'tinggi_badan', 'number', 'ruler', 'placeholder="165"')}
                                    </div>
                                    ${field('Catatan Perawat', 'patientNurseNoteInput', 'catatan_perawat', 'textarea', 'clipboard', 'rows="2"')}
                                </div>
                                <div class="form-subsection">
                                    <h3>Tujuan Dokter</h3>
                                    <div class="form-group">
                                        <label for="patientDoctorInput">Pilih Dokter Tujuan</label>
                                        <div class="field-control">
                                            <span class="field-icon" aria-hidden="true">${icon('doctor')}</span>
                                            <select id="patientDoctorInput" name="dokter_id" required>
                                                <option value="">Pilih dokter</option>
                                                ${dokterOptions}
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="nurse-create-footer">
                                <button type="button" class="btn btn-secondary" onclick="closeModal('createPatientModal')">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan Data Pasien</button>
                            </div>
                        </form>
                    </div>
                `);

                const modal = document.getElementById('createPatientModal');
                if (modal) {
                    modal.style.display = 'flex';
                }

                bindRegisteredPatientLookup();
            }

            function editDataMedis(id, button) {
                const request = () => fetch(`/pasien/${id}`, { headers: { Accept: 'application/json' } })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) throw new Error(data.message || 'Gagal memuat data');
                        currentEditId = id;

                        document.body.insertAdjacentHTML('beforeend', `
                            <div class="modal nurse-edit-modal" id="editMedisModal">
                                <div class="modal-content nurse-edit-dialog">
                                    <div class="modal-header nurse-edit-header">
                                        <div class="nurse-edit-header-copy">
                                            <small>Pemeriksaan awal</small>
                                            <h3>Edit Data Medis Pasien</h3>
                                        </div>
                                        <button type="button" class="close-modal" onclick="closeModal('editMedisModal')" aria-label="Tutup modal">&times;</button>
                                    </div>
                                    <div class="nurse-edit-body">
                                        <section class="nurse-edit-patient-card">
                                            <span class="nurse-edit-avatar" aria-hidden="true">${escapeHtml(nurseInitial(data.nama_lengkap))}</span>
                                            <div class="nurse-edit-patient-copy">
                                                <h4>${escapeHtml(data.nama_lengkap)}</h4>
                                                <div class="nurse-edit-meta">
                                                    <span class="nurse-edit-meta-pill">${escapeHtml(data.usia ?? '-')} tahun</span>
                                                    <span class="nurse-edit-meta-pill">${escapeHtml(nurseGenderLabel(data.jenis_kelamin))}</span>
                                                    <span class="status-badge status-${escapeHtml(data.status || 'menunggu')}">${escapeHtml(nurseStatusLabel(data.status))}</span>
                                                </div>
                                            </div>
                                            <div class="nurse-edit-complaint">
                                                <span>Keluhan utama</span>
                                                <p>${escapeHtml(data.keluhan || '-')}</p>
                                            </div>
                                        </section>

                                        <section class="nurse-edit-section">
                                            <div class="nurse-edit-section-heading">
                                                <p>Pemeriksaan awal</p>
                                                <h4>Tanda Vital</h4>
                                            </div>
                                            <div class="form-grid two">
                                                ${modalField('Tekanan Darah', 'edit_tekanan_darah', 'text', 'activity', data.tekanan_darah || '', 'placeholder="120/80"')}
                                                ${modalField('Suhu Tubuh', 'edit_suhu', 'number', 'thermometer', data.suhu || '', 'step="0.1" placeholder="36.5"')}
                                                ${modalField('Berat Badan', 'edit_berat_badan', 'number', 'scale', data.berat_badan || '', 'step="0.1" placeholder="65"')}
                                                ${modalField('Tinggi Badan', 'edit_tinggi_badan', 'number', 'ruler', data.tinggi_badan || '', 'placeholder="165"')}
                                            </div>
                                        </section>

                                        <section class="nurse-edit-section">
                                            <div class="nurse-edit-section-heading">
                                                <p>Catatan</p>
                                                <h4>Catatan Perawat</h4>
                                            </div>
                                            ${modalField('Catatan Perawat', 'edit_catatan_perawat', 'textarea', 'clipboard', data.catatan_perawat || '', 'rows="3"')}
                                        </section>

                                        <section class="nurse-edit-section">
                                            <div class="nurse-edit-section-heading">
                                                <p>Tujuan Lanjutan</p>
                                                <h4>Dokter Tujuan</h4>
                                            </div>
                                            <div class="form-group">
                                                <label for="edit_dokter_id">Dokter Tujuan</label>
                                                <div class="field-control">
                                                    <span class="field-icon" aria-hidden="true">${icon('doctor')}</span>
                                                    <select id="edit_dokter_id">
                                                        ${daftarDokter.map(dokter => `<option value="${escapeHtml(dokter.id)}" ${Number(data.dokter_id) === Number(dokter.id) ? 'selected' : ''}>dr. ${escapeHtml(dokter.name)} (${formatPoliLabel(dokter.poli)})</option>`).join('')}
                                                    </select>
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                    <div class="nurse-edit-footer">
                                        <button type="button" class="btn btn-secondary" onclick="closeModal('editMedisModal')">Batal</button>
                                        <button type="button" class="btn btn-primary" onclick="saveDataMedis(this)">Simpan Perubahan</button>
                                    </div>
                                </div>
                            </div>
                        `);
                        document.getElementById('editMedisModal').style.display = 'flex';
                    });

                (window.AppLoading
                    ? window.AppLoading.run(button, request, {
                        label: 'Memuat...',
                        message: 'Memuat data medis pasien...',
                    })
                    : request())
                    .catch(error => alert(error.message || 'Gagal memuat data pasien.'));
            }

            function modalField(label, id, type, iconName, value, extra = '') {
                return `
                    <div class="form-group">
                        <label for="${id}">${label}</label>
                        <div class="field-control ${type === 'textarea' ? 'is-textarea' : ''}">
                            <span class="field-icon" aria-hidden="true">${icon(iconName)}</span>
                            ${type === 'textarea'
                                ? `<textarea id="${id}" ${extra}>${escapeHtml(value)}</textarea>`
                                : `<input id="${id}" type="${type}" value="${escapeHtml(value)}" ${extra}>`}
                        </div>
                    </div>
                `;
            }

            function saveDataMedis(button) {
                const payload = {
                    tekanan_darah: document.getElementById('edit_tekanan_darah')?.value || null,
                    suhu: document.getElementById('edit_suhu')?.value || null,
                    berat_badan: document.getElementById('edit_berat_badan')?.value || null,
                    tinggi_badan: document.getElementById('edit_tinggi_badan')?.value || null,
                    catatan_perawat: document.getElementById('edit_catatan_perawat')?.value || null,
                    dokter_id: document.getElementById('edit_dokter_id')?.value || null,
                };

                const request = () => fetch(`/pasien/${currentEditId}/update-medis`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(payload),
                })
                    .then(async response => {
                        const data = await response.json();
                        if (!response.ok) {
                            const validationMessage = data.errors ? Object.values(data.errors).flat()[0] : null;
                            throw new Error(validationMessage || data.message || 'Gagal memperbarui data.');
                        }
                        return data;
                    })
                    .then(data => {
                        if (data.success) {
                            alert('Data medis berhasil diperbarui.');
                            closeModal('editMedisModal');
                            return loadData();
                        }
                    });

                (window.AppLoading
                    ? window.AppLoading.run(button, request, {
                        label: 'Menyimpan...',
                        message: 'Menyimpan data medis...',
                    })
                    : request())
                    .catch(error => alert(error.message || 'Terjadi kesalahan saat menyimpan data.'));
            }

            function lihatDetail(id, button) {
                const request = () => fetch(`/pasien/${id}`, { headers: { Accept: 'application/json' } })
                    .then(async response => {
                        const data = await response.json();
                        if (!response.ok) throw new Error(data.message || 'Gagal memuat detail pasien.');
                        return data;
                    })
                    .then(data => {
                        document.body.insertAdjacentHTML('beforeend', `
                            <div class="modal nurse-detail-modal" id="detailModal">
                                <div class="modal-content nurse-detail-dialog">
                                    <div class="modal-header nurse-detail-header">
                                        <div class="nurse-detail-header-copy">
                                            <small>Data Pasien</small>
                                            <h3>Detail Pasien</h3>
                                        </div>
                                        <button type="button" class="close-modal" onclick="closeModal('detailModal')" aria-label="Tutup modal">&times;</button>
                                    </div>
                                    <div class="nurse-detail-body">
                                        <section class="nurse-detail-hero">
                                            <span class="nurse-detail-avatar" aria-hidden="true">${escapeHtml(nurseInitial(data.nama_lengkap))}</span>
                                            <div class="nurse-detail-hero-copy">
                                                <h4>${escapeHtml(data.nama_lengkap || '-')}</h4>
                                                <div class="nurse-detail-meta">
                                                    <span class="nurse-detail-meta-pill">${escapeHtml(data.usia ?? '-')} tahun</span>
                                                    <span class="nurse-detail-meta-pill">${escapeHtml(nurseGenderLabel(data.jenis_kelamin))}</span>
                                                    <span class="nurse-detail-meta-pill">${escapeHtml(data.poli_tujuan || '-')}</span>
                                                    <span class="status-badge status-${escapeHtml(data.status || 'menunggu')}">${escapeHtml(nurseStatusLabel(data.status))}</span>
                                                </div>
                                            </div>
                                        </section>

                                        <section class="nurse-detail-section">
                                            <div class="nurse-detail-section-heading">
                                                <p>Identitas</p>
                                                <h4>Data Diri</h4>
                                            </div>
                                            <div class="nurse-detail-grid">
                                                ${detailField('No. Telepon', data.no_telp || '-')}
                                                ${detailField('Poli Tujuan', data.poli_tujuan || '-')}
                                                ${detailField('Jenis Kelamin', nurseGenderLabel(data.jenis_kelamin))}
                                                ${detailField('Usia', `${data.usia || '-'} tahun`)}
                                                ${detailField('Alamat', data.alamat || '-')}
                                            </div>
                                        </section>

                                        <section class="nurse-detail-section">
                                            <div class="nurse-detail-section-heading">
                                                <p>Pemeriksaan Awal</p>
                                                <h4>Data Medis</h4>
                                            </div>
                                            <div class="nurse-detail-grid">
                                                ${detailField('Tekanan Darah', data.tekanan_darah || '-')}
                                                ${detailField('Suhu', data.suhu ? `${data.suhu} C` : '-')}
                                                ${detailField('Berat Badan', data.berat_badan ? `${data.berat_badan} kg` : '-')}
                                                ${detailField('Tinggi Badan', data.tinggi_badan ? `${data.tinggi_badan} cm` : '-')}
                                                ${detailField('Dokter', data.dokter || '-')}
                                                ${detailField('Status', nurseStatusLabel(data.status))}
                                            </div>
                                        </section>

                                        <section class="nurse-detail-section">
                                            <div class="nurse-detail-section-heading">
                                                <p>Konsultasi</p>
                                                <h4>Keluhan dan Catatan</h4>
                                            </div>
                                            ${detailNote('Keluhan', data.keluhan || '-')}
                                            ${detailNote('Catatan Perawat', data.catatan_perawat || '-')}
                                        </section>
                                    </div>
                                    <div class="nurse-detail-footer">
                                        <button type="button" class="btn btn-secondary" onclick="closeModal('detailModal')">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        `);
                        document.getElementById('detailModal').style.display = 'flex';
                    });

                (window.AppLoading
                    ? window.AppLoading.run(button, request, {
                        label: 'Memuat...',
                        message: 'Memuat detail pasien...',
                    })
                    : request())
                    .catch(error => alert(error.message || 'Gagal memuat detail pasien.'));
            }

            function detailField(label, value) {
                return `
                    <div class="nurse-detail-field">
                        <span>${escapeHtml(label)}</span>
                        <strong>${escapeHtml(value)}</strong>
                    </div>
                `;
            }

            function detailNote(label, value) {
                return `
                    <div class="nurse-detail-note">
                        <span>${escapeHtml(label)}</span>
                        <div class="nurse-detail-note-box">${escapeHtml(value)}</div>
                    </div>
                `;
            }

            function closeModal(modalId) {
                if (modalId === 'createPatientModal') {
                    clearTimeout(patientLookupTimer);
                    patientLookupAbortController?.abort();
                    registeredPatientMatches = [];
                }

                document.getElementById(modalId)?.remove();
            }

            function bindRegisteredPatientLookup() {
                const nameInput = document.getElementById('patientNameInput');
                const selectedUserInput = document.getElementById('registeredPatientUserId');
                const results = document.getElementById('patientSearchResults');
                const selectedHint = document.getElementById('selectedPatientHint');

                if (!nameInput || !selectedUserInput || !results || !selectedHint) return;

                nameInput.addEventListener('input', () => {
                    selectedUserInput.value = '';
                    selectedHint.hidden = true;
                    selectedHint.textContent = '';
                    clearTimeout(patientLookupTimer);
                    patientLookupAbortController?.abort();

                    const query = nameInput.value.trim();
                    if (query.length < 2) {
                        hideRegisteredPatientResults();
                        return;
                    }

                    patientLookupTimer = setTimeout(() => loadRegisteredPatientMatches(query), 250);
                });

                results.addEventListener('click', event => {
                    const option = event.target.closest('[data-patient-index]');
                    if (!option) return;
                    const patient = registeredPatientMatches[Number(option.dataset.patientIndex)];
                    if (patient) selectRegisteredPatient(patient);
                });
            }

            async function loadRegisteredPatientMatches(query) {
                const results = document.getElementById('patientSearchResults');
                if (!results) return;

                patientLookupAbortController = new AbortController();

                try {
                    const response = await fetch(`/api/patient-accounts/search?q=${encodeURIComponent(query)}`, {
                        headers: { Accept: 'application/json' },
                        signal: patientLookupAbortController.signal,
                    });
                    if (!response.ok) throw new Error('Gagal mencari akun pasien.');
                    registeredPatientMatches = await response.json();
                    renderRegisteredPatientMatches();
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        console.error(error);
                        hideRegisteredPatientResults();
                    }
                }
            }

            function renderRegisteredPatientMatches() {
                const results = document.getElementById('patientSearchResults');
                if (!results) return;

                if (!registeredPatientMatches.length) {
                    results.innerHTML = '<div class="patient-search-empty">Tidak ada akun pasien terdaftar yang cocok.</div>';
                    results.hidden = false;
                    return;
                }

                results.innerHTML = registeredPatientMatches.map((patient, index) => {
                    const meta = [
                        patient.username ? `@${escapeHtml(patient.username)}` : '',
                        patient.usia ? `${escapeHtml(patient.usia)} tahun` : '',
                    ].filter(Boolean).join(' | ');

                    return `
                        <button type="button" class="patient-search-option" data-patient-index="${index}">
                            <strong>${escapeHtml(patient.name)}</strong>
                            ${meta ? `<span>${meta}</span>` : ''}
                        </button>
                    `;
                }).join('');
                results.hidden = false;
            }

            function selectRegisteredPatient(patient) {
                document.getElementById('registeredPatientUserId').value = patient.id || '';
                document.getElementById('patientNameInput').value = patient.name || '';
                document.getElementById('patientGenderInput').value = patient.jenis_kelamin || '';
                document.getElementById('patientAgeInput').value = patient.usia || '';
                document.getElementById('patientPhoneInput').value = patient.no_telp || '';
                document.getElementById('patientAddressInput').value = patient.alamat || '';

                const selectedHint = document.getElementById('selectedPatientHint');
                selectedHint.textContent = `Akun pasien dipilih: ${patient.name}`;
                selectedHint.hidden = false;
                hideRegisteredPatientResults();
            }

            function hideRegisteredPatientResults() {
                const results = document.getElementById('patientSearchResults');
                if (!results) return;
                results.hidden = true;
                results.innerHTML = '';
                registeredPatientMatches = [];
            }

            function formatPoliLabel(poli) {
                if (!poli) return 'Poli Umum';
                return poli.startsWith('Poli ') ? escapeHtml(poli) : `Poli ${escapeHtml(poli)}`;
            }

            bindNursePagination();
            renderAjaxPagination('nursePaginationSummary', 'nursePagination', initialNursePagination, 'pasien');
            loadData();
            loadDokter();

            window.addEventListener('realtime:data-changed', event => {
                if (!event.detail?.scopes?.includes('nurse-dashboard')) return;
                loadData(currentPatientPage);
            });
        </script>
    @endpush
</x-role-shell>
