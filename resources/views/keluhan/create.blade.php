<x-role-shell title="Buat Keluhan Baru" page-title="Buat Keluhan Baru" active="complaint-create">
    <section class="surface-panel">
        <form method="POST" action="{{ route('keluhan.store') }}" class="form-grid">
            @csrf

            <div class="form-section">
                <h2>Data diri</h2>
                <div class="form-grid two">
                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input id="nama_lengkap" type="text" name="nama_lengkap" value="{{ old('nama_lengkap', auth()->user()->name) }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="usia">Usia</label>
                        <input id="usia" type="number" name="usia" value="{{ old('usia') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih</option>
                            <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="poli_tujuan">Poli Tujuan</label>
                        <select id="poli_tujuan" name="poli_tujuan" required>
                            <option value="">Pilih poli</option>
                            @foreach(config('poli.options') as $poli)
                                <option value="{{ $poli }}" @selected(old('poli_tujuan') === $poli)>{{ $poli }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="no_telp">No. Telepon / WhatsApp</label>
                        <input id="no_telp" type="tel" name="no_telp" value="{{ old('no_telp') }}">
                    </div>
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="2">{{ old('alamat') }}</textarea>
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
                            <select name="{{ $field }}">
                                <option value="tidak" @selected(old($field, 'tidak') === 'tidak')>Tidak</option>
                                <option value="ya" @selected(old($field) === 'ya')>Ya</option>
                                <option value="tidak_tahu" @selected(old($field) === 'tidak_tahu')>Tidak tahu</option>
                            </select>
                        </div>
                    @endforeach
                    <div class="form-group">
                        <label for="alergi_obat">Alergi obat</label>
                        <select id="alergi_obat" name="alergi_obat">
                            <option value="tidak" @selected(old('alergi_obat', 'tidak') === 'tidak')>Tidak</option>
                            <option value="ya" @selected(old('alergi_obat') === 'ya')>Ya</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="alergi_obat_detail">Detail alergi obat</label>
                        <input id="alergi_obat_detail" type="text" name="alergi_obat_detail" value="{{ old('alergi_obat_detail') }}">
                    </div>
                    <div class="form-group">
                        <label for="riwayat_operasi">Riwayat operasi</label>
                        <select id="riwayat_operasi" name="riwayat_operasi">
                            <option value="tidak" @selected(old('riwayat_operasi', 'tidak') === 'tidak')>Tidak</option>
                            <option value="ya" @selected(old('riwayat_operasi') === 'ya')>Ya</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="operasi_detail">Detail operasi</label>
                    <textarea id="operasi_detail" name="operasi_detail" rows="2">{{ old('operasi_detail') }}</textarea>
                </div>
            </div>

            <div class="form-section">
                <h2>Keluhan utama</h2>
                <div class="form-group">
                    <label for="keluhan">Keluhan yang dirasakan</label>
                    <textarea id="keluhan" name="keluhan" rows="4" required>{{ old('keluhan') }}</textarea>
                </div>
                <div class="form-grid two">
                    <div class="form-group">
                        <label for="lama_keluhan">Lama keluhan</label>
                        <input id="lama_keluhan" type="text" name="lama_keluhan" value="{{ old('lama_keluhan') }}">
                    </div>
                    <div class="form-group">
                        <label for="perkembangan_keluhan">Perkembangan keluhan</label>
                        <select id="perkembangan_keluhan" name="perkembangan_keluhan">
                            <option value="">Pilih</option>
                            <option value="memberat" @selected(old('perkembangan_keluhan') === 'memberat')>Memberat</option>
                            <option value="mereda" @selected(old('perkembangan_keluhan') === 'mereda')>Mereda</option>
                            <option value="tetap" @selected(old('perkembangan_keluhan') === 'tetap')>Tetap</option>
                            <option value="naik_turun" @selected(old('perkembangan_keluhan') === 'naik_turun')>Naik turun</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="sudah_minum_obat">Sudah minum obat</label>
                        <select id="sudah_minum_obat" name="sudah_minum_obat">
                            <option value="tidak" @selected(old('sudah_minum_obat', 'tidak') === 'tidak')>Tidak</option>
                            <option value="ya" @selected(old('sudah_minum_obat') === 'ya')>Ya</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="obat_diminum">Obat yang diminum</label>
                        <input id="obat_diminum" type="text" name="obat_diminum" value="{{ old('obat_diminum') }}">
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
