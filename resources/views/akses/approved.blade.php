<x-role-shell title="Akses Disetujui" page-title="Akses Disetujui" active="approved">
    <div class="dashboard-grid">
        <section class="surface-panel">
            <h2>Pasien dengan akses aktif</h2>

            @if($akses->isEmpty())
                <p class="muted">Belum ada pasien yang memberikan akses aktif.</p>
            @else
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pasien</th>
                                <th>Sisa Waktu</th>
                                <th>Disetujui</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($akses as $index => $item)
                                @php
                                    $isExpired = $item->expired_at && now()->greaterThan($item->expired_at);
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->pasien->nama_lengkap ?? '-' }}</td>
                                    <td>
                                        <span class="sisa-waktu {{ $isExpired ? 'sisa-waktu-expired' : '' }}">
                                            {{ $isExpired ? 'Kedaluwarsa' : $item->sisa_waktu }}
                                        </span>
                                    </td>
                                    <td>{{ $item->updated_at?->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($item->pasien_id && ! $isExpired)
                                            <a href="{{ route('rekam-medis.pasien', $item->pasien_id) }}" class="btn btn-primary btn-sm">
                                                Lihat Rekam Medis
                                            </a>
                                        @else
                                            <span class="muted">Tidak tersedia</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <aside class="surface-panel">
            <h3>Ringkasan akses</h3>
            <div class="summary-list">
                <div>
                    <span class="muted">Akses aktif</span>
                    <strong>{{ $akses->count() }}</strong>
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
        </aside>
    </div>
</x-role-shell>
