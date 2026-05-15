<x-role-shell title="Profil" page-title="Profil" active="profile">
    <div class="dashboard-grid">
        <section class="dashboard-stack">
            <article class="surface-panel">
                <h2>Informasi akun</h2>

                @if(session('status') === 'profile-updated')
                    <div class="alert alert-success">Profil berhasil diperbarui.</div>
                @elseif(session('status') === 'email-change-code-sent')
                    <div class="alert alert-success">Kode verifikasi sudah dikirim ke email baru.</div>
                @elseif(session('status') === 'email-updated')
                    <div class="alert alert-success">Email berhasil diperbarui dan sudah terverifikasi.</div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}" class="form-grid" enctype="multipart/form-data">
                    @csrf
                    @method('patch')

                    <div class="profile-photo-editor">
                        @if($user->profile_photo_url)
                            <img src="{{ $user->profile_photo_url }}" alt="Foto profil {{ $user->name }}" class="profile-photo-preview">
                        @else
                            <div class="profile-photo-preview fallback" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                        @endif

                        <div class="form-group">
                            <label for="profile_photo">Foto Profil</label>
                            <input id="profile_photo" name="profile_photo" type="file" accept="image/png,image/jpeg,image/webp">
                            <small class="muted">JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                            @foreach($errors->get('profile_photo') as $message)
                                <small class="field-error">{{ $message }}</small>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-grid two">
                        <div class="form-group">
                            <label for="name">Nama Lengkap</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required>
                            @foreach($errors->get('name') as $message)
                                <small class="field-error">{{ $message }}</small>
                            @endforeach
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $pendingEmailChange?->new_email ?? $user->email) }}" required>
                            @foreach($errors->get('email') as $message)
                                <small class="field-error">{{ $message }}</small>
                            @endforeach
                        </div>

                        @if($user->role === 'pasien')
                            <div class="form-group">
                                <label for="username">Username</label>
                                <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}" required>
                                @foreach($errors->get('username') as $message)
                                    <small class="field-error">{{ $message }}</small>
                                @endforeach
                            </div>
                            <div class="form-group">
                                <label for="nik">NIK</label>
                                <input id="nik" name="nik" type="text" value="{{ old('nik', $user->nik) }}" maxlength="16">
                                @foreach($errors->get('nik') as $message)
                                    <small class="field-error">{{ $message }}</small>
                                @endforeach
                            </div>
                            <div class="form-group">
                                <label for="tanggal_lahir">Tanggal Lahir</label>
                                <input id="tanggal_lahir" name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir', $user->tanggal_lahir ? \Carbon\Carbon::parse($user->tanggal_lahir)->format('Y-m-d') : '') }}">
                                @foreach($errors->get('tanggal_lahir') as $message)
                                    <small class="field-error">{{ $message }}</small>
                                @endforeach
                            </div>
                        @else
                            <div class="form-group">
                                <label>Username</label>
                                <div class="readonly-field">{{ $user->username }}</div>
                            </div>
                            <div class="form-group">
                                <label>ID Staff</label>
                                <div class="readonly-field">{{ $user->id_dokter ?? '-' }}</div>
                            </div>
                            @if($user->role === 'dokter')
                                <div class="form-group">
                                    <label>Poli</label>
                                    <div class="readonly-field">{{ $user->poli ?? '-' }}</div>
                                </div>
                            @endif
                        @endif
                    </div>

                    <div class="inline-actions">
                        <button type="submit" class="btn btn-primary">Simpan Profil</button>
                    </div>
                </form>
            </article>

            @if($pendingEmailChange)
                <article class="surface-panel">
                    <h2>Verifikasi email baru</h2>
                    <p class="muted">Masukkan kode 6 digit yang dikirim ke <strong>{{ $pendingEmailChange->new_email }}</strong>.</p>
                    <form method="POST" action="{{ route('profile.email-change.verify') }}" class="form-grid">
                        @csrf
                        <div class="form-group">
                            <label for="code">Kode verifikasi</label>
                            <input id="code" name="code" type="text" inputmode="numeric" maxlength="6" required>
                            @foreach($errors->get('code') as $message)
                                <small class="field-error">{{ $message }}</small>
                            @endforeach
                        </div>
                        <div class="inline-actions">
                            <button type="submit" class="btn btn-primary">Verifikasi Email</button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('profile.email-change.resend') }}" style="margin-top:12px;">
                        @csrf
                        <button type="submit" class="btn btn-secondary">Kirim Ulang Kode</button>
                    </form>
                </article>
            @endif

            <article class="surface-panel">
                <h2>Ubah password</h2>
                <form method="POST" action="{{ route('password.update') }}" class="form-grid">
                    @csrf
                    @method('put')
                    <div class="form-grid two">
                        <div class="form-group">
                            <label for="current_password">Password Saat Ini</label>
                            <input id="current_password" name="current_password" type="password">
                            @foreach($errors->updatePassword->get('current_password') as $message)
                                <small class="field-error">{{ $message }}</small>
                            @endforeach
                        </div>
                        <div class="form-group">
                            <label for="password">Password Baru</label>
                            <input id="password" name="password" type="password">
                            @foreach($errors->updatePassword->get('password') as $message)
                                <small class="field-error">{{ $message }}</small>
                            @endforeach
                        </div>
                        <div class="form-group">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password">
                        </div>
                    </div>
                    <div class="inline-actions">
                        <button type="submit" class="btn btn-primary">Simpan Password</button>
                    </div>
                </form>
            </article>
        </section>

        <aside class="dashboard-stack">
            <article class="surface-panel">
                <h3>Status akun</h3>
                <div class="summary-list">
                    <div>
                        <span class="muted">Role</span>
                        <strong>{{ ucfirst($user->role) }}</strong>
                    </div>
                    <div>
                        <span class="muted">Email aktif</span>
                        <strong>{{ $user->email }}</strong>
                    </div>
                    <div>
                        <span class="muted">Status email</span>
                        <strong>{{ $user->hasVerifiedEmail() ? 'Terverifikasi' : 'Belum terverifikasi' }}</strong>
                    </div>
                </div>
            </article>

            <article class="surface-panel">
                <h3>Hapus akun</h3>
                @if($canDeleteOwnAccount)
                    <p class="muted">Aksi ini akan menghapus akun secara permanen.</p>
                    <form method="POST" action="{{ route('profile.destroy') }}" class="form-grid">
                        @csrf
                        @method('delete')
                        <div class="form-group">
                            <label for="delete_password">Password</label>
                            <input id="delete_password" name="password" type="password" required>
                            @foreach($errors->userDeletion->get('password') as $message)
                                <small class="field-error">{{ $message }}</small>
                            @endforeach
                        </div>
                        <button type="submit" class="btn btn-delete">Hapus Akun</button>
                    </form>
                @else
                    <p class="muted">Akun admin terakhir tidak bisa dihapus sebelum ada admin lain.</p>
                @endif
            </article>
        </aside>
    </div>
</x-role-shell>
