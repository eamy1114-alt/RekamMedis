<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Traits\LogsActivity;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KeluhanController extends Controller
{
    use LogsActivity;

    public function create()
    {
        $usia = Carbon::parse(auth()->user()->tanggal_lahir)->age;

        return view('keluhan.create', compact('usia'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'poli_tujuan' => ['required', Rule::in(config('poli.options'))],
            'no_telp' => 'nullable|string',
            'alamat' => 'nullable|string',
            'riwayat_jantung' => 'nullable|string',
            'hipertensi' => 'nullable|string',
            'diabetes' => 'nullable|string',
            'alergi_obat' => 'nullable|string',
            'alergi_obat_detail' => 'nullable|string',
            'riwayat_operasi' => 'nullable|string',
            'operasi_detail' => 'nullable|string',
            'keluhan' => 'required|string',
            'lama_keluhan' => 'nullable|string',
            'perkembangan_keluhan' => 'nullable|string',
            'sudah_minum_obat' => 'nullable|string',
            'obat_diminum' => 'nullable|string',
        ]);

        $usia = Carbon::parse($request->user()->tanggal_lahir)->age;

        $keluhanLengkap = "KELUHAN UTAMA: ".$request->keluhan."\n";
        $keluhanLengkap .= 'Lama keluhan: '.($request->lama_keluhan ?? '-')."\n";
        $keluhanLengkap .= 'Perkembangan: '.($request->perkembangan_keluhan ?? '-')."\n";
        $keluhanLengkap .= 'Sudah minum obat: '.($request->sudah_minum_obat ?? '-')."\n";
        $keluhanLengkap .= 'Obat diminum: '.($request->obat_diminum ?? '-')."\n\n";
        $keluhanLengkap .= "RIWAYAT KESEHATAN:\n";
        $keluhanLengkap .= '- Riwayat Jantung: '.($request->riwayat_jantung ?? '-')."\n";
        $keluhanLengkap .= '- Hipertensi: '.($request->hipertensi ?? '-')."\n";
        $keluhanLengkap .= '- Diabetes: '.($request->diabetes ?? '-')."\n";
        $keluhanLengkap .= '- Alergi Obat: '.($request->alergi_obat ?? '-');

        if ($request->alergi_obat_detail) {
            $keluhanLengkap .= ' ('.$request->alergi_obat_detail.')';
        }

        $keluhanLengkap .= "\n- Riwayat Operasi: ".($request->riwayat_operasi ?? '-');

        if ($request->operasi_detail) {
            $keluhanLengkap .= ' ('.$request->operasi_detail.')';
        }

        Pasien::create([
            'user_id' => auth()->id(),
            'nama_lengkap' => $request->nama_lengkap,
            'jenis_kelamin' => $request->jenis_kelamin,
            'usia' => $usia,
            'berat_badan' => null,
            'tinggi_badan' => null,
            'tekanan_darah' => null,
            'suhu' => null,
            'keluhan' => $keluhanLengkap,
            'no_telp' => $request->no_telp,
            'alamat' => $request->alamat,
            'poli_tujuan' => $request->poli_tujuan,
            'catatan_perawat' => null,
            'status' => 'menunggu',
            'perawat_id' => null,
            'dokter_id' => null,
        ]);

        $this->logActivity('Mengirim konsultasi online: '.$request->nama_lengkap);

        return redirect()->route('keluhan.riwayat')
            ->with('success', 'Konsultasi berhasil dikirim! Perawat akan segera memproses.');
    }

    public function riwayat(Request $request)
    {
        $allowedStatuses = ['menunggu', 'diproses', 'selesai'];
        $requestedStatus = $request->query('status');
        $status = in_array($requestedStatus, $allowedStatuses, true) ? $requestedStatus : null;
        $complaintsQuery = Pasien::where('user_id', auth()->id());

        $summary = [
            'total' => (clone $complaintsQuery)->count(),
            'active' => (clone $complaintsQuery)->whereIn('status', ['menunggu', 'diproses'])->count(),
            'completed' => (clone $complaintsQuery)->where('status', 'selesai')->count(),
        ];

        $riwayat = (clone $complaintsQuery)
            ->with('dokter', 'perawat')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(5)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $riwayat->getCollection()->map(fn (Pasien $item) => [
                    'created_at' => $item->created_at?->toISOString(),
                    'created_at_label' => $item->created_at?->format('d/m/Y H:i'),
                    'poli_tujuan' => $item->poli_tujuan,
                    'keluhan' => Str::limit((string) $item->keluhan, 60),
                    'tekanan_darah' => $item->tekanan_darah,
                    'suhu' => $item->suhu,
                    'status' => $item->status,
                    'dokter' => $item->dokter?->name,
                ])->values(),
                'pagination' => $this->paginationPayload($riwayat),
                'summary' => $summary,
                'filter' => $status ?? 'semua',
            ]);
        }

        return view('keluhan.riwayat', compact('riwayat', 'summary', 'status'));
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
