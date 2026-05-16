<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\AksesRekamMedis;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class RekamMedisController extends Controller
{
    use LogsActivity;

    /**
     * Form buat rekam medis baru (Dokter)
     */
    public function create($pasienId)
    {
        $pasien = Pasien::findOrFail($pasienId);

        abort_unless($pasien->status === 'diproses', 403, 'Pasien belum dikirim ke dokter.');
        abort_unless((int) $pasien->dokter_id === (int) auth()->id(), 403, 'Pasien bukan antrian Anda.');
        abort_unless($this->hasActiveAccess($pasien), 403, 'Akses rekam medis pasien belum disetujui.');

        return view('rekam-medis.create', compact('pasien'));
    }

    /**
     * Simpan rekam medis (Dokter)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'diagnosa' => 'required|string',
            'obat' => 'required|string',
            'alergi' => 'nullable|string',
            'rumah_sakit' => 'required|string|max:255',
            'foto_rontgen' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'hasil_lab' => 'nullable|mimes:pdf|max:5120',
            'tanggal_pemeriksaan' => 'required|date',
        ], [
            'foto_rontgen.image' => 'Foto rontgen harus berupa gambar.',
            'foto_rontgen.mimes' => 'Foto rontgen harus berformat JPG, JPEG, atau PNG.',
            'foto_rontgen.max' => 'Foto rontgen maksimal 2 MB.',
            'hasil_lab.mimes' => 'Hasil lab harus berformat PDF.',
            'hasil_lab.max' => 'Hasil lab maksimal 5 MB.',
        ]);
        
        // Upload file foto rontgen (dengan nama unik)
        if ($request->hasFile('foto_rontgen')) {
            $file = $request->file('foto_rontgen');
            $filename = (string) Str::uuid().'.'.$file->extension();
            $path = $file->storeAs('rekam-medis/rontgen', $filename, 'local');
            $validated['foto_rontgen'] = $path;
        }
        
        // Upload file hasil lab (dengan nama unik)
        if ($request->hasFile('hasil_lab')) {
            $file = $request->file('hasil_lab');
            $filename = (string) Str::uuid().'.'.$file->extension();
            $path = $file->storeAs('rekam-medis/hasil-lab', $filename, 'local');
            $validated['hasil_lab'] = $path;
        }
        
        $pasien = Pasien::findOrFail($validated['pasien_id']);

        abort_unless($pasien->status === 'diproses', 403, 'Pasien belum dikirim ke dokter.');
        abort_unless((int) $pasien->dokter_id === (int) auth()->id(), 403, 'Pasien bukan antrian Anda.');
        abort_unless($this->hasActiveAccess($pasien), 403, 'Akses rekam medis pasien belum disetujui.');

        $validated['dokter_id'] = auth()->id();
        
        $rekamMedis = RekamMedis::create($validated);
        
        // Update status pasien menjadi selesai
        $pasien->update([
            'status' => 'selesai',
            'dokter_id' => auth()->id()
        ]);
        
        // Log aktivitas
        $this->logActivity('Membuat rekam medis untuk pasien: ' . $pasien->nama_lengkap);
        
        return redirect()->route('dashboard.dokter')
            ->with('success', 'Rekam medis berhasil disimpan!');
    }

    /**
     * Lihat rekam medis pasien (untuk pasien)
     */
    public function myRecords(Request $request)
    {
        $user = auth()->user();
        
        // Cari pasien berdasarkan relasi akun yang eksplisit.
        $pasienIds = Pasien::where('user_id', $user->id)->pluck('id');
        
        if ($pasienIds->isEmpty()) {
            return redirect()->back()
                ->with('error', 'Data pasien tidak ditemukan.');
        }
        
        $recordsQuery = RekamMedis::whereIn('pasien_id', $pasienIds);
        $latestRecord = (clone $recordsQuery)
            ->with('dokter')
            ->latest()
            ->first();
        $rekamMedis = (clone $recordsQuery)
            ->with('dokter')
            ->latest()
            ->paginate(5)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $rekamMedis->getCollection()->map(fn (RekamMedis $record) => [
                    'id' => $record->id,
                    'tanggal_pemeriksaan_label' => $record->tanggal_pemeriksaan?->format('d F Y'),
                    'rumah_sakit' => $record->rumah_sakit,
                    'dokter' => $record->dokter?->name,
                ])->values(),
                'pagination' => $this->paginationPayload($rekamMedis),
            ]);
        }
        
        return view('rekam-medis.my-records', compact('rekamMedis', 'latestRecord'));
    }

    /**
     * Lihat detail rekam medis (Dokter & Pasien) - DENGAN CEK EXPIRED
     */
    public function show($id)
    {
        $rekamMedis = RekamMedis::with('pasien', 'dokter')->findOrFail($id);
        $user = auth()->user();
        
        // ADMIN: bisa melihat semua
        if ($user->role === 'admin') {
            return $this->renderShowView($rekamMedis);
        }
        
        // DOKTER: bisa melihat rekam medis yang dibuat sendiri atau yang sudah dapat akses (dan belum expired)
        if ($user->role === 'dokter') {
            // Cek apakah dokter ini yang membuat rekam medis
            if ($rekamMedis->dokter_id == $user->id) {
                return $this->renderShowView($rekamMedis);
            }
            
            // Cek apakah ada akses yang disetujui dari pasien dan belum expired
            $pasienId = $rekamMedis->pasien_id;
            if ($pasienId) {
                $akses = AksesRekamMedis::where('dokter_id', $user->id)
                    ->where('pasien_id', $pasienId)
                    ->where('status', 'approved')
                    ->where(function ($q) {
                        $q->whereNull('expired_at')
                          ->orWhere('expired_at', '>', Carbon::now());
                    })
                    ->exists();
                    
                if ($akses) {
                    return $this->renderShowView($rekamMedis);
                }
            }
            
            abort(403, 'Akses Anda telah kedaluwarsa atau tidak memiliki izin.');
        }
        
        // PASIEN: bisa melihat rekam medis milik sendiri
        if ($user->role === 'pasien') {
            $pasienIds = Pasien::where('user_id', $user->id)->pluck('id');
            
            if ($pasienIds->contains($rekamMedis->pasien_id)) {
                return $this->renderShowView($rekamMedis);
            }
            
            abort(403, 'Anda tidak memiliki akses ke rekam medis ini.');
        }
        
        // PERAWAT: bisa melihat semua rekam medis
        if ($user->role === 'perawat') {
            return $this->renderShowView($rekamMedis);
        }
        
        abort(403, 'Anda tidak memiliki akses ke rekam medis ini.');
    }

    /**
     * Lihat semua rekam medis pasien (untuk dokter yang sudah dapat akses) - DENGAN CEK EXPIRED
     */
    public function pasienRecords($pasienId)
    {
        $user = auth()->user();
        $pasien = Pasien::findOrFail($pasienId);
        
        // DOKTER: cek akses yang disetujui dan belum expired
        if ($user->role === 'dokter') {
            $akses = AksesRekamMedis::active()
                ->where('dokter_id', $user->id)
                ->where('pasien_id', $pasien->id)
                ->exists();
            $punyaRekamMedis = RekamMedis::where('dokter_id', $user->id)
                ->where('pasien_id', $pasien->id)
                ->exists();

            if (! $akses && ! $punyaRekamMedis) {
                abort(403, 'Anda tidak memiliki akses ke rekam medis pasien ini.');
            }
        }
        
        $rekamMedis = RekamMedis::where('pasien_id', $pasienId)
            ->with('dokter', 'pasien')
            ->latest()
            ->get();
        
        return view('rekam-medis.pasien-records', compact('rekamMedis', 'pasien'));
    }

    public function downloadFile($id, $type)
    {
        $rekamMedis = RekamMedis::with('pasien', 'dokter')->findOrFail($id);
        abort_unless(in_array($type, ['foto_rontgen', 'hasil_lab'], true), 404);
        abort_unless($this->canViewRecord(auth()->user(), $rekamMedis), 403);

        $path = $rekamMedis->{$type};
        abort_if(blank($path), 404);

        if (Storage::disk('local')->exists($path)) {
            return Storage::disk('local')->download($path);
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->download($path);
        }

        abort(404);
    }

    public function viewFile($id, $type)
    {
        $rekamMedis = RekamMedis::with('pasien', 'dokter')->findOrFail($id);
        abort_unless(in_array($type, ['foto_rontgen', 'hasil_lab'], true), 404);
        abort_unless($this->canViewRecord(auth()->user(), $rekamMedis), 403);

        $path = $rekamMedis->{$type};
        abort_if(blank($path), 404);

        foreach (['local', 'public'] as $disk) {
            if (! Storage::disk($disk)->exists($path)) {
                continue;
            }

            $absolutePath = Storage::disk($disk)->path($path);
            $mimeType = $type === 'hasil_lab' ? 'application/pdf' : mime_content_type($absolutePath);

            return response()->file($absolutePath, [
                'Content-Type' => $mimeType ?: 'application/octet-stream',
                'Content-Disposition' => 'inline; filename="'.basename($path).'"',
            ]);
        }

        abort(404);
    }

    public function doctorRecords()
    {
        $rekamMedis = RekamMedis::where('dokter_id', auth()->id())
            ->with('pasien')
            ->latest()
            ->get();

        return view('rekam-medis.doctor-records', compact('rekamMedis'));
    }

    /**
     * Untuk AJAX - Mendapatkan semua rekam medis (Perawat & Admin)
     */
    public function all()
    {
        $rekamMedis = RekamMedis::with('pasien', 'dokter')
            ->latest()
            ->get();
        
        return response()->json($rekamMedis);
    }

    private function canViewRecord($user, RekamMedis $rekamMedis): bool
    {
        if (! $user) {
            return false;
        }

        if (in_array($user->role, ['admin', 'perawat'], true)) {
            return true;
        }

        if ($user->role === 'dokter') {
            return (int) $rekamMedis->dokter_id === (int) $user->id
                || AksesRekamMedis::active()
                    ->where('dokter_id', $user->id)
                    ->where('pasien_id', $rekamMedis->pasien_id)
                    ->exists();
        }

        if ($user->role === 'pasien') {
            return (int) optional($rekamMedis->pasien)->user_id === (int) $user->id;
        }

        return false;
    }

    private function hasActiveAccess(Pasien $pasien): bool
    {
        return AksesRekamMedis::active()
            ->where('dokter_id', auth()->id())
            ->where('pasien_id', $pasien->id)
            ->exists();
    }

    private function renderShowView(RekamMedis $rekamMedis)
    {
        return view('rekam-medis.show', [
            'rekamMedis' => $rekamMedis,
            'hasilLabPreviewDataUrl' => $this->inlinePdfDataUrl($rekamMedis->hasil_lab),
        ]);
    }

    private function inlinePdfDataUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        foreach (['local', 'public'] as $disk) {
            if (! Storage::disk($disk)->exists($path)) {
                continue;
            }

            return 'data:application/pdf;base64,'.base64_encode(Storage::disk($disk)->get($path));
        }

        return null;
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
