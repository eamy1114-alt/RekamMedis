@php
    $activePage = match (auth()->user()->role) {
        'dokter' => 'doctor-records',
        'pasien' => 'my-records',
        default => 'dashboard',
    };
    $patient = $rekamMedis->pasien;
    $patientName = $patient->nama_lengkap ?? '-';
    $patientInitial = strtoupper(substr($patientName !== '-' ? $patientName : 'P', 0, 1));
    $genderLabel = match ($patient?->jenis_kelamin) {
        'L' => 'Laki-laki',
        'P' => 'Perempuan',
        default => '-',
    };
    $visitStatus = $patient?->status ?? 'selesai';
    $visitStatusLabel = $visitStatus === 'menunggu'
        ? 'Menunggu'
        : ($visitStatus === 'diproses' ? 'Diproses' : 'Selesai');
    $recordNumber = '#RM-'.str_pad((string) $rekamMedis->id, 5, '0', STR_PAD_LEFT);
    $attachmentCount = collect([$rekamMedis->foto_rontgen, $rekamMedis->hasil_lab])->filter()->count();
@endphp

<x-role-shell title="Detail Rekam Medis" page-title="Detail Rekam Medis" :active="$activePage">
    <x-slot:pageActions>
        <span class="record-date-pill">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M8 2v4"></path>
                <path d="M16 2v4"></path>
                <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                <path d="M3 10h18"></path>
            </svg>
            {{ $rekamMedis->tanggal_pemeriksaan?->format('d F Y') ?? '-' }}
        </span>
    </x-slot:pageActions>

    @push('styles')
        <style>
            .record-date-pill {
                min-height: 40px;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 0 14px;
                border: 1px solid #d9e3df;
                border-radius: 8px;
                background: #fff;
                color: #17312f;
                font-size: 0.88rem;
                font-weight: 600;
            }
            .record-date-pill svg {
                width: 16px;
                height: 16px;
                fill: none;
                stroke: currentColor;
                stroke-width: 1.8;
                stroke-linecap: round;
                stroke-linejoin: round;
            }
            .record-detail-layout {
                display: grid;
                grid-template-columns: minmax(0, 1fr) 250px;
                gap: 20px;
                align-items: start;
            }
            .record-detail-main {
                display: grid;
                gap: 18px;
            }
            .record-summary-panel,
            .record-attachment-panel {
                overflow: hidden;
                padding: 0;
            }
            .record-patient-banner {
                display: flex;
                align-items: center;
                gap: 18px;
                padding: 22px 24px;
                border-bottom: 1px solid #d9e3df;
                background: #f8fbfa;
            }
            .record-patient-avatar {
                width: 52px;
                height: 52px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex: 0 0 52px;
                border-radius: 999px;
                background: #0f766e;
                color: #fff;
                font-size: 1.18rem;
                font-weight: 700;
            }
            .record-patient-copy {
                min-width: 0;
                display: grid;
                gap: 8px;
            }
            .record-patient-copy h2 {
                margin: 0;
                font-size: 1.05rem;
            }
            .record-patient-meta {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }
            .record-meta-pill {
                min-height: 30px;
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 0 11px;
                border: 1px solid #d9e3df;
                border-radius: 999px;
                background: #fff;
                color: #17312f;
                font-size: 0.82rem;
                font-weight: 600;
            }
            .record-meta-pill svg {
                width: 14px;
                height: 14px;
                fill: none;
                stroke: currentColor;
                stroke-width: 1.8;
                stroke-linecap: round;
                stroke-linejoin: round;
            }
            .record-section-heading {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                padding: 22px 24px;
                border-bottom: 1px solid #d9e3df;
            }
            .record-section-heading-copy {
                display: grid;
                gap: 4px;
            }
            .record-section-heading-copy p {
                margin: 0;
                color: #60716e;
                font-size: 0.8rem;
                font-weight: 700;
                text-transform: uppercase;
            }
            .record-section-heading-copy h2 {
                margin: 0;
                font-size: 1.28rem;
            }
            .record-complete-pill,
            .record-attachment-count {
                min-height: 30px;
                display: inline-flex;
                align-items: center;
                padding: 0 12px;
                border-radius: 999px;
                background: #eef8f6;
                color: #0f766e;
                font-size: 0.82rem;
                font-weight: 700;
            }
            .record-summary-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .record-summary-item {
                min-height: 84px;
                display: grid;
                align-content: center;
                gap: 6px;
                padding: 18px 24px;
                border-right: 1px solid #d9e3df;
                border-bottom: 1px solid #d9e3df;
            }
            .record-summary-item:nth-child(2n) {
                border-right: 0;
            }
            .record-summary-item span,
            .record-clinical-heading,
            .record-clinical-field span,
            .record-side-label {
                color: #60716e;
                font-size: 0.8rem;
                font-weight: 700;
                text-transform: uppercase;
            }
            .record-summary-item strong {
                margin: 0;
            }
            .record-clinical-section {
                display: grid;
            }
            .record-clinical-heading {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 16px 24px;
                border-bottom: 1px solid #d9e3df;
                background: #f8fbfa;
            }
            .record-clinical-heading svg {
                width: 16px;
                height: 16px;
                fill: none;
                stroke: #0f766e;
                stroke-width: 1.8;
                stroke-linecap: round;
                stroke-linejoin: round;
            }
            .record-clinical-fields {
                display: grid;
                gap: 18px;
                padding: 22px 24px;
            }
            .record-clinical-field {
                display: grid;
                gap: 8px;
            }
            .record-clinical-box {
                min-height: 58px;
                display: flex;
                align-items: center;
                padding: 15px 18px;
                border: 1px solid #d9e3df;
                border-radius: 8px;
                background: #f7f9f8;
                color: #17312f;
            }
            .record-clinical-box.is-warning {
                border-color: #f3d8aa;
                background: #fff8ed;
                color: #60716e;
                font-style: italic;
            }
            .record-side-stack {
                position: sticky;
                top: 88px;
                display: grid;
                gap: 16px;
            }
            .record-side-card {
                overflow: hidden;
                padding: 0;
            }
            .record-side-card h3 {
                margin: 0;
                padding: 18px 20px;
                border-bottom: 1px solid #d9e3df;
                font-size: 1rem;
            }
            .record-quick-list {
                display: grid;
            }
            .record-quick-link {
                min-height: 62px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                padding: 0 20px;
                border-bottom: 1px solid #d9e3df;
                color: #17312f;
            }
            .record-quick-link:last-child {
                border-bottom: 0;
            }
            .record-quick-link span {
                color: #60716e;
            }
            .record-quick-action {
                width: 30px;
                height: 30px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex: 0 0 30px;
                border: 1px solid #d9e3df;
                border-radius: 999px;
                background: #f7f9f8;
                color: #17312f;
            }
            .record-quick-action svg {
                width: 14px;
                height: 14px;
                fill: none;
                stroke: currentColor;
                stroke-width: 1.8;
                stroke-linecap: round;
                stroke-linejoin: round;
            }
            .record-visit-info {
                display: grid;
                gap: 18px;
                padding: 20px;
            }
            .record-visit-info-row {
                display: grid;
                gap: 5px;
            }
            .record-attachment-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 24px;
                padding: 24px;
            }
            .record-attachment-card {
                display: grid;
                gap: 14px;
            }
            .record-attachment-label {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                color: #60716e;
                font-size: 0.8rem;
                font-weight: 700;
                text-transform: uppercase;
            }
            .record-attachment-label svg,
            .record-file-action svg {
                width: 15px;
                height: 15px;
                fill: none;
                stroke: currentColor;
                stroke-width: 1.8;
                stroke-linecap: round;
                stroke-linejoin: round;
            }
            .record-image-preview,
            .record-pdf-preview {
                width: 100%;
                min-height: 340px;
                border: 1px solid #d9e3df;
                border-radius: 8px;
                background: #f7f9f8;
            }
            .record-image-preview {
                display: block;
                object-fit: cover;
            }
            .record-pdf-preview {
                overflow: hidden;
            }
            .record-pdf-preview .attachment-frame {
                min-height: 340px;
                border: 0;
                border-radius: 0;
            }
            .record-attachment-actions {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }
            .record-file-action {
                gap: 8px;
            }
            @media (max-width: 1080px) {
                .record-detail-layout {
                    grid-template-columns: 1fr;
                }
                .record-side-stack {
                    position: static;
                }
            }
            @media (max-width: 780px) {
                .record-patient-banner {
                    align-items: flex-start;
                }
                .record-summary-grid,
                .record-attachment-grid {
                    grid-template-columns: 1fr;
                }
                .record-summary-item {
                    border-right: 0;
                }
            }
            @media (max-width: 640px) {
                .record-patient-banner,
                .record-section-heading,
                .record-summary-item,
                .record-clinical-heading,
                .record-clinical-fields,
                .record-attachment-grid {
                    padding-left: 18px;
                    padding-right: 18px;
                }
                .record-section-heading {
                    align-items: flex-start;
                    flex-direction: column;
                }
                .record-patient-banner {
                    flex-direction: column;
                }
            }
        </style>
    @endpush

    <div class="record-detail-layout">
        <section class="record-detail-main">
            <article class="surface-panel record-summary-panel">
                <div class="record-patient-banner">
                    <span class="record-patient-avatar" aria-hidden="true">{{ $patientInitial }}</span>
                    <div class="record-patient-copy">
                        <h2>{{ $patientName }}</h2>
                        <div class="record-patient-meta">
                            <span class="record-meta-pill">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                                </svg>
                                {{ $patient?->usia ?? '-' }} tahun &middot; {{ $genderLabel }}
                            </span>
                            <span class="record-meta-pill">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M3 21h18"></path>
                                    <path d="M5 21V7l7-4 7 4v14"></path>
                                    <path d="M9 9h6"></path>
                                    <path d="M9 13h6"></path>
                                </svg>
                                {{ $rekamMedis->rumah_sakit }}
                            </span>
                            <span class="record-meta-pill">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                                </svg>
                                dr. {{ $rekamMedis->dokter->name ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="record-section-heading">
                    <div class="record-section-heading-copy">
                        <p>Rekam Medis</p>
                        <h2>Ringkasan Pemeriksaan</h2>
                    </div>
                    <span class="record-complete-pill">Lengkap</span>
                </div>

                <div class="record-summary-grid">
                    <div class="record-summary-item">
                        <span>Tanggal Pemeriksaan</span>
                        <strong>{{ $rekamMedis->tanggal_pemeriksaan?->format('d F Y') ?? '-' }}</strong>
                    </div>
                    <div class="record-summary-item">
                        <span>Rumah Sakit</span>
                        <strong>{{ $rekamMedis->rumah_sakit }}</strong>
                    </div>
                    <div class="record-summary-item">
                        <span>Pasien</span>
                        <strong>{{ $patientName }}</strong>
                    </div>
                    <div class="record-summary-item">
                        <span>Dokter</span>
                        <strong>dr. {{ $rekamMedis->dokter->name ?? '-' }}</strong>
                    </div>
                    <div class="record-summary-item">
                        <span>Usia</span>
                        <strong>{{ $patient?->usia ?? '-' }} tahun</strong>
                    </div>
                    <div class="record-summary-item">
                        <span>Jenis Kelamin</span>
                        <strong>{{ $genderLabel }}</strong>
                    </div>
                </div>

                <div class="record-clinical-section">
                    <div class="record-clinical-heading">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                        </svg>
                        Informasi Klinis
                    </div>
                    <div class="record-clinical-fields">
                        <div class="record-clinical-field">
                            <span>Diagnosa</span>
                            <div class="record-clinical-box">{{ $rekamMedis->diagnosa }}</div>
                        </div>
                        <div class="record-clinical-field">
                            <span>Obat yang Diberikan</span>
                            <div class="record-clinical-box">{{ $rekamMedis->obat }}</div>
                        </div>
                        <div class="record-clinical-field">
                            <span>Alergi</span>
                            <div class="record-clinical-box {{ blank($rekamMedis->alergi) ? 'is-warning' : '' }}">
                                {{ $rekamMedis->alergi ?: 'Tidak ada alergi yang tercatat.' }}
                            </div>
                        </div>
                    </div>
                </div>
            </article>

            @if($attachmentCount > 0)
                <article class="surface-panel record-attachment-panel">
                    <div class="record-section-heading">
                        <div class="record-section-heading-copy">
                            <p>Berkas</p>
                            <h2>Lampiran Medis</h2>
                        </div>
                        <span class="record-attachment-count">{{ $attachmentCount }} lampiran</span>
                    </div>

                    <div class="record-attachment-grid">
                        @if($rekamMedis->foto_rontgen)
                            <div class="record-attachment-card">
                                <span class="record-attachment-label">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                        <path d="m21 15-5-5L5 21"></path>
                                    </svg>
                                    Foto Rontgen
                                </span>
                                <img
                                    src="{{ route('rekam-medis.file.view', [$rekamMedis->id, 'foto_rontgen']) }}"
                                    alt="Foto rontgen"
                                    class="record-image-preview"
                                >
                                <div class="record-attachment-actions">
                                    <a href="{{ route('rekam-medis.file.view', [$rekamMedis->id, 'foto_rontgen']) }}" target="_blank" class="btn btn-primary record-file-action">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                        Lihat Rontgen
                                    </a>
                                    <a href="{{ route('rekam-medis.file', [$rekamMedis->id, 'foto_rontgen']) }}" class="btn btn-secondary record-file-action">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                            <path d="m7 10 5 5 5-5"></path>
                                            <path d="M12 15V3"></path>
                                        </svg>
                                        Unduh
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if($rekamMedis->hasil_lab)
                            <div class="record-attachment-card">
                                <span class="record-attachment-label">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"></path>
                                        <path d="M14 2v6h6"></path>
                                        <path d="M16 13H8"></path>
                                    </svg>
                                    Hasil Lab (PDF)
                                </span>
                                <div class="record-pdf-preview">
                                    @if($hasilLabPreviewDataUrl)
                                        <iframe class="attachment-frame" src="{{ $hasilLabPreviewDataUrl }}" title="Pratinjau Hasil Lab"></iframe>
                                    @else
                                        <div class="readonly-field">Pratinjau PDF tidak tersedia.</div>
                                    @endif
                                </div>
                                <div class="record-attachment-actions">
                                    <a href="{{ route('rekam-medis.file.view', [$rekamMedis->id, 'hasil_lab']) }}" target="_blank" class="btn btn-primary record-file-action">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                        Lihat Hasil Lab
                                    </a>
                                    <a href="{{ route('rekam-medis.file', [$rekamMedis->id, 'hasil_lab']) }}" class="btn btn-secondary record-file-action">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                            <path d="m7 10 5 5 5-5"></path>
                                            <path d="M12 15V3"></path>
                                        </svg>
                                        Unduh
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </article>
            @endif
        </section>

        <aside class="record-side-stack">
            <section class="surface-panel record-side-card">
                <h3>Navigasi Cepat</h3>
                <div class="record-quick-list">
                    <a href="{{ url()->previous() }}" class="record-quick-link">
                        <span>Kembali</span>
                        <span class="record-quick-action" title="Halaman sebelumnya" aria-label="Halaman sebelumnya">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="m15 18-6-6 6-6"></path>
                            </svg>
                        </span>
                    </a>
                    @if(auth()->user()->role === 'dokter')
                        <a href="{{ route('rekam-medis.doctor') }}" class="record-quick-link">
                            <span>Rekam medis saya</span>
                            <span class="record-quick-action" title="Buka" aria-label="Buka">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="m9 18 6-6-6-6"></path>
                                </svg>
                            </span>
                        </a>
                    @elseif(auth()->user()->role === 'pasien')
                        <a href="{{ route('rekam-medis.my') }}" class="record-quick-link">
                            <span>Rekam medis saya</span>
                            <span class="record-quick-action" title="Buka" aria-label="Buka">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="m9 18 6-6-6-6"></path>
                                </svg>
                            </span>
                        </a>
                    @endif
                </div>
            </section>

            <section class="surface-panel record-side-card">
                <h3>Info Kunjungan</h3>
                <div class="record-visit-info">
                    <div class="record-visit-info-row">
                        <span class="record-side-label">ID Rekam Medis</span>
                        <strong>{{ $recordNumber }}</strong>
                    </div>
                    <div class="record-visit-info-row">
                        <span class="record-side-label">Tanggal Dibuat</span>
                        <strong>{{ $rekamMedis->created_at?->format('d F Y, H:i') ?? '-' }}</strong>
                    </div>
                    <div class="record-visit-info-row">
                        <span class="record-side-label">Status</span>
                        <span class="status-badge status-{{ $visitStatus }}">{{ $visitStatusLabel }}</span>
                    </div>
                </div>
            </section>
        </aside>
    </div>
</x-role-shell>
