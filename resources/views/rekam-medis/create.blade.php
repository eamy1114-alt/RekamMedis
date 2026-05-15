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
                        <div class="readonly-field">{{ $pasien->nama_lengkap }}</div>
                    </div>
                    <div class="form-group">
                        <label>Nama Dokter</label>
                        <div class="readonly-field">dr. {{ auth()->user()->name }}</div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="diagnosa">Diagnosa</label>
                    <textarea id="diagnosa" name="diagnosa" rows="4" required>{{ old('diagnosa') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="obat">Obat yang Diberikan</label>
                    <textarea id="obat" name="obat" rows="3" required>{{ old('obat') }}</textarea>
                </div>

                <div class="form-grid two">
                    <div class="form-group">
                        <label for="alergi">Alergi Pasien</label>
                        <input id="alergi" type="text" name="alergi" value="{{ old('alergi') }}">
                    </div>
                    <div class="form-group">
                        <label for="tanggal_pemeriksaan">Tanggal Pemeriksaan</label>
                        <input id="tanggal_pemeriksaan" type="date" name="tanggal_pemeriksaan" value="{{ old('tanggal_pemeriksaan', date('Y-m-d')) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="rumah_sakit">Rumah Sakit</label>
                        <input id="rumah_sakit" type="text" name="rumah_sakit" value="{{ old('rumah_sakit', 'RSUD Banyumas') }}" required>
                    </div>
                </div>

                <div class="panel-grid two">
                    <div class="form-group">
                        <label for="foto_rontgen">Foto Rontgen / Scan</label>
                        <input id="foto_rontgen" type="file" name="foto_rontgen" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label for="hasil_lab">Hasil Lab</label>
                        <input id="hasil_lab" type="file" name="hasil_lab" accept="application/pdf">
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
