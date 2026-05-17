@php
    $doctorQueuePagination = [
        'current_page' => $antrianPasien->currentPage(),
        'last_page' => $antrianPasien->lastPage(),
        'per_page' => $antrianPasien->perPage(),
        'total' => $antrianPasien->total(),
        'from' => $antrianPasien->firstItem(),
        'to' => $antrianPasien->lastItem(),
    ];
@endphp

<x-role-shell title="Dashboard Dokter" page-title="Dashboard Dokter" active="dashboard">
    @push('styles')
        <style>
            .doctor-dashboard-stack {
                display: grid;
                gap: 16px;
            }
            .doctor-toolbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 18px;
                flex-wrap: wrap;
            }
            .doctor-summary-copy {
                display: grid;
                gap: 8px;
            }
            .doctor-summary-copy h2 {
                margin-bottom: 0;
            }
            .doctor-summary-copy p {
                margin: 0;
            }
            .doctor-summary-kicker,
            .doctor-list-heading-copy p,
            .doctor-clinical-item span,
            .doctor-note-card span,
            .doctor-history-card span {
                color: #60716e;
                font-size: 0.78rem;
                font-weight: 700;
                text-transform: uppercase;
            }
            .doctor-summary-meta {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }
            .doctor-meta-pill,
            .doctor-list-count {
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
            .doctor-metric-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
            .doctor-list-panel {
                overflow: hidden;
                padding: 0;
            }
            .doctor-list-heading {
                margin-bottom: 0;
                padding: 20px 20px 18px;
                border-bottom: 1px solid #d9e3df;
            }
            .doctor-list-heading-copy {
                display: grid;
                gap: 3px;
            }
            .doctor-list-heading-copy p,
            .doctor-list-heading-copy h2 {
                margin: 0;
            }
            .doctor-queue {
                display: grid;
                gap: 16px;
                padding: 20px;
            }
            .patient-card {
                overflow: hidden;
            }
            .patient-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                flex-wrap: wrap;
            }
            .doctor-patient-heading {
                min-width: 0;
                display: flex;
                align-items: center;
                gap: 12px;
            }
            .doctor-patient-avatar {
                width: 42px;
                height: 42px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex: 0 0 42px;
                border-radius: 999px;
                background: #0f766e;
                color: #fff;
                font-weight: 700;
            }
            .doctor-patient-copy {
                min-width: 0;
                display: grid;
                gap: 3px;
            }
            .doctor-patient-copy small {
                color: #60716e;
            }
            .patient-badges {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }
            .patient-name {
                font-weight: 700;
            }
            .patient-body {
                display: grid;
                gap: 16px;
            }
            .doctor-clinical-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
            }
            .doctor-clinical-item {
                min-height: 72px;
                display: grid;
                align-content: center;
                gap: 5px;
                padding: 14px;
                border-radius: 8px;
                background: #f7f9f8;
            }
            .doctor-clinical-item strong {
                min-width: 0;
                overflow-wrap: anywhere;
            }
            .doctor-note-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }
            .doctor-note-card,
            .doctor-history-card {
                display: grid;
                gap: 8px;
                padding: 16px;
                border: 1px solid #d9e3df;
                border-radius: 8px;
                background: #fff;
            }
            .doctor-note-card p {
                margin: 0;
                line-height: 1.55;
                white-space: pre-line;
            }
            .doctor-history-card {
                background: #f8fbfa;
            }
            .queue-history {
                margin: 0;
                padding-left: 18px;
            }
            .doctor-card-footer {
                display: flex;
                gap: 10px;
                flex-wrap: wrap;
                padding-top: 16px;
                border-top: 1px solid #d9e3df;
            }
            .doctor-list-footer {
                margin-top: 0;
                padding: 0 20px 18px;
            }
            .record-modal-content {
                width: min(1000px, calc(100vw - 32px));
                max-width: none;
            }
            @media (max-width: 1080px) {
                .doctor-metric-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }
            @media (max-width: 720px) {
                .patient-header {
                    align-items: flex-start;
                    flex-direction: column;
                }
                .doctor-clinical-grid,
                .doctor-note-grid {
                    grid-template-columns: 1fr;
                }
            }
            @media (max-width: 640px) {
                .doctor-metric-grid {
                    grid-template-columns: 1fr;
                }
                .doctor-card-footer .btn {
                    width: 100%;
                }
            }
        </style>
    @endpush

    <div class="doctor-dashboard-stack">
        <section class="surface-panel doctor-toolbar">
            <div class="doctor-summary-copy">
                <p class="doctor-summary-kicker">Ringkasan Praktik</p>
                <h2>Selamat datang, dr. {{ auth()->user()->name ?? 'Dokter' }}</h2>
                <div class="doctor-summary-meta">
                    <span class="doctor-meta-pill">{{ auth()->user()->poli ?? 'Poli belum diatur' }}</span>
                    <span class="doctor-meta-pill" id="doctorQueueMetaCount">{{ $totalAntrian ?? 0 }} pasien dalam antrean</span>
                </div>
            </div>
        </section>

        <section class="metric-grid doctor-metric-grid">
            <article class="stat-card">
                <div class="stat-card-copy">
                    <strong class="stat-number" id="doctorTotalPasien">{{ $totalPasien ?? 0 }}</strong>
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
                    <strong class="stat-number" id="doctorTotalAntrian">{{ $totalAntrian ?? 0 }}</strong>
                    <span class="stat-label">Pasien Antrian</span>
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
                    <strong class="stat-number" id="doctorTotalRekamMedis">{{ $totalRekamMedis ?? 0 }}</strong>
                    <span class="stat-label">Rekam Medis Dibuat</span>
                </div>
                <span class="icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"></path>
                        <path d="M14 2v6h6"></path>
                        <path d="M16 13H8"></path>
                        <path d="M16 17H8"></path>
                        <path d="M10 9H8"></path>
                    </svg>
                </span>
            </article>
            <article class="stat-card">
                <div class="stat-card-copy">
                    <strong class="stat-number" id="doctorTotalAksesAktif">{{ $totalAksesAktif ?? 0 }}</strong>
                    <span class="stat-label">Akses Aktif</span>
                </div>
                <span class="icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="10" rx="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </span>
            </article>
        </section>

        <section class="surface-panel doctor-list-panel">
            <div class="section-heading doctor-list-heading">
                <div class="doctor-list-heading-copy">
                    <p>Pasien Masuk</p>
                    <h2>Daftar Pasien Antrian</h2>
                </div>
                <span class="doctor-list-count" id="doctorQueueCount">{{ $antrianPasien->total() }} pasien</span>
            </div>

            <div class="doctor-queue" id="doctorQueueList">
                @forelse($antrianPasien as $pasien)
                    @php
                        $akses = \App\Models\AksesRekamMedis::where('dokter_id', auth()->id())
                            ->where('pasien_id', $pasien->id)
                            ->first();
                        $isExpired = $akses && $akses->expired_at && \Carbon\Carbon::now()->greaterThan($akses->expired_at);
                        $hasActiveAccess = $akses && $akses->status === 'approved' && ! $isExpired;
                        $sisaWaktu = '';

                        if ($hasActiveAccess && $akses->expired_at) {
                            $diff = \Carbon\Carbon::now()->diff($akses->expired_at);
                            $sisaWaktu = $diff->h > 0
                                ? $diff->h.' jam '.$diff->i.' menit'
                                : $diff->i.' menit';
                        }
                    @endphp
                    <article class="patient-card">
                        <div class="patient-header">
                            <div class="doctor-patient-heading">
                                <span class="doctor-patient-avatar" aria-hidden="true">{{ strtoupper(substr($pasien->nama_lengkap ?: 'P', 0, 1)) }}</span>
                                <span class="doctor-patient-copy">
                                    <span class="patient-name">{{ $pasien->nama_lengkap }}</span>
                                    <small>Dikirim {{ $pasien->created_at->format('d/m/Y H:i') }}</small>
                                </span>
                            </div>
                            <div class="patient-badges">
                                <span class="badge-status status-{{ $pasien->status }}">
                                    {{ $pasien->status === 'menunggu' ? 'Menunggu' : ($pasien->status === 'diproses' ? 'Diproses' : 'Selesai') }}
                                </span>
                                @if($hasActiveAccess && $sisaWaktu)
                                    <span class="badge-timer">Sisa akses: {{ $sisaWaktu }}</span>
                                @endif
                                @if(! $pasien->user_id)
                                    <span class="badge-pending">Belum punya akun</span>
                                @endif
                            </div>
                        </div>
                        <div class="patient-body">
                            <div class="doctor-clinical-grid">
                                <div class="doctor-clinical-item">
                                    <span>Usia</span>
                                    <strong>{{ $pasien->usia }} tahun</strong>
                                </div>
                                <div class="doctor-clinical-item">
                                    <span>Tekanan Darah</span>
                                    <strong>{{ $pasien->tekanan_darah ?: '-' }}</strong>
                                </div>
                                <div class="doctor-clinical-item">
                                    <span>Suhu</span>
                                    <strong>{{ $pasien->suhu ?: '-' }}</strong>
                                </div>
                            </div>
                            <div class="doctor-note-grid">
                                <div class="doctor-note-card">
                                    <span>Keluhan Pasien</span>
                                    <p>{{ $pasien->keluhan ?: '-' }}</p>
                                </div>
                                <div class="doctor-note-card">
                                    <span>Catatan Awal Perawat</span>
                                    <p>{{ $pasien->catatan_perawat ?: '-' }}</p>
                                </div>
                            </div>
                            <div class="doctor-history-card">
                                <span>Riwayat Kesehatan</span>
                                <ul class="queue-history">
                                    @forelse(array_filter(array_slice(explode("\n", $pasien->keluhan), -5)) as $riwayat)
                                        <li>{{ $riwayat }}</li>
                                    @empty
                                        <li>-</li>
                                    @endforelse
                                </ul>
                            </div>
                            <div class="doctor-card-footer">
                                @if($hasActiveAccess)
                                    <a href="{{ route('rekam-medis.create', $pasien->id) }}" class="btn btn-green">Buat Rekam Medis</a>
                                    <button type="button" class="btn btn-primary" onclick='lihatSemuaRekamMedis({{ $pasien->id }}, @json($pasien->nama_lengkap), this)'>Lihat Semua Rekam Medis</button>
                                @elseif($akses && $akses->status === 'pending')
                                    <span class="badge-pending">Menunggu Persetujuan Pasien</span>
                                @elseif($isExpired)
                                    <button type="button" class="btn btn-warning" onclick='mintaAkses({{ $pasien->id }}, @json($pasien->nama_lengkap), this)'>Minta Akses Lagi</button>
                                @elseif(! $pasien->user_id)
                                    <span class="badge-pending">Pasien belum memiliki akun</span>
                                @else
                                    <button type="button" class="btn btn-blue" onclick='mintaAkses({{ $pasien->id }}, @json($pasien->nama_lengkap), this)'>Minta Akses Rekam Medis</button>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="empty-state">Tidak ada pasien dalam antrian.</p>
                @endforelse
            </div>

            <div class="ajax-pagination-wrap doctor-list-footer">
                <p class="ajax-pagination-summary" id="doctorQueuePaginationSummary"></p>
                <div class="ajax-pagination" id="doctorQueuePagination"></div>
            </div>
        </section>
    </div>

    <div id="semuaRekamModal" class="modal">
        <div class="modal-content record-modal-content">
            <div class="modal-header">
                <h3 id="semuaModalTitle">Semua Riwayat Rekam Medis Pasien</h3>
                <button type="button" class="close-modal" onclick="closeSemuaModal()" aria-label="Tutup modal">&times;</button>
            </div>
            <div id="semuaModalBody"><p>Memuat data...</p></div>
        </div>
    </div>

    @push('scripts')
        <script>
            const initialDoctorQueuePagination = @json($doctorQueuePagination);
            const initialDoctorNextAccessExpiry = @json($nextAccessExpiry?->toISOString());
            let currentDoctorQueuePage = initialDoctorQueuePagination.current_page || 1;
            let doctorAccessRefreshTimer;

            function escapeHtml(value) {
                const div = document.createElement('div');
                div.textContent = value ?? '';
                return div.innerHTML;
            }

            function doctorQueueStatusLabel(status) {
                return status === 'selesai' ? 'Selesai' : (status === 'diproses' ? 'Diproses' : 'Menunggu');
            }

            function doctorPatientInitial(name) {
                return String(name || 'P').trim().charAt(0).toUpperCase() || 'P';
            }

            function doctorQueueTimestamp(value) {
                if (!value) return '-';

                return new Date(value).toLocaleString('id-ID', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                });
            }

            function doctorAccessTimer(expiresAt) {
                if (!expiresAt) return '';

                const remainingMinutes = Math.max(Math.floor((new Date(expiresAt) - new Date()) / 60000), 0);

                if (!remainingMinutes) {
                    return '';
                }

                const hours = Math.floor(remainingMinutes / 60);
                const minutes = remainingMinutes % 60;

                return hours > 0
                    ? `${hours} jam ${minutes} menit`
                    : `${minutes} menit`;
            }

            function doctorHistoryItems(complaint) {
                return String(complaint || '')
                    .split('\n')
                    .filter(Boolean)
                    .slice(-5);
            }

            function paginationPages(currentPage, lastPage) {
                if (lastPage <= 7) {
                    return Array.from({ length: lastPage }, (_, index) => index + 1);
                }

                const pages = [1];

                if (currentPage > 3) pages.push('...');
                for (let page = Math.max(2, currentPage - 1); page <= Math.min(lastPage - 1, currentPage + 1); page++) {
                    pages.push(page);
                }
                if (currentPage < lastPage - 2) pages.push('...');
                pages.push(lastPage);

                return pages;
            }

            function renderAjaxPagination(summaryId, paginationId, pagination, noun) {
                const summary = document.getElementById(summaryId);
                const paginationContainer = document.getElementById(paginationId);
                const from = pagination.from ?? 0;
                const to = pagination.to ?? 0;

                summary.textContent = `Menampilkan ${from}-${to} dari ${pagination.total} ${noun}`;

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

            function renderDoctorQueue(queue) {
                const container = document.getElementById('doctorQueueList');

                if (!queue.length) {
                    container.innerHTML = '<p class="empty-state">Tidak ada pasien dalam antrian.</p>';
                    return;
                }

                container.innerHTML = queue.map(pasien => {
                    const accessTimer = pasien.has_active_access ? doctorAccessTimer(pasien.access_expires_at) : '';
                    const historyItems = doctorHistoryItems(pasien.keluhan);
                    let actions = '';

                    if (pasien.has_active_access) {
                        actions = `
                            <a href="/rekam-medis/create/${Number(pasien.id)}" class="btn btn-green">Buat Rekam Medis</a>
                            <button type="button" class="btn btn-primary" onclick='lihatSemuaRekamMedis(${Number(pasien.id)}, ${JSON.stringify(pasien.nama_lengkap)}, this)'>Lihat Semua Rekam Medis</button>
                        `;
                    } else if (pasien.access_status === 'pending') {
                        actions = '<span class="badge-pending">Menunggu Persetujuan Pasien</span>';
                    } else if (!pasien.patient_has_account) {
                        actions = '<span class="badge-pending">Pasien belum memiliki akun</span>';
                    } else if (pasien.access_status === 'approved' && pasien.access_expires_at) {
                        actions = `<button type="button" class="btn btn-warning" onclick='mintaAkses(${Number(pasien.id)}, ${JSON.stringify(pasien.nama_lengkap)}, this)'>Minta Akses Lagi</button>`;
                    } else {
                        actions = `<button type="button" class="btn btn-blue" onclick='mintaAkses(${Number(pasien.id)}, ${JSON.stringify(pasien.nama_lengkap)}, this)'>Minta Akses Rekam Medis</button>`;
                    }

                    return `
                        <article class="patient-card">
                            <div class="patient-header">
                                <div class="doctor-patient-heading">
                                    <span class="doctor-patient-avatar" aria-hidden="true">${escapeHtml(doctorPatientInitial(pasien.nama_lengkap))}</span>
                                    <span class="doctor-patient-copy">
                                        <span class="patient-name">${escapeHtml(pasien.nama_lengkap)}</span>
                                        <small>Dikirim ${escapeHtml(doctorQueueTimestamp(pasien.created_at))}</small>
                                    </span>
                                </div>
                                <div class="patient-badges">
                                    <span class="badge-status status-${escapeHtml(pasien.status)}">${doctorQueueStatusLabel(pasien.status)}</span>
                                    ${accessTimer ? `<span class="badge-timer">Sisa akses: ${escapeHtml(accessTimer)}</span>` : ''}
                                    ${!pasien.patient_has_account ? '<span class="badge-pending">Belum punya akun</span>' : ''}
                                </div>
                            </div>
                            <div class="patient-body">
                                <div class="doctor-clinical-grid">
                                    <div class="doctor-clinical-item">
                                        <span>Usia</span>
                                        <strong>${escapeHtml(pasien.usia)} tahun</strong>
                                    </div>
                                    <div class="doctor-clinical-item">
                                        <span>Tekanan Darah</span>
                                        <strong>${escapeHtml(pasien.tekanan_darah || '-')}</strong>
                                    </div>
                                    <div class="doctor-clinical-item">
                                        <span>Suhu</span>
                                        <strong>${escapeHtml(pasien.suhu || '-')}</strong>
                                    </div>
                                </div>
                                <div class="doctor-note-grid">
                                    <div class="doctor-note-card">
                                        <span>Keluhan Pasien</span>
                                        <p>${escapeHtml(pasien.keluhan || '-')}</p>
                                    </div>
                                    <div class="doctor-note-card">
                                        <span>Catatan Awal Perawat</span>
                                        <p>${escapeHtml(pasien.catatan_perawat || '-')}</p>
                                    </div>
                                </div>
                                <div class="doctor-history-card">
                                    <span>Riwayat Kesehatan</span>
                                    <ul class="queue-history">
                                        ${historyItems.length
                                            ? historyItems.map(item => `<li>${escapeHtml(item)}</li>`).join('')
                                            : '<li>-</li>'}
                                    </ul>
                                </div>
                                <div class="doctor-card-footer">${actions}</div>
                            </div>
                        </article>
                    `;
                }).join('');
            }

            async function fetchDoctorQueue(page = currentDoctorQueuePage) {
                const response = await fetch(`/api/dashboard/dokter/queue?page=${page}`, {
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) {
                    throw new Error('Gagal memuat antrean pasien.');
                }

                const payload = await response.json();
                currentDoctorQueuePage = payload.pagination.current_page;
                renderDoctorQueue(payload.data || []);
                renderAjaxPagination('doctorQueuePaginationSummary', 'doctorQueuePagination', payload.pagination, 'pasien');
                document.getElementById('doctorQueueCount').textContent = `${payload.pagination.total ?? 0} pasien`;
            }

            function mintaAkses(pasienId, namaPasien, button) {
                if (!pasienId || !confirm(`Kirim permintaan akses ke rekam medis pasien "${namaPasien}"?`)) {
                    return;
                }

                const request = () => fetch('{{ url("/akses/request") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ pasien_id: pasienId }),
                })
                    .then(response => response.json())
                    .then(data => {
                        alert(data.message || 'Permintaan akses telah dikirim ke pasien.');
                        return fetchDoctorQueue().catch(error => console.error(error));
                    });

                (window.AppLoading
                    ? window.AppLoading.run(button, request, {
                        label: 'Mengirim...',
                        message: 'Mengirim permintaan akses...',
                    })
                    : request())
                    .catch(error => {
                        console.error(error);
                        alert('Gagal mengirim permintaan akses.');
                    });
            }

            function lihatSemuaRekamMedis(pasienId, namaPasien, button) {
                const modal = document.getElementById('semuaRekamModal');
                const modalTitle = document.getElementById('semuaModalTitle');
                const modalBody = document.getElementById('semuaModalBody');

                modalTitle.textContent = `Semua Riwayat Rekam Medis - ${namaPasien}`;
                modal.style.display = 'flex';
                modalBody.innerHTML = '<p class="empty-state">Memuat data...</p>';

                const request = () => fetch(`/api/rekam-medis/semua/${pasienId}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Gagal memuat data rekam medis.');
                        return response.json();
                    })
                    .then(data => {
                        if (!data?.length) {
                            modalBody.innerHTML = '<p class="empty-state">Belum ada rekam medis untuk pasien ini.</p>';
                            return;
                        }

                        modalBody.innerHTML = `
                            <div class="table-scroll">
                                <table class="rekam-table">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Diagnosa</th>
                                            <th>Obat</th>
                                            <th>Rumah Sakit</th>
                                            <th>Dokter</th>
                                            <th>Foto Rontgen</th>
                                            <th>Hasil Lab</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${data.map(record => `
                                            <tr>
                                                <td>${escapeHtml(record.tanggal_pemeriksaan ? new Date(record.tanggal_pemeriksaan).toLocaleDateString('id-ID') : '-')}</td>
                                                <td>${escapeHtml(record.diagnosa || '-')}</td>
                                                <td>${escapeHtml(record.obat || '-')}</td>
                                                <td>${escapeHtml(record.rumah_sakit || '-')}</td>
                                                <td>${escapeHtml(record.dokter || '-')}</td>
                                                <td>${record.foto_rontgen_url ? `<a href="${escapeHtml(record.foto_rontgen_url)}" target="_blank" rel="noopener" class="btn btn-link">Lihat</a>` : '-'}</td>
                                                <td>${record.hasil_lab_url ? `<a href="${escapeHtml(record.hasil_lab_url)}" target="_blank" rel="noopener" class="btn btn-link">Lihat</a>` : '-'}</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                            <div class="inline-actions">
                                <button type="button" class="btn btn-secondary" onclick="closeSemuaModal()">Tutup</button>
                            </div>
                        `;
                    });

                (window.AppLoading
                    ? window.AppLoading.run(button, request, {
                        label: 'Memuat...',
                        message: 'Memuat riwayat rekam medis...',
                    })
                    : request())
                    .catch(error => {
                        console.error(error);
                        modalBody.innerHTML = '<p class="empty-state">Gagal memuat data.</p>';
                    });
            }

            function closeSemuaModal() {
                document.getElementById('semuaRekamModal').style.display = 'none';
            }

            function refreshDoctorSummary() {
                fetch('/api/dashboard/dokter')
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('doctorTotalPasien').textContent = data.totalPasien ?? 0;
                        document.getElementById('doctorTotalAntrian').textContent = data.totalAntrian ?? 0;
                        document.getElementById('doctorTotalRekamMedis').textContent = data.totalRekamMedis ?? 0;
                        document.getElementById('doctorTotalAksesAktif').textContent = data.totalAksesAktif ?? 0;
                        document.getElementById('doctorQueueMetaCount').textContent = `${data.totalAntrian ?? 0} pasien dalam antrean`;
                        scheduleDoctorAccessRefresh(data.nextAccessExpiry);
                    })
                    .catch(error => console.error('Gagal memuat ringkasan dokter:', error));
            }

            function scheduleDoctorAccessRefresh(expiresAt) {
                window.clearTimeout(doctorAccessRefreshTimer);

                if (!expiresAt) {
                    return;
                }

                const delay = new Date(expiresAt).getTime() - Date.now() + 1000;

                if (delay <= 0) {
                    refreshDoctorSummary();
                    fetchDoctorQueue(currentDoctorQueuePage).catch(error => console.error(error));
                    return;
                }

                doctorAccessRefreshTimer = window.setTimeout(() => {
                    refreshDoctorSummary();
                    fetchDoctorQueue(currentDoctorQueuePage).catch(error => console.error(error));
                }, delay);
            }

            document.getElementById('doctorQueuePagination').addEventListener('click', event => {
                const button = event.target.closest('[data-page]');

                if (!button || button.disabled) {
                    return;
                }

                fetchDoctorQueue(Number(button.dataset.page)).catch(error => console.error(error));
            });

            window.addEventListener('click', event => {
                const modal = document.getElementById('semuaRekamModal');

                if (event.target === modal) {
                    closeSemuaModal();
                }
            });

            renderAjaxPagination('doctorQueuePaginationSummary', 'doctorQueuePagination', initialDoctorQueuePagination, 'pasien');
            scheduleDoctorAccessRefresh(initialDoctorNextAccessExpiry);

            window.addEventListener('realtime:data-changed', event => {
                if (!event.detail?.scopes?.includes('doctor-dashboard')) return;
                refreshDoctorSummary();
                fetchDoctorQueue(currentDoctorQueuePage).catch(error => console.error(error));
            });
        </script>
    @endpush
</x-role-shell>
