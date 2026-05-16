@php
    $patientName = $pasien->nama_lengkap ?? '-';
    $patientInitial = strtoupper(substr($patientName !== '-' ? $patientName : 'P', 0, 1));
    $genderLabel = match ($pasien->jenis_kelamin) {
        'L' => 'Laki-laki',
        'P' => 'Perempuan',
        default => '-',
    };
    $statusLabel = $pasien->status === 'menunggu'
        ? 'Menunggu'
        : ($pasien->status === 'diproses' ? 'Diproses' : 'Selesai');
    $patientNumber = '#PSN-'.str_pad((string) $pasien->id, 5, '0', STR_PAD_LEFT);
@endphp

<x-role-shell title="Edit Keluhan & Data Medis" page-title="Edit Keluhan & Data Medis" active="dashboard">
    @push('styles')
        <style>
            .complaint-edit-layout {
                display: grid;
                grid-template-columns: minmax(0, 1fr) 260px;
                gap: 20px;
                align-items: start;
            }
            .complaint-edit-subtitle {
                margin: -10px 0 20px;
            }
            .complaint-edit-main {
                display: grid;
                gap: 18px;
            }
            .complaint-edit-panel {
                overflow: hidden;
                padding: 0;
            }
            .complaint-edit-patient-banner {
                display: flex;
                align-items: center;
                gap: 16px;
                padding: 20px 24px;
                border-bottom: 1px solid #d9e3df;
                background: #f8fbfa;
            }
            .complaint-edit-avatar {
                width: 48px;
                height: 48px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex: 0 0 48px;
                border-radius: 999px;
                background: #0f766e;
                color: #fff;
                font-weight: 700;
            }
            .complaint-edit-patient-copy {
                min-width: 0;
                display: grid;
                gap: 8px;
            }
            .complaint-edit-patient-copy h2 {
                margin: 0;
                font-size: 1rem;
            }
            .complaint-edit-meta {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }
            .complaint-edit-meta-pill {
                min-height: 28px;
                display: inline-flex;
                align-items: center;
                padding: 0 10px;
                border: 1px solid #d9e3df;
                border-radius: 999px;
                background: #fff;
                color: #17312f;
                font-size: 0.78rem;
                font-weight: 600;
            }
            .complaint-edit-section-heading {
                min-height: 60px;
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 0 24px;
                border-bottom: 1px solid #d9e3df;
                background: #f8fbfa;
            }
            .complaint-edit-section-heading h2 {
                margin: 0;
                font-size: 1rem;
            }
            .complaint-edit-section-icon {
                width: 30px;
                height: 30px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex: 0 0 30px;
                border-radius: 8px;
                background: #eef8f6;
                color: #0f766e;
            }
            .complaint-edit-section-icon svg {
                width: 16px;
                height: 16px;
                fill: none;
                stroke: currentColor;
                stroke-width: 1.8;
                stroke-linecap: round;
                stroke-linejoin: round;
            }
            .complaint-edit-info-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .complaint-edit-info-item {
                min-height: 66px;
                display: grid;
                align-content: center;
                gap: 5px;
                padding: 14px 24px;
                border-right: 1px solid #d9e3df;
                border-bottom: 1px solid #d9e3df;
            }
            .complaint-edit-info-item:nth-child(2n) {
                border-right: 0;
            }
            .complaint-edit-info-item.full {
                grid-column: 1 / -1;
                border-right: 0;
            }
            .complaint-edit-info-item span,
            .complaint-edit-side-label,
            .complaint-edit-help-list strong {
                color: #60716e;
                font-size: 0.78rem;
                font-weight: 700;
                text-transform: uppercase;
            }
            .complaint-edit-info-item strong {
                min-width: 0;
                overflow-wrap: anywhere;
            }
            .complaint-edit-form-body {
                display: grid;
                gap: 16px;
                padding: 22px 24px 24px;
            }
            .complaint-edit-form-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }
            .complaint-edit-help {
                margin-top: -8px;
                color: #60716e;
                font-size: 0.78rem;
            }
            .complaint-edit-actions {
                display: flex;
                justify-content: flex-end;
                gap: 10px;
                padding-top: 18px;
                border-top: 1px solid #d9e3df;
            }
            .complaint-edit-required {
                color: #b45309;
            }
            .complaint-edit-sidebar {
                position: sticky;
                top: 88px;
                display: grid;
                gap: 16px;
            }
            .complaint-edit-side-card {
                overflow: hidden;
                padding: 0;
            }
            .complaint-edit-side-card h3 {
                margin: 0;
                padding: 18px 20px;
                border-bottom: 1px solid #d9e3df;
                font-size: 1rem;
            }
            .complaint-edit-side-body {
                display: grid;
                gap: 18px;
                padding: 20px;
            }
            .complaint-edit-side-row {
                display: grid;
                gap: 5px;
            }
            .complaint-edit-help-list {
                display: grid;
                gap: 14px;
                margin: 0;
                padding: 20px 20px 20px 36px;
                color: #60716e;
                line-height: 1.55;
            }
            .complaint-edit-help-list li::marker {
                color: #0f766e;
            }
            .complaint-edit-alerts {
                display: grid;
                gap: 12px;
            }
            @media (max-width: 1080px) {
                .complaint-edit-layout {
                    grid-template-columns: 1fr;
                }
                .complaint-edit-sidebar {
                    position: static;
                }
            }
            @media (max-width: 720px) {
                .complaint-edit-patient-banner {
                    align-items: flex-start;
                    flex-direction: column;
                }
                .complaint-edit-info-grid,
                .complaint-edit-form-grid {
                    grid-template-columns: 1fr;
                }
                .complaint-edit-info-item {
                    border-right: 0;
                }
                .complaint-edit-actions {
                    flex-direction: column-reverse;
                }
                .complaint-edit-actions .btn {
                    width: 100%;
                }
            }
            @media (max-width: 640px) {
                .complaint-edit-patient-banner,
                .complaint-edit-section-heading,
                .complaint-edit-info-item,
                .complaint-edit-form-body {
                    padding-left: 18px;
                    padding-right: 18px;
                }
            }
        </style>
    @endpush

    <p class="muted complaint-edit-subtitle">Perbaiki atau tambahkan informasi keluhan dan data pemeriksaan pasien.</p>

    <div class="complaint-edit-layout">
        <section class="complaint-edit-main">
            @if($errors->any())
                <div class="complaint-edit-alerts">
                    <div class="alert alert-error">
                        @foreach($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                </div>
            @endif

            <article class="surface-panel complaint-edit-panel">
                <div class="complaint-edit-patient-banner">
                    <span class="complaint-edit-avatar" aria-hidden="true">{{ $patientInitial }}</span>
                    <div class="complaint-edit-patient-copy">
                        <h2>{{ $patientName }}</h2>
                        <div class="complaint-edit-meta">
                            <span class="complaint-edit-meta-pill">{{ $pasien->usia ?? '-' }} tahun</span>
                            <span class="complaint-edit-meta-pill">{{ $genderLabel }}</span>
                            <span class="complaint-edit-meta-pill">{{ $pasien->no_telp ?: '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="complaint-edit-section-heading">
                    <span class="complaint-edit-section-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M4 21a8 8 0 0 1 16 0"></path>
                        </svg>
                    </span>
                    <h2>Identitas Pasien</h2>
                </div>

                <div class="complaint-edit-info-grid">
                    <div class="complaint-edit-info-item">
                        <span>Nama Lengkap</span>
                        <strong>{{ $patientName }}</strong>
                    </div>
                    <div class="complaint-edit-info-item">
                        <span>No. Telepon</span>
                        <strong>{{ $pasien->no_telp ?: '-' }}</strong>
                    </div>
                    <div class="complaint-edit-info-item">
                        <span>Usia</span>
                        <strong>{{ $pasien->usia ?? '-' }} tahun</strong>
                    </div>
                    <div class="complaint-edit-info-item">
                        <span>Jenis Kelamin</span>
                        <strong>{{ $genderLabel }}</strong>
                    </div>
                    <div class="complaint-edit-info-item">
                        <span>Tanggal Daftar</span>
                        <strong>{{ $pasien->created_at?->format('d/m/Y H:i') ?? '-' }}</strong>
                    </div>
                    <div class="complaint-edit-info-item">
                        <span>Status</span>
                        <span class="status-badge status-{{ $pasien->status }}">{{ $statusLabel }}</span>
                    </div>
                    <div class="complaint-edit-info-item full">
                        <span>Alamat</span>
                        <strong>{{ $pasien->alamat ?: '-' }}</strong>
                    </div>
                </div>
            </article>

            <form method="POST" action="{{ route('pasien.update-keluhan', $pasien->id) }}" class="complaint-edit-main">
                @csrf
                @method('PUT')

                <article class="surface-panel complaint-edit-panel">
                    <div class="complaint-edit-section-heading">
                        <span class="complaint-edit-section-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4Z"></path>
                            </svg>
                        </span>
                        <h2>Keluhan Pasien</h2>
                    </div>
                    <div class="complaint-edit-form-body">
                        <div class="form-group">
                            <label for="keluhan">Keluhan Utama <span class="complaint-edit-required">*</span></label>
                            <textarea id="keluhan" name="keluhan" rows="6" placeholder="Jelaskan keluhan pasien secara detail..." required>{{ old('keluhan', $pasien->keluhan) }}</textarea>
                        </div>
                    </div>
                </article>

                <article class="surface-panel complaint-edit-panel">
                    <div class="complaint-edit-section-heading">
                        <span class="complaint-edit-section-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                            </svg>
                        </span>
                        <h2>Data Pemeriksaan</h2>
                    </div>
                    <div class="complaint-edit-form-body">
                        <div class="complaint-edit-form-grid">
                            <div class="form-group">
                                <label for="tekanan_darah">Tekanan Darah (Tensi)</label>
                                <input id="tekanan_darah" type="text" name="tekanan_darah" value="{{ old('tekanan_darah', $pasien->tekanan_darah) }}" placeholder="Contoh: 120/80">
                                <p class="complaint-edit-help">Format: sistol/diastol (mmHg)</p>
                            </div>
                            <div class="form-group">
                                <label for="suhu">Suhu Tubuh (&deg;C)</label>
                                <input id="suhu" type="number" name="suhu" step="0.1" value="{{ old('suhu', $pasien->suhu) }}" placeholder="Contoh: 36.5">
                                <p class="complaint-edit-help">Normal: 36.1 - 37.2 &deg;C</p>
                            </div>
                            <div class="form-group">
                                <label for="berat_badan">Berat Badan (kg)</label>
                                <input id="berat_badan" type="number" name="berat_badan" step="0.1" value="{{ old('berat_badan', $pasien->berat_badan) }}" placeholder="Contoh: 65">
                            </div>
                            <div class="form-group">
                                <label for="tinggi_badan">Tinggi Badan (cm)</label>
                                <input id="tinggi_badan" type="number" name="tinggi_badan" value="{{ old('tinggi_badan', $pasien->tinggi_badan) }}" placeholder="Contoh: 165">
                            </div>
                        </div>
                    </div>
                </article>

                <article class="surface-panel complaint-edit-panel">
                    <div class="complaint-edit-section-heading">
                        <span class="complaint-edit-section-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"></path>
                                <path d="M14 2v6h6"></path>
                                <path d="M16 13H8"></path>
                                <path d="M16 17H8"></path>
                            </svg>
                        </span>
                        <h2>Catatan Perawat</h2>
                    </div>
                    <div class="complaint-edit-form-body">
                        <div class="form-group">
                            <label for="catatan_perawat">Catatan Perawat</label>
                            <textarea id="catatan_perawat" name="catatan_perawat" rows="5" placeholder="Catatan tambahan dari perawat...">{{ old('catatan_perawat', $pasien->catatan_perawat) }}</textarea>
                        </div>
                        <div class="complaint-edit-actions">
                            <a href="{{ route('dashboard.perawat') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </div>
                </article>
            </form>
        </section>

        <aside class="complaint-edit-sidebar">
            <section class="surface-panel complaint-edit-side-card">
                <h3>Info Keluhan</h3>
                <div class="complaint-edit-side-body">
                    <div class="complaint-edit-side-row">
                        <span class="complaint-edit-side-label">ID Pasien</span>
                        <strong>{{ $patientNumber }}</strong>
                    </div>
                    <div class="complaint-edit-side-row">
                        <span class="complaint-edit-side-label">Tanggal Masuk</span>
                        <strong>{{ $pasien->created_at?->format('d/m/Y') ?? '-' }}</strong>
                    </div>
                    <div class="complaint-edit-side-row">
                        <span class="complaint-edit-side-label">Status Saat Ini</span>
                        <span class="status-badge status-{{ $pasien->status }}">{{ $statusLabel }}</span>
                    </div>
                </div>
            </section>

            <section class="surface-panel complaint-edit-side-card">
                <h3>Panduan Pengisian</h3>
                <ul class="complaint-edit-help-list">
                    <li>Keluhan utama wajib diisi secara lengkap dan jelas.</li>
                    <li>Tekanan darah diisi dalam format <strong>120/80</strong>.</li>
                    <li>Suhu tubuh normal berkisar antara 36.1 - 37.2 &deg;C.</li>
                    <li>Catatan perawat bersifat opsional namun membantu dokter.</li>
                </ul>
            </section>
        </aside>
    </div>
</x-role-shell>
