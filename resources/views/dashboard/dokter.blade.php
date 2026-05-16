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
            .doctor-summary-copy {
                display: grid;
                gap: 4px;
            }
            .doctor-queue {
                display: grid;
                gap: 16px;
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
            .queue-history {
                margin: 0;
                padding-left: 18px;
            }
            .record-modal-content {
                width: min(1000px, calc(100vw - 32px));
                max-width: none;
            }
            @media (max-width: 720px) {
                .patient-header {
                    align-items: flex-start;
                    flex-direction: column;
                }
            }
        </style>
    @endpush

    <div class="doctor-dashboard-stack">
        <section class="surface-panel section-heading">
            <div class="doctor-summary-copy">
                <h2>Selamat datang, dr. {{ auth()->user()->name ?? 'Dokter' }}</h2>
                <p class="muted">{{ auth()->user()->poli ?? 'Poli belum diatur' }}</p>
            </div>
        </section>

        <section class="metric-grid">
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
        </section>

        <section class="surface-panel">
            <div class="section-heading">
                <h2>Daftar Pasien Antrian</h2>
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
                            <span class="patient-name">{{ $pasien->nama_lengkap }}</span>
                            <div class="patient-badges">
                                <span class="badge-status status-{{ $pasien->status }}">
                                    {{ $pasien->status === 'menunggu' ? 'Menunggu' : ($pasien->status === 'diproses' ? 'Diproses' : 'Selesai') }}
                                </span>
                                @if($hasActiveAccess && $sisaWaktu)
                                    <span class="badge-timer">Sisa akses: {{ $sisaWaktu }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="patient-body">
                            <div class="info-grid">
                                <div class="info-item"><strong>Usia:</strong> {{ $pasien->usia }} tahun</div>
                                <div class="info-item"><strong>Tanggal kirim:</strong> {{ $pasien->created_at->format('d/m/Y H:i') }}</div>
                                <div class="info-item"><strong>Tensi:</strong> {{ $pasien->tekanan_darah ?: '-' }} | <strong>Suhu:</strong> {{ $pasien->suhu ?: '-' }}</div>
                            </div>
                            <div class="keluhan-box">
                                <h4>Keluhan Pasien</h4>
                                <p>{{ $pasien->keluhan }}</p>
                            </div>
                            <div class="keluhan-box">
                                <h4>Catatan Awal Perawat</h4>
                                <p>{{ $pasien->catatan_perawat ?: '-' }}</p>
                            </div>
                            <div class="riwayat-box">
                                <h4>Riwayat Kesehatan</h4>
                                <ul class="queue-history">
                                    @foreach(array_filter(array_slice(explode("\n", $pasien->keluhan), -5)) as $riwayat)
                                        <li>{{ $riwayat }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="action-buttons">
                                @if($hasActiveAccess)
                                    <a href="{{ route('rekam-medis.create', $pasien->id) }}" class="btn btn-green">Buat Rekam Medis</a>
                                    <button type="button" class="btn btn-primary" onclick='lihatSemuaRekamMedis({{ $pasien->id }}, @json($pasien->nama_lengkap))'>Lihat Semua Rekam Medis</button>
                                @elseif($akses && $akses->status === 'pending')
                                    <span class="badge-pending">Menunggu Persetujuan Pasien</span>
                                @elseif($isExpired)
                                    <button type="button" class="btn btn-warning" onclick='mintaAkses({{ $pasien->id }}, @json($pasien->nama_lengkap))'>Minta Akses Lagi</button>
                                @else
                                    <button type="button" class="btn btn-blue" onclick='mintaAkses({{ $pasien->id }}, @json($pasien->nama_lengkap))'>Minta Akses Rekam Medis</button>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="empty-state">Tidak ada pasien dalam antrian.</p>
                @endforelse
            </div>

            <div class="ajax-pagination-wrap">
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
            let currentDoctorQueuePage = initialDoctorQueuePagination.current_page || 1;

            function escapeHtml(value) {
                const div = document.createElement('div');
                div.textContent = value ?? '';
                return div.innerHTML;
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
                    let actions = '';

                    if (pasien.has_active_access) {
                        actions = `
                            <a href="/rekam-medis/create/${Number(pasien.id)}" class="btn btn-green">Buat Rekam Medis</a>
                            <button type="button" class="btn btn-primary" onclick='lihatSemuaRekamMedis(${Number(pasien.id)}, ${JSON.stringify(pasien.nama_lengkap)})'>Lihat Semua Rekam Medis</button>
                        `;
                    } else if (pasien.access_status === 'pending') {
                        actions = '<span class="badge-pending">Menunggu Persetujuan Pasien</span>';
                    } else if (!pasien.patient_has_account) {
                        actions = '<span class="badge-pending">Pasien belum memiliki akun</span>';
                    } else {
                        actions = `<button type="button" class="btn btn-blue" onclick='mintaAkses(${Number(pasien.id)}, ${JSON.stringify(pasien.nama_lengkap)})'>Minta Akses Rekam Medis</button>`;
                    }

                    return `
                        <article class="patient-card">
                            <div class="patient-header">
                                <span class="patient-name">${escapeHtml(pasien.nama_lengkap)}</span>
                                <div class="patient-badges">
                                    <span class="badge-status status-${escapeHtml(pasien.status)}">${pasien.status === 'menunggu' ? 'Menunggu' : (pasien.status === 'diproses' ? 'Diproses' : 'Selesai')}</span>
                                </div>
                            </div>
                            <div class="patient-body">
                                <div class="info-grid">
                                    <div class="info-item"><strong>Usia:</strong> ${escapeHtml(pasien.usia)} tahun</div>
                                    <div class="info-item"><strong>Tanggal kirim:</strong> ${escapeHtml(new Date(pasien.created_at).toLocaleString('id-ID'))}</div>
                                    <div class="info-item"><strong>Tensi:</strong> ${escapeHtml(pasien.tekanan_darah || '-')} | <strong>Suhu:</strong> ${escapeHtml(pasien.suhu || '-')}</div>
                                </div>
                                <div class="keluhan-box"><h4>Keluhan Pasien</h4><p>${escapeHtml(pasien.keluhan || '-')}</p></div>
                                <div class="keluhan-box"><h4>Catatan Awal Perawat</h4><p>${escapeHtml(pasien.catatan_perawat || '-')}</p></div>
                                <div class="action-buttons">${actions}</div>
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
            }

            function mintaAkses(pasienId, namaPasien) {
                if (!pasienId || !confirm(`Kirim permintaan akses ke rekam medis pasien "${namaPasien}"?`)) {
                    return;
                }

                fetch('{{ url("/akses/request") }}', {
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
                        fetchDoctorQueue().catch(error => console.error(error));
                    })
                    .catch(error => {
                        console.error(error);
                        alert('Gagal mengirim permintaan akses.');
                    });
            }

            function lihatSemuaRekamMedis(pasienId, namaPasien) {
                const modal = document.getElementById('semuaRekamModal');
                const modalTitle = document.getElementById('semuaModalTitle');
                const modalBody = document.getElementById('semuaModalBody');

                modalTitle.textContent = `Semua Riwayat Rekam Medis - ${namaPasien}`;
                modal.style.display = 'flex';
                modalBody.innerHTML = '<p class="empty-state">Memuat data...</p>';

                fetch(`/api/rekam-medis/semua/${pasienId}`)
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
                    })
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
                        document.getElementById('doctorTotalRekamMedis').textContent = data.totalRekamMedis ?? 0;
                    })
                    .catch(error => console.error('Gagal memuat ringkasan dokter:', error));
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
            setInterval(() => {
                refreshDoctorSummary();
                fetchDoctorQueue().catch(error => console.error(error));
            }, 10000);
        </script>
    @endpush
</x-role-shell>
