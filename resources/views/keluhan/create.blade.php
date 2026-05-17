<x-role-shell title="Buat Keluhan Baru" page-title="Buat Keluhan Baru" active="complaint-create">
    <section class="surface-panel complaint-form-panel">
        <form method="POST" action="{{ route('keluhan.store') }}" class="form-grid complaint-form-layout">
            @csrf

            <div class="form-section">
                <h2>Data diri</h2>
                <div class="form-grid two">
                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                                </svg>
                            </span>
                            <input id="nama_lengkap" type="text" name="nama_lengkap" value="{{ old('nama_lengkap', auth()->user()->name) }}" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="usia">Usia</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                                </svg>
                            </span>
                            <input id="usia" type="number" name="usia" value="{{ $usia }}" readonly required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                            </span>
                            <select id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">Pilih</option>
                                <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                                <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="poli_tujuan">Poli Tujuan</label>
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
                            <select id="poli_tujuan" name="poli_tujuan" required>
                                <option value="">Pilih poli</option>
                                @foreach(config('poli.options') as $poli)
                                    <option value="{{ $poli }}" @selected(old('poli_tujuan') === $poli)>{{ $poli }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="no_telp">No. Telepon / WhatsApp</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.78.62 2.63a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.45-1.19a2 2 0 0 1 2.11-.45c.85.29 1.73.5 2.63.62A2 2 0 0 1 22 16.92Z"></path>
                                </svg>
                            </span>
                            <input id="no_telp" type="tel" name="no_telp" value="{{ old('no_telp') }}">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <div class="field-control is-textarea">
                        <span class="field-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                        </span>
                        <textarea id="alamat" name="alamat" rows="2">{{ old('alamat') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h2>Riwayat kesehatan</h2>
                <div class="panel-grid two">
                    @foreach([
                        'riwayat_jantung' => 'Riwayat penyakit jantung',
                        'hipertensi' => 'Hipertensi',
                        'diabetes' => 'Diabetes',
                    ] as $field => $label)
                        <div class="form-group">
                            <label>{{ $label }}</label>
                            <div class="field-control">
                                <span class="field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                                    </svg>
                                </span>
                                <select name="{{ $field }}">
                                    <option value="tidak" @selected(old($field, 'tidak') === 'tidak')>Tidak</option>
                                    <option value="ya" @selected(old($field) === 'ya')>Ya</option>
                                    <option value="tidak_tahu" @selected(old($field) === 'tidak_tahu')>Tidak tahu</option>
                                </select>
                            </div>
                        </div>
                    @endforeach
                    <div class="form-group">
                        <label for="alergi_obat">Alergi obat</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"></path>
                                    <path d="m8.5 8.5 7 7"></path>
                                </svg>
                            </span>
                            <select id="alergi_obat" name="alergi_obat">
                                <option value="tidak" @selected(old('alergi_obat', 'tidak') === 'tidak')>Tidak</option>
                                <option value="ya" @selected(old('alergi_obat') === 'ya')>Ya</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="alergi_obat_detail">Detail alergi obat</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"></path>
                                    <path d="M14 2v6h6"></path>
                                    <path d="M16 13H8"></path>
                                    <path d="M16 17H8"></path>
                                </svg>
                            </span>
                            <input id="alergi_obat_detail" type="text" name="alergi_obat_detail" value="{{ old('alergi_obat_detail') }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="riwayat_operasi">Riwayat operasi</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M14 10 4 20"></path>
                                    <path d="m20 4-6 6"></path>
                                    <path d="m15 5 4 4"></path>
                                    <path d="M5 15 9 19"></path>
                                </svg>
                            </span>
                            <select id="riwayat_operasi" name="riwayat_operasi">
                                <option value="tidak" @selected(old('riwayat_operasi', 'tidak') === 'tidak')>Tidak</option>
                                <option value="ya" @selected(old('riwayat_operasi') === 'ya')>Ya</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="operasi_detail">Detail operasi</label>
                    <div class="field-control is-textarea">
                        <span class="field-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"></path>
                                <path d="M14 2v6h6"></path>
                                <path d="M16 13H8"></path>
                                <path d="M16 17H8"></path>
                            </svg>
                        </span>
                        <textarea id="operasi_detail" name="operasi_detail" rows="2">{{ old('operasi_detail') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="form-section form-section--full">
                <h2>Keluhan utama</h2>
                <div class="form-group">
                    <label for="keluhan">Keluhan yang dirasakan</label>
                    <div class="field-control is-textarea">
                        <span class="field-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                            </svg>
                        </span>
                        <textarea id="keluhan" name="keluhan" rows="4" required>{{ old('keluhan') }}</textarea>
                    </div>
                </div>
                <div class="form-grid two">
                    <div class="form-group">
                        <label for="lama_keluhan">Lama keluhan</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 6v6l4 2"></path>
                                </svg>
                            </span>
                            <input id="lama_keluhan" type="text" name="lama_keluhan" value="{{ old('lama_keluhan') }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="perkembangan_keluhan">Perkembangan keluhan</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M3 17 9 11l4 4 8-8"></path>
                                    <path d="M14 7h7v7"></path>
                                </svg>
                            </span>
                            <select id="perkembangan_keluhan" name="perkembangan_keluhan">
                                <option value="">Pilih</option>
                                <option value="memberat" @selected(old('perkembangan_keluhan') === 'memberat')>Memberat</option>
                                <option value="mereda" @selected(old('perkembangan_keluhan') === 'mereda')>Mereda</option>
                                <option value="tetap" @selected(old('perkembangan_keluhan') === 'tetap')>Tetap</option>
                                <option value="naik_turun" @selected(old('perkembangan_keluhan') === 'naik_turun')>Naik turun</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="sudah_minum_obat">Sudah minum obat</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"></path>
                                    <path d="m8.5 8.5 7 7"></path>
                                </svg>
                            </span>
                            <select id="sudah_minum_obat" name="sudah_minum_obat">
                                <option value="tidak" @selected(old('sudah_minum_obat', 'tidak') === 'tidak')>Tidak</option>
                                <option value="ya" @selected(old('sudah_minum_obat') === 'ya')>Ya</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="obat_diminum">Obat yang diminum</label>
                        <div class="field-control">
                            <span class="field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"></path>
                                    <path d="m8.5 8.5 7 7"></path>
                                </svg>
                            </span>
                            <input id="obat_diminum" type="text" name="obat_diminum" value="{{ old('obat_diminum') }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="inline-actions">
                <button type="submit" class="btn btn-primary">Kirim Konsultasi</button>
                <a href="{{ route('dashboard.pasien') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </section>
</x-role-shell>
