<x-role-shell title="Riwayat Keluhan" page-title="Riwayat Keluhan" active="complaint-history">
    <div class="dashboard-grid">
        <section class="surface-panel">
            <div class="inline-actions" style="justify-content:space-between;margin-bottom:16px;">
                <h2 style="margin:0;">Riwayat keluhan</h2>
                <a href="{{ route('keluhan.create') }}" class="btn btn-primary">Buat Keluhan Baru</a>
            </div>

            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Poli</th>
                            <th>Keluhan</th>
                            <th>Tekanan Darah</th>
                            <th>Suhu</th>
                            <th>Status</th>
                            <th>Dokter</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat as $item)
                            <tr>
                                <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $item->poli_tujuan ?? '-' }}</td>
                                <td>{{ Str::limit($item->keluhan, 60) }}</td>
                                <td>{{ $item->tekanan_darah ?? '-' }}</td>
                                <td>{{ $item->suhu ?? '-' }} C</td>
                                <td>
                                    <span class="status-badge status-{{ $item->status }}">
                                        {{ $item->status === 'menunggu' ? 'Menunggu' : ($item->status === 'diproses' ? 'Diproses' : 'Selesai') }}
                                    </span>
                                </td>
                                <td>{{ $item->dokter->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7">Belum ada keluhan yang dikirim.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="surface-panel">
            <h3>Ringkasan</h3>
            <div class="summary-list">
                <div>
                    <span class="muted">Total keluhan</span>
                    <strong>{{ $riwayat->count() }}</strong>
                </div>
                <div>
                    <span class="muted">Masih aktif</span>
                    <strong>{{ $riwayat->whereIn('status', ['menunggu', 'diproses'])->count() }}</strong>
                </div>
                <div>
                    <span class="muted">Selesai</span>
                    <strong>{{ $riwayat->where('status', 'selesai')->count() }}</strong>
                </div>
            </div>
        </aside>
    </div>
</x-role-shell>
