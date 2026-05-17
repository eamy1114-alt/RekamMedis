<x-role-shell title="Rekam Medis Saya" page-title="Rekam Medis Saya" active="doctor-records">
    @push('styles')
        <style>
            .doctor-records-stack {
                display: grid;
                gap: 16px;
            }
            .doctor-records-hero {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 18px;
                flex-wrap: wrap;
            }
            .doctor-records-hero-copy {
                display: grid;
                gap: 8px;
            }
            .doctor-records-hero-copy p,
            .doctor-records-heading-copy p,
            .doctor-record-kicker {
                margin: 0;
                color: #60716e;
                font-size: 0.78rem;
                font-weight: 700;
                text-transform: uppercase;
            }
            .doctor-records-hero-copy h2,
            .doctor-records-heading-copy h2 {
                margin: 0;
            }
            .doctor-records-meta {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }
            .doctor-records-pill,
            .doctor-records-count {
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
            .doctor-records-metrics {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
            .doctor-records-grid {
                display: grid;
                grid-template-columns: minmax(0, 1.5fr) minmax(280px, 0.65fr);
                gap: 16px;
                align-items: start;
            }
            .doctor-records-panel {
                overflow: hidden;
                padding: 0;
            }
            .doctor-records-heading {
                margin-bottom: 0;
                padding: 20px 20px 18px;
                border-bottom: 1px solid #d9e3df;
            }
            .doctor-records-heading-copy {
                display: grid;
                gap: 3px;
            }
            .doctor-record-list {
                display: grid;
                gap: 12px;
                padding: 20px;
            }
            .doctor-record-item {
                display: grid;
                grid-template-columns: 48px minmax(0, 1fr) auto;
                gap: 14px;
                align-items: center;
                padding: 16px;
                border: 1px solid #d9e3df;
                border-radius: 8px;
                background: #fff;
            }
            .doctor-record-avatar {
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
            .doctor-record-main {
                min-width: 0;
                display: grid;
                gap: 8px;
            }
            .doctor-record-topline {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 12px;
                flex-wrap: wrap;
            }
            .doctor-record-patient {
                display: grid;
                gap: 3px;
            }
            .doctor-record-patient strong {
                color: #17312f;
            }
            .doctor-record-meta {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }
            .doctor-record-meta span {
                min-height: 28px;
                display: inline-flex;
                align-items: center;
                padding: 0 10px;
                border: 1px solid #d9e3df;
                border-radius: 999px;
                background: #f7f9f8;
                color: #17312f;
                font-size: 0.78rem;
                font-weight: 600;
            }
            .doctor-record-summary {
                display: grid;
                gap: 12px;
            }
            .doctor-record-summary .surface-panel {
                padding: 20px;
            }
            .doctor-record-summary h3 {
                margin-bottom: 16px;
            }
            .doctor-record-latest {
                display: grid;
                gap: 10px;
                padding: 16px;
                border: 1px solid #d9e3df;
                border-radius: 8px;
                background: #f8fbfa;
            }
            .doctor-record-latest strong {
                color: #17312f;
            }
            .doctor-record-latest p {
                margin: 0;
            }
            @media (max-width: 1080px) {
                .doctor-records-metrics {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
                .doctor-records-grid {
                    grid-template-columns: 1fr;
                }
            }
            @media (max-width: 720px) {
                .doctor-record-item {
                    grid-template-columns: 1fr;
                    align-items: start;
                }
                .doctor-record-item .btn {
                    width: 100%;
                }
            }
            @media (max-width: 640px) {
                .doctor-records-metrics {
                    grid-template-columns: 1fr;
                }
            }
        </style>
    @endpush

    <div class="doctor-records-stack">
        <section class="surface-panel doctor-records-hero">
            <div class="doctor-records-hero-copy">
                <p>Riwayat Klinis</p>
                <h2>Catatan rekam medis yang Anda buat</h2>
                <div class="doctor-records-meta">
                    <span class="doctor-records-pill">{{ auth()->user()->poli ?? 'Poli belum diatur' }}</span>
                    <span class="doctor-records-pill" id="doctorRecordsHeroCount">{{ $rekamMedis->count() }} catatan tersimpan</span>
                </div>
            </div>
        </section>

        <section class="metric-grid doctor-records-metrics" aria-label="Ringkasan rekam medis dokter">
            <article class="stat-card">
                <div class="stat-card-copy">
                    <strong class="stat-number" id="doctorRecordsTotalMetric">{{ $rekamMedis->count() }}</strong>
                    <span class="stat-label">Total Catatan</span>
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
                    <strong class="stat-number" id="doctorRecordsPatientsMetric">{{ $totalPatients }}</strong>
                    <span class="stat-label">Pasien Unik</span>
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
                    <strong class="stat-number" id="doctorRecordsMonthMetric">{{ $recordsThisMonth }}</strong>
                    <span class="stat-label">Bulan Ini</span>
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
                    <strong class="stat-number" id="doctorRecordsAccessMetric">{{ $activeAccessCount }}</strong>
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

        <div class="doctor-records-grid">
            <section class="surface-panel doctor-records-panel">
                <div class="section-heading doctor-records-heading">
                    <div class="doctor-records-heading-copy">
                        <p>Daftar Catatan</p>
                        <h2>Riwayat Rekam Medis</h2>
                    </div>
                    <span class="doctor-records-count" id="doctorRecordsSectionCount">{{ $rekamMedis->count() }} catatan</span>
                </div>

                <div class="doctor-record-list" id="doctorRecordsList">
                    @forelse($rekamMedis as $record)
                        <article class="doctor-record-item">
                            <span class="doctor-record-avatar" aria-hidden="true">
                                {{ strtoupper(substr($record->pasien?->nama_lengkap ?: 'P', 0, 1)) }}
                            </span>

                            <div class="doctor-record-main">
                                <div class="doctor-record-topline">
                                    <div class="doctor-record-patient">
                                        <span class="doctor-record-kicker">Pasien</span>
                                        <strong>{{ $record->pasien?->nama_lengkap ?? '-' }}</strong>
                                    </div>
                                </div>
                                <div class="doctor-record-meta">
                                    <span>{{ $record->tanggal_pemeriksaan?->format('d/m/Y') ?? '-' }}</span>
                                    <span>{{ $record->rumah_sakit ?: '-' }}</span>
                                </div>
                            </div>

                            <a href="{{ route('rekam-medis.show', $record) }}" class="btn btn-primary btn-sm">Detail</a>
                        </article>
                    @empty
                        <p class="empty-state">Belum ada rekam medis yang Anda buat.</p>
                    @endforelse
                </div>
            </section>

            <aside class="doctor-record-summary">
                <section class="surface-panel">
                    <h3>Ringkasan</h3>
                    <div class="summary-list">
                        <div>
                            <span class="muted">Total catatan</span>
                            <strong id="doctorRecordsTotalSummary">{{ $rekamMedis->count() }}</strong>
                        </div>
                        <div>
                            <span class="muted">Pasien unik</span>
                            <strong id="doctorRecordsPatientsSummary">{{ $totalPatients }}</strong>
                        </div>
                        <div>
                            <span class="muted">Catatan bulan ini</span>
                            <strong id="doctorRecordsMonthSummary">{{ $recordsThisMonth }}</strong>
                        </div>
                        <div>
                            <span class="muted">Akses aktif</span>
                            <a href="{{ route('akses.approved') }}">Lihat daftar</a>
                        </div>
                    </div>
                </section>

                <section class="surface-panel">
                    <h3>Catatan terbaru</h3>
                    <div class="doctor-record-latest" id="doctorRecordsLatest">
                        <span class="doctor-record-kicker">Terakhir dibuat</span>
                        <strong>{{ $latestRecord?->pasien?->nama_lengkap ?? '-' }}</strong>
                        <p class="muted">{{ $latestRecord?->tanggal_pemeriksaan?->format('d/m/Y') ?? 'Belum ada tanggal pemeriksaan' }}</p>
                        <p class="muted">{{ $latestRecord?->rumah_sakit ?? 'Belum ada rumah sakit' }}</p>
                        @if($latestRecord)
                            <a href="{{ route('rekam-medis.show', $latestRecord) }}" class="btn btn-primary btn-sm">Lihat Detail</a>
                        @endif
                    </div>
                </section>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            function escapeDoctorRecordHtml(value) {
                const div = document.createElement('div');
                div.textContent = value ?? '';
                return div.innerHTML;
            }

            function renderDoctorRecords(records) {
                const list = document.getElementById('doctorRecordsList');
                list.innerHTML = records.length
                    ? records.map(record => `
                        <article class="doctor-record-item">
                            <span class="doctor-record-avatar" aria-hidden="true">
                                ${escapeDoctorRecordHtml(record.patient_initial || 'P')}
                            </span>
                            <div class="doctor-record-main">
                                <div class="doctor-record-topline">
                                    <div class="doctor-record-patient">
                                        <span class="doctor-record-kicker">Pasien</span>
                                        <strong>${escapeDoctorRecordHtml(record.patient_name || '-')}</strong>
                                    </div>
                                </div>
                                <div class="doctor-record-meta">
                                    <span>${escapeDoctorRecordHtml(record.exam_date || '-')}</span>
                                    <span>${escapeDoctorRecordHtml(record.hospital || '-')}</span>
                                </div>
                            </div>
                            <a href="/rekam-medis/${Number(record.id)}" class="btn btn-primary btn-sm">Detail</a>
                        </article>
                    `).join('')
                    : '<p class="empty-state">Belum ada rekam medis yang Anda buat.</p>';
            }

            function updateDoctorRecordsSummary(summary = {}, latestRecord = null) {
                const totalRecords = summary.total_records ?? 0;
                document.getElementById('doctorRecordsHeroCount').textContent = `${totalRecords} catatan tersimpan`;
                document.getElementById('doctorRecordsSectionCount').textContent = `${totalRecords} catatan`;
                document.getElementById('doctorRecordsTotalMetric').textContent = totalRecords;
                document.getElementById('doctorRecordsPatientsMetric').textContent = summary.total_patients ?? 0;
                document.getElementById('doctorRecordsMonthMetric').textContent = summary.records_this_month ?? 0;
                document.getElementById('doctorRecordsAccessMetric').textContent = summary.active_access_count ?? 0;
                document.getElementById('doctorRecordsTotalSummary').textContent = totalRecords;
                document.getElementById('doctorRecordsPatientsSummary').textContent = summary.total_patients ?? 0;
                document.getElementById('doctorRecordsMonthSummary').textContent = summary.records_this_month ?? 0;

                const latest = document.getElementById('doctorRecordsLatest');
                latest.innerHTML = latestRecord
                    ? `
                        <span class="doctor-record-kicker">Terakhir dibuat</span>
                        <strong>${escapeDoctorRecordHtml(latestRecord.patient_name || '-')}</strong>
                        <p class="muted">${escapeDoctorRecordHtml(latestRecord.exam_date || 'Belum ada tanggal pemeriksaan')}</p>
                        <p class="muted">${escapeDoctorRecordHtml(latestRecord.hospital || 'Belum ada rumah sakit')}</p>
                        <a href="/rekam-medis/${Number(latestRecord.id)}" class="btn btn-primary btn-sm">Lihat Detail</a>
                    `
                    : `
                        <span class="doctor-record-kicker">Terakhir dibuat</span>
                        <strong>-</strong>
                        <p class="muted">Belum ada tanggal pemeriksaan</p>
                        <p class="muted">Belum ada rumah sakit</p>
                    `;
            }

            async function refreshDoctorRecords() {
                const response = await fetch('/rekam-medis/saya', {
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) {
                    throw new Error('Gagal memuat rekam medis dokter.');
                }

                const payload = await response.json();
                renderDoctorRecords(payload.data || []);
                updateDoctorRecordsSummary(payload.summary || {}, payload.latest_record);
            }

            window.addEventListener('realtime:data-changed', event => {
                if (!event.detail?.scopes?.includes('doctor-records')) return;
                refreshDoctorRecords().catch(error => console.error(error));
            });
        </script>
    @endpush
</x-role-shell>
