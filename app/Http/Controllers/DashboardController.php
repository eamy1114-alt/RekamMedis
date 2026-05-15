<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\DataVK;
use App\Models\LogAktivitas;
use App\Models\AksesRekamMedis;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Dashboard Admin (Lengkap dengan CRUD & Logs)
     */
    public function admin()
    {
        $totalUsers = User::count();
        $totalDokter = User::where('role', 'dokter')->count();
        $totalPerawat = User::where('role', 'perawat')->count();
        $totalPasienUser = User::where('role', 'pasien')->count();
        $totalPasiens = Pasien::count();
        $totalRekamMedis = RekamMedis::count();
        $totalDataVK = DataVK::count();
        $totalLogs = LogAktivitas::count();
        
        $recentDataVK = DataVK::latest()->limit(10)->get();
        $dataVK = DataVK::orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->latest('id')
            ->paginate(20);
        $users = User::orderBy('created_at', 'desc')->paginate(20);
        $logs = LogAktivitas::with('user')->orderBy('created_at', 'desc')->paginate(30);
        
        return view('dashboard.admin', compact(
            'totalUsers', 'totalDokter', 'totalPerawat', 'totalPasienUser',
            'totalPasiens', 'totalRekamMedis', 'totalDataVK', 'totalLogs',
            'recentDataVK', 'dataVK', 'users', 'logs'
        ));
    }

    /**
     * Dashboard Dokter
     * Menampilkan pasien dengan status 'diproses' (sudah dikirim perawat)
     */
    public function dokter()
    {
        // Hanya tampilkan pasien yang memang ditujukan ke dokter yang login.
        $antrianPasien = Pasien::where('status', 'diproses')
            ->where('dokter_id', auth()->id())
            ->get();
        
        $totalPasien = Pasien::where('dokter_id', auth()->id())->count();
        $totalRekamMedis = RekamMedis::where('dokter_id', auth()->id())->count();
        $rekamMedisTerbaru = RekamMedis::where('dokter_id', auth()->id())
            ->latest()
            ->limit(5)
            ->with('pasien')
            ->get();
        
        return view('dashboard.dokter', compact(
            'antrianPasien', 'totalPasien', 'totalRekamMedis', 'rekamMedisTerbaru'
        ));
    }

    /**
     * Dashboard Perawat
     */
    public function perawat()
    {
        $pasiens = Pasien::with('perawat', 'dokter')->latest()->get();
        $totalPasienHariIni = Pasien::whereDate('created_at', today())->count();
        $totalPasienMenunggu = Pasien::where('status', 'menunggu')->count();
        $totalPasienDiproses = Pasien::where('status', 'diproses')->count();
        $totalPasienSelesai = Pasien::where('status', 'selesai')->count();
        
        return view('dashboard.perawat', compact(
            'pasiens', 'totalPasienHariIni', 'totalPasienMenunggu',
            'totalPasienDiproses', 'totalPasienSelesai'
        ));
    }

    /**
     * Dashboard Pasien
     * Mencari data pasien berdasarkan relasi akun yang eksplisit.
     */
    public function pasien()
    {
        $user = auth()->user();
        
        $dataPasien = Pasien::where('user_id', $user->id)->latest()->first();
        $pasienIds = Pasien::where('user_id', $user->id)->pluck('id');
        
        $rekamMedis = [];
        if ($pasienIds->isNotEmpty()) {
            $rekamMedis = RekamMedis::whereIn('pasien_id', $pasienIds)
                ->with('dokter')
                ->latest()
                ->get();
        }
        
        $aksesRequests = AksesRekamMedis::when($pasienIds->isNotEmpty(), function ($query) use ($pasienIds) {
                $query->whereIn('pasien_id', $pasienIds);
            }, function ($query) {
                $query->whereKey(-1);
            })
            ->where('status', 'pending')
            ->with('dokter')
            ->get();
        
        // Riwayat keluhan pasien
        $riwayatKeluhan = Pasien::where('user_id', $user->id)
            ->latest()
            ->get();
        
        return view('dashboard.pasien', compact('rekamMedis', 'aksesRequests', 'riwayatKeluhan', 'dataPasien'));
    }

    public function adminSummary()
    {
        return response()->json([
            'totalUsers' => User::count(),
            'totalDokter' => User::where('role', 'dokter')->count(),
            'totalPerawat' => User::where('role', 'perawat')->count(),
            'totalPasienUser' => User::where('role', 'pasien')->count(),
            'totalPasiens' => Pasien::count(),
            'totalRekamMedis' => RekamMedis::count(),
            'totalDataVK' => DataVK::count(),
            'totalLogs' => LogAktivitas::count(),
        ]);
    }

    public function dokterSummary()
    {
        $antrianPasien = Pasien::where('status', 'diproses')
            ->where('dokter_id', auth()->id())
            ->latest()
            ->get()
            ->map(function (Pasien $pasien) {
                $akses = AksesRekamMedis::where('dokter_id', auth()->id())
                    ->where('pasien_id', $pasien->id)
                    ->first();

                $hasActiveAccess = $akses?->isActive() ?? false;

                return [
                    'id' => $pasien->id,
                    'nama_lengkap' => $pasien->nama_lengkap,
                    'usia' => $pasien->usia,
                    'tekanan_darah' => $pasien->tekanan_darah,
                    'suhu' => $pasien->suhu,
                    'keluhan' => $pasien->keluhan,
                    'catatan_perawat' => $pasien->catatan_perawat,
                    'status' => $pasien->status,
                    'created_at' => $pasien->created_at,
                    'has_active_access' => $hasActiveAccess,
                    'access_status' => $akses?->status,
                    'patient_has_account' => $pasien->user_id !== null,
                ];
            });

        return response()->json([
            'totalPasien' => Pasien::where('dokter_id', auth()->id())->count(),
            'totalRekamMedis' => RekamMedis::where('dokter_id', auth()->id())->count(),
            'antrianPasien' => $antrianPasien,
        ]);
    }

    public function pasienSummary()
    {
        $pasienIds = Pasien::where('user_id', auth()->id())->pluck('id');

        return response()->json([
            'summary' => [
                'totalKunjungan' => RekamMedis::whereIn('pasien_id', $pasienIds)->count(),
                'keluhanAktif' => Pasien::where('user_id', auth()->id())
                    ->whereIn('status', ['menunggu', 'diproses'])
                    ->count(),
                'permintaanAkses' => AksesRekamMedis::whereIn('pasien_id', $pasienIds)
                    ->where('status', 'pending')
                    ->count(),
            ],
            'rekamMedis' => RekamMedis::whereIn('pasien_id', $pasienIds)
                ->with('dokter')
                ->latest()
                ->limit(10)
                ->get()
                ->map(fn (RekamMedis $rekamMedis) => [
                    'id' => $rekamMedis->id,
                    'tanggal_pemeriksaan' => $rekamMedis->tanggal_pemeriksaan,
                    'rumah_sakit' => $rekamMedis->rumah_sakit,
                    'dokter' => $rekamMedis->dokter?->name,
                ]),
            'riwayatKeluhan' => Pasien::where('user_id', auth()->id())
                ->latest()
                ->limit(5)
                ->get()
                ->map(fn (Pasien $pasien) => [
                    'created_at' => $pasien->created_at,
                    'keluhan' => $pasien->keluhan,
                    'status' => $pasien->status,
                ]),
        ]);
    }
}
