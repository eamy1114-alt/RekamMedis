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
            ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => route('dashboard.admin')],
            ['key' => 'data-vk', 'label' => 'Data VK', 'href' => route('dashboard.admin').'#data-vk'],
            ['key' => 'users', 'label' => 'Manajemen User', 'href' => route('dashboard.admin').'#users'],
            ['key' => 'logs', 'label' => 'Log Aktivitas', 'href' => route('dashboard.admin').'#logs'],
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
<body class="role-shell-body unified-role-shell">
    <div class="role-app">
        <header class="dashboard-header">
            <a href="{{ route($dashboardRoute) }}" class="admin-brand">
                <img src="{{ asset('rekam-medis-logo.svg') }}" alt="Logo Rekam Medis Digital" class="admin-brand-logo">
                <span class="admin-brand-copy">
                    <strong>Rekam Medis Digital</strong>
                    <small>Dashboard {{ $roleLabel }}</small>
                </span>
            </a>

            <div class="header-actions">
                {{ $headerActions ?? '' }}
                <a href="{{ route('profile.edit') }}" class="admin-profile-link" aria-label="Buka profil">
                    @if($user?->profile_photo_url)
                        <img src="{{ $user->profile_photo_url }}" alt="Foto profil {{ $user->name }}" class="profile-avatar is-image">
                    @else
                        <span class="profile-avatar" aria-hidden="true">{{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}</span>
                    @endif
                    <span class="admin-profile-copy">
                        <strong>{{ $user?->name ?? 'Pengguna' }}</strong>
                        <small>Lihat profil</small>
                    </span>
                </a>
            </div>
        </header>

        <div class="dashboard-shell">
            <aside class="sidebar">
                <div class="profile-sidebar">
                    @if($user?->profile_photo_url)
                        <img src="{{ $user->profile_photo_url }}" alt="Foto profil {{ $user->name }}" class="profile-avatar is-image">
                    @else
                        <div class="profile-avatar" aria-hidden="true">{{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}</div>
                    @endif
                    <h4>{{ $user?->name ?? 'Pengguna' }}</h4>
                    @if($role === 'admin')
                        <p>Super Admin</p>
                    @elseif($role === 'dokter')
                        <p>ID Staff: {{ $user?->id_dokter ?? '-' }}</p>
                        <p>{{ $user?->poli ?? 'Poli belum diatur' }}</p>
                    @elseif($role === 'perawat')
                        <p>ID Staff: {{ $user?->id_dokter ?? '-' }}</p>
                    @else
                        <p>{{ $user?->email ?? '' }}</p>
                    @endif
                </div>

                <nav aria-label="Navigasi utama">
                    <ul class="sidebar-menu">
                        @foreach($navigation as $item)
                            <li>
                                <a href="{{ $item['href'] ?? route($item['route']) }}" class="{{ $active === $item['key'] ? 'active' : '' }}">
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                        <li>
                            <a href="{{ route('profile.edit') }}" class="{{ $active === 'profile' ? 'active' : '' }}">
                                Profil
                            </a>
                        </li>
                    </ul>
                </nav>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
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
