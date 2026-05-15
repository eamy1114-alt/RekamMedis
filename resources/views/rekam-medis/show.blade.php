@php
    $activePage = match (auth()->user()->role) {
        'dokter' => 'doctor-records',
        'pasien' => 'my-records',
        default => 'dashboard',
    };
@endphp

<x-role-shell title="Detail Rekam Medis" page-title="Detail Rekam Medis" :active="$activePage">
    <div class="dashboard-grid">
        <section class="dashboard-stack">
            <article class="surface-panel">
                <h2>Ringkasan pemeriksaan</h2>
                <div class="detail-grid">
                    <div class="detail-item">
                        <span>Tanggal pemeriksaan</span>
                        <strong>{{ \Carbon\Carbon::parse($rekamMedis->tanggal_pemeriksaan)->format('d F Y') }}</strong>
                    </div>
                    <div class="detail-item">
                        <span>Rumah sakit</span>
                        <strong>{{ $rekamMedis->rumah_sakit }}</strong>
                    </div>
                    <div class="detail-item">
                        <span>Pasien</span>
                        <strong>{{ $rekamMedis->pasien->nama_lengkap ?? '-' }}</strong>
                    </div>
                    <div class="detail-item">
                        <span>Dokter</span>
                        <strong>{{ $rekamMedis->dokter->name ?? '-' }}</strong>
                    </div>
                    <div class="detail-item">
                        <span>Usia</span>
                        <strong>{{ $rekamMedis->pasien->usia ?? '-' }} tahun</strong>
                    </div>
                    <div class="detail-item">
                        <span>Jenis kelamin</span>
                        <strong>{{ ($rekamMedis->pasien->jenis_kelamin ?? null) === 'L' ? 'Laki-laki' : 'Perempuan' }}</strong>
                    </div>
                    <div class="detail-item full">
                        <span>Diagnosa</span>
                        <p>{{ $rekamMedis->diagnosa }}</p>
                    </div>
                    <div class="detail-item full">
                        <span>Obat</span>
                        <p>{{ $rekamMedis->obat }}</p>
                    </div>
                    <div class="detail-item full">
                        <span>Alergi</span>
                        <p>{{ $rekamMedis->alergi ?? 'Tidak ada' }}</p>
                    </div>
                </div>
            </article>

            @if($rekamMedis->foto_rontgen || $rekamMedis->hasil_lab)
                <article class="surface-panel">
                    <h2>Lampiran medis</h2>
                    <div class="attachment-grid">
                        @if($rekamMedis->foto_rontgen)
                            <div>
                                <img src="{{ route('rekam-medis.file.view', [$rekamMedis->id, 'foto_rontgen']) }}" alt="Foto rontgen" style="width:100%;border-radius:8px;border:1px solid #d9e3df;">
                                <div class="inline-actions" style="margin-top:12px;">
                                    <a href="{{ route('rekam-medis.file.view', [$rekamMedis->id, 'foto_rontgen']) }}" target="_blank" class="btn btn-primary">Lihat Rontgen</a>
                                </div>
                            </div>
                        @endif

                        @if($rekamMedis->hasil_lab)
                            <div>
                                <h3 style="margin-bottom:12px;">Pratinjau Hasil Lab</h3>
                                @if($hasilLabPreviewDataUrl)
                                    <iframe class="attachment-frame" src="{{ $hasilLabPreviewDataUrl }}" title="Hasil lab"></iframe>
                                @else
                                    <div class="readonly-field">Pratinjau PDF tidak tersedia.</div>
                                @endif
                                <div class="inline-actions" style="margin-top:12px;">
                                    <a href="{{ route('rekam-medis.file.view', [$rekamMedis->id, 'hasil_lab']) }}" target="_blank" class="btn btn-primary">Lihat Hasil Lab</a>
                                </div>
                            </div>
                        @endif
                    </div>
                </article>
            @endif
        </section>

        <aside class="surface-panel">
            <h3>Navigasi cepat</h3>
            <div class="summary-list">
                <div>
                    <span class="muted">Kembali</span>
                    <a href="{{ url()->previous() }}">Halaman sebelumnya</a>
                </div>
                @if(auth()->user()->role === 'dokter')
                    <div>
                        <span class="muted">Rekam medis saya</span>
                        <a href="{{ route('rekam-medis.doctor') }}">Buka</a>
                    </div>
                @elseif(auth()->user()->role === 'pasien')
                    <div>
                        <span class="muted">Rekam medis saya</span>
                        <a href="{{ route('rekam-medis.my') }}">Buka</a>
                    </div>
                @endif
            </div>
        </aside>
    </div>
</x-role-shell>
