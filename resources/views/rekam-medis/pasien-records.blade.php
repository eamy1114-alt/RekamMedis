<x-role-shell title="Rekam Medis Pasien" page-title="Rekam Medis Pasien" active="approved">
    <div class="dashboard-grid">
        <section class="surface-panel">
            <h2>{{ $pasien->nama_lengkap ?? 'Pasien' }}</h2>
            <div class="compact-list" id="sharedPatientRecordsList">
                @forelse($rekamMedis as $rm)
                    <article class="compact-list-item">
                        <div class="record-meta">
                            <strong>{{ \Carbon\Carbon::parse($rm->tanggal_pemeriksaan)->format('d F Y') }}</strong>
                            <span class="muted">{{ Str::limit($rm->diagnosa, 90) }}</span>
                            <span class="muted">{{ $rm->dokter->name ?? '-' }} | {{ $rm->rumah_sakit }}</span>
                        </div>
                        <a href="{{ route('rekam-medis.show', $rm->id) }}" class="btn btn-primary btn-sm">Detail</a>
                    </article>
                @empty
                    <p class="muted">Belum ada rekam medis untuk pasien ini.</p>
                @endforelse
            </div>
        </section>

        <aside class="surface-panel">
            <h3>Ringkasan pasien</h3>
            <div class="summary-list">
                <div>
                    <span class="muted">Total catatan</span>
                    <strong id="sharedPatientRecordsTotal">{{ $rekamMedis->count() }}</strong>
                </div>
                <div>
                    <span class="muted">Dokter terakhir</span>
                    <strong id="sharedPatientRecordsLatestDoctor">{{ $rekamMedis->first()?->dokter?->name ?? '-' }}</strong>
                </div>
                <div>
                    <span class="muted">Navigasi</span>
                    <a href="{{ route('akses.approved') }}">Kembali ke akses</a>
                </div>
            </div>
        </aside>
    </div>

    @push('scripts')
        <script>
            const sharedPatientRecordsId = @json($pasien->id);

            function escapeSharedPatientRecordHtml(value) {
                const div = document.createElement('div');
                div.textContent = value ?? '';
                return div.innerHTML;
            }

            function renderSharedPatientRecords(records) {
                const list = document.getElementById('sharedPatientRecordsList');
                list.innerHTML = records.length
                    ? records.map(record => `
                        <article class="compact-list-item">
                            <div class="record-meta">
                                <strong>${escapeSharedPatientRecordHtml(record.exam_date || '-')}</strong>
                                <span class="muted">${escapeSharedPatientRecordHtml(record.diagnosis || '-')}</span>
                                <span class="muted">${escapeSharedPatientRecordHtml(record.doctor || '-')} | ${escapeSharedPatientRecordHtml(record.hospital || '-')}</span>
                            </div>
                            <a href="/rekam-medis/${Number(record.id)}" class="btn btn-primary btn-sm">Detail</a>
                        </article>
                    `).join('')
                    : '<p class="muted">Belum ada rekam medis untuk pasien ini.</p>';
            }

            async function refreshSharedPatientRecords() {
                const response = await fetch(`/rekam-medis/pasien/${sharedPatientRecordsId}`, {
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) {
                    throw new Error('Gagal memuat rekam medis pasien.');
                }

                const payload = await response.json();
                renderSharedPatientRecords(payload.data || []);
                document.getElementById('sharedPatientRecordsTotal').textContent = payload.summary?.total_records ?? 0;
                document.getElementById('sharedPatientRecordsLatestDoctor').textContent = payload.summary?.latest_doctor ?? '-';
            }

            window.addEventListener('realtime:data-changed', event => {
                if (!event.detail?.scopes?.includes('shared-patient-records')) return;
                refreshSharedPatientRecords().catch(error => console.error(error));
            });
        </script>
    @endpush
</x-role-shell>
