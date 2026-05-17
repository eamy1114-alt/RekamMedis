<?php

namespace App\Http\Controllers;

use App\Models\AksesRekamMedis;
use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Traits\LogsActivity;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AksesController extends Controller
{
    use LogsActivity;

    protected $accessDuration = 30;

    // DOKTER MINTA AKSES (mengirim ID dari tabel PASIENS)
    public function request(Request $request)
    {
        $validated = $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
        ]);

        $pasienId = (int) $validated['pasien_id'];  // ID dari tabel PASIENS
        $pasien = Pasien::findOrFail($pasienId);

        if (! $pasien->user_id) {
            $message = 'Pasien ini belum terhubung dengan akun pasien, sehingga akses tidak dapat disetujui.';

            if ($request->ajax() || $request->expectsJson() || $request->isJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->with('error', $message);
        }

        $bolehMemintaAkses = (int) $pasien->dokter_id === (int) auth()->id()
            || RekamMedis::where('dokter_id', auth()->id())
                ->where('pasien_id', $pasienId)
                ->exists();

        if (! $bolehMemintaAkses) {
            $message = 'Anda hanya dapat meminta akses untuk pasien yang menjadi tanggung jawab Anda.';

            if ($request->ajax() || $request->expectsJson() || $request->isJson()) {
                return response()->json(['message' => $message], 403);
            }

            abort(403, $message);
        }

        // Hapus akses yang expired
        AksesRekamMedis::where('dokter_id', auth()->id())
            ->where('pasien_id', $pasienId)
            ->where('status', 'approved')
            ->where('expired_at', '<', Carbon::now())
            ->delete();

        // Cek apakah ada akses aktif (pending atau approved)
        $existingAccess = AksesRekamMedis::where('dokter_id', auth()->id())
            ->where('pasien_id', $pasienId)
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($q) {
                $q->whereNull('expired_at')
                    ->orWhere('expired_at', '>', Carbon::now());
            })
            ->first();

        if ($existingAccess) {
            if ($existingAccess->status == 'approved') {
                $message = 'Anda masih memiliki akses aktif untuk pasien ini.';
            } else {
                $message = 'Permintaan akses masih menunggu persetujuan pasien.';
            }

            if ($request->ajax() || $request->expectsJson() || $request->isJson()) {
                return response()->json(['message' => $message], 400);
            }

            return back()->with('error', $message);
        }

        // Hapus akses yang expired/denied
        AksesRekamMedis::where('dokter_id', auth()->id())
            ->where('pasien_id', $pasienId)
            ->whereIn('status', ['expired', 'denied'])
            ->delete();

        // Buat permintaan akses baru
        AksesRekamMedis::create([
            'dokter_id' => auth()->id(),
            'pasien_id' => $pasienId,
            'status' => 'pending',
        ]);

        $this->logActivity('Meminta akses ke pasien ID: '.$pasienId);

        if ($request->ajax() || $request->expectsJson() || $request->isJson()) {
            return response()->json(['message' => 'Permintaan akses telah dikirim ke pasien.', 'success' => true]);
        }

        return back()->with('success', 'Permintaan akses telah dikirim ke pasien.');
    }

    // PASIEN SETUJUI AKSES
    public function approve($id)
    {
        $akses = AksesRekamMedis::findOrFail($id);
        $pasien = Pasien::findOrFail($akses->pasien_id);

        // Pastikan pasien yang menyetujui adalah pemilik akses
        if ($pasien->user_id != auth()->id()) {
            abort(403);
        }

        abort_unless($akses->status === 'pending', 409, 'Permintaan akses sudah diproses.');

        $expiredAt = Carbon::now()->addMinutes($this->accessDuration);

        $akses->update([
            'status' => 'approved',
            'expired_at' => $expiredAt,
        ]);

        $this->logActivity('Menyetujui akses dokter: '.$akses->dokter->name);

        return back()->with('success', 'Akses telah diberikan ke dokter. Akses akan berakhir pada '.$expiredAt->format('d/m/Y H:i:s'));
    }

    // PASIEN TOLAK AKSES
    public function deny($id)
    {
        $akses = AksesRekamMedis::findOrFail($id);
        $pasien = Pasien::findOrFail($akses->pasien_id);

        if ($pasien->user_id != auth()->id()) {
            abort(403);
        }

        abort_unless($akses->status === 'pending', 409, 'Permintaan akses sudah diproses.');

        $akses->update(['status' => 'denied']);

        $this->logActivity('Menolak akses dokter: '.$akses->dokter->name);

        return back()->with('success', 'Permintaan akses ditolak.');
    }

    // LIHAT DAFTAR AKSES DISETUJUI (DOKTER)
    public function approvedList(Request $request)
    {
        $akses = AksesRekamMedis::where('dokter_id', auth()->id())
            ->where('status', 'approved')
            ->where(function ($q) {
                $q->whereNull('expired_at')
                    ->orWhere('expired_at', '>', Carbon::now());
            })
            ->with('pasien')
            ->get();

        foreach ($akses as $item) {
            // Hitung sisa waktu
            if ($item->expired_at) {
                $diff = Carbon::now()->diff($item->expired_at);
                if ($diff->h > 0) {
                    $item->sisa_waktu = $diff->h.' jam '.$diff->i.' menit';
                } else {
                    $item->sisa_waktu = $diff->i.' menit';
                }
            } else {
                $item->sisa_waktu = 'Selamanya';
            }

            // Ambil semua rekam medis untuk pasien ini
            $item->semua_rekam_medis = RekamMedis::where('pasien_id', $item->pasien_id)
                ->with('dokter')
                ->latest()
                ->get();
        }

        $akses = $akses
            ->sortBy(fn (AksesRekamMedis $item) => $item->expired_at?->getTimestamp() ?? PHP_INT_MAX)
            ->values();
        $totalAccessibleRecords = $akses->sum(fn (AksesRekamMedis $item) => $item->semua_rekam_medis->count());
        $uniquePatients = $akses->pluck('pasien_id')->filter()->unique()->count();
        $soonestExpiringAccess = $akses->first(fn (AksesRekamMedis $item) => $item->expired_at !== null);
        $priorityAccess = $soonestExpiringAccess ?? $akses->first();

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $akses->map(fn (AksesRekamMedis $item) => [
                    'patient_id' => $item->pasien_id,
                    'patient_name' => $item->pasien?->nama_lengkap,
                    'patient_initial' => strtoupper(substr($item->pasien?->nama_lengkap ?: 'P', 0, 1)),
                    'remaining_time' => $item->sisa_waktu,
                    'approved_at' => $item->updated_at?->format('d/m/Y H:i'),
                    'record_count' => $item->semua_rekam_medis->count(),
                ])->values(),
                'summary' => [
                    'active_access_count' => $akses->count(),
                    'unique_patients' => $uniquePatients,
                    'accessible_records' => $totalAccessibleRecords,
                    'nearest_expiry' => $priorityAccess?->sisa_waktu,
                    'next_expiry_at' => $soonestExpiringAccess?->expired_at?->toISOString(),
                ],
                'priority' => $priorityAccess ? [
                    'patient_id' => $priorityAccess->pasien_id,
                    'patient_name' => $priorityAccess->pasien?->nama_lengkap,
                    'remaining_time' => $priorityAccess->sisa_waktu,
                    'expires_at' => $priorityAccess->expired_at?->format('d/m/Y H:i'),
                ] : null,
            ]);
        }

        return view('akses.approved', compact(
            'akses',
            'totalAccessibleRecords',
            'uniquePatients',
            'soonestExpiringAccess',
            'priorityAccess',
        ));
    }

    // AMBIL PERMINTAAN AKSES UNTUK PASIEN (AJAX)
    public function getRequests()
    {
        // Cari pasien berdasarkan user_id yang login
        $pasienIds = Pasien::where('user_id', auth()->id())->pluck('id');

        if ($pasienIds->isEmpty()) {
            return response()->json([]);
        }

        $requests = AksesRekamMedis::whereIn('pasien_id', $pasienIds)
            ->where('status', 'pending')
            ->with('dokter', 'pasien')
            ->get()
            ->map(function (AksesRekamMedis $akses) {
                return [
                    'id' => $akses->id,
                    'created_at' => $akses->created_at,
                    'dokter' => [
                        'name' => $akses->dokter?->name,
                        'poli' => $akses->dokter?->poli,
                    ],
                    'pasien' => [
                        'keluhan' => $akses->pasien?->keluhan,
                    ],
                ];
            });

        return response()->json($requests);
    }

    /**
     * 🔥 FUNGSI LIHAT SEMUA REKAM MEDIS PASIEN (LENGKAP DENGAN FOTO RONTGEN & HASIL LAB) 🔥
     */
    public function lihatSemuaRekamMedis($pasienId)
    {
        $pasien = Pasien::findOrFail($pasienId);

        abort_unless($this->canViewPasienRecords(auth()->user(), $pasien), 403);

        // Menggunakan Model RekamMedis (otomatis mendekripsi data)
        $rekamMedis = RekamMedis::where('pasien_id', $pasienId)
            ->with('dokter')
            ->latest()
            ->get()
            ->map(function ($item) {
                // Data otomatis didekripsi oleh trait Encryptable di Model
                return [
                    'tanggal_pemeriksaan' => $item->tanggal_pemeriksaan,
                    'diagnosa' => $item->diagnosa,
                    'obat' => $item->obat,
                    'rumah_sakit' => $item->rumah_sakit,
                    'dokter' => $item->dokter ? $item->dokter->name : null,
                    'foto_rontgen' => $item->foto_rontgen,
                    'hasil_lab' => $item->hasil_lab,
                    'foto_rontgen_url' => $item->foto_rontgen ? route('rekam-medis.file.view', [$item->id, 'foto_rontgen']) : null,
                    'hasil_lab_url' => $item->hasil_lab ? route('rekam-medis.file.view', [$item->id, 'hasil_lab']) : null,
                ];
            });

        return response()->json($rekamMedis);
    }

    private function canViewPasienRecords($user, Pasien $pasien): bool
    {
        if (! $user) {
            return false;
        }

        if (in_array($user->role, ['admin', 'perawat'], true)) {
            return true;
        }

        if ($user->role === 'pasien') {
            return (int) $pasien->user_id === (int) $user->id;
        }

        if ($user->role === 'dokter') {
            return AksesRekamMedis::active()
                ->where('dokter_id', $user->id)
                ->where('pasien_id', $pasien->id)
                ->exists()
                || RekamMedis::where('dokter_id', $user->id)
                    ->where('pasien_id', $pasien->id)
                    ->exists();
        }

        return false;
    }
}
