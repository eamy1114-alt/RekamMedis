<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\User;
use App\Traits\LogsActivity;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    use LogsActivity;

    // Simpan data pasien baru (oleh Perawat)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'usia' => 'required|integer|min:0|max:120',
            'berat_badan' => 'nullable|numeric|min:0|max:300',
            'tinggi_badan' => 'nullable|numeric|min:0|max:250',
            'tekanan_darah' => 'nullable|string|max:20',
            'suhu' => 'nullable|numeric|min:30|max:45',
            'keluhan' => 'required|string',
            'catatan_perawat' => 'nullable|string',
            'no_telp' => 'nullable|string',
            'alamat' => 'nullable|string',
            'dokter_id' => 'nullable|exists:users,id',
            'user_id' => 'nullable|exists:users,id',
        ]);

        if (! empty($validated['dokter_id'])) {
            $dokterValid = \App\Models\User::whereKey($validated['dokter_id'])
                ->where('role', 'dokter')
                ->exists();

            abort_unless($dokterValid, 422, 'Dokter tujuan tidak valid.');
        }

        if (! empty($validated['user_id'])) {
            $patientUser = User::whereKey($validated['user_id'])
                ->where('role', 'pasien')
                ->first();

            abort_unless($patientUser, 422, 'Akun pasien tidak valid.');

            $validated['nama_lengkap'] = $patientUser->name;
        }
        
        $validated['perawat_id'] = auth()->id();
        $validated['status'] = 'menunggu';
        
        Pasien::create($validated);
        
        $this->logActivity('Menambah pasien baru: ' . $validated['nama_lengkap']);
        
        return redirect()->route('dashboard.perawat')
            ->with('success', 'Data pasien berhasil ditambahkan!');
    }

    public function searchRegisteredAccounts(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $query = trim($validated['q'] ?? '');

        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        $patients = User::query()
            ->where('role', 'pasien')
            ->where('name', 'like', '%'.$query.'%')
            ->with('latestPatientRecord')
            ->orderBy('name')
            ->limit(8)
            ->get()
            ->map(function (User $user) {
                $latestRecord = $user->latestPatientRecord;

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'usia' => $user->tanggal_lahir
                        ? Carbon::parse($user->tanggal_lahir)->age
                        : $latestRecord?->usia,
                    'jenis_kelamin' => $latestRecord?->jenis_kelamin,
                    'no_telp' => $latestRecord?->no_telp,
                    'alamat' => $latestRecord?->alamat,
                ];
            })
            ->values();

        return response()->json($patients);
    }

    // Lihat detail pasien (AJAX)
    public function show($id)
    {
        $pasien = Pasien::with('perawat', 'dokter', 'rekamMedis')->findOrFail($id);
        
        if (request()->ajax() || request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'id' => $pasien->id,
                'nama_lengkap' => $pasien->nama_lengkap,
                'jenis_kelamin' => $pasien->jenis_kelamin,
                'usia' => $pasien->usia,
                'keluhan' => $pasien->keluhan,
                'catatan_perawat' => $pasien->catatan_perawat,
                'status' => $pasien->status,
                'dokter' => $pasien->dokter->name ?? '-',
                'dokter_id' => $pasien->dokter_id,
                'no_telp' => $pasien->no_telp ?? '-',
                'alamat' => $pasien->alamat ?? '-',
                'poli_tujuan' => $pasien->poli_tujuan ?? '-',
                'tekanan_darah' => $pasien->tekanan_darah ?? null,
                'suhu' => $pasien->suhu ?? null,
                'berat_badan' => $pasien->berat_badan ?? null,
                'tinggi_badan' => $pasien->tinggi_badan ?? null,
                'created_at' => $pasien->created_at,
            ]);
        }
        
        return view('pasien.show', compact('pasien'));
    }

    // Update status pasien
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai',
        ]);

        $pasien = Pasien::findOrFail($id);
        $oldStatus = $pasien->status;

        if ($request->status === 'diproses' && ! $pasien->dokter_id) {
            if (request()->ajax() || request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pilih dokter tujuan sebelum memproses pasien.',
                ], 422);
            }

            return back()->withErrors(['dokter_id' => 'Pilih dokter tujuan sebelum memproses pasien.']);
        }

        if ($request->status === 'diproses' && blank($pasien->catatan_perawat)) {
            if (request()->ajax() || request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Catatan awal perawat wajib diisi sebelum memproses pasien.',
                ], 422);
            }

            return back()->withErrors(['catatan_perawat' => 'Catatan awal perawat wajib diisi sebelum memproses pasien.']);
        }

        $pasien->update(['status' => $request->status]);
        
        $this->logActivity('Mengupdate status pasien ' . $pasien->nama_lengkap . ' dari ' . $oldStatus . ' menjadi ' . $request->status);
        
        if (request()->ajax() || request()->expectsJson()) {
            return response()->json(['success' => true]);
        }
        
        return back()->with('success', 'Status pasien berhasil diupdate!');
    }

    /**
     * Update data medis pasien (tensi, suhu, bb, tb, catatan)
     */
    public function updateMedis(Request $request, $id)
    {
        $pasien = Pasien::findOrFail($id);
        
        $validated = $request->validate([
            'tekanan_darah' => 'nullable|string|max:20',
            'suhu' => 'nullable|numeric|min:30|max:45',
            'berat_badan' => 'nullable|numeric|min:0|max:300',
            'tinggi_badan' => 'nullable|numeric|min:0|max:250',
            'catatan_perawat' => 'nullable|string',
            'dokter_id' => 'nullable|exists:users,id',
        ]);

        if (! empty($validated['dokter_id'])) {
            $dokterValid = \App\Models\User::whereKey($validated['dokter_id'])
                ->where('role', 'dokter')
                ->exists();

            abort_unless($dokterValid, 422, 'Dokter tujuan tidak valid.');
        }

        $validated['perawat_id'] = auth()->id();
        $pasien->update($validated);
        
        $this->logActivity('Mengupdate data medis pasien: ' . $pasien->nama_lengkap);
        
        if (request()->ajax() || request()->expectsJson()) {
            return response()->json(['success' => true]);
        }
        
        return back()->with('success', 'Data medis pasien berhasil diupdate!');
    }

    /**
     * Form edit keluhan pasien (lengkap dengan data medis)
     */
    public function editKeluhan($id)
    {
        $pasien = Pasien::findOrFail($id);
        return view('pasien.edit-keluhan', compact('pasien'));
    }

    /**
     * Update keluhan dan data medis pasien
     */
    public function updateKeluhan(Request $request, $id)
    {
        $pasien = Pasien::findOrFail($id);
        
        $request->validate([
            'keluhan' => 'required|string',
            'tekanan_darah' => 'nullable|string|max:20',
            'suhu' => 'nullable|numeric|min:30|max:45',
            'berat_badan' => 'nullable|numeric|min:0|max:300',
            'tinggi_badan' => 'nullable|numeric|min:0|max:250',
            'catatan_perawat' => 'nullable|string',
        ]);
        
        $pasien->update([
            'keluhan' => $request->keluhan,
            'tekanan_darah' => $request->tekanan_darah,
            'suhu' => $request->suhu,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'catatan_perawat' => $request->catatan_perawat
        ]);
        
        $this->logActivity('Mengedit keluhan dan data medis pasien: ' . $pasien->nama_lengkap);
        
        return redirect()->route('dashboard.perawat')
            ->with('success', 'Keluhan dan data medis pasien berhasil diperbarui!');
    }

    /**
     * Kirim data pasien ke dokter (Perawat)
     */
    public function kirimKeDokter($id)
    {
        $pasien = Pasien::findOrFail($id);
        
        // Hanya bisa dikirim jika status masih 'menunggu'
        if ($pasien->status !== 'menunggu') {
            return response()->json(['success' => false, 'message' => 'Pasien sudah dikirim ke dokter sebelumnya.'], 400);
        }

        if (! $pasien->dokter_id) {
            return response()->json(['success' => false, 'message' => 'Pilih dokter tujuan sebelum mengirim pasien.'], 422);
        }

        if (blank($pasien->catatan_perawat)) {
            return response()->json(['success' => false, 'message' => 'Catatan awal perawat wajib diisi sebelum dikirim ke dokter.'], 422);
        }
        
        $pasien->update(['status' => 'diproses']);
        
        $this->logActivity('Mengirim data pasien ke dokter: ' . $pasien->nama_lengkap);
        
        return response()->json(['success' => true, 'message' => 'Data berhasil dikirim ke dokter.']);
    }
}
