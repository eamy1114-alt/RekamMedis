<x-role-shell title="Rekam Medis Pasien" page-title="Rekam Medis Pasien" active="approved">
    <div class="dashboard-grid">
        <section class="surface-panel">
            <h2>{{ $pasien->nama_lengkap ?? 'Pasien' }}</h2>
            <div class="compact-list">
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
                    <strong>{{ $rekamMedis->count() }}</strong>
                </div>
                <div>
                    <span class="muted">Dokter terakhir</span>
                    <strong>{{ $rekamMedis->first()?->dokter?->name ?? '-' }}</strong>
                </div>
                <div>
                    <span class="muted">Navigasi</span>
                    <a href="{{ route('akses.approved') }}">Kembali ke akses</a>
                </div>
            </div>
        </aside>
    </div>
</x-role-shell>
