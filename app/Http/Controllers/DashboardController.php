<?php

namespace App\Http\Controllers;

use App\Models\AksesRekamMedis;
use App\Models\DataVK;
use App\Models\LogAktivitas;
use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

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
            ->paginate(10, ['*'], 'vk_page');
        $users = User::orderBy('created_at', 'desc')->paginate(10, ['*'], 'users_page');
        $logs = LogAktivitas::with('user')->orderBy('created_at', 'desc')->paginate(10, ['*'], 'logs_page');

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
        $doctorId = auth()->id();

        // Hanya tampilkan pasien yang memang ditujukan ke dokter yang login.
        $queueQuery = Pasien::where('status', 'diproses')
            ->where('dokter_id', $doctorId);

        $antrianPasien = (clone $queueQuery)
            ->latest()
            ->paginate(10, ['*'], 'queue_page');

        $totalPasien = Pasien::where('dokter_id', $doctorId)->count();
        $totalRekamMedis = RekamMedis::where('dokter_id', $doctorId)->count();
        $totalAntrian = (clone $queueQuery)->count();
        $totalAksesAktif = AksesRekamMedis::where('dokter_id', $doctorId)->active()->count();
        $nextAccessExpiry = AksesRekamMedis::where('dokter_id', $doctorId)
            ->active()
            ->whereNotNull('expired_at')
            ->orderBy('expired_at')
            ->first()
            ?->expired_at;
        $rekamMedisTerbaru = RekamMedis::where('dokter_id', $doctorId)
            ->latest()
            ->limit(5)
            ->with('pasien')
            ->get();

        return view('dashboard.dokter', compact(
            'antrianPasien', 'totalPasien', 'totalRekamMedis', 'totalAntrian',
            'totalAksesAktif', 'rekamMedisTerbaru', 'nextAccessExpiry'
        ));
    }

    /**
     * Dashboard Perawat
     */
    public function perawat()
    {
        $pasiens = Pasien::with('perawat', 'dokter')->latest()->paginate(10);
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

        $rekamMedis = RekamMedis::whereKey(-1)->paginate(10, ['*'], 'records_page');
        if ($pasienIds->isNotEmpty()) {
            $rekamMedis = RekamMedis::whereIn('pasien_id', $pasienIds)
                ->with('dokter')
                ->latest()
                ->paginate(10, ['*'], 'records_page');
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
            ->paginate(10, ['*'], 'complaints_page');
        $keluhanAktif = Pasien::where('user_id', $user->id)
            ->whereIn('status', ['menunggu', 'diproses'])
            ->count();

        return view('dashboard.pasien', compact('rekamMedis', 'aksesRequests', 'riwayatKeluhan', 'dataPasien', 'keluhanAktif'));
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

    public function adminLogs(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $date = $request->query('date');

        $logs = LogAktivitas::query()
            ->with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nestedQuery) use ($search) {
                    $nestedQuery
                        ->where('aktivitas', 'like', '%'.$search.'%')
                        ->orWhere('detail', 'like', '%'.$search.'%')
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', '%'.$search.'%');
                        });
                });
            })
            ->when($date, fn ($query) => $query->whereDate('created_at', $date))
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => $logs->getCollection()->map(fn (LogAktivitas $log) => [
                'created_at' => $log->created_at?->format('d/m/Y H:i:s'),
                'user_name' => $log->user?->name ?? '-',
                'aktivitas' => $log->aktivitas,
                'ip_address' => $log->ip_address,
                'detail' => Str::limit((string) $log->detail, 50),
            ])->values(),
            'pagination' => [
                'current_page' => $logs->currentPage(),
                'last_page' => $logs->lastPage(),
                'per_page' => $logs->perPage(),
                'total' => $logs->total(),
                'from' => $logs->firstItem(),
                'to' => $logs->lastItem(),
            ],
        ]);
    }

    public function adminDataVk(Request $request)
    {
        $search = Str::lower(trim((string) $request->query('search', '')));
        $month = $request->query('month');
        $year = $request->query('year');
        $page = max((int) $request->query('page', 1), 1);

        $query = DataVK::query()
            ->when($month, fn ($dataQuery) => $dataQuery->where('bulan', $month))
            ->when($year, fn ($dataQuery) => $dataQuery->where('tahun', $year))
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->latest('id');

        if ($search !== '') {
            $filtered = $query->get()
                ->filter(fn (DataVK $data) => Str::contains(Str::lower((string) $data->nama_pasien), $search))
                ->values();

            $dataVK = new LengthAwarePaginator(
                $filtered->forPage($page, 10)->values(),
                $filtered->count(),
                10,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } else {
            $dataVK = $query->paginate(10);
        }

        return response()->json([
            'data' => $dataVK->getCollection()->map(fn (DataVK $data) => [
                'id' => $data->id,
                'tanggal' => $data->tanggal ? Carbon::parse($data->tanggal)->format('d/m/Y') : '-',
                'nama_pasien' => $data->nama_pasien,
                'no_rm' => $data->no_rm,
                'diagnosa' => Str::limit((string) $data->diagnosa, 40),
                'tindakan' => $data->tindakan,
                'nama_dokter' => $data->nama_dokter,
            ])->values(),
            'pagination' => [
                'current_page' => $dataVK->currentPage(),
                'last_page' => $dataVK->lastPage(),
                'per_page' => $dataVK->perPage(),
                'total' => $dataVK->total(),
                'from' => $dataVK->firstItem(),
                'to' => $dataVK->lastItem(),
            ],
        ]);
    }

    public function adminUsers(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $role = $request->query('role');

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nestedQuery) use ($search) {
                    $nestedQuery
                        ->where('name', 'like', '%'.$search.'%')
                        ->orWhere('username', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when($role, fn ($query) => $query->where('role', $role))
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => $users->getCollection()->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'role' => $user->role,
                'id_staff' => $user->id_dokter,
                'poli' => $user->poli,
                'email_verified' => $user->hasVerifiedEmail(),
            ])->values(),
            'pagination' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
                'from' => $users->firstItem(),
                'to' => $users->lastItem(),
            ],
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
            'totalAntrian' => Pasien::where('status', 'diproses')
                ->where('dokter_id', auth()->id())
                ->count(),
            'totalAksesAktif' => AksesRekamMedis::where('dokter_id', auth()->id())
                ->active()
                ->count(),
            'nextAccessExpiry' => AksesRekamMedis::where('dokter_id', auth()->id())
                ->active()
                ->whereNotNull('expired_at')
                ->orderBy('expired_at')
                ->first()
                ?->expired_at
                ?->toISOString(),
            'antrianPasien' => $antrianPasien,
        ]);
    }

    public function dokterQueue()
    {
        $queue = Pasien::where('status', 'diproses')
            ->where('dokter_id', auth()->id())
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => $queue->getCollection()
                ->map(fn (Pasien $pasien) => $this->doctorQueuePayload($pasien))
                ->values(),
            'pagination' => $this->paginationPayload($queue),
        ]);
    }

    public function perawatPatients()
    {
        $pasiens = Pasien::with('dokter')->latest()->paginate(10);

        return response()->json([
            'data' => $pasiens->getCollection()
                ->map(fn (Pasien $pasien) => $this->nursePatientPayload($pasien))
                ->values(),
            'summary' => [
                'total' => Pasien::count(),
                'waiting' => Pasien::where('status', 'menunggu')->count(),
                'processing' => Pasien::where('status', 'diproses')->count(),
                'completed' => Pasien::where('status', 'selesai')->count(),
            ],
            'pagination' => $this->paginationPayload($pasiens),
        ]);
    }

    public function pasienRecords()
    {
        $pasienIds = Pasien::where('user_id', auth()->id())->pluck('id');

        $records = RekamMedis::whereIn('pasien_id', $pasienIds)
            ->with('dokter')
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => $records->getCollection()->map(fn (RekamMedis $rekamMedis) => [
                'id' => $rekamMedis->id,
                'tanggal_pemeriksaan' => $rekamMedis->tanggal_pemeriksaan?->toDateString(),
                'rumah_sakit' => $rekamMedis->rumah_sakit,
                'dokter' => $rekamMedis->dokter?->name,
            ])->values(),
            'pagination' => $this->paginationPayload($records),
        ]);
    }

    public function pasienComplaints()
    {
        $complaints = Pasien::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => $complaints->getCollection()->map(fn (Pasien $pasien) => [
                'created_at' => $pasien->created_at?->toISOString(),
                'keluhan' => Str::limit((string) $pasien->keluhan, 50),
                'status' => $pasien->status,
            ])->values(),
            'pagination' => $this->paginationPayload($complaints),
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

    private function doctorQueuePayload(Pasien $pasien): array
    {
        $akses = AksesRekamMedis::where('dokter_id', auth()->id())
            ->where('pasien_id', $pasien->id)
            ->first();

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
            'has_active_access' => $akses?->isActive() ?? false,
            'access_status' => $akses?->status,
            'access_expires_at' => $akses?->expired_at?->toISOString(),
            'patient_has_account' => $pasien->user_id !== null,
        ];
    }

    private function nursePatientPayload(Pasien $pasien): array
    {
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
            'dokter' => $pasien->dokter?->name,
        ];
    }

    private function paginationPayload($paginator): array
    {
        return [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
            'from' => $paginator->firstItem(),
            'to' => $paginator->lastItem(),
        ];
    }
}
