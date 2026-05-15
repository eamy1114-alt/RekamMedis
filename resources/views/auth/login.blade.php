<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rekam Medis Digital</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #f3f8f6;
            color: #17312d;
            font-family: 'Poppins', sans-serif;
        }
        .login-shell {
            width: min(420px, 100%);
            border: 1px solid #d7e6df;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 16px 42px rgba(15, 23, 42, 0.06);
            padding: 28px;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }
        .brand-mark {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: #0f766e;
            color: #fff;
            font-weight: 700;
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
            background: #e8f5f0;
            color: #17312d;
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
<body>
    <main class="login-shell">
        <div class="brand">
            <span class="brand-mark">RM</span>
            <div>
                <h1>Rekam Medis Digital</h1>
                <p>Login untuk semua pengguna</p>
            </div>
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
                    <button type="button" class="refresh-btn" onclick="refreshCaptcha()">Refresh</button>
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
    </main>

    <script>
        function refreshCaptcha() {
            document.getElementById('captcha-img').src = "{{ route('captcha') }}?" + Math.random();
        }
    </script>
    <script src="{{ asset('js/password-toggle.js') }}"></script>
</body>
</html>
