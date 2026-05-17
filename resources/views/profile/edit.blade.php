@php
    $defaultProfileSection = match (true) {
        $errors->updatePassword->any() => 'password',
        session('status') === 'password-updated' => 'password',
        $errors->userDeletion->any() => 'delete',
        $errors->has('code') => 'verification',
        session('status') === 'email-change-code-sent' && $pendingEmailChange => 'verification',
        default => 'account',
    };

    $profileSections = [
        'account',
        ...($pendingEmailChange ? ['verification'] : []),
        'password',
        'status',
        'delete',
    ];

    if (in_array(request('section'), $profileSections, true)) {
        $defaultProfileSection = request('section');
    }
@endphp

<x-role-shell title="Profil" page-title="Profil" active="profile">
    @push('styles')
        <style>
            .profile-settings-shell {
                display: grid;
                grid-template-columns: minmax(220px, 248px) minmax(0, 1fr);
                gap: 18px;
                align-items: start;
            }
            .profile-settings-nav {
                position: sticky;
                top: 100px;
                display: grid;
                gap: 6px;
                padding: 10px;
            }
            .profile-settings-nav button {
                width: 100%;
                min-height: 44px;
                display: flex;
                align-items: center;
                gap: 11px;
                padding: 10px 12px;
                border: 0;
                border-left: 3px solid transparent;
                border-radius: 8px;
                background: transparent;
                color: #17312f;
                font: inherit;
                text-align: left;
                cursor: pointer;
            }
            .profile-settings-nav button:hover,
            .profile-settings-nav button.is-active {
                background: #dff3ef;
                color: #0f766e;
            }
            .profile-settings-nav button.is-active {
                border-left-color: #0f766e;
                font-weight: 600;
            }
            .profile-settings-nav svg {
                width: 18px;
                height: 18px;
                flex: 0 0 18px;
                fill: none;
                stroke: currentColor;
                stroke-width: 1.9;
                stroke-linecap: round;
                stroke-linejoin: round;
            }
            .profile-settings-content {
                min-width: 0;
            }
            .profile-settings-panel {
                display: grid;
                gap: 18px;
            }
            .profile-settings-panel[hidden] {
                display: none;
            }
            .profile-section-header {
                display: grid;
                gap: 5px;
            }
            .profile-section-header h2 {
                margin: 0;
            }
            .profile-section-header p {
                margin: 0;
                color: #60716e;
            }
            .profile-photo-editor {
                grid-template-columns: 104px minmax(0, 1fr);
                gap: 18px;
                padding: 18px;
            }
            .profile-photo-preview {
                width: 104px;
                height: 104px;
                border-radius: 999px;
            }
            .profile-status-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
            }
            .profile-status-item {
                min-height: 96px;
                display: grid;
                gap: 8px;
                align-content: center;
                padding: 16px;
                border: 1px solid #d9e3df;
                border-radius: 8px;
                background: #f7f9f8;
            }
            .profile-status-item span {
                color: #60716e;
                font-size: 0.82rem;
            }
            .profile-status-item strong {
                overflow-wrap: anywhere;
            }
            .profile-password-form {
                display: grid;
                gap: 18px;
            }
            .profile-password-current {
                display: grid;
                gap: 14px;
                padding: 18px;
                border: 1px solid #d9e3df;
                border-radius: 8px;
                background: #f8fbfa;
            }
            .profile-password-current-copy {
                display: grid;
                gap: 3px;
            }
            .profile-password-current-copy span {
                color: #60716e;
                font-size: 0.78rem;
                font-weight: 700;
                text-transform: uppercase;
            }
            .profile-password-current-copy strong {
                color: #17312f;
                font-size: 1rem;
            }
            .profile-password-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }
            .profile-password-match {
                display: block;
                margin-top: 6px;
                color: #be123c;
                font-size: 0.82rem;
                font-weight: 600;
            }
            .profile-password-match[hidden] {
                display: none;
            }
            .profile-password-form input[aria-invalid="true"] {
                border-color: #e11d48 !important;
                box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.12) !important;
            }
            .profile-password-hint {
                margin: 0;
                color: #60716e;
                font-size: 0.88rem;
            }
            .profile-danger-panel {
                border-color: #fecdd3;
            }
            .profile-danger-panel .profile-section-header h2 {
                color: #9f1239;
            }
            @media (max-width: 960px) {
                .profile-settings-shell {
                    grid-template-columns: 1fr;
                }
                .profile-settings-nav {
                    position: static;
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }
            @media (max-width: 720px) {
                .profile-settings-nav,
                .profile-status-grid,
                .profile-password-grid {
                    grid-template-columns: 1fr;
                }
                .profile-photo-editor {
                    grid-template-columns: 1fr;
                }
            }
        </style>
    @endpush

    <div class="profile-settings-shell" data-profile-settings data-default-section="{{ $defaultProfileSection }}">
        <nav class="surface-panel profile-settings-nav" aria-label="Sub menu profil">
            <button type="button" class="{{ $defaultProfileSection === 'account' ? 'is-active' : '' }}" data-profile-section-target="account">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                </svg>
                <span>Informasi Akun</span>
            </button>

            @if($pendingEmailChange)
                <button type="button" class="{{ $defaultProfileSection === 'verification' ? 'is-active' : '' }}" data-profile-section-target="verification">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                        <path d="m3 7 9 6 9-6"></path>
                        <path d="m15 16 2 2 4-4"></path>
                    </svg>
                    <span>Verifikasi Email</span>
                </button>
            @endif

            <button type="button" class="{{ $defaultProfileSection === 'password' ? 'is-active' : '' }}" data-profile-section-target="password">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="5" y="10" width="14" height="10" rx="2"></rect>
                    <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                </svg>
                <span>Ubah Password</span>
            </button>

            <button type="button" class="{{ $defaultProfileSection === 'status' ? 'is-active' : '' }}" data-profile-section-target="status">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
                <span>Status Akun</span>
            </button>

            <button type="button" class="{{ $defaultProfileSection === 'delete' ? 'is-active' : '' }}" data-profile-section-target="delete">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 6h18"></path>
                    <path d="M8 6V4h8v2"></path>
                    <path d="M19 6 18 20a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                    <path d="M10 11v6"></path>
                    <path d="M14 11v6"></path>
                </svg>
                <span>Hapus Akun</span>
            </button>
        </nav>

        <div class="profile-settings-content">
            <section class="surface-panel profile-settings-panel" data-profile-section-panel="account" @if($defaultProfileSection !== 'account') hidden @endif>
                <div class="profile-section-header">
                    <h2>Informasi akun</h2>
                    <p>Perbarui identitas utama dan foto profil akun Anda.</p>
                </div>

                @if(session('status') === 'profile-updated')
                    <div class="alert alert-success">Profil berhasil diperbarui.</div>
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
                            <div class="field-control">
                                <span class="field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <circle cx="12" cy="8" r="4"></circle>
                                        <path d="M4 21a8 8 0 0 1 16 0"></path>
                                    </svg>
                                </span>
                                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required>
                            </div>
                            @foreach($errors->get('name') as $message)
                                <small class="field-error">{{ $message }}</small>
                            @endforeach
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <div class="field-control">
                                <span class="field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                        <path d="m3 7 9 6 9-6"></path>
                                    </svg>
                                </span>
                                <input id="email" name="email" type="email" value="{{ old('email', $pendingEmailChange?->new_email ?? $user->email) }}" required>
                            </div>
                            @foreach($errors->get('email') as $message)
                                <small class="field-error">{{ $message }}</small>
                            @endforeach
                        </div>

                        @if($user->role === 'pasien')
                            <div class="form-group">
                                <label for="username">Username</label>
                                <div class="field-control">
                                    <span class="field-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M4 4h16v16H4z"></path>
                                            <path d="M8 9h8"></path>
                                            <path d="M8 15h8"></path>
                                        </svg>
                                    </span>
                                    <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}" required>
                                </div>
                                @foreach($errors->get('username') as $message)
                                    <small class="field-error">{{ $message }}</small>
                                @endforeach
                            </div>
                            <div class="form-group">
                                <label for="nik">NIK</label>
                                <div class="field-control">
                                    <span class="field-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24">
                                            <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                                            <circle cx="8" cy="10" r="2"></circle>
                                            <path d="M13 9h5"></path>
                                            <path d="M13 13h5"></path>
                                            <path d="M6 15h4"></path>
                                        </svg>
                                    </span>
                                    <input id="nik" name="nik" type="text" value="{{ old('nik', $user->nik) }}" maxlength="16">
                                </div>
                                @foreach($errors->get('nik') as $message)
                                    <small class="field-error">{{ $message }}</small>
                                @endforeach
                            </div>
                            <div class="form-group">
                                <label for="tanggal_lahir">Tanggal Lahir</label>
                                <div class="field-control">
                                    <span class="field-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24">
                                            <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                            <path d="M16 2v4"></path>
                                            <path d="M8 2v4"></path>
                                            <path d="M3 10h18"></path>
                                        </svg>
                                    </span>
                                    <input id="tanggal_lahir" name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir', $user->tanggal_lahir ? \Carbon\Carbon::parse($user->tanggal_lahir)->format('Y-m-d') : '') }}">
                                </div>
                                @foreach($errors->get('tanggal_lahir') as $message)
                                    <small class="field-error">{{ $message }}</small>
                                @endforeach
                            </div>
                        @else
                            <div class="form-group">
                                <label>Username</label>
                                <div class="field-control">
                                    <span class="field-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M4 4h16v16H4z"></path>
                                            <path d="M8 9h8"></path>
                                            <path d="M8 15h8"></path>
                                        </svg>
                                    </span>
                                    <div class="readonly-field">{{ $user->username }}</div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>ID Staff</label>
                                <div class="field-control">
                                    <span class="field-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24">
                                            <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                                            <circle cx="8" cy="10" r="2"></circle>
                                            <path d="M13 9h5"></path>
                                            <path d="M13 13h5"></path>
                                            <path d="M6 15h4"></path>
                                        </svg>
                                    </span>
                                    <div class="readonly-field">{{ $user->id_dokter ?? '-' }}</div>
                                </div>
                            </div>
                            @if($user->role === 'dokter')
                                <div class="form-group">
                                    <label>Poli</label>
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
                                        <div class="readonly-field">{{ $user->poli ?? '-' }}</div>
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>

                    <div class="inline-actions">
                        <button type="submit" class="btn btn-primary">Simpan Profil</button>
                    </div>
                </form>
            </section>

            @if($pendingEmailChange)
                <section class="surface-panel profile-settings-panel" data-profile-section-panel="verification" @if($defaultProfileSection !== 'verification') hidden @endif>
                    <div class="profile-section-header">
                        <h2>Verifikasi email baru</h2>
                        <p>Masukkan kode 6 digit yang dikirim ke <strong>{{ $pendingEmailChange->new_email }}</strong>.</p>
                    </div>

                    @if(session('status') === 'email-change-code-sent')
                        <div class="alert alert-success">Kode verifikasi sudah dikirim ke email baru.</div>
                    @endif

                    <form method="POST" action="{{ route('profile.email-change.verify') }}" class="form-grid">
                        @csrf
                        <div class="form-group">
                            <label for="code">Kode verifikasi</label>
                            <div class="field-control">
                                <span class="field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <rect x="3" y="11" width="18" height="10" rx="2"></rect>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                    </svg>
                                </span>
                                <input id="code" name="code" type="text" inputmode="numeric" maxlength="6" required>
                            </div>
                            @foreach($errors->get('code') as $message)
                                <small class="field-error">{{ $message }}</small>
                            @endforeach
                        </div>
                        <div class="inline-actions">
                            <button type="submit" class="btn btn-primary">Verifikasi Email</button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('profile.email-change.resend') }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary">Kirim Ulang Kode</button>
                    </form>
                </section>
            @endif

            <section class="surface-panel profile-settings-panel" data-profile-section-panel="password" @if($defaultProfileSection !== 'password') hidden @endif>
                <div class="profile-section-header">
                    <h2>Ubah password</h2>
                    <p>Gunakan password baru yang kuat dan tidak mudah ditebak.</p>
                </div>

                @if(session('status') === 'password-updated')
                    <div class="alert alert-success">Password berhasil diperbarui.</div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="profile-password-form" data-password-form>
                    @csrf
                    @method('put')

                    <div class="profile-password-current">
                        <div class="profile-password-current-copy">
                            <span>Langkah 1</span>
                            <strong>Verifikasi password saat ini</strong>
                        </div>
                        <div class="form-group">
                            <label for="current_password">Password Saat Ini</label>
                            <div class="field-control">
                                <span class="field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <rect x="5" y="10" width="14" height="10" rx="2"></rect>
                                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                    </svg>
                                </span>
                                <input id="current_password" name="current_password" type="password" autocomplete="current-password" required>
                            </div>
                            @foreach($errors->updatePassword->get('current_password') as $message)
                                <small class="field-error">{{ $message }}</small>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <p class="profile-password-hint">Masukkan password baru, lalu ulangi kembali untuk memastikan keduanya sama.</p>
                    </div>

                    <div class="profile-password-grid">
                        <div class="form-group">
                            <label for="password">Password Baru</label>
                            <div class="field-control">
                                <span class="field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <rect x="5" y="10" width="14" height="10" rx="2"></rect>
                                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                    </svg>
                                </span>
                                <input id="password" name="password" type="password" autocomplete="new-password" required data-new-password>
                            </div>
                            @foreach($errors->updatePassword->get('password') as $message)
                                <small class="field-error">{{ $message }}</small>
                            @endforeach
                        </div>
                        <div class="form-group">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <div class="field-control">
                                <span class="field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M9 12 11 14 15 10"></path>
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"></path>
                                    </svg>
                                </span>
                                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required data-password-confirmation>
                            </div>
                            <small class="profile-password-match" data-password-match-message hidden>Password baru dan konfirmasi password berbeda.</small>
                        </div>
                    </div>
                    <div class="inline-actions">
                        <button type="submit" class="btn btn-primary" data-password-submit>Simpan Password</button>
                    </div>
                </form>
            </section>

            <section class="surface-panel profile-settings-panel" data-profile-section-panel="status" @if($defaultProfileSection !== 'status') hidden @endif>
                <div class="profile-section-header">
                    <h2>Status akun</h2>
                    <p>Ringkasan status dan identitas akun yang sedang digunakan.</p>
                </div>

                <div class="profile-status-grid">
                    <div class="profile-status-item">
                        <span>Role</span>
                        <strong>{{ ucfirst($user->role) }}</strong>
                    </div>
                    <div class="profile-status-item">
                        <span>Email aktif</span>
                        <strong>{{ $user->email }}</strong>
                    </div>
                    <div class="profile-status-item">
                        <span>Status email</span>
                        <strong>{{ $user->hasVerifiedEmail() ? 'Terverifikasi' : 'Belum terverifikasi' }}</strong>
                    </div>
                </div>
            </section>

            <section class="surface-panel profile-settings-panel profile-danger-panel" data-profile-section-panel="delete" @if($defaultProfileSection !== 'delete') hidden @endif>
                <div class="profile-section-header">
                    <h2>Hapus akun</h2>
                    <p>Aksi ini bersifat permanen dan tidak dapat dibatalkan.</p>
                </div>

                @if($canDeleteOwnAccount)
                    <form method="POST" action="{{ route('profile.destroy') }}" class="form-grid">
                        @csrf
                        @method('delete')
                        <div class="form-group">
                            <label for="delete_password">Password</label>
                            <div class="field-control">
                                <span class="field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <rect x="5" y="10" width="14" height="10" rx="2"></rect>
                                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                    </svg>
                                </span>
                                <input id="delete_password" name="password" type="password" required>
                            </div>
                            @foreach($errors->userDeletion->get('password') as $message)
                                <small class="field-error">{{ $message }}</small>
                            @endforeach
                        </div>
                        <div class="inline-actions">
                            <button type="submit" class="btn btn-delete">Hapus Akun</button>
                        </div>
                    </form>
                @else
                    <p class="muted">Akun admin terakhir tidak bisa dihapus sebelum ada admin lain.</p>
                @endif
            </section>
        </div>
    </div>

    @push('scripts')
        <script>
            (() => {
                const shell = document.querySelector('[data-profile-settings]');

                if (!shell) {
                    return;
                }

                const buttons = [...shell.querySelectorAll('[data-profile-section-target]')];
                const panels = [...shell.querySelectorAll('[data-profile-section-panel]')];
                const validSections = buttons.map(button => button.dataset.profileSectionTarget);

                function activateSection(section, updateHash = true) {
                    if (!validSections.includes(section)) {
                        return;
                    }

                    buttons.forEach(button => {
                        const isActive = button.dataset.profileSectionTarget === section;
                        button.classList.toggle('is-active', isActive);
                        button.setAttribute('aria-current', isActive ? 'page' : 'false');
                    });

                    panels.forEach(panel => {
                        panel.hidden = panel.dataset.profileSectionPanel !== section;
                    });

                    if (updateHash) {
                        history.replaceState(null, '', `#profile-${section}`);
                    }
                }

                const hashSection = window.location.hash.replace('#profile-', '');
                activateSection(validSections.includes(hashSection) ? hashSection : shell.dataset.defaultSection, false);

                buttons.forEach(button => {
                    button.addEventListener('click', () => {
                        activateSection(button.dataset.profileSectionTarget);
                    });
                });

                window.addEventListener('hashchange', () => {
                    const section = window.location.hash.replace('#profile-', '');

                    if (validSections.includes(section)) {
                        activateSection(section, false);
                    }
                });

                const passwordForm = shell.querySelector('[data-password-form]');
                const newPasswordInput = passwordForm?.querySelector('[data-new-password]');
                const confirmationInput = passwordForm?.querySelector('[data-password-confirmation]');
                const mismatchMessage = passwordForm?.querySelector('[data-password-match-message]');
                let hasPasswordMismatch = false;

                function syncPasswordConfirmationState() {
                    if (!newPasswordInput || !confirmationInput || !mismatchMessage) {
                        return;
                    }

                    const hasBothValues = newPasswordInput.value !== '' && confirmationInput.value !== '';
                    hasPasswordMismatch = hasBothValues && newPasswordInput.value !== confirmationInput.value;

                    confirmationInput.setCustomValidity(hasPasswordMismatch ? 'Password baru dan konfirmasi password harus sama.' : '');
                    confirmationInput.setAttribute('aria-invalid', hasPasswordMismatch ? 'true' : 'false');
                    mismatchMessage.hidden = !hasPasswordMismatch;
                }

                newPasswordInput?.addEventListener('input', syncPasswordConfirmationState);
                confirmationInput?.addEventListener('input', syncPasswordConfirmationState);
                passwordForm?.addEventListener('submit', event => {
                    syncPasswordConfirmationState();

                    if (hasPasswordMismatch && confirmationInput) {
                        event.preventDefault();
                        confirmationInput.reportValidity();
                    }
                });
            })();
        </script>
    @endpush
</x-role-shell>
