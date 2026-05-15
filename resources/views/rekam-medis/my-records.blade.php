<x-role-shell title="Rekam Medis Saya" page-title="Rekam Medis Saya" active="my-records">
    <div class="dashboard-grid">
        <section class="surface-panel">
            <h2>Riwayat kunjungan</h2>
            <div class="compact-list">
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
        </section>

        <aside class="surface-panel">
            <h3>Ringkasan</h3>
            <div class="summary-list">
                <div>
                    <span class="muted">Total kunjungan</span>
                    <strong>{{ $rekamMedis->count() }}</strong>
                </div>
                <div>
                    <span class="muted">Kunjungan terbaru</span>
                    <strong>{{ $rekamMedis->first()?->tanggal_pemeriksaan?->format('d/m/Y') ?? '-' }}</strong>
                </div>
                <div>
                    <span class="muted">Langkah cepat</span>
                    <a href="{{ route('keluhan.create') }}">Buat keluhan baru</a>
                </div>
            </div>
        </aside>
    </div>
</x-role-shell>
