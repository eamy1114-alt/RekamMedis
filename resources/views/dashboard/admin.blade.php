<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="current-user-id" content="{{ auth()->id() }}">
    <meta name="current-user-role" content="{{ auth()->user()->role }}">
    <title>Dashboard Admin - Rekam Medis Digital</title>
    @vite('resources/js/app.js')
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(120deg, #e0f2f1, #b2dfdb);
            color: #004d40;
            min-height: 100vh;
        }
        
        /* Header */
        header {
            background: linear-gradient(90deg, #009688, #4db6ac);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            flex-wrap: wrap;
        }
        .admin-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: inherit;
            text-decoration: none;
        }
        .admin-brand-logo {
            width: 42px;
            height: 42px;
            display: block;
            object-fit: contain;
            border: 1px solid rgba(255,255,255,0.28);
            border-radius: 8px;
            background: white;
        }
        .admin-brand-copy {
            display: grid;
            gap: 2px;
        }
        .admin-brand-copy strong {
            color: white;
            font-size: 1rem;
        }
        .admin-brand-copy small {
            color: rgba(255,255,255,0.78);
            font-size: 0.76rem;
        }
        .admin-profile-link {
            min-height: 46px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 6px 10px 6px 6px;
            border: 1px solid rgba(255,255,255,0.24);
            border-radius: 8px;
            background: rgba(255,255,255,0.08);
            color: inherit;
            text-decoration: none;
        }
        .admin-profile-link:hover {
            background: rgba(255,255,255,0.16);
            text-decoration: none;
        }
        .admin-profile-link .profile-avatar {
            width: 34px;
            height: 34px;
            margin: 0;
            border-color: rgba(255,255,255,0.32);
            border-radius: 8px;
            background: rgba(255,255,255,0.16);
            color: white;
            font-size: 0.85rem;
        }
        .admin-profile-copy {
            display: grid;
            gap: 1px;
        }
        .admin-profile-copy strong {
            color: white;
            font-size: 0.92rem;
        }
        .admin-profile-copy small {
            color: rgba(255,255,255,0.78);
            font-size: 0.74rem;
        }
        
        /* Container */
        .dashboard-container {
            display: flex;
            min-height: calc(100vh - 80px);
        }
        
        /* Sidebar */
        /* Content */
        .content {
            flex: 1;
            padding: 25px;
        }
        
        /* Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .stat-card-copy {
            display: grid;
            gap: 2px;
            text-align: left;
        }
        .stat-card .icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            flex: 0 0 48px;
            border-radius: 12px;
            background: #e0f2f1;
            color: #00796b;
        }
        .stat-card .icon svg {
            width: 24px;
            height: 24px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .stat-card .value { font-size: 28px; font-weight: bold; color: #00796b; }
        .stat-card .label { color: #666; font-size: 14px; }
        
        /* Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
        }
        .data-table th, .data-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        .data-table th {
            background: #009688;
            color: white;
        }
        .data-table tr:hover { background: #f5f5f5; }
        
        /* Buttons */
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
        }
        .btn-primary { background: #00796b; color: white; }
        .btn-primary:hover { background: #004d40; }
        .btn-edit { background: #ffb74d; color: white; }
        .btn-edit:hover { background: #f57c00; }
        .btn-delete { background: #e57373; color: white; }
        .btn-delete:hover { background: #c62828; }
        .btn-success { background: #4caf50; color: white; }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            width: 500px;
            max-width: 90%;
            padding: 25px;
            border-radius: 12px;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #b2dfdb;
        }
        .modal-header h3 { color: #00796b; }
        .close-modal {
            font-size: 24px;
            cursor: pointer;
            color: #999;
        }
        .form-group { margin-bottom: 15px; }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            color: #004d40;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #b2dfdb;
            border-radius: 6px;
            font-size: 14px;
        }
        
        /* Tabs */
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #b2dfdb;
        }
        .tab-btn {
            padding: 10px 20px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
            color: #666;
        }
        .tab-btn.active {
            color: #00796b;
            border-bottom: 2px solid #00796b;
        }
        .tab-pane { display: none; }
        .tab-pane.active { display: block; }
        
        /* Search & Filter */
        .search-bar {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .search-bar input, .search-bar select {
            padding: 10px;
            border: 1px solid #b2dfdb;
            border-radius: 6px;
            font-size: 14px;
        }
        .search-bar input { flex: 1; }
        
        /* Pagination */
        .pagination {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .pagination a, .pagination span {
            padding: 8px 12px;
            border: 1px solid #b2dfdb;
            border-radius: 6px;
            text-decoration: none;
            color: #00796b;
        }
        .pagination .active {
            background: #00796b;
            color: white;
        }
        .log-pagination-wrap,
        .ajax-pagination-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 16px;
        }
        .log-pagination-summary,
        .ajax-pagination-summary {
            color: #666;
            font-size: 14px;
        }
        .log-pagination,
        .ajax-pagination {
            margin-top: 0;
            justify-content: flex-end;
        }
        .log-page-button,
        .ajax-page-button {
            min-width: 38px;
            min-height: 38px;
            padding: 0 12px;
            border: 1px solid #b2dfdb;
            cursor: pointer;
        }
        .log-page-button.is-active,
        .ajax-page-button.is-active {
            background: #00796b !important;
            color: white !important;
        }
        .log-page-button:disabled,
        .ajax-page-button:disabled {
            cursor: not-allowed;
            opacity: 0.55;
        }
        .log-page-ellipsis,
        .ajax-page-ellipsis {
            display: inline-flex;
            align-items: center;
            min-height: 38px;
            padding: 0 4px;
            color: #666;
        }
        
        @media (max-width: 768px) {
            header {
                gap: 12px;
            }
            .dashboard-container { flex-direction: column; }
            .sidebar { width: 100%; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .data-table { font-size: 12px; }
            .data-table th, .data-table td { padding: 8px; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/dashboard-system.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app-theme.css') }}">
    <style>
        .admin-dashboard .stat-card {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 16px !important;
            text-align: left !important;
        }
        .admin-dashboard .stat-card-copy {
            display: grid;
            gap: 2px;
            text-align: left;
        }
        .admin-dashboard .stat-card .icon {
            width: 48px !important;
            height: 48px !important;
            display: grid !important;
            place-items: center;
            flex: 0 0 48px;
            border-radius: 12px;
            background: #e0f2f1;
            color: #00796b;
        }
        .admin-dashboard .stat-card .icon svg {
            width: 24px;
            height: 24px;
            display: block;
        }
        .admin-dashboard .vk-modal {
            padding: 16px;
        }
        .admin-dashboard .vk-modal-content {
            width: min(860px, calc(100vw - 32px)) !important;
            max-width: none !important;
            max-height: calc(100vh - 32px);
            display: flex;
            flex-direction: column;
            padding: 0 !important;
            overflow: hidden;
        }
        .admin-dashboard .vk-modal-header {
            flex: 0 0 auto;
            margin: 0 !important;
            padding: 20px 24px 16px;
            background: #fff;
        }
        .admin-dashboard .vk-modal-header-copy {
            display: grid;
            gap: 4px;
        }
        .admin-dashboard .vk-modal-header-copy p {
            color: #60716e;
            font-size: 0.84rem;
        }
        .admin-dashboard .vk-modal-close {
            width: 36px;
            height: 36px;
            display: inline-grid;
            place-items: center;
            border: 1px solid #d9e3df;
            border-radius: 8px;
            background: #f7f9f8;
            color: #60716e;
            cursor: pointer;
        }
        .admin-dashboard .vk-modal-close:hover {
            background: #eef4f2;
            color: #17312f;
        }
        .admin-dashboard .vk-modal-close svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .admin-dashboard .vk-modal-form {
            min-height: 0;
            display: flex;
            flex-direction: column;
        }
        .admin-dashboard .vk-modal-body {
            min-height: 0;
            padding: 20px 24px;
            overflow-y: auto;
        }
        .admin-dashboard .vk-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
        .admin-dashboard .vk-field {
            margin: 0;
        }
        .admin-dashboard .vk-field.is-full {
            grid-column: 1 / -1;
        }
        .admin-dashboard .vk-field label {
            margin-bottom: 7px;
        }
        .admin-dashboard .vk-field-control {
            position: relative;
        }
        .admin-dashboard .vk-field-control input,
        .admin-dashboard .vk-field-control select,
        .admin-dashboard .vk-field-control textarea {
            min-height: 46px;
            padding-left: 44px !important;
        }
        .admin-dashboard .vk-field-control textarea {
            min-height: 108px;
            padding-top: 12px !important;
            resize: vertical;
        }
        .admin-dashboard .vk-field-icon {
            position: absolute;
            z-index: 2;
            top: 50%;
            left: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #60716e;
            transform: translateY(-50%);
            pointer-events: none;
        }
        .admin-dashboard .vk-field-control.is-textarea .vk-field-icon {
            top: 14px;
            transform: none;
        }
        .admin-dashboard .vk-field-icon svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .admin-dashboard .vk-modal-actions {
            flex: 0 0 auto;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 16px 24px 20px;
            border-top: 1px solid #d9e3df;
            background: #f7f9f8;
        }
        .admin-dashboard .vk-modal-actions .btn {
            min-height: 40px;
            padding-inline: 16px;
        }
        @media (max-width: 720px) {
            .admin-dashboard .vk-form-grid {
                grid-template-columns: 1fr;
            }
            .admin-dashboard .vk-field.is-full {
                grid-column: auto;
            }
            .admin-dashboard .vk-modal-header {
                padding: 18px 18px 14px;
            }
            .admin-dashboard .vk-modal-body {
                padding: 18px;
            }
            .admin-dashboard .vk-modal-actions {
                padding: 14px 18px 18px;
            }
        }
    </style>
</head>
<body class="admin-dashboard">
    <header>
        <a href="{{ route('dashboard.admin') }}" class="admin-brand">
            <img src="{{ asset('rekam-medis-logo.svg') }}" alt="Logo Rekam Medis Digital" class="admin-brand-logo">
            <span class="admin-brand-copy">
                <strong>Rekam Medis Digital</strong>
                <small>Dashboard Admin</small>
            </span>
        </a>

        <a href="{{ route('profile.edit') }}" class="admin-profile-link" aria-label="Buka profil admin">
            @if(auth()->user()->profile_photo_url)
                <img src="{{ auth()->user()->profile_photo_url }}" alt="Foto profil {{ auth()->user()->name }}" class="profile-avatar is-image">
            @else
                <span class="profile-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
            @endif
            <span class="admin-profile-copy">
                <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                <small>Lihat profil</small>
            </span>
        </a>
    </header>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-main">
                <div class="profile-sidebar">
                    @if(auth()->user()->profile_photo_url)
                        <img src="{{ auth()->user()->profile_photo_url }}" alt="Foto profil {{ auth()->user()->name }}" class="profile-avatar is-image">
                    @else
                        <div class="profile-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                    @endif
                    <div class="profile-sidebar-copy">
                        <h4>{{ auth()->user()->name ?? 'Administrator' }}</h4>
                        <p>{{ auth()->user()->email ?? '' }}</p>
                    </div>
                </div>
                <ul class="sidebar-menu">
                    <li>
                        <a href="#" onclick="showTab('dashboard'); return false;" class="active" id="tab-dashboard">
                            <x-sidebar-icon name="dashboard" />
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" onclick="showTab('data-vk'); return false;" id="tab-data-vk">
                            <x-sidebar-icon name="data" />
                            <span>Data VK</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" onclick="showTab('users'); return false;" id="tab-users">
                            <x-sidebar-icon name="users" />
                            <span>Manajemen User</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" onclick="showTab('logs'); return false;" id="tab-logs">
                            <x-sidebar-icon name="logs" />
                            <span>Log Aktivitas</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profile.edit') }}">
                            <x-sidebar-icon name="profile" />
                            <span>Profil</span>
                        </a>
                    </li>
                </ul>
            </div>
            <form method="POST" action="{{ url('/logout') }}" class="sidebar-logout-form">
                @csrf
                <button type="submit" class="logout-btn">
                    <x-sidebar-icon name="logout" />
                    <span>Logout</span>
                </button>
            </form>
        </aside>

        <!-- Content -->
        <div class="content">
            <!-- Tab Dashboard -->
            <div id="dashboard-tab" class="tab-pane active">
                <h2 style="margin-bottom: 20px;">Ringkasan Sistem</h2>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-card-copy">
                            <div class="value" data-stat="totalUsers">{{ $totalUsers ?? 0 }}</div>
                            <div class="label">Total User</div>
                        </div>
                        <div class="icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-copy">
                            <div class="value" data-stat="totalDokter">{{ $totalDokter ?? 0 }}</div>
                            <div class="label">Dokter</div>
                        </div>
                        <div class="icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 14v2a4 4 0 0 1-4 4h-1" />
                                <path d="M5 3v7a7 7 0 0 0 14 0V3" />
                                <path d="M8 3v4" />
                                <path d="M16 3v4" />
                                <circle cx="13" cy="20" r="2" />
                            </svg>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-copy">
                            <div class="value" data-stat="totalPerawat">{{ $totalPerawat ?? 0 }}</div>
                            <div class="label">Perawat</div>
                        </div>
                        <div class="icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8Z" />
                                <path d="M4 12h4l2-4 4 8 2-4h4" />
                            </svg>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-copy">
                            <div class="value" data-stat="totalPasienUser">{{ $totalPasienUser ?? 0 }}</div>
                            <div class="label">Pasien</div>
                        </div>
                        <div class="icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M4 21a8 8 0 0 1 16 0" />
                            </svg>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-copy">
                            <div class="value" data-stat="totalPasiens">{{ $totalPasiens ?? 0 }}</div>
                            <div class="label">Data Pasien</div>
                        </div>
                        <div class="icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 5h6" />
                                <path d="M9 3h6a2 2 0 0 1 2 2v1h1a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h1V5a2 2 0 0 1 2-2Z" />
                                <circle cx="12" cy="12" r="2.5" />
                                <path d="M8.5 18a4 4 0 0 1 7 0" />
                            </svg>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-copy">
                            <div class="value" data-stat="totalRekamMedis">{{ $totalRekamMedis ?? 0 }}</div>
                            <div class="label">Rekam Medis</div>
                        </div>
                        <div class="icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                                <path d="M14 2v6h6" />
                                <path d="M9 13h6" />
                                <path d="M9 17h6" />
                                <path d="M9 9h1" />
                            </svg>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-copy">
                            <div class="value" data-stat="totalDataVK">{{ $totalDataVK ?? 0 }}</div>
                            <div class="label">Data VK</div>
                        </div>
                        <div class="icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M8 2v4" />
                                <path d="M16 2v4" />
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path d="M3 10h18" />
                                <path d="m9 16 2 2 4-5" />
                            </svg>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-copy">
                            <div class="value" data-stat="totalLogs">{{ $totalLogs ?? 0 }}</div>
                            <div class="label">Log Aktivitas</div>
                        </div>
                        <div class="icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12a9 9 0 1 0 3-6.7" />
                                <path d="M3 4v5h5" />
                                <path d="M12 7v5l3 2" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Data VK Terbaru -->
                <div class="data-panel" style="margin-top: 20px;">
                    <h3 style="margin-bottom: 15px;">Data VK Terbaru</h3>
                    <div style="overflow-x: auto;">
                        <table class="data-table">
                            <thead>
                                <tr><th>Tanggal</th><th>Nama Pasien</th><th>Diagnosa</th><th>Tindakan</th><th>Dokter</th></tr>
                            </thead>
                            <tbody>
                                @forelse($recentDataVK ?? [] as $data)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($data->tanggal)->format('d/m/Y') }}</td>
                                    <td>{{ $data->nama_pasien }}</td>
                                    <td>{{ Str::limit($data->diagnosa, 40) }}</td>
                                    <td>{{ $data->tindakan }}</td>
                                    <td>{{ $data->nama_dokter }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="5" style="text-align:center;">Belum ada data VK</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tab Data VK (CRUD) -->
            <div id="data-vk-tab" class="tab-pane">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2>Manajemen Data VK</h2>
                    <button class="btn btn-primary" onclick="openModal('addVKModal')">Tambah Data VK</button>
                </div>

                <!-- Search & Filter -->
                <div class="search-bar">
                    <input type="text" id="searchVK" placeholder="Cari nama pasien...">
                    <select id="filterBulan">
                        <option value="">Semua Bulan</option>
                        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $b)
                        <option value="{{ $i+1 }}">{{ $b }}</option>
                        @endforeach
                    </select>
                    <select id="filterTahun">
                        <option value="">Semua Tahun</option>
                        @for($t=2024; $t<=2026; $t++)
                        <option value="{{ $t }}">{{ $t }}</option>
                        @endfor
                    </select>
                </div>

                <!-- Table Data VK -->
                <div class="data-panel" style="overflow-x: auto;">
                    <table class="data-table" id="vkTable">
                        <thead>
                            <tr>
                                <th>No</th><th>Tanggal</th><th>Nama Pasien</th><th>No. RM</th><th>Diagnosa</th>
                                <th>Tindakan</th><th>Dokter</th><th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="vkTableBody">
                            @forelse($dataVK ?? [] as $index => $data)
                            <tr>
                                <td>{{ ($dataVK->firstItem() ?? 1) + $index }}</td>
                                <td>{{ \Carbon\Carbon::parse($data->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $data->nama_pasien }}</td>
                                <td>{{ $data->no_rm }}</td>
                                <td>{{ Str::limit($data->diagnosa, 40) }}</td>
                                <td>{{ $data->tindakan }}</td>
                                <td>{{ $data->nama_dokter }}</td>
                                <td>
                                    <button class="btn btn-edit" onclick="editVK({{ $data->id }}, this)">Edit</button>
                                    <button class="btn btn-delete" onclick="deleteVK({{ $data->id }}, this)">Hapus</button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" style="text-align:center;">Belum ada data VK</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="ajax-pagination-wrap">
                    <p class="ajax-pagination-summary" id="vkPaginationSummary"></p>
                    <div class="pagination ajax-pagination" id="vkPagination"></div>
                </div>
            </div>

            <!-- Tab Manajemen User -->
            <div id="users-tab" class="tab-pane">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2>Manajemen User</h2>
                    <button type="button" class="btn btn-primary" onclick="openModal('addUserModal')">Tambah User</button>
                </div>
                
                <div class="search-bar">
                    <input type="text" id="searchUser" placeholder="Cari username atau nama...">
                    <select id="filterRole">
                        <option value="">Semua Role</option>
                        <option value="admin">Admin</option>
                        <option value="dokter">Dokter</option>
                        <option value="perawat">Perawat</option>
                        <option value="pasien">Pasien</option>
                    </select>
                </div>

                <div class="data-panel" style="overflow-x: auto;">
                    <table class="data-table" id="userTable">
                        <thead>
                            <tr><th>No</th><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>ID Staff</th><th>Poli</th><th>Status Email</th><th>Aksi</th></tr>
                        </thead>
                        <tbody id="userTableBody">
                            @forelse($users ?? [] as $index => $user)
                            <tr>
                                <td>{{ ($users->firstItem() ?? 1) + $index }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->email }}</td>
                                <td><span style="background: #e0f2f1; padding: 4px 8px; border-radius: 20px;">{{ $user->role }}</span></td>
                                <td>{{ $user->id_dokter ?? '-' }}</td>
                                <td>{{ $user->poli ?? '-' }}</td>
                                <td>{{ $user->hasVerifiedEmail() ? 'Terverifikasi' : 'Belum verifikasi' }}</td>
                                <td>
                                    <a class="btn btn-edit" href="{{ route('users.edit', $user) }}">Edit</a>
                                    <button class="btn btn-delete" onclick="deleteUser({{ $user->id }}, this)">Hapus</button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" style="text-align:center;">Belum ada user</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="ajax-pagination-wrap">
                    <p class="ajax-pagination-summary" id="userPaginationSummary"></p>
                    <div class="pagination ajax-pagination" id="userPagination"></div>
                </div>
            </div>

            <!-- Tab Log Aktivitas -->
            <div id="logs-tab" class="tab-pane">
                <h2 style="margin-bottom: 20px;">Log Aktivitas</h2>
                
                <div class="search-bar">
                    <input type="text" id="searchLog" placeholder="Cari aktivitas...">
                    <input type="date" id="filterDate">
                </div>

                <div class="data-panel" style="overflow-x: auto;">
                    <table class="data-table" id="logTable">
                        <thead>
                            <tr><th>No</th><th>Waktu</th><th>User</th><th>Aktivitas</th><th>IP Address</th><th>Detail</th></tr>
                        </thead>
                        <tbody id="logTableBody">
                            @forelse($logs ?? [] as $index => $log)
                            <tr>
                                <td>{{ ($logs->firstItem() ?? 1) + $index }}</td>
                                <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}</td>
                                <td>{{ $log->user->name ?? '-' }}</td>
                                <td>{{ $log->aktivitas }}</td>
                                <td>{{ $log->ip_address }}</td>
                                <td>{{ Str::limit($log->detail, 50) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" style="text-align:center;">Belum ada log aktivitas</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="log-pagination-wrap">
                    <p class="log-pagination-summary" id="logPaginationSummary"></p>
                    <div class="pagination log-pagination" id="logPagination"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH USER -->
    <div id="addUserModal" class="modal vk-modal">
        <div class="modal-content vk-modal-content">
            <div class="modal-header vk-modal-header">
                <div class="vk-modal-header-copy">
                    <h3>Tambah User</h3>
                    <p>Lengkapi informasi akun dan peran pengguna.</p>
                </div>
                <button type="button" class="vk-modal-close" onclick="closeModal('addUserModal')" aria-label="Tutup modal tambah user">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="addUserForm" class="vk-modal-form" method="POST" action="{{ route('users.store') }}">
                @csrf
                <input type="hidden" name="_form" value="add_user">

                <div class="vk-modal-body">
                    @if($errors->any() && old('_form') === 'add_user')
                        <div style="margin-bottom: 18px; padding: 12px 14px; border: 1px solid #fecdd3; border-radius: 8px; background: #ffe4e6; color: #be123c;">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <div class="vk-form-grid">
                        <div class="form-group vk-field">
                            <label for="user_name">Nama</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <circle cx="12" cy="8" r="4"></circle>
                                        <path d="M4 21a8 8 0 0 1 16 0"></path>
                                    </svg>
                                </span>
                                <input id="user_name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name">
                            </div>
                        </div>

                        <div class="form-group vk-field">
                            <label for="user_email">Email</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                        <path d="m3 7 9 6 9-6"></path>
                                    </svg>
                                </span>
                                <input id="user_email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                            </div>
                        </div>

                        <div class="form-group vk-field">
                            <label for="user_username">Username</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="4"></circle>
                                        <path d="M16 8v5a4 4 0 1 0 4-4"></path>
                                        <path d="M20 13a8 8 0 1 1-2.34-5.66"></path>
                                    </svg>
                                </span>
                                <input id="user_username" type="text" name="username" value="{{ old('username') }}" required autocomplete="username">
                            </div>
                        </div>

                        <div class="form-group vk-field">
                            <label for="user_role">Role</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"></path>
                                        <path d="M9 12h6"></path>
                                        <path d="M12 9v6"></path>
                                    </svg>
                                </span>
                                <select id="user_role" name="role" required>
                                    @foreach(['admin', 'dokter', 'perawat', 'pasien'] as $role)
                                        <option value="{{ $role }}" @selected(old('role', 'admin') === $role)>{{ ucfirst($role) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group vk-field">
                            <label for="user_password">Password</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <rect x="5" y="10" width="14" height="10" rx="2"></rect>
                                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                    </svg>
                                </span>
                                <input id="user_password" type="password" name="password" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="form-group vk-field">
                            <label for="user_password_confirmation">Konfirmasi Password</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"></path>
                                        <path d="m9 12 2 2 4-4"></path>
                                    </svg>
                                </span>
                                <input id="user_password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="form-group vk-field" data-add-user-section="staff">
                            <label for="user_id_dokter">ID Dokter / ID Perawat</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                        <path d="M7 9h5"></path>
                                        <path d="M7 13h4"></path>
                                        <circle cx="17" cy="11" r="2"></circle>
                                    </svg>
                                </span>
                                <input id="user_id_dokter" type="text" name="id_dokter" value="{{ old('id_dokter') }}">
                            </div>
                        </div>

                        <div class="form-group vk-field" data-add-user-section="poli">
                            <label for="user_poli">Poli</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M3 21h18"></path>
                                        <path d="M6 21V7l6-4 6 4v14"></path>
                                        <path d="M9 10h6"></path>
                                        <path d="M12 7v6"></path>
                                    </svg>
                                </span>
                                <select id="user_poli" name="poli">
                                    <option value="">Pilih poli</option>
                                    @foreach(config('poli.options') as $poli)
                                        <option value="{{ $poli }}" @selected(old('poli') === $poli)>{{ $poli }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group vk-field" data-add-user-section="patient">
                            <label for="user_nik">NIK Pasien</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                        <path d="M7 9h4"></path>
                                        <path d="M7 13h6"></path>
                                        <circle cx="17" cy="11" r="2"></circle>
                                    </svg>
                                </span>
                                <input id="user_nik" type="text" name="nik" value="{{ old('nik') }}" maxlength="16" inputmode="numeric">
                            </div>
                        </div>

                        <div class="form-group vk-field" data-add-user-section="patient">
                            <label for="user_tanggal_lahir">Tanggal Lahir</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M8 2v4"></path>
                                        <path d="M16 2v4"></path>
                                        <rect x="3" y="5" width="18" height="16" rx="2"></rect>
                                        <path d="M3 10h18"></path>
                                    </svg>
                                </span>
                                <input id="user_tanggal_lahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="vk-modal-actions">
                    <button type="button" class="btn btn-delete" onclick="closeModal('addUserModal')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL TAMBAH DATA VK -->
    <div id="addVKModal" class="modal vk-modal">
        <div class="modal-content vk-modal-content">
            <div class="modal-header vk-modal-header">
                <div class="vk-modal-header-copy">
                    <h3>Tambah Data VK</h3>
                    <p>Lengkapi informasi pasien dan tindakan dengan rapi.</p>
                </div>
                <button type="button" class="vk-modal-close" onclick="closeModal('addVKModal')" aria-label="Tutup modal">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>
            <form id="addVKForm" class="vk-modal-form" method="POST" action="{{ url('/data-vk') }}">
                @csrf
                <div class="vk-modal-body">
                    <div class="vk-form-grid">
                        <div class="form-group vk-field">
                            <label for="vk_tanggal">Tanggal *</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M8 2v4"></path>
                                        <path d="M16 2v4"></path>
                                        <rect x="3" y="5" width="18" height="16" rx="2"></rect>
                                        <path d="M3 10h18"></path>
                                    </svg>
                                </span>
                                <input id="vk_tanggal" type="date" name="tanggal" required>
                            </div>
                        </div>

                        <div class="form-group vk-field">
                            <label for="vk_nama_pasien">Nama Pasien *</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <circle cx="12" cy="8" r="4"></circle>
                                        <path d="M4 21a8 8 0 0 1 16 0"></path>
                                    </svg>
                                </span>
                                <input id="vk_nama_pasien" type="text" name="nama_pasien" required>
                            </div>
                        </div>

                        <div class="form-group vk-field">
                            <label for="vk_no_rm">No. RM</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M9 5h6"></path>
                                        <path d="M9 3h6a2 2 0 0 1 2 2v1h1a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h1V5a2 2 0 0 1 2-2Z"></path>
                                        <path d="M9 12h6"></path>
                                        <path d="M9 16h6"></path>
                                    </svg>
                                </span>
                                <input id="vk_no_rm" type="text" name="no_rm">
                            </div>
                        </div>

                        <div class="form-group vk-field">
                            <label for="vk_status_rawat">Status Rawat & Kelas</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M3 21V5"></path>
                                        <path d="M3 13h18"></path>
                                        <path d="M7 13V8h5a4 4 0 0 1 4 4v1"></path>
                                        <path d="M21 21v-8"></path>
                                    </svg>
                                </span>
                                <input id="vk_status_rawat" type="text" name="status_rawat">
                            </div>
                        </div>

                        <div class="form-group vk-field is-full">
                            <label for="vk_diagnosa">Diagnosa *</label>
                            <div class="vk-field-control is-textarea">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M22 12h-4l-3 9-6-18-3 9H2"></path>
                                    </svg>
                                </span>
                                <textarea id="vk_diagnosa" name="diagnosa" rows="3" required></textarea>
                            </div>
                        </div>

                        <div class="form-group vk-field">
                            <label for="vk_tindakan">Tindakan *</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M9 5h6"></path>
                                        <path d="M9 3h6a2 2 0 0 1 2 2v1h1a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h1V5a2 2 0 0 1 2-2Z"></path>
                                        <path d="m9 15 2 2 4-5"></path>
                                    </svg>
                                </span>
                                <select id="vk_tindakan" name="tindakan" required>
                                    <option value="">Pilih Tindakan</option>
                                    <option value="SPONTAN">Persalinan Spontan</option>
                                    <option value="KURET">Kuretase</option>
                                    <option value="SEKSIO SESAREA">Seksio Sesarea</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group vk-field">
                            <label for="vk_nama_dokter">Nama Dokter</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M19 14v2a4 4 0 0 1-4 4h-1"></path>
                                        <path d="M5 3v7a7 7 0 0 0 14 0V3"></path>
                                        <path d="M8 3v4"></path>
                                        <path d="M16 3v4"></path>
                                        <circle cx="13" cy="20" r="2"></circle>
                                    </svg>
                                </span>
                                <input id="vk_nama_dokter" type="text" name="nama_dokter">
                            </div>
                        </div>

                        <div class="form-group vk-field">
                            <label for="vk_dokter_anestesi">Dokter Anestesi</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="m18 2 4 4"></path>
                                        <path d="m17 7 3-3"></path>
                                        <path d="M19 9 8 20l-4 1 1-4L16 6"></path>
                                        <path d="m10 14 2 2"></path>
                                    </svg>
                                </span>
                                <input id="vk_dokter_anestesi" type="text" name="dokter_anestesi">
                            </div>
                        </div>

                        <div class="form-group vk-field">
                            <label for="vk_asisten_tindakan">Asisten Tindakan</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                </span>
                                <input id="vk_asisten_tindakan" type="text" name="asisten_tindakan">
                            </div>
                        </div>

                        <div class="form-group vk-field">
                            <label for="vk_penolong_persalinan">Penolong Persalinan</label>
                            <div class="vk-field-control">
                                <span class="vk-field-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="m17 11 2 2 4-4"></path>
                                    </svg>
                                </span>
                                <input id="vk_penolong_persalinan" type="text" name="penolong_persalinan">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="vk-modal-actions">
                    <button type="button" class="btn btn-delete" onclick="closeModal('addVKModal')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT DATA VK -->
    <div id="editVKModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Data VK</h3>
                <span class="close-modal" onclick="closeModal('editVKModal')">&times;</span>
            </div>
            <form id="editVKForm" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Tanggal *</label>
                    <input type="date" name="tanggal" id="edit_tanggal" required>
                </div>
                <div class="form-group">
                    <label>Nama Pasien *</label>
                    <input type="text" name="nama_pasien" id="edit_nama_pasien" required>
                </div>
                <div class="form-group">
                    <label>No. RM</label>
                    <input type="text" name="no_rm" id="edit_no_rm">
                </div>
                <div class="form-group">
                    <label>Status Rawat & Kelas</label>
                    <input type="text" name="status_rawat" id="edit_status_rawat">
                </div>
                <div class="form-group">
                    <label>Diagnosa *</label>
                    <textarea name="diagnosa" id="edit_diagnosa" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label>Tindakan *</label>
                    <select name="tindakan" id="edit_tindakan" required>
                        <option value="SPONTAN">Persalinan Spontan</option>
                        <option value="KURET">Kuretase</option>
                        <option value="SEKSIO SESAREA">Seksio Sesarea</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Nama Dokter</label>
                    <input type="text" name="nama_dokter" id="edit_nama_dokter">
                </div>
                <div class="form-group">
                    <label>Dokter Anestesi</label>
                    <input type="text" name="dokter_anestesi" id="edit_dokter_anestesi">
                </div>
                <div class="form-group">
                    <label>Asisten Tindakan</label>
                    <input type="text" name="asisten_tindakan" id="edit_asisten_tindakan">
                </div>
                <div class="form-group">
                    <label>Penolong Persalinan</label>
                    <input type="text" name="penolong_persalinan" id="edit_penolong_persalinan">
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn btn-delete" onclick="closeModal('editVKModal')">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Tab Navigation
        function showTab(tabName, updateHash = true) {
            document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
            document.getElementById(`${tabName}-tab`).classList.add('active');
            
            document.querySelectorAll('.sidebar-menu a').forEach(link => link.classList.remove('active'));
            document.getElementById(`tab-${tabName}`).classList.add('active');

            if (updateHash) {
                const nextUrl = tabName === 'dashboard'
                    ? window.location.pathname
                    : `${window.location.pathname}#${tabName}`;
                history.replaceState(null, '', nextUrl);
            }
        }

        const validAdminTabs = ['dashboard', 'data-vk', 'users', 'logs'];
        const initialAdminTab = window.location.hash.replace('#', '');

        if (validAdminTabs.includes(initialAdminTab) && initialAdminTab !== 'dashboard') {
            showTab(initialAdminTab, false);
        }

        window.addEventListener('hashchange', function () {
            const nextTab = window.location.hash.replace('#', '') || 'dashboard';

            if (validAdminTabs.includes(nextTab)) {
                showTab(nextTab, false);
            }
        });
        
        // Modal Functions
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        function initializeAddUserRoleSections() {
            const roleInput = document.getElementById('user_role');
            const staffSections = document.querySelectorAll('[data-add-user-section="staff"]');
            const poliSections = document.querySelectorAll('[data-add-user-section="poli"]');
            const patientSections = document.querySelectorAll('[data-add-user-section="patient"]');

            if (!roleInput) {
                return;
            }

            function toggleSections() {
                const role = roleInput.value;
                const isStaff = role === 'dokter' || role === 'perawat';
                const isPatient = role === 'pasien';

                staffSections.forEach(section => {
                    section.hidden = !isStaff;
                });
                poliSections.forEach(section => {
                    section.hidden = !isStaff;
                });
                patientSections.forEach(section => {
                    section.hidden = !isPatient;
                });
            }

            roleInput.addEventListener('change', toggleSections);
            toggleSections();
        }

        initializeAddUserRoleSections();

        @if(old('_form') === 'add_user')
            showTab('users');
            openModal('addUserModal');
        @endif
        
        // Edit VK
        function editVK(id, button) {
            const request = () => fetch(`/data-vk/${id}/edit`, {
                headers: { 'Accept': 'application/json' }
            })
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_tanggal').value = data.tanggal;
                    document.getElementById('edit_nama_pasien').value = data.nama_pasien;
                    document.getElementById('edit_no_rm').value = data.no_rm;
                    document.getElementById('edit_status_rawat').value = data.status_rawat;
                    document.getElementById('edit_diagnosa').value = data.diagnosa;
                    document.getElementById('edit_tindakan').value = data.tindakan;
                    document.getElementById('edit_nama_dokter').value = data.nama_dokter;
                    document.getElementById('edit_dokter_anestesi').value = data.dokter_anestesi;
                    document.getElementById('edit_asisten_tindakan').value = data.asisten_tindakan;
                    document.getElementById('edit_penolong_persalinan').value = data.penolong_persalinan;
                    
                    document.getElementById('editVKForm').action = `/data-vk/${id}`;
                    openModal('editVKModal');
                });

            const pendingRequest = window.AppLoading
                ? window.AppLoading.run(button, request, {
                    label: 'Memuat...',
                    message: 'Memuat data VK...',
                })
                : request();

            return pendingRequest.catch(() => alert('Gagal memuat data VK.'));
        }
        
        // Delete VK
        function deleteVK(id, button) {
            if (confirm('Yakin ingin menghapus data ini?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/data-vk/${id}`;
                form.innerHTML = `
                    @csrf
                    @method('DELETE')
                `;
                document.body.appendChild(form);
                window.AppLoading?.lockButton(button, 'Menghapus...');
                window.AppLoading?.show('Menghapus data VK...');
                form.submit();
            }
        }
        
        // Delete User
        function deleteUser(id, button) {
            if (confirm('Yakin ingin menghapus user ini?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/users/${id}`;
                form.innerHTML = `
                    @csrf
                    @method('DELETE')
                `;
                document.body.appendChild(form);
                window.AppLoading?.lockButton(button, 'Menghapus...');
                window.AppLoading?.show('Menghapus user...');
                form.submit();
            }
        }
        
        @php
            $initialVkPagination = [
                'current_page' => $dataVK->currentPage(),
                'last_page' => $dataVK->lastPage(),
                'per_page' => $dataVK->perPage(),
                'total' => $dataVK->total(),
                'from' => $dataVK->firstItem(),
                'to' => $dataVK->lastItem(),
            ];
            $initialUserPagination = [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
                'from' => $users->firstItem(),
                'to' => $users->lastItem(),
            ];
            $initialLogPagination = [
                'current_page' => $logs->currentPage(),
                'last_page' => $logs->lastPage(),
                'per_page' => $logs->perPage(),
                'total' => $logs->total(),
                'from' => $logs->firstItem(),
                'to' => $logs->lastItem(),
            ];
        @endphp
        const initialVkPagination = @json($initialVkPagination);
        const initialUserPagination = @json($initialUserPagination);
        const initialLogPagination = @json($initialLogPagination);
        let currentVkPage = initialVkPagination.current_page || 1;
        let currentUserPage = initialUserPagination.current_page || 1;
        let currentLogPage = initialLogPagination.current_page || 1;
        let vkSearchTimer;
        let userSearchTimer;
        let logSearchTimer;

        function escapeHtml(value) {
            return String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        function renderVkRows(records, pagination) {
            const tableBody = document.getElementById('vkTableBody');

            if (!records.length) {
                tableBody.innerHTML = '<tr><td colspan="8" style="text-align:center;">Belum ada data VK</td></tr>';
                return;
            }

            tableBody.innerHTML = records.map((record, index) => `
                <tr>
                    <td>${(pagination.from ?? 1) + index}</td>
                    <td>${escapeHtml(record.tanggal)}</td>
                    <td>${escapeHtml(record.nama_pasien)}</td>
                    <td>${escapeHtml(record.no_rm ?? '-')}</td>
                    <td>${escapeHtml(record.diagnosa)}</td>
                    <td>${escapeHtml(record.tindakan)}</td>
                    <td>${escapeHtml(record.nama_dokter ?? '-')}</td>
                    <td>
                        <button class="btn btn-edit" onclick="editVK(${record.id}, this)">Edit</button>
                        <button class="btn btn-delete" onclick="deleteVK(${record.id}, this)">Hapus</button>
                    </td>
                </tr>
            `).join('');
        }

        function renderUserRows(records, pagination) {
            const tableBody = document.getElementById('userTableBody');

            if (!records.length) {
                tableBody.innerHTML = '<tr><td colspan="9" style="text-align:center;">Belum ada user</td></tr>';
                return;
            }

            tableBody.innerHTML = records.map((user, index) => `
                <tr>
                    <td>${(pagination.from ?? 1) + index}</td>
                    <td>${escapeHtml(user.name)}</td>
                    <td>${escapeHtml(user.username)}</td>
                    <td>${escapeHtml(user.email)}</td>
                    <td><span style="background: #e0f2f1; padding: 4px 8px; border-radius: 20px;">${escapeHtml(user.role)}</span></td>
                    <td>${escapeHtml(user.id_staff ?? '-')}</td>
                    <td>${escapeHtml(user.poli ?? '-')}</td>
                    <td>${user.email_verified ? 'Terverifikasi' : 'Belum verifikasi'}</td>
                    <td>
                        <a class="btn btn-edit" href="{{ url('/users') }}/${user.id}/edit">Edit</a>
                        <button class="btn btn-delete" onclick="deleteUser(${user.id}, this)">Hapus</button>
                    </td>
                </tr>
            `).join('');
        }

        function renderLogRows(logs, pagination) {
            const tableBody = document.getElementById('logTableBody');

            if (!logs.length) {
                tableBody.innerHTML = '<tr><td colspan="6" style="text-align:center;">Belum ada log aktivitas</td></tr>';
                return;
            }

            tableBody.innerHTML = logs.map((log, index) => `
                <tr>
                    <td>${(pagination.from ?? 1) + index}</td>
                    <td>${escapeHtml(log.created_at)}</td>
                    <td>${escapeHtml(log.user_name)}</td>
                    <td>${escapeHtml(log.aktivitas)}</td>
                    <td>${escapeHtml(log.ip_address ?? '-')}</td>
                    <td>${escapeHtml(log.detail)}</td>
                </tr>
            `).join('');
        }

        function paginationPages(currentPage, lastPage) {
            if (lastPage <= 7) {
                return Array.from({ length: lastPage }, (_, index) => index + 1);
            }

            const pages = [1];

            if (currentPage > 3) {
                pages.push('...');
            }

            for (let page = Math.max(2, currentPage - 1); page <= Math.min(lastPage - 1, currentPage + 1); page++) {
                pages.push(page);
            }

            if (currentPage < lastPage - 2) {
                pages.push('...');
            }

            pages.push(lastPage);

            return pages;
        }

        function renderAjaxPagination(summaryId, paginationId, pagination, noun) {
            const summary = document.getElementById(summaryId);
            const paginationContainer = document.getElementById(paginationId);
            const from = pagination.from ?? 0;
            const to = pagination.to ?? 0;

            summary.textContent = `Menampilkan ${from}-${to} dari ${pagination.total} ${noun}`;

            if (pagination.last_page <= 1) {
                paginationContainer.innerHTML = '';
                return;
            }

            const buttons = [
                `<button type="button" class="btn-secondary ajax-page-button" data-page="${pagination.current_page - 1}" ${pagination.current_page === 1 ? 'disabled' : ''}>Sebelumnya</button>`,
                ...paginationPages(pagination.current_page, pagination.last_page).map(page => {
                    if (page === '...') {
                        return '<span class="ajax-page-ellipsis">...</span>';
                    }

                    return `<button type="button" class="btn-secondary ajax-page-button ${page === pagination.current_page ? 'is-active' : ''}" data-page="${page}">${page}</button>`;
                }),
                `<button type="button" class="btn-secondary ajax-page-button" data-page="${pagination.current_page + 1}" ${pagination.current_page === pagination.last_page ? 'disabled' : ''}>Berikutnya</button>`,
            ];

            paginationContainer.innerHTML = buttons.join('');
        }

        async function fetchVk(page = 1) {
            const params = new URLSearchParams({ page });
            const search = document.getElementById('searchVK').value.trim();
            const month = document.getElementById('filterBulan').value;
            const year = document.getElementById('filterTahun').value;

            if (search) {
                params.set('search', search);
            }

            if (month) {
                params.set('month', month);
            }

            if (year) {
                params.set('year', year);
            }

            try {
                const response = await fetch(`/api/dashboard/admin/data-vk?${params.toString()}`, {
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) {
                    throw new Error('Gagal memuat data VK.');
                }

                const payload = await response.json();
                currentVkPage = payload.pagination.current_page;
                renderVkRows(payload.data, payload.pagination);
                renderAjaxPagination('vkPaginationSummary', 'vkPagination', payload.pagination, 'data VK');
            } catch (error) {
                console.error(error);
            }
        }

        async function fetchUsers(page = 1) {
            const params = new URLSearchParams({ page });
            const search = document.getElementById('searchUser').value.trim();
            const role = document.getElementById('filterRole').value;

            if (search) {
                params.set('search', search);
            }

            if (role) {
                params.set('role', role);
            }

            try {
                const response = await fetch(`/api/dashboard/admin/users?${params.toString()}`, {
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) {
                    throw new Error('Gagal memuat user.');
                }

                const payload = await response.json();
                currentUserPage = payload.pagination.current_page;
                renderUserRows(payload.data, payload.pagination);
                renderAjaxPagination('userPaginationSummary', 'userPagination', payload.pagination, 'user');
            } catch (error) {
                console.error(error);
            }
        }

        async function fetchLogs(page = 1) {
            const params = new URLSearchParams({ page });
            const search = document.getElementById('searchLog').value.trim();
            const date = document.getElementById('filterDate').value;

            if (search) {
                params.set('search', search);
            }

            if (date) {
                params.set('date', date);
            }

            try {
                const response = await fetch(`/api/dashboard/admin/logs?${params.toString()}`, {
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) {
                    throw new Error('Gagal memuat log aktivitas.');
                }

                const payload = await response.json();
                currentLogPage = payload.pagination.current_page;
                renderLogRows(payload.data, payload.pagination);
                renderAjaxPagination('logPaginationSummary', 'logPagination', payload.pagination, 'log');
            } catch (error) {
                console.error(error);
            }
        }

        document.getElementById('vkPagination').addEventListener('click', function (event) {
            const button = event.target.closest('[data-page]');

            if (!button || button.disabled) {
                return;
            }

            fetchVk(Number(button.dataset.page));
        });

        document.getElementById('userPagination').addEventListener('click', function (event) {
            const button = event.target.closest('[data-page]');

            if (!button || button.disabled) {
                return;
            }

            fetchUsers(Number(button.dataset.page));
        });

        document.getElementById('logPagination').addEventListener('click', function (event) {
            const button = event.target.closest('[data-page]');

            if (!button || button.disabled) {
                return;
            }

            fetchLogs(Number(button.dataset.page));
        });

        document.getElementById('searchLog').addEventListener('input', function () {
            clearTimeout(logSearchTimer);
            logSearchTimer = setTimeout(() => fetchLogs(1), 250);
        });

        document.getElementById('searchVK').addEventListener('input', function () {
            clearTimeout(vkSearchTimer);
            vkSearchTimer = setTimeout(() => fetchVk(1), 250);
        });

        document.getElementById('filterBulan').addEventListener('change', function () {
            fetchVk(1);
        });

        document.getElementById('filterTahun').addEventListener('change', function () {
            fetchVk(1);
        });

        document.getElementById('searchUser').addEventListener('input', function () {
            clearTimeout(userSearchTimer);
            userSearchTimer = setTimeout(() => fetchUsers(1), 250);
        });

        document.getElementById('filterRole').addEventListener('change', function () {
            fetchUsers(1);
        });

        document.getElementById('filterDate').addEventListener('change', function () {
            fetchLogs(1);
        });

        renderAjaxPagination('vkPaginationSummary', 'vkPagination', initialVkPagination, 'data VK');
        renderAjaxPagination('userPaginationSummary', 'userPagination', initialUserPagination, 'user');
        renderAjaxPagination('logPaginationSummary', 'logPagination', initialLogPagination, 'log');
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }

        function refreshAdminSummary() {
            fetch('/api/dashboard/admin')
                .then(response => response.json())
                .then(data => {
                    Object.entries(data).forEach(([key, value]) => {
                        const el = document.querySelector(`[data-stat="${key}"]`);
                        if (el) el.textContent = value;
                    });
                })
                .catch(error => console.error('Gagal memuat ringkasan admin:', error));
        }

        window.addEventListener('realtime:data-changed', event => {
            const scopes = event.detail?.scopes || [];

            if (scopes.includes('admin-summary')) refreshAdminSummary();
            if (scopes.includes('admin-vk')) fetchVk(currentVkPage);
            if (scopes.includes('admin-users')) fetchUsers(currentUserPage);
            if (scopes.includes('admin-logs')) fetchLogs(currentLogPage);
        });
    </script>
    <script src="{{ asset('js/global-loading.js') }}"></script>
</body>
</html>


