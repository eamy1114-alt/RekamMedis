<x-role-shell title="Buat Rekam Medis" page-title="Buat Rekam Medis" active="doctor-records">
    <div class="dashboard-grid">
        <section class="surface-panel">
            <form method="POST" action="{{ route('rekam-medis.store') }}" enctype="multipart/form-data" class="form-grid">
                @csrf
                <input type="hidden" name="pasien_id" value="{{ $pasien->id }}">

                @if($errors->any())
                    <div class="alert alert-error">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <div class="form-grid two">
                    <div class="form-group">
                        <label>Nama Pasien</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                                </svg>
                            </span>
                            <div class="readonly-field">{{ $pasien->nama_lengkap }}</div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Nama Dokter</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M8 2v4"></path>
                                    <path d="M16 2v4"></path>
                                    <path d="M6 4h12"></path>
                                    <path d="M12 14a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"></path>
                                    <path d="M5 22a7 7 0 0 1 14 0"></path>
                                </svg>
                            </span>
                            <div class="readonly-field">dr. {{ auth()->user()->name }}</div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="diagnosa">Diagnosa</label>
                    <div class="field-control is-textarea">
                        <span class="field-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                            </svg>
                        </span>
                        <textarea id="diagnosa" name="diagnosa" rows="4" required>{{ old('diagnosa') }}</textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label for="obat">Obat yang Diberikan</label>
                    <div class="field-control is-textarea">
                        <span class="field-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"></path>
                                <path d="m8.5 8.5 7 7"></path>
                            </svg>
                        </span>
                        <textarea id="obat" name="obat" rows="3" required>{{ old('obat') }}</textarea>
                    </div>
                </div>

                <div class="form-grid two">
                    <div class="form-group">
                        <label for="alergi">Alergi Pasien</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"></path>
                                    <path d="m8.5 8.5 7 7"></path>
                                </svg>
                            </span>
                            <input id="alergi" type="text" name="alergi" value="{{ old('alergi') }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_pemeriksaan">Tanggal Pemeriksaan</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                    <path d="M16 2v4"></path>
                                    <path d="M8 2v4"></path>
                                    <path d="M3 10h18"></path>
                                </svg>
                            </span>
                            <input id="tanggal_pemeriksaan" type="date" name="tanggal_pemeriksaan" value="{{ old('tanggal_pemeriksaan', date('Y-m-d')) }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="rumah_sakit">Rumah Sakit</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M3 21h18"></path>
                                    <path d="M5 21V7l7-4 7 4v14"></path>
                                    <path d="M9 9h6"></path>
                                    <path d="M12 6v6"></path>
                                    <path d="M9 17h6"></path>
                                </svg>
                            </span>
                            <input id="rumah_sakit" type="text" name="rumah_sakit" value="{{ old('rumah_sakit', 'RSUD Banyumas') }}" required>
                        </div>
                    </div>
                </div>

                <div class="panel-grid two">
                    <div class="form-group">
                        <label for="foto_rontgen">Foto Rontgen / Scan</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <path d="m21 15-5-5L5 21"></path>
                                </svg>
                            </span>
                            <input id="foto_rontgen" type="file" name="foto_rontgen" accept="image/*">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="hasil_lab">Hasil Lab</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"></path>
                                    <path d="M14 2v6h6"></path>
                                </svg>
                            </span>
                            <input id="hasil_lab" type="file" name="hasil_lab" accept="application/pdf">
                        </div>
                    </div>
                </div>

                <div class="inline-actions">
                    <button type="submit" class="btn btn-primary">Simpan Rekam Medis</button>
                    <a href="{{ route('dashboard.dokter') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </section>

        <aside class="surface-panel">
            <h3>Ringkasan pasien</h3>
            <div class="summary-list">
                <div>
                    <span class="muted">Usia</span>
                    <strong>{{ $pasien->usia }} tahun</strong>
                </div>
                <div>
                    <span class="muted">Status</span>
                    <strong>{{ ucfirst($pasien->status) }}</strong>
                </div>
                <div>
                    <span class="muted">Catatan perawat</span>
                    <strong>{{ $pasien->catatan_perawat ?: '-' }}</strong>
                </div>
            </div>
        </aside>
    </div>
</x-role-shell>
