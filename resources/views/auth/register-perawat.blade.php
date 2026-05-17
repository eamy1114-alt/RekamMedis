<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Perawat - Rekam Medis Digital</title>
    <link rel="stylesheet" href="{{ asset('css/app-theme.css') }}">
</head>
<body class="registration-page">
    <a href="{{ url('/home') }}" class="back-home-link" aria-label="Kembali ke beranda">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M19 12H5"></path>
            <path d="M12 19l-7-7 7-7"></path>
        </svg>
        <span>Kembali ke Beranda</span>
    </a>

    <main class="registration-shell">
        <section class="registration-card">
            <div class="registration-header">
                <img src="{{ asset('rekam-medis-logo.svg') }}" alt="Logo Rekam Medis Digital" class="registration-logo">
                <div>
                    <p class="registration-kicker">Registrasi Perawat</p>
                    <h1>Buat akun perawat baru</h1>
                    <p>Lengkapi identitas perawat untuk mulai mengelola data layanan pasien.</p>
                </div>
            </div>

            <div class="registration-body">
                @if(session('error'))
                    <div class="registration-alert alert-error">{{ session('error') }}</div>
                @endif

                @if($errors->any())
                    <div class="registration-alert alert-error">
                        @foreach($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ url('/register/perawat') }}">
                    @csrf

                    <div class="registration-grid">
                        <div class="registration-field is-full">
                            <label for="name">Nama Lengkap</label>
                            <div class="field-control">
                                <span class="field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M20 21a8 8 0 0 0-16 0"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </span>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required autocomplete="name">
                            </div>
                        </div>

                        <div class="registration-field">
                            <label for="id_perawat">ID Perawat</label>
                            <div class="field-control">
                                <span class="field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                        <path d="M7 9h4"></path>
                                        <path d="M7 13h6"></path>
                                        <circle cx="17" cy="11" r="2"></circle>
                                    </svg>
                                </span>
                                <input id="id_perawat" type="text" name="id_perawat" value="{{ old('id_perawat') }}" placeholder="Masukkan ID perawat" required>
                            </div>
                        </div>

                        <div class="registration-field">
                            <label for="email">Email</label>
                            <div class="field-control">
                                <span class="field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                        <path d="m3 7 9 6 9-6"></path>
                                    </svg>
                                </span>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email aktif" required autocomplete="email">
                            </div>
                        </div>

                        <div class="registration-field">
                            <label for="password">Password</label>
                            <div class="field-control">
                                <span class="field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <rect x="5" y="10" width="14" height="10" rx="2"></rect>
                                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                    </svg>
                                </span>
                                <input id="password" type="password" name="password" placeholder="Buat password" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="registration-field">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <div class="field-control">
                                <span class="field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"></path>
                                        <path d="m9 12 2 2 4-4"></path>
                                    </svg>
                                </span>
                                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Konfirmasi password" required autocomplete="new-password">
                            </div>
                        </div>
                    </div>

                    <div class="registration-actions">
                        <button type="submit" class="registration-submit">Daftar Sekarang</button>
                    </div>
                </form>

                <p class="registration-footer">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}">Masuk di sini</a>
                </p>
            </div>
        </section>
    </main>

    <script src="{{ asset('js/global-loading.js') }}"></script>
    <script src="{{ asset('js/password-toggle.js') }}"></script>
</body>
</html>
