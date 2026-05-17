<x-role-shell title="Rekam Medis Saya" page-title="Rekam Medis Saya" active="my-records">
    @php
        $recordPagination = [
            'current_page' => $rekamMedis->currentPage(),
            'last_page' => $rekamMedis->lastPage(),
            'per_page' => $rekamMedis->perPage(),
            'total' => $rekamMedis->total(),
            'from' => $rekamMedis->firstItem(),
            'to' => $rekamMedis->lastItem(),
        ];
    @endphp

    <div class="records-page-stack">
        <section class="metric-grid records-summary-metrics" aria-label="Ringkasan rekam medis">
            <article class="stat-card">
                <div class="stat-card-copy">
                    <strong class="stat-number" id="myRecordsTotalMetric">{{ $rekamMedis->total() }}</strong>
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
                    <strong class="stat-number" id="myRecordsLatestDateMetric">{{ $latestRecord?->tanggal_pemeriksaan?->format('d/m/Y') ?? '-' }}</strong>
                    <span class="stat-label">Kunjungan Terbaru</span>
                </div>
                <span class="icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M8 2v4"></path>
                        <path d="M16 2v4"></path>
                        <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                        <path d="M3 10h18"></path>
                    </svg>
                </span>
            </article>
            <article class="stat-card">
                <div class="stat-card-copy">
                    <strong class="stat-number" id="myRecordsLatestDoctorMetric">{{ $latestRecord?->dokter?->name ?? '-' }}</strong>
                    <span class="stat-label">Dokter Terakhir</span>
                </div>
                <span class="icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M4 21a8 8 0 0 1 16 0"></path>
                    </svg>
                </span>
            </article>
        </section>

        <div class="medical-records-grid">
            <section class="surface-panel medical-records-list">
                <h2>Riwayat kunjungan</h2>
                <div class="compact-list" id="myRecordsList">
                    @forelse($rekamMedis as $rm)
                        <article class="compact-list-item">
                            <div class="record-meta">
                                <strong>{{ \Carbon\Carbon::parse($rm->tanggal_pemeriksaan)->format('d F Y') }}</strong>
                                <span class="muted">{{ $rm->rumah_sakit }}</span>
                                <span class="muted">dr. {{ $rm->dokter->name ?? '-' }}</span>
                            </div>
                            <a href="{{ route('rekam-medis.show', $rm->id) }}" class="btn btn-primary btn-sm">Detail</a>
                        </article>
                    @empty
                        <p class="muted">Belum ada rekam medis untuk Anda.</p>
                    @endforelse
                </div>
                <div class="ajax-pagination-wrap">
                    <p class="ajax-pagination-summary" id="myRecordsPaginationSummary"></p>
                    <div class="ajax-pagination" id="myRecordsPagination"></div>
                </div>
            </section>

            <aside class="surface-panel">
                <h3>Ringkasan</h3>
                <div class="summary-list">
                    <div>
                        <span class="muted">Total kunjungan</span>
                        <strong id="myRecordsTotalSummary">{{ $rekamMedis->total() }}</strong>
                    </div>
                    <div>
                        <span class="muted">Kunjungan terbaru</span>
                        <strong id="myRecordsLatestDateSummary">{{ $latestRecord?->tanggal_pemeriksaan?->format('d/m/Y') ?? '-' }}</strong>
                    </div>
                    <div>
                        <span class="muted">Rumah sakit terakhir</span>
                        <strong id="myRecordsLatestHospitalSummary">{{ $latestRecord?->rumah_sakit ?? '-' }}</strong>
                    </div>
                    <div>
                        <span class="muted">Langkah cepat</span>
                        <a href="{{ route('keluhan.create') }}">Buat keluhan baru</a>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            const initialMyRecordsPagination = @json($recordPagination);
            let currentMyRecordsPage = initialMyRecordsPagination.current_page || 1;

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

            function renderMyRecordsPagination(pagination) {
                const summary = document.getElementById('myRecordsPaginationSummary');
                const paginationContainer = document.getElementById('myRecordsPagination');
                summary.textContent = `Menampilkan ${pagination.from ?? 0}-${pagination.to ?? 0} dari ${pagination.total} kunjungan`;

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

            function renderMyRecords(records) {
                const list = document.getElementById('myRecordsList');
                list.innerHTML = records.length
                    ? records.map(record => `
                        <article class="compact-list-item">
                            <div class="record-meta">
                                <strong>${escapeHtml(record.tanggal_pemeriksaan_label || '-')}</strong>
                                <span class="muted">${escapeHtml(record.rumah_sakit || '-')}</span>
                                <span class="muted">dr. ${escapeHtml(record.dokter || '-')}</span>
                            </div>
                            <a href="/rekam-medis/${Number(record.id)}" class="btn btn-primary btn-sm">Detail</a>
                        </article>
                    `).join('')
                    : '<p class="muted">Belum ada rekam medis untuk Anda.</p>';
            }

            function updateMyRecordsSummary(summary = {}) {
                document.getElementById('myRecordsTotalMetric').textContent = summary.total ?? 0;
                document.getElementById('myRecordsLatestDateMetric').textContent = summary.latest_date ?? '-';
                document.getElementById('myRecordsLatestDoctorMetric').textContent = summary.latest_doctor ?? '-';
                document.getElementById('myRecordsTotalSummary').textContent = summary.total ?? 0;
                document.getElementById('myRecordsLatestDateSummary').textContent = summary.latest_date ?? '-';
                document.getElementById('myRecordsLatestHospitalSummary').textContent = summary.latest_hospital ?? '-';
            }

            async function fetchMyRecords(page = currentMyRecordsPage) {
                const response = await fetch(`/rekam-medis-saya?page=${page}`, {
                    headers: { Accept: 'application/json' },
                });
                if (!response.ok) throw new Error('Gagal memuat riwayat kunjungan.');

                const payload = await response.json();
                currentMyRecordsPage = payload.pagination.current_page;
                renderMyRecords(payload.data || []);
                renderMyRecordsPagination(payload.pagination);
                updateMyRecordsSummary(payload.summary || {});

                const nextUrl = new URL(window.location.href);
                nextUrl.searchParams.set('page', currentMyRecordsPage);
                window.history.replaceState({}, '', nextUrl);
            }

            document.getElementById('myRecordsPagination').addEventListener('click', event => {
                const button = event.target.closest('[data-page]');
                if (!button || button.disabled) return;
                fetchMyRecords(Number(button.dataset.page)).catch(error => console.error(error));
            });

            renderMyRecordsPagination(initialMyRecordsPagination);

            window.addEventListener('realtime:data-changed', event => {
                if (!event.detail?.scopes?.includes('patient-records')) return;
                fetchMyRecords(currentMyRecordsPage).catch(error => console.error(error));
            });
        </script>
    @endpush
</x-role-shell>
