<x-role-shell title="Rekam Medis Saya" page-title="Rekam Medis Saya" active="doctor-records">
    <div class="dashboard-grid">
        <section class="surface-panel">
            <h2>Riwayat rekam medis</h2>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Pasien</th>
                            <th>Rumah Sakit</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rekamMedis as $record)
                            <tr>
                                <td>{{ $record->tanggal_pemeriksaan?->format('d/m/Y') }}</td>
                                <td>{{ $record->pasien?->nama_lengkap ?? '-' }}</td>
                                <td>{{ $record->rumah_sakit }}</td>
                                <td><a href="{{ route('rekam-medis.show', $record) }}" class="btn btn-primary btn-sm">Detail</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Belum ada rekam medis.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="surface-panel">
            <h3>Ringkasan</h3>
            <div class="summary-list">
                <div>
                    <span class="muted">Total catatan</span>
                    <strong>{{ $rekamMedis->count() }}</strong>
                </div>
                <div>
                    <span class="muted">Pasien unik</span>
                    <strong>{{ $rekamMedis->pluck('pasien_id')->filter()->unique()->count() }}</strong>
                </div>
                <div>
                    <span class="muted">Akses aktif</span>
                    <a href="{{ route('akses.approved') }}">Lihat daftar</a>
                </div>
            </div>
        </aside>
    </div>
</x-role-shell>
