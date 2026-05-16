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
@endphp

<x-role-shell title="Dashboard Pasien" page-title="Dashboard Pasien" active="dashboard">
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
            .patient-dashboard-stack {
                display: grid;
                gap: 16px;
            }
            .request-item {
                display: grid;
                gap: 6px;
                padding: 16px 0;
                border-bottom: 1px solid #d9e3df;
            }
            .request-item:last-child {
                border-bottom: 0;
            }
            .request-actions {
                display: flex;
                gap: 10px;
                flex-wrap: wrap;
                margin-top: 6px;
            }
            .records-grid {
                display: grid;
                gap: 16px;
            }
        </style>
    @endpush

    <div class="patient-dashboard-stack">
        <section class="surface-panel">
            <h2>Selamat datang, {{ auth()->user()->name ?? 'Pasien' }}</h2>
            <p class="muted">Lihat perkembangan kunjungan, keluhan terbaru, dan akses dokter dari satu tempat.</p>
        </section>

        <section class="metric-grid">
            <article class="stat-card">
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
            <article class="stat-card">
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
            <article class="stat-card">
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

        <div class="records-grid">
            <section class="surface-panel">
                <div class="section-heading">
                    <h2>Daftar Kunjungan</h2>
                </div>
                <div class="table-scroll">
                    <table>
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

            <section class="surface-panel">
                <div class="section-heading">
                    <h2>Riwayat Keluhan</h2>
                </div>
                <div class="table-scroll">
                    <table>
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

    <div id="popupAkses" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Permintaan Akses dari Dokter</h3>
                <button type="button" class="close-modal" onclick="closePopup()" aria-label="Tutup modal">&times;</button>
            </div>
            <p class="info-durasi">Akses yang disetujui akan aktif selama 30 menit.</p>
            <div id="popupAksesContent">
                <p class="empty-state">Memuat...</p>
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

                if (!requests?.length) {
                    popupContent.innerHTML = '<p class="empty-state">Tidak ada permintaan akses.</p>';
                    return;
                }

                popupContent.innerHTML = requests.map(request => `
                    <article class="request-item">
                        <p><strong>Dokter:</strong> ${escapeHtml(request.dokter?.name || '-')}</p>
                        <p><strong>Poli:</strong> ${escapeHtml(request.dokter?.poli || 'Umum')}</p>
                        <p><strong>Keluhan:</strong> ${escapeHtml((request.pasien?.keluhan || '-').slice(0, 50))}</p>
                        <p><strong>Tanggal:</strong> ${escapeHtml(new Date(request.created_at).toLocaleString('id-ID'))}</p>
                        <div class="request-actions">
                            <form method="POST" action="/akses/approve/${Number(request.id)}">
                                @csrf
                                <button type="submit" class="btn btn-approve" onclick="return confirm('Setujui akses ini? Akses akan aktif selama 30 menit.')">Setujui</button>
                            </form>
                            <form method="POST" action="/akses/deny/${Number(request.id)}">
                                @csrf
                                <button type="submit" class="btn btn-deny" onclick="return confirm('Tolak akses ini?')">Tolak</button>
                            </form>
                        </div>
                    </article>
                `).join('');
            }

            function updateBadges(count) {
                const notifBtn = document.getElementById('notifBtn');

                notifBtn.innerHTML = `
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <span>${count > 0 ? `Notifikasi (${count})` : 'Notifikasi'}</span>
                `;
            }

            function openPopup() {
                document.getElementById('popupAkses').style.display = 'flex';
                loadAksesRequests();
            }

            function closePopup() {
                document.getElementById('popupAkses').style.display = 'none';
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

            renderAjaxPagination('recordPaginationSummary', 'recordPagination', initialRecordPagination, 'kunjungan');
            renderAjaxPagination('complaintPaginationSummary', 'complaintPagination', initialComplaintPagination, 'keluhan');
            loadAksesRequests();
            refreshPasienSummary();
            setInterval(loadAksesRequests, 10000);
            setInterval(refreshPasienSummary, 10000);
        </script>
    @endpush
</x-role-shell>
