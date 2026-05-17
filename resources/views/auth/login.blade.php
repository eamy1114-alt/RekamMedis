<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rekam Medis Digital</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body.login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background:
                linear-gradient(rgba(238, 245, 251, 0.68), rgba(238, 245, 251, 0.68)),
                url('{{ asset('login-background-hospital.png') }}') center / cover no-repeat fixed !important;
            color: #17312d;
            font-family: 'Poppins', sans-serif;
        }
        .login-shell {
            width: min(1080px, 100%);
            min-height: 640px;
            display: grid;
            grid-template-columns: minmax(320px, 0.95fr) minmax(420px, 1fr);
            border: 1px solid #d7e6df;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 16px 42px rgba(15, 23, 42, 0.06);
            overflow: hidden;
        }
        .visual-panel {
            position: relative;
            min-height: 640px;
            background: #1d5fd4;
        }
        .visual-panel::after {
            content: '';
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg, rgba(10, 53, 123, 0.16), rgba(10, 53, 123, 0.54)),
                linear-gradient(90deg, rgba(21, 82, 187, 0.3), rgba(21, 82, 187, 0));
        }
        .visual-panel img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            object-position: center;
        }
        .visual-copy {
            position: absolute;
            z-index: 1;
            right: 28px;
            bottom: 28px;
            left: 28px;
            color: #fff;
        }
        .visual-copy span {
            display: inline-block;
            margin-bottom: 10px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .visual-copy h2 {
            max-width: 300px;
            color: #fff;
            font-size: clamp(1.45rem, 2vw, 1.9rem);
            line-height: 1.25;
        }
        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 42px;
        }
        .form-wrap {
            width: min(380px, 100%);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }
        .brand-logo {
            width: 52px;
            height: 52px;
            flex: 0 0 52px;
            display: block;
            object-fit: contain;
            border: 1px solid #d7e6df;
            border-radius: 8px;
            background: #fff;
        }
        .brand h1 {
            color: #0b3f3a;
            font-size: 1.18rem;
        }
        .brand p,
        .helper {
            color: #61736e;
            font-size: 0.88rem;
        }
        .field {
            margin-top: 16px;
        }
        .login-heading {
            margin-bottom: 22px;
        }
        .login-heading h2 {
            margin-bottom: 6px;
            color: #0b3f3a;
            font-size: 1.5rem;
        }
        label {
            display: block;
            margin-bottom: 7px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        input:not([type="checkbox"]) {
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            border: 1px solid #bfd8cf;
            border-radius: 8px;
            background: #fff;
            font-size: 0.95rem;
        }
        .captcha-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .captcha-img {
            min-width: 150px;
            border: 1px solid #d7e6df;
            border-radius: 8px;
        }
        .refresh-btn,
        .submit-btn {
            border: 0;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }
        .refresh-btn {
            min-height: 38px;
            padding: 0 12px;
        }
        .submit-btn {
            width: 100%;
            min-height: 44px;
            margin-top: 20px;
            background: #0f766e;
            color: #fff;
        }
        .actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 14px;
            font-size: 0.88rem;
        }
        .actions label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            font-weight: 500;
        }
        .error {
            margin-bottom: 14px;
            padding: 10px 12px;
            border-radius: 8px;
            background: #ffe4e6;
            color: #be123c;
            font-size: 0.88rem;
        }
        .field-error {
            display: block;
            margin-top: 6px;
            color: #be123c;
            font-size: 0.82rem;
        }
        a {
            color: #0f766e;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        @media (max-width: 860px) {
            body.login-page {
                align-items: stretch;
                padding: 16px;
            }
            .login-shell {
                min-height: 0;
                grid-template-columns: 1fr;
            }
            .visual-panel {
                min-height: 250px;
            }
            .visual-copy {
                right: 20px;
                bottom: 20px;
                left: 20px;
            }
            .visual-copy h2 {
                max-width: 260px;
                font-size: 1.35rem;
            }
            .form-panel {
                padding: 28px 22px;
            }
        }
        @media (max-width: 480px) {
            .captcha-row,
            .actions {
                align-items: stretch;
                flex-direction: column;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/app-theme.css') }}">
</head>
<body class="login-page">
    <main class="login-shell">
        <section class="visual-panel" aria-hidden="true">
            <img src="{{ asset('login-medical-team.png') }}" alt="">
            <div class="visual-copy">
                <span>Rekam Medis Digital</span>
                <h2>Layanan kesehatan yang lebih terhubung.</h2>
            </div>
        </section>

        <section class="form-panel">
            <div class="form-wrap">
                <div class="brand">
                    <img src="{{ asset('rekam-medis-logo.svg') }}" alt="Logo Rekam Medis Digital" class="brand-logo">
                    <div>
                        <h1>Rekam Medis Digital</h1>
                        <p>Login untuk semua pengguna</p>
                    </div>
                </div>

                <div class="login-heading">
                    <h2>Masuk</h2>
                    <p class="helper">Gunakan akun Anda untuk melanjutkan.</p>
                </div>

                @if(session('status'))
                    <div class="error">{{ session('status') }}</div>
                @endif
                @if($errors->any())
                    <div class="error">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="field">
                        <label for="username">Username</label>
                        <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username">
                        @foreach($errors->get('username') as $message)
                            <small class="field-error">{{ $message }}</small>
                        @endforeach
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password">
                    </div>

                    <div class="field">
                        <label for="captcha">Kode Keamanan</label>
                        <div class="captcha-row">
                            <img src="{{ route('captcha') }}" alt="Captcha" id="captcha-img" class="captcha-img">
                            <button type="button" class="btn-secondary refresh-btn" onclick="refreshCaptcha()">Refresh</button>
                        </div>
                        <input id="captcha" type="text" name="captcha" required>
                        @foreach($errors->get('captcha') as $message)
                            <small class="field-error">{{ $message }}</small>
                        @endforeach
                    </div>

                    <div class="actions">
                        <label for="remember">
                            <input id="remember" type="checkbox" name="remember">
                            Ingat saya
                        </label>
                        <a href="{{ route('password.request') }}">Lupa password?</a>
                    </div>

                    <button type="submit" class="submit-btn">Masuk</button>
                </form>

                <p class="helper" style="margin-top:16px;">
                    Belum punya akun pasien?
                    <a href="{{ route('register.pasien') }}">Daftar pasien</a>
                </p>
            </div>
        </section>
    </main>

    <script>
        function refreshCaptcha() {
            document.getElementById('captcha-img').src = "{{ route('captcha') }}?" + Math.random();
        }
    </script>
    <script src="{{ asset('js/global-loading.js') }}"></script>
    <script src="{{ asset('js/password-toggle.js') }}"></script>
</body>
</html>
