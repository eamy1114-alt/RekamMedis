@props([
    'title' => 'Dashboard',
    'pageTitle' => null,
    'active' => null,
])

@php
    $user = auth()->user();
    $role = $user?->role;
    $roleLabel = match ($role) {
        'admin' => 'Admin',
        'dokter' => 'Dokter',
        'perawat' => 'Perawat',
        'pasien' => 'Pasien',
        default => 'Pengguna',
    };
    $dashboardRoute = match ($role) {
        'admin' => 'dashboard.admin',
        'dokter' => 'dashboard.dokter',
        'perawat' => 'dashboard.perawat',
        'pasien' => 'dashboard.pasien',
        default => 'dashboard',
    };
    $navigation = match ($role) {
        'dokter' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'route' => 'dashboard.dokter'],
            ['key' => 'approved', 'label' => 'Akses Disetujui', 'route' => 'akses.approved'],
            ['key' => 'doctor-records', 'label' => 'Rekam Medis Saya', 'route' => 'rekam-medis.doctor'],
        ],
        'perawat' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'route' => 'dashboard.perawat'],
        ],
        'pasien' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'route' => 'dashboard.pasien'],
            ['key' => 'my-records', 'label' => 'Rekam Medis Saya', 'route' => 'rekam-medis.my'],
            ['key' => 'complaint-create', 'label' => 'Buat Keluhan Baru', 'route' => 'keluhan.create'],
            ['key' => 'complaint-history', 'label' => 'Riwayat Keluhan', 'route' => 'keluhan.riwayat'],
        ],
        'admin' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'route' => 'dashboard.admin'],
        ],
        default => [],
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - Rekam Medis Digital</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard-system.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/role-shell.css') }}">
    @stack('styles')
</head>
<body class="role-shell-body">
    <div class="role-app">
        <header class="dashboard-header">
            <a href="{{ route($dashboardRoute) }}" class="brand-lockup">
                <span class="brand-mark">RM</span>
                <span>
                    <strong>Rekam Medis</strong>
                    <small>{{ $roleLabel }}</small>
                </span>
            </a>

            <div class="header-actions">
                {{ $headerActions ?? '' }}
                <a href="{{ route('profile.edit') }}" class="header-profile">
                    @if($user?->profile_photo_url)
                        <img src="{{ $user->profile_photo_url }}" alt="" class="profile-avatar compact is-image">
                    @else
                        <span class="profile-avatar compact" aria-hidden="true">{{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}</span>
                    @endif
                    <span>
                        <strong>{{ $user?->name ?? 'Pengguna' }}</strong>
                        <small>{{ $roleLabel }}</small>
                    </span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Logout</button>
                </form>
            </div>
        </header>

        <div class="dashboard-shell">
            <aside class="sidebar">
                <div class="profile">
                    @if($user?->profile_photo_url)
                        <img src="{{ $user->profile_photo_url }}" alt="Foto profil {{ $user->name }}" class="profile-avatar is-image">
                    @else
                        <div class="profile-avatar" aria-hidden="true">{{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}</div>
                    @endif
                    <h4>{{ $user?->name ?? 'Pengguna' }}</h4>
                    @if($role === 'dokter')
                        <p>ID Staff: {{ $user?->id_dokter ?? '-' }}</p>
                        <p>{{ $user?->poli ?? 'Poli belum diatur' }}</p>
                    @elseif($role === 'perawat')
                        <p>ID Staff: {{ $user?->id_dokter ?? '-' }}</p>
                    @else
                        <p>{{ $user?->email ?? '' }}</p>
                    @endif
                </div>

                <nav class="nav-menu" aria-label="Navigasi utama">
                    @foreach($navigation as $item)
                        <a href="{{ route($item['route']) }}" class="{{ $active === $item['key'] ? 'active' : '' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                    <a href="{{ route('profile.edit') }}" class="{{ $active === 'profile' ? 'active' : '' }}">
                        Profil
                    </a>
                </nav>
            </aside>

            <main class="content">
                <section class="page-heading">
                    <p>{{ $roleLabel }}</p>
                    <h1>{{ $pageTitle ?? $title }}</h1>
                </section>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-error">{{ session('error') }}</div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    @stack('scripts')
    <script src="{{ asset('js/password-toggle.js') }}"></script>
</body>
</html>
