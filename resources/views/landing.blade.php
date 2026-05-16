<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Rekam Medis Digital</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body.landing-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #fff;
            font-family: 'Poppins', sans-serif;
        }

        .landing-header {
            position: relative;
            z-index: 2;
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 16px clamp(18px, 4vw, 48px);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            color: #fff;
            text-decoration: none;
        }

        .brand-logo {
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            display: block;
            object-fit: contain;
            border-radius: 8px;
            background: #fff;
        }

        .brand-copy {
            display: grid;
            gap: 2px;
        }

        .brand-copy strong {
            color: #fff;
            font-size: 1.05rem;
            line-height: 1.2;
        }

        .brand-copy span {
            color: rgba(255, 255, 255, 0.78);
            font-size: 0.78rem;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link,
        .dropbtn {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 16px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .nav-link:hover,
        .dropbtn:hover,
        .menu-toggle:hover {
            background: rgba(255, 255, 255, 0.16);
            text-decoration: none;
        }

        .dropdown {
            position: relative;
        }

        .dropdown-content {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            z-index: 3;
            width: 190px;
            display: none;
            overflow: hidden;
            border: 1px solid rgba(15, 118, 110, 0.16);
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 18px 48px rgba(8, 47, 43, 0.18);
        }

        .dropdown-content a {
            display: block;
            padding: 12px 14px;
            color: #0f766e;
            text-decoration: none;
        }

        .dropdown-content a:hover {
            background: #e8f5f0;
        }

        .menu-toggle {
            display: none;
            width: 42px;
            height: 42px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            cursor: pointer;
        }

        .menu-toggle svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
        }

        .landing-hero {
            position: relative;
            min-height: calc(100vh - 148px);
            display: flex;
            align-items: center;
            padding: clamp(32px, 6vw, 72px) clamp(18px, 5vw, 72px);
        }

        .hero-content {
            position: relative;
            z-index: 1;
            width: min(680px, 100%);
        }

        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            color: rgba(255, 255, 255, 0.82);
            font-size: 0.82rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .hero-kicker::before {
            content: '';
            width: 34px;
            height: 2px;
            background: rgba(255, 255, 255, 0.82);
        }

        .landing-hero h1 {
            max-width: 620px;
            color: #fff;
            font-size: clamp(2.1rem, 4.4vw, 4rem);
            line-height: 1.08;
        }

        .landing-hero p {
            max-width: 540px;
            margin-top: 20px;
            color: rgba(255, 255, 255, 0.88);
            font-size: clamp(0.98rem, 1.6vw, 1.08rem);
            line-height: 1.75;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .hero-button {
            min-height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 20px;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 600;
            text-decoration: none;
        }

        .hero-button-primary {
            background: #0f766e;
            color: #fff;
        }

        .hero-button-secondary {
            border: 1px solid rgba(255, 255, 255, 0.32);
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            backdrop-filter: blur(8px);
        }

        .hero-button:hover {
            text-decoration: none;
        }

        .hero-button-primary:hover {
            background: #115e59;
        }

        .hero-button-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .landing-footer {
            position: relative;
            z-index: 2;
            min-height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 16px clamp(18px, 4vw, 48px);
            border-top: 1px solid rgba(255, 255, 255, 0.12);
        }

        .landing-footer p,
        .landing-footer span {
            color: rgba(255, 255, 255, 0.82);
            font-size: 0.85rem;
        }

        .footer-links {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .footer-links a {
            color: #fff;
            font-size: 0.85rem;
            text-decoration: none;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }

        @media (max-width: 720px) {
            .landing-header {
                min-height: 70px;
                flex-wrap: wrap;
            }

            .menu-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .header-actions {
                width: 100%;
                display: none;
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }

            .header-actions.show {
                display: flex;
            }

            .nav-link,
            .dropbtn {
                width: 100%;
            }

            .dropdown-content {
                position: static;
                width: 100%;
                margin-top: 10px;
            }

            .landing-hero {
                min-height: calc(100vh - 190px);
                align-items: flex-end;
                padding-top: 48px;
                padding-bottom: 42px;
            }

            .landing-hero h1 {
                max-width: 420px;
                font-size: 2rem;
            }

            .hero-actions {
                width: 100%;
            }

            .hero-button {
                flex: 1 1 180px;
            }

            .landing-footer {
                min-height: 88px;
                flex-direction: column;
                align-items: flex-start;
                justify-content: center;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/app-theme.css') }}">
</head>
<body class="landing-page">
    <header class="landing-header">
        <a href="{{ url('/') }}" class="brand">
            <img src="{{ asset('rekam-medis-logo.svg') }}" alt="Logo Rekam Medis Digital" class="brand-logo">
            <span class="brand-copy">
                <strong>Rekam Medis Digital</strong>
                <span>Platform layanan kesehatan</span>
            </span>
        </a>

        <button class="menu-toggle" type="button" aria-label="Buka menu" onclick="toggleMenu()">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 7H20M4 12H20M4 17H20" stroke-width="2" stroke-linecap="round"></path>
            </svg>
        </button>

        <nav class="header-actions" id="navbar">
            <div class="dropdown">
                <button class="dropbtn" type="button" onclick="toggleDropdown(this)">Registrasi</button>
                <div class="dropdown-content">
                    <a href="{{ url('/register/pasien') }}">Pasien</a>
                    <a href="{{ url('/register/dokter') }}">Dokter</a>
                    <a href="{{ url('/register/perawat') }}">Perawat</a>
                </div>
            </div>
            <a href="{{ route('login') }}" class="nav-link">Login</a>
        </nav>
    </header>

    <main class="landing-hero">
        <div class="hero-content">
            <span class="hero-kicker">Rekam Medis Digital</span>
            <h1>Layanan kesehatan yang lebih terhubung untuk setiap pasien.</h1>
            <p>
                Kelola data kesehatan dengan lebih aman, ringkas, dan mudah diakses oleh pasien,
                dokter, serta perawat dalam satu platform.
            </p>
            <div class="hero-actions">
                <a href="{{ route('login') }}" class="hero-button hero-button-primary">Masuk</a>
                <a href="{{ route('register.pasien') }}" class="hero-button hero-button-secondary">Daftar Pasien</a>
            </div>
        </div>
    </main>

    <footer class="landing-footer">
        <p>Patient-Centered Digital Health Medical Platform</p>
        <div class="footer-links">
            <a href="{{ route('login') }}">Login</a>
            <span>&copy; {{ date('Y') }} Rekam Medis Digital</span>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            document.getElementById('navbar').classList.toggle('show');
        }

        function toggleDropdown(button) {
            const content = button.nextElementSibling;

            document.querySelectorAll('.dropdown-content').forEach(item => {
                if (item !== content) {
                    item.style.display = 'none';
                }
            });

            content.style.display = content.style.display === 'block' ? 'none' : 'block';
        }

        window.onclick = function (event) {
            if (!event.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-content').forEach(item => {
                    item.style.display = 'none';
                });
            }
        };
    </script>
</body>
</html>
