<x-role-shell title="Akses Disetujui" page-title="Akses Disetujui" active="approved">
    @push('styles')
        <style>
            .doctor-access-stack {
                display: grid;
                gap: 16px;
            }
            .doctor-access-hero {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 18px;
                flex-wrap: wrap;
            }
            .doctor-access-hero-copy {
                display: grid;
                gap: 8px;
            }
            .doctor-access-hero-copy p,
            .doctor-access-heading-copy p,
            .doctor-access-kicker {
                margin: 0;
                color: #60716e;
                font-size: 0.78rem;
                font-weight: 700;
                text-transform: uppercase;
            }
            .doctor-access-hero-copy h2,
            .doctor-access-heading-copy h2 {
                margin: 0;
            }
            .doctor-access-meta {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }
            .doctor-access-pill,
            .doctor-access-count {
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
            .doctor-access-metrics {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
            .doctor-access-grid {
                display: grid;
                grid-template-columns: minmax(0, 1.5fr) minmax(280px, 0.65fr);
                gap: 16px;
                align-items: start;
            }
            .doctor-access-panel {
                overflow: hidden;
                padding: 0;
            }
            .doctor-access-heading {
                margin-bottom: 0;
                padding: 20px 20px 18px;
                border-bottom: 1px solid #d9e3df;
            }
            .doctor-access-heading-copy {
                display: grid;
                gap: 3px;
            }
            .doctor-access-list {
                display: grid;
                gap: 12px;
                padding: 20px;
            }
            .doctor-access-item {
                display: grid;
                grid-template-columns: 48px minmax(0, 1fr) auto;
                gap: 14px;
                align-items: center;
                padding: 16px;
                border: 1px solid #d9e3df;
                border-radius: 8px;
                background: #fff;
            }
            .doctor-access-avatar {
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
            .doctor-access-main {
                min-width: 0;
                display: grid;
                gap: 8px;
            }
            .doctor-access-patient {
                display: grid;
                gap: 3px;
            }
            .doctor-access-patient strong {
                color: #17312f;
            }
            .doctor-access-tags {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }
            .doctor-access-tag {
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
            .doctor-access-actions {
                display: flex;
                justify-content: flex-end;
            }
            .doctor-access-summary {
                display: grid;
                gap: 12px;
            }
            .doctor-access-summary .surface-panel {
                padding: 20px;
            }
            .doctor-access-summary h3 {
                margin-bottom: 16px;
            }
            .doctor-access-priority {
                display: grid;
                gap: 10px;
                padding: 16px;
                border: 1px solid #d9e3df;
                border-radius: 8px;
                background: #f8fbfa;
            }
            .doctor-access-priority strong {
                color: #17312f;
            }
            .doctor-access-priority p {
                margin: 0;
            }
            @media (max-width: 1080px) {
                .doctor-access-metrics {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
                .doctor-access-grid {
                    grid-template-columns: 1fr;
                }
            }
            @media (max-width: 720px) {
                .doctor-access-item {
                    grid-template-columns: 1fr;
                    align-items: start;
                }
                .doctor-access-actions,
                .doctor-access-item .btn {
                    width: 100%;
                }
            }
            @media (max-width: 640px) {
                .doctor-access-metrics {
                    grid-template-columns: 1fr;
                }
            }
        </style>
    @endpush

    <div class="doctor-access-stack">
        <section class="surface-panel doctor-access-hero">
            <div class="doctor-access-hero-copy">
                <p>Akses Pasien</p>
                <h2>Pasien yang sedang memberi akses aktif</h2>
                <div class="doctor-access-meta">
                    <span class="doctor-access-pill">{{ auth()->user()->poli ?? 'Poli belum diatur' }}</span>
                    <span class="doctor-access-pill" id="doctorAccessHeroCount">{{ $akses->count() }} akses aktif</span>
                </div>
            </div>
        </section>

        <section class="metric-grid doctor-access-metrics" aria-label="Ringkasan akses dokter">
            <article class="stat-card">
                <div class="stat-card-copy">
                    <strong class="stat-number" id="doctorAccessActiveMetric">{{ $akses->count() }}</strong>
                    <span class="stat-label">Akses Aktif</span>
                </div>
                <span class="icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="10" rx="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </span>
            </article>
            <article class="stat-card">
                <div class="stat-card-copy">
                    <strong class="stat-number" id="doctorAccessPatientsMetric">{{ $uniquePatients }}</strong>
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
                    <strong class="stat-number" id="doctorAccessRecordsMetric">{{ $totalAccessibleRecords }}</strong>
                    <span class="stat-label">Rekam Medis Bisa Dibuka</span>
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
                    <strong class="stat-number" id="doctorAccessExpiryMetric">{{ $priorityAccess?->sisa_waktu ?? '-' }}</strong>
                    <span class="stat-label">Paling Dekat Habis</span>
                </div>
                <span class="icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 6v6l4 2"></path>
                    </svg>
                </span>
            </article>
        </section>

        <div class="doctor-access-grid">
            <section class="surface-panel doctor-access-panel">
                <div class="section-heading doctor-access-heading">
                    <div class="doctor-access-heading-copy">
                        <p>Daftar Akses</p>
                        <h2>Pasien dengan Akses Aktif</h2>
                    </div>
                    <span class="doctor-access-count" id="doctorAccessSectionCount">{{ $akses->count() }} pasien</span>
                </div>

                <div class="doctor-access-list" id="doctorAccessList">
                    @forelse($akses as $item)
                        <article class="doctor-access-item">
                            <span class="doctor-access-avatar" aria-hidden="true">
                                {{ strtoupper(substr($item->pasien?->nama_lengkap ?: 'P', 0, 1)) }}
                            </span>

                            <div class="doctor-access-main">
                                <div class="doctor-access-patient">
                                    <span class="doctor-access-kicker">Pasien</span>
                                    <strong>{{ $item->pasien?->nama_lengkap ?? '-' }}</strong>
                                </div>
                                <div class="doctor-access-tags">
                                    <span class="sisa-waktu">{{ $item->sisa_waktu }}</span>
                                    <span class="doctor-access-tag">Disetujui {{ $item->updated_at?->format('d/m/Y H:i') ?? '-' }}</span>
                                    <span class="doctor-access-tag">{{ $item->semua_rekam_medis->count() }} rekam medis</span>
                                </div>
                            </div>

                            <div class="doctor-access-actions">
                                @if($item->pasien_id)
                                    <a href="{{ route('rekam-medis.pasien', $item->pasien_id) }}" class="btn btn-primary btn-sm">
                                        Lihat Rekam Medis
                                    </a>
                                @else
                                    <span class="muted">Tidak tersedia</span>
                                @endif
                            </div>
                        </article>
                    @empty
                        <p class="empty-state">Belum ada pasien yang memberikan akses aktif.</p>
                    @endforelse
                </div>
            </section>

            <aside class="doctor-access-summary">
                <section class="surface-panel">
                    <h3>Ringkasan Akses</h3>
                    <div class="summary-list">
                        <div>
                            <span class="muted">Akses aktif</span>
                            <strong id="doctorAccessActiveSummary">{{ $akses->count() }}</strong>
                        </div>
                        <div>
                            <span class="muted">Pasien unik</span>
                            <strong id="doctorAccessPatientsSummary">{{ $uniquePatients }}</strong>
                        </div>
                        <div>
                            <span class="muted">Durasi standar</span>
                            <strong>30 menit</strong>
                        </div>
                        <div>
                            <span class="muted">Arah cepat</span>
                            <a href="{{ route('rekam-medis.doctor') }}">Rekam Medis Saya</a>
                        </div>
                    </div>
                </section>

                <section class="surface-panel">
                    <h3>Prioritas</h3>
                    <div class="doctor-access-priority" id="doctorAccessPriority">
                        <span class="doctor-access-kicker">Akses terdekat habis</span>
                        <strong>{{ $priorityAccess?->pasien?->nama_lengkap ?? '-' }}</strong>
                        <p class="muted">{{ $priorityAccess?->sisa_waktu ?? 'Belum ada akses aktif' }}</p>
                        <p class="muted">
                            {{ $priorityAccess?->expired_at?->format('d/m/Y H:i') ?? 'Belum ada batas waktu akses' }}
                        </p>
                        @if($priorityAccess?->pasien_id)
                            <a href="{{ route('rekam-medis.pasien', $priorityAccess->pasien_id) }}" class="btn btn-primary btn-sm">
                                Buka Rekam Medis
                            </a>
                        @endif
                    </div>
                </section>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            const initialDoctorAccessExpiry = @json($soonestExpiringAccess?->expired_at?->toISOString());
            let doctorAccessExpiryTimer;

            function escapeDoctorAccessHtml(value) {
                const div = document.createElement('div');
                div.textContent = value ?? '';
                return div.innerHTML;
            }

            function renderDoctorAccesses(items) {
                const list = document.getElementById('doctorAccessList');
                list.innerHTML = items.length
                    ? items.map(item => `
                        <article class="doctor-access-item">
                            <span class="doctor-access-avatar" aria-hidden="true">
                                ${escapeDoctorAccessHtml(item.patient_initial || 'P')}
                            </span>
                            <div class="doctor-access-main">
                                <div class="doctor-access-patient">
                                    <span class="doctor-access-kicker">Pasien</span>
                                    <strong>${escapeDoctorAccessHtml(item.patient_name || '-')}</strong>
                                </div>
                                <div class="doctor-access-tags">
                                    <span class="sisa-waktu">${escapeDoctorAccessHtml(item.remaining_time || '-')}</span>
                                    <span class="doctor-access-tag">Disetujui ${escapeDoctorAccessHtml(item.approved_at || '-')}</span>
                                    <span class="doctor-access-tag">${Number(item.record_count || 0)} rekam medis</span>
                                </div>
                            </div>
                            <div class="doctor-access-actions">
                                ${item.patient_id
                                    ? `<a href="/rekam-medis/pasien/${Number(item.patient_id)}" class="btn btn-primary btn-sm">Lihat Rekam Medis</a>`
                                    : '<span class="muted">Tidak tersedia</span>'}
                            </div>
                        </article>
                    `).join('')
                    : '<p class="empty-state">Belum ada pasien yang memberikan akses aktif.</p>';
            }

            function updateDoctorAccessSummary(summary = {}, priority = null) {
                const activeAccessCount = summary.active_access_count ?? 0;
                document.getElementById('doctorAccessHeroCount').textContent = `${activeAccessCount} akses aktif`;
                document.getElementById('doctorAccessSectionCount').textContent = `${activeAccessCount} pasien`;
                document.getElementById('doctorAccessActiveMetric').textContent = activeAccessCount;
                document.getElementById('doctorAccessPatientsMetric').textContent = summary.unique_patients ?? 0;
                document.getElementById('doctorAccessRecordsMetric').textContent = summary.accessible_records ?? 0;
                document.getElementById('doctorAccessExpiryMetric').textContent = summary.nearest_expiry ?? '-';
                document.getElementById('doctorAccessActiveSummary').textContent = activeAccessCount;
                document.getElementById('doctorAccessPatientsSummary').textContent = summary.unique_patients ?? 0;
                scheduleDoctorAccessExpiryRefresh(summary.next_expiry_at);

                const priorityPanel = document.getElementById('doctorAccessPriority');
                priorityPanel.innerHTML = priority
                    ? `
                        <span class="doctor-access-kicker">Akses terdekat habis</span>
                        <strong>${escapeDoctorAccessHtml(priority.patient_name || '-')}</strong>
                        <p class="muted">${escapeDoctorAccessHtml(priority.remaining_time || 'Belum ada akses aktif')}</p>
                        <p class="muted">${escapeDoctorAccessHtml(priority.expires_at || 'Belum ada batas waktu akses')}</p>
                        ${priority.patient_id
                            ? `<a href="/rekam-medis/pasien/${Number(priority.patient_id)}" class="btn btn-primary btn-sm">Buka Rekam Medis</a>`
                            : ''}
                    `
                    : `
                        <span class="doctor-access-kicker">Akses terdekat habis</span>
                        <strong>-</strong>
                        <p class="muted">Belum ada akses aktif</p>
                        <p class="muted">Belum ada batas waktu akses</p>
                    `;
            }

            async function refreshDoctorAccesses() {
                const response = await fetch('/akses/approved', {
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) {
                    throw new Error('Gagal memuat akses aktif.');
                }

                const payload = await response.json();
                renderDoctorAccesses(payload.data || []);
                updateDoctorAccessSummary(payload.summary || {}, payload.priority);
            }

            function scheduleDoctorAccessExpiryRefresh(expiresAt) {
                window.clearTimeout(doctorAccessExpiryTimer);

                if (!expiresAt) {
                    return;
                }

                const delay = new Date(expiresAt).getTime() - Date.now() + 1000;

                if (delay <= 0) {
                    refreshDoctorAccesses().catch(error => console.error(error));
                    return;
                }

                doctorAccessExpiryTimer = window.setTimeout(() => {
                    refreshDoctorAccesses().catch(error => console.error(error));
                }, delay);
            }

            scheduleDoctorAccessExpiryRefresh(initialDoctorAccessExpiry);

            window.addEventListener('realtime:data-changed', event => {
                if (!event.detail?.scopes?.includes('approved-access')) return;
                refreshDoctorAccesses().catch(error => console.error(error));
            });
        </script>
    @endpush
</x-role-shell>
