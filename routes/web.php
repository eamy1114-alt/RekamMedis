<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RekamMedisController;
use App\Http\Controllers\AksesController;
use App\Http\Controllers\DataVKController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LogActivityController;
use App\Http\Controllers\KeluhanController;
use App\Helpers\CaptchaHelper;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ============================================
// LOGIN ROUTE
// ============================================
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');

// ============================================
// DASHBOARD REDIRECT ROUTE
// ============================================
Route::get('/dashboard', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $dashboardRoute = match (auth()->user()->role) {
        'admin' => 'dashboard.admin',
        'dokter' => 'dashboard.dokter',
        'perawat' => 'dashboard.perawat',
        'pasien' => 'dashboard.pasien',
        default => abort(403, 'Role akun tidak valid.'),
    };

    return redirect()->route($dashboardRoute);
})->name('dashboard');

// ============================================
// HOME ROUTES
// ============================================
Route::get('/home', function () {
    if (auth()->check()) {
        $dashboardRoute = match (auth()->user()->role) {
            'admin' => 'dashboard.admin',
            'dokter' => 'dashboard.dokter',
            'perawat' => 'dashboard.perawat',
            'pasien' => 'dashboard.pasien',
            default => abort(403, 'Role akun tidak valid.'),
        };

        return redirect()->route($dashboardRoute);
    }
    return view('landing');
})->name('home');

Route::get('/', function () {
    if (auth()->check()) {
        $dashboardRoute = match (auth()->user()->role) {
            'admin' => 'dashboard.admin',
            'dokter' => 'dashboard.dokter',
            'perawat' => 'dashboard.perawat',
            'pasien' => 'dashboard.pasien',
            default => abort(403, 'Role akun tidak valid.'),
        };

        return redirect()->route($dashboardRoute);
    }

    return view('landing');
});

// ============================================
// CAPTCHA ROUTE
// ============================================
Route::get('/captcha', function () {
    $builder = CaptchaHelper::generate();
    return response($builder->get())
        ->header('Content-Type', 'image/jpeg');
})->middleware('throttle:30,1')->name('captcha');

// ============================================
// VERIFIKASI EMAIL ROUTES (Laravel Default)
// ============================================
Route::middleware(['auth'])->group(function () {
    // Halaman pemberitahuan verifikasi email
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/verify-email', function () {
        return view('auth.verify-email');
    });
    
    // Proses verifikasi email (dari link di email)
    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
    })->middleware(['signed'])->name('verification.verify');
    
    // Kirim ulang email verifikasi
    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('success', 'Link verifikasi baru telah dikirim!');
    })->middleware(['throttle:6,1'])->name('verification.send');
});

// ============================================
// AUTH ROUTES (Login & Register)
// ============================================
Route::middleware('guest')->group(function () {
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:role-login');

    Route::get('/register', fn() => view('auth.register'))->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:public-registration');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');

    // Route lama tetap diarahkan ke form login tunggal agar tautan lama tidak rusak.
    Route::redirect('/login/pasien', '/login')->name('login.pasien');
    Route::redirect('/login/dokter', '/login')->name('login.dokter');
    Route::redirect('/login/admin', '/login')->name('login.admin');
    Route::redirect('/login/perawat', '/login')->name('login.perawat');
    
    // Register Routes
    Route::get('/register/pasien', fn() => view('auth.register-pasien'))->name('register.pasien');
    Route::post('/register/pasien', [RegisteredUserController::class, 'storePasien'])
        ->middleware('throttle:public-registration');

    Route::get('/register/dokter', fn() => view('auth.register-dokter'))->name('register.dokter');
    Route::post('/register/dokter', [RegisteredUserController::class, 'storeDokter'])
        ->middleware('throttle:public-registration');

    Route::get('/register/perawat', fn() => view('auth.register-perawat'))->name('register.perawat');
    Route::post('/register/perawat', [RegisteredUserController::class, 'storePerawat'])
        ->middleware('throttle:public-registration');
});

// ============================================
// LOGOUT ROUTE
// ============================================
Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');
    Route::post('/confirm-password', [ConfirmablePasswordController::class, 'store']);
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/email-change/verify', [ProfileController::class, 'verifyEmailChange'])->name('profile.email-change.verify');
    Route::post('/profile/email-change/resend', [ProfileController::class, 'resendEmailChange'])->name('profile.email-change.resend');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ============================================
// DASHBOARD ROUTES (DENGAN MIDDLEWARE AUTH + VERIFIED)
// ============================================
Route::middleware(['auth', 'verified', 'throttle:120,1'])->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->name('dashboard.admin')
        ->middleware('role:admin');
    
    Route::get('/dashboard/dokter', [DashboardController::class, 'dokter'])
        ->name('dashboard.dokter')
        ->middleware('role:dokter');
    
    Route::get('/dashboard/perawat', [DashboardController::class, 'perawat'])
        ->name('dashboard.perawat')
        ->middleware('role:perawat');
    
    Route::get('/dashboard/pasien', [DashboardController::class, 'pasien'])
        ->name('dashboard.pasien')
        ->middleware('role:pasien');
});

// ============================================
// API ROUTES (AJAX)
// ============================================
Route::middleware(['auth', 'verified'])->group(function () {
    // Ambil semua data pasien (untuk dashboard perawat)
    Route::get('/api/pasiens', function () {
        $pasiens = App\Models\Pasien::with('dokter')->latest()->get();
        
        $pasiens->transform(function ($pasien) {
            return [
                'id' => $pasien->id,
                'nama_lengkap' => $pasien->nama_lengkap,
                'jenis_kelamin' => $pasien->jenis_kelamin,
                'usia' => $pasien->usia,
                'keluhan' => $pasien->keluhan,
                'tekanan_darah' => $pasien->tekanan_darah,
                'suhu' => $pasien->suhu,
                'berat_badan' => $pasien->berat_badan,
                'tinggi_badan' => $pasien->tinggi_badan,
                'catatan_perawat' => $pasien->catatan_perawat,
                'poli_tujuan' => $pasien->poli_tujuan,
                'status' => $pasien->status,
                'created_at' => $pasien->created_at,
                'dokter' => $pasien->dokter->name ?? null,
            ];
        });
        
        return response()->json($pasiens);
    })->middleware('role:perawat,admin');
    
    // API untuk mengambil daftar dokter (untuk dropdown perawat)
    Route::get('/api/dokters', function () {
        return App\Models\User::where('role', 'dokter')
            ->select('id', 'name', 'poli', 'id_dokter')
            ->orderBy('name')
            ->get();
    })->middleware('role:perawat,admin');
    
    // API untuk mengambil rekam medis per pasien
    Route::get('/api/rekam-medis/pasien/{pasienId}', [AksesController::class, 'lihatSemuaRekamMedis']);
    
    // API untuk mengambil semua rekam medis pasien dengan cek akses
    Route::get('/api/rekam-medis/semua/{pasienId}', [AksesController::class, 'lihatSemuaRekamMedis']);
    
    // API untuk mengambil permintaan akses pasien
    Route::get('/api/akses-requests', [AksesController::class, 'getRequests'])->middleware('role:pasien');
    Route::get('/api/dashboard/pasien', [DashboardController::class, 'pasienSummary'])->middleware('role:pasien');
    Route::get('/api/dashboard/pasien/records', [DashboardController::class, 'pasienRecords'])->middleware('role:pasien');
    Route::get('/api/dashboard/pasien/complaints', [DashboardController::class, 'pasienComplaints'])->middleware('role:pasien');
    Route::get('/api/dashboard/dokter', [DashboardController::class, 'dokterSummary'])->middleware('role:dokter');
    Route::get('/api/dashboard/dokter/queue', [DashboardController::class, 'dokterQueue'])->middleware('role:dokter');
    Route::get('/api/dashboard/perawat/patients', [DashboardController::class, 'perawatPatients'])->middleware('role:perawat');
    Route::get('/api/dashboard/admin', [DashboardController::class, 'adminSummary'])->middleware('role:admin');
    Route::get('/api/dashboard/admin/data-vk', [DashboardController::class, 'adminDataVk'])->middleware('role:admin');
    Route::get('/api/dashboard/admin/users', [DashboardController::class, 'adminUsers'])->middleware('role:admin');
    Route::get('/api/dashboard/admin/logs', [DashboardController::class, 'adminLogs'])->middleware('role:admin');
    Route::get('/api/patient-accounts/search', [PasienController::class, 'searchRegisteredAccounts'])->middleware('role:perawat');
});

// ============================================
// PASIEN ROUTES (Perawat only)
// ============================================
Route::middleware(['auth', 'verified', 'role:perawat'])->group(function () {
    Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');
    Route::get('/pasien/{id}', [PasienController::class, 'show'])->name('pasien.show');
    Route::patch('/pasien/{id}/status', [PasienController::class, 'updateStatus'])->name('pasien.status');
    Route::post('/pasien/{id}/update-medis', [PasienController::class, 'updateMedis'])->name('pasien.update-medis');
    // EDIT KELUHAN PASIEN
    Route::get('/pasien/{id}/edit-keluhan', [PasienController::class, 'editKeluhan'])->name('pasien.edit-keluhan');
    Route::put('/pasien/{id}/edit-keluhan', [PasienController::class, 'updateKeluhan'])->name('pasien.update-keluhan');
    // KIRIM KE DOKTER
    Route::post('/pasien/{id}/kirim-ke-dokter', [PasienController::class, 'kirimKeDokter'])->name('pasien.kirim-ke-dokter');
});

// ============================================
// REKAM MEDIS ROUTES (Dokter & Pasien)
// ============================================
// Create & Store hanya untuk Dokter
Route::middleware(['auth', 'verified', 'role:dokter'])->group(function () {
    Route::get('/rekam-medis/create/{pasienId}', [RekamMedisController::class, 'create'])->name('rekam-medis.create');
    Route::post('/rekam-medis', [RekamMedisController::class, 'store'])->name('rekam-medis.store');
    Route::get('/rekam-medis/saya', [RekamMedisController::class, 'doctorRecords'])->name('rekam-medis.doctor');
});

// Lihat semua rekam medis pasien (untuk dokter yang sudah dapat akses)
Route::middleware(['auth', 'verified'])->get('/rekam-medis/pasien/{pasienId}', [RekamMedisController::class, 'pasienRecords'])->name('rekam-medis.pasien');

// REKAM MEDIS UNTUK PASIEN
Route::middleware(['auth', 'verified', 'role:pasien'])->get('/rekam-medis-saya', [RekamMedisController::class, 'myRecords'])->name('rekam-medis.my');

// REKAM MEDIS ALL (AJAX untuk perawat & admin)
Route::middleware(['auth', 'verified', 'role:perawat,admin'])->get('/rekam-medis/all', [RekamMedisController::class, 'all'])->name('rekam-medis.all');

Route::middleware(['auth', 'verified'])->get('/rekam-medis/{id}/file/{type}', [RekamMedisController::class, 'downloadFile'])
    ->where('type', 'foto_rontgen|hasil_lab')
    ->name('rekam-medis.file');

Route::middleware(['auth', 'verified'])->get('/rekam-medis/{id}/file/{type}/view', [RekamMedisController::class, 'viewFile'])
    ->where('type', 'foto_rontgen|hasil_lab')
    ->name('rekam-medis.file.view');

// Show bisa diakses oleh semua role yang sudah login (otorisasi di controller)
Route::middleware(['auth', 'verified'])->get('/rekam-medis/{id}', [RekamMedisController::class, 'show'])->name('rekam-medis.show');

// ============================================
// KELUHAN PASIEN ROUTES (Pasien only)
// ============================================
Route::middleware(['auth', 'verified', 'role:pasien'])->group(function () {
    Route::get('/keluhan/create', [KeluhanController::class, 'create'])->name('keluhan.create');
    Route::post('/keluhan', [KeluhanController::class, 'store'])->name('keluhan.store');
    Route::get('/keluhan/riwayat', [KeluhanController::class, 'riwayat'])->name('keluhan.riwayat');
});

// ============================================
// AKSES ROUTES (Dokter & Pasien)
// ============================================
Route::middleware(['auth', 'verified', 'role:dokter'])->group(function () {
    Route::post('/akses/request', [AksesController::class, 'request'])->name('akses.request');
    Route::get('/akses/approved', [AksesController::class, 'approvedList'])->name('akses.approved');
});

Route::middleware(['auth', 'verified', 'role:pasien'])->group(function () {
    Route::post('/akses/approve/{id}', [AksesController::class, 'approve'])->name('akses.approve');
    Route::post('/akses/deny/{id}', [AksesController::class, 'deny'])->name('akses.deny');
});

// ============================================
// ADMIN ROUTES (CRUD Data VK & User Management)
// ============================================
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    // Registrasi admin tetap internal.
    Route::get('/register/admin', fn() => view('auth.register-admin'))->name('register.admin');
    Route::post('/register/admin', [RegisteredUserController::class, 'storeAdmin']);
    
    // Data VK Routes (CRUD)
    Route::prefix('data-vk')->group(function () {
        Route::get('/', [DataVKController::class, 'index'])->name('data-vk.index');
        Route::get('/create', [DataVKController::class, 'create'])->name('data-vk.create');
        Route::post('/', [DataVKController::class, 'store'])->name('data-vk.store');
        Route::get('/{id}/edit', [DataVKController::class, 'edit'])->name('data-vk.edit');
        Route::put('/{id}', [DataVKController::class, 'update'])->name('data-vk.update');
        Route::delete('/{id}', [DataVKController::class, 'destroy'])->name('data-vk.destroy');
        Route::get('/{id}', [DataVKController::class, 'show'])->name('data-vk.show');
    });
    
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});

// ============================================
// LOG ACTIVITY ROUTES (Admin only)
// ============================================
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('logs')->group(function () {
    Route::get('/', [LogActivityController::class, 'index'])->name('logs.index');
    Route::post('/clear', [LogActivityController::class, 'clear'])->name('logs.clear');
    Route::post('/delete-by-date', [LogActivityController::class, 'deleteByDate'])->name('logs.delete-by-date');
    Route::post('/delete-by-user', [LogActivityController::class, 'deleteByUser'])->name('logs.delete-by-user');
});

// ============================================
// PROFILE ROUTES (dari Breeze - jika ada)
// ============================================
// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });
