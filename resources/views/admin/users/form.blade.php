<label>Nama</label>
<input type="text" name="name" value="{{ old('name', $user?->name) }}" required>

<label>Email</label>
<input type="email" name="email" value="{{ old('email', $user?->email) }}" required>

<label>Username</label>
<input type="text" name="username" value="{{ old('username', $user?->username) }}" required>

<label>Password {{ $user ? '(kosongkan jika tidak diubah)' : '' }}</label>
<input type="password" name="password" {{ $user ? '' : 'required' }}>

<label>Konfirmasi Password</label>
<input type="password" name="password_confirmation" {{ $user ? '' : 'required' }}>

<label>Role</label>
<select name="role" id="roleInput" required>
    @foreach(['admin', 'dokter', 'perawat', 'pasien'] as $role)
        <option value="{{ $role }}" @selected(old('role', $user?->role) === $role)>{{ ucfirst($role) }}</option>
    @endforeach
</select>

<div data-role-section="staff">
    <label>ID Dokter / ID Perawat</label>
    <input type="text" name="id_dokter" value="{{ old('id_dokter', $user?->id_dokter) }}">
</div>

<div data-role-section="poli">
    <label>Poli</label>
    <select name="poli">
        <option value="">Pilih poli</option>
        @foreach(config('poli.options') as $poli)
            <option value="{{ $poli }}" @selected(old('poli', $user?->poli) === $poli)>{{ $poli }}</option>
        @endforeach
    </select>
</div>

<div data-role-section="patient">
    <label>NIK Pasien</label>
    <input type="text" name="nik" value="{{ old('nik', $user?->nik) }}" maxlength="16">

    <label>Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $user?->tanggal_lahir) }}">
</div>

<script>
    (function () {
        const roleInput = document.getElementById('roleInput');
        const staffSection = document.querySelector('[data-role-section="staff"]');
        const poliSection = document.querySelector('[data-role-section="poli"]');
        const patientSection = document.querySelector('[data-role-section="patient"]');

        if (!roleInput || !staffSection || !poliSection || !patientSection) {
            return;
        }

        function toggleRoleSections() {
            const role = roleInput.value;
            const isStaff = role === 'dokter' || role === 'perawat';
            const isPatient = role === 'pasien';

            staffSection.hidden = !isStaff;
            poliSection.hidden = !isStaff;
            patientSection.hidden = !isPatient;
        }

        roleInput.addEventListener('change', toggleRoleSections);
        toggleRoleSections();
    })();
</script>
