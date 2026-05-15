<?php

namespace Tests\Feature;

use App\Models\AksesRekamMedis;
use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClinicalWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_create_multiple_consultations(): void
    {
        $patient = User::factory()->create([
            'role' => 'pasien',
        ]);

        $payload = [
            'nama_lengkap' => 'Budi',
            'usia' => 32,
            'jenis_kelamin' => 'L',
            'poli_tujuan' => 'Poli Umum',
            'keluhan' => 'Demam',
        ];

        $this->actingAs($patient)->post('/keluhan', $payload)->assertRedirect('/keluhan/riwayat');
        $this->actingAs($patient)->post('/keluhan', [...$payload, 'keluhan' => 'Batuk'])->assertRedirect('/keluhan/riwayat');

        $this->assertSame(2, Pasien::where('user_id', $patient->id)->count());
    }

    public function test_patient_can_submit_consultation_with_phone_number(): void
    {
        $patient = User::factory()->create([
            'role' => 'pasien',
        ]);

        $this->actingAs($patient)->post('/keluhan', [
            'nama_lengkap' => 'Budi',
            'usia' => 32,
            'jenis_kelamin' => 'L',
            'poli_tujuan' => 'Poli Gigi',
            'no_telp' => '081234567890',
            'keluhan' => 'Demam',
        ])->assertRedirect('/keluhan/riwayat');

        $this->assertSame('081234567890', Pasien::firstOrFail()->no_telp);
        $this->assertSame('Poli Gigi', Pasien::firstOrFail()->poli_tujuan);
    }

    public function test_nurse_can_search_registered_patient_accounts_with_latest_saved_data(): void
    {
        $nurse = User::factory()->create([
            'role' => 'perawat',
        ]);
        $patientUser = User::factory()->create([
            'role' => 'pasien',
            'name' => 'Yohan Pratama',
            'username' => 'yohan-pasien',
        ]);

        Pasien::create([
            'user_id' => $patientUser->id,
            'nama_lengkap' => 'Yohan Pratama',
            'jenis_kelamin' => 'L',
            'usia' => 27,
            'no_telp' => '081234567890',
            'alamat' => 'Jl. Melati 10',
            'keluhan' => 'Kontrol',
            'status' => 'selesai',
        ]);

        $this->actingAs($nurse)
            ->getJson('/api/patient-accounts/search?q=Yohan')
            ->assertOk()
            ->assertJsonPath('0.id', $patientUser->id)
            ->assertJsonPath('0.name', 'Yohan Pratama')
            ->assertJsonPath('0.username', 'yohan-pasien')
            ->assertJsonPath('0.jenis_kelamin', 'L')
            ->assertJsonPath('0.usia', '27')
            ->assertJsonPath('0.no_telp', '081234567890')
            ->assertJsonPath('0.alamat', 'Jl. Melati 10');
    }

    public function test_nurse_can_link_new_patient_entry_to_selected_registered_account(): void
    {
        $nurse = User::factory()->create([
            'role' => 'perawat',
        ]);
        $patientUser = User::factory()->create([
            'role' => 'pasien',
            'name' => 'Pasien Terdaftar',
        ]);

        $this->actingAs($nurse)
            ->post('/pasien', [
                'user_id' => $patientUser->id,
                'nama_lengkap' => 'Nama yang diubah manual',
                'jenis_kelamin' => 'P',
                'usia' => 24,
                'keluhan' => 'Pusing',
            ])
            ->assertRedirect(route('dashboard.perawat'));

        $pasien = Pasien::latest('id')->firstOrFail();

        $this->assertSame($patientUser->id, $pasien->user_id);
        $this->assertSame('Pasien Terdaftar', $pasien->nama_lengkap);
    }

    public function test_nurse_must_add_initial_note_before_sending_patient_to_doctor(): void
    {
        $nurse = User::factory()->create([
            'role' => 'perawat',
        ]);
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'id_dokter' => 'D001',
        ]);
        $patient = Pasien::create([
            'nama_lengkap' => 'Siti',
            'jenis_kelamin' => 'P',
            'usia' => 28,
            'keluhan' => 'Pusing',
            'status' => 'menunggu',
            'dokter_id' => $doctor->id,
        ]);

        $this->actingAs($nurse)
            ->postJson("/pasien/{$patient->id}/kirim-ke-dokter")
            ->assertStatus(422);

        $this->actingAs($nurse)
            ->postJson("/pasien/{$patient->id}/update-medis", [
                'catatan_perawat' => 'Tensi stabil.',
                'dokter_id' => $doctor->id,
            ])
            ->assertOk();

        $this->actingAs($nurse)
            ->postJson("/pasien/{$patient->id}/kirim-ke-dokter")
            ->assertOk();
    }

    public function test_doctor_needs_active_patient_access_before_creating_record(): void
    {
        $patientUser = User::factory()->create([
            'role' => 'pasien',
        ]);
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'id_dokter' => 'D002',
        ]);
        $patient = Pasien::create([
            'user_id' => $patientUser->id,
            'nama_lengkap' => 'Rina',
            'jenis_kelamin' => 'P',
            'usia' => 25,
            'keluhan' => 'Nyeri',
            'catatan_perawat' => 'Perlu observasi.',
            'status' => 'diproses',
            'dokter_id' => $doctor->id,
        ]);

        $this->actingAs($doctor)
            ->get("/rekam-medis/create/{$patient->id}")
            ->assertForbidden();

        AksesRekamMedis::create([
            'dokter_id' => $doctor->id,
            'pasien_id' => $patient->id,
            'status' => 'approved',
            'expired_at' => now()->addMinutes(30),
        ]);

        $this->actingAs($doctor)
            ->get("/rekam-medis/create/{$patient->id}")
            ->assertOk();
    }

    public function test_patient_can_view_owned_medical_attachment_inline(): void
    {
        Storage::fake('local');

        $patientUser = User::factory()->create([
            'role' => 'pasien',
        ]);
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'id_dokter' => 'D003',
        ]);
        $patient = Pasien::create([
            'user_id' => $patientUser->id,
            'nama_lengkap' => 'Nina',
            'jenis_kelamin' => 'P',
            'usia' => 31,
            'keluhan' => 'Kontrol',
            'status' => 'selesai',
            'dokter_id' => $doctor->id,
        ]);

        Storage::disk('local')->put('rekam-medis/hasil-lab/test.pdf', '%PDF-1.4 sample');

        $record = RekamMedis::create([
            'pasien_id' => $patient->id,
            'dokter_id' => $doctor->id,
            'diagnosa' => 'Baik',
            'obat' => 'Vitamin',
            'rumah_sakit' => 'RS',
            'hasil_lab' => 'rekam-medis/hasil-lab/test.pdf',
            'tanggal_pemeriksaan' => now()->toDateString(),
        ]);

        $response = $this->actingAs($patientUser)
            ->get("/rekam-medis/{$record->id}/file/hasil_lab/view");

        $response
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('x-frame-options', 'SAMEORIGIN');

        $this->assertStringContainsString(
            "frame-ancestors 'self'",
            $response->headers->get('content-security-policy'),
        );
    }

    public function test_medical_record_detail_embeds_lab_pdf_without_requesting_the_preview_endpoint(): void
    {
        Storage::fake('local');

        $patientUser = User::factory()->create([
            'role' => 'pasien',
        ]);
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'id_dokter' => 'D007',
        ]);
        $patient = Pasien::create([
            'user_id' => $patientUser->id,
            'nama_lengkap' => 'Mira',
            'jenis_kelamin' => 'P',
            'usia' => 27,
            'keluhan' => 'Kontrol',
            'status' => 'selesai',
            'dokter_id' => $doctor->id,
        ]);

        Storage::disk('local')->put('rekam-medis/hasil-lab/detail.pdf', '%PDF-1.4 inline');

        $record = RekamMedis::create([
            'pasien_id' => $patient->id,
            'dokter_id' => $doctor->id,
            'diagnosa' => 'Baik',
            'obat' => 'Vitamin',
            'rumah_sakit' => 'RS',
            'hasil_lab' => 'rekam-medis/hasil-lab/detail.pdf',
            'tanggal_pemeriksaan' => now()->toDateString(),
        ]);

        $this->actingAs($patientUser)
            ->get("/rekam-medis/{$record->id}")
            ->assertOk()
            ->assertSee('Pratinjau Hasil Lab')
            ->assertSee('data:application/pdf;base64,', false)
            ->assertDontSee(
                '<iframe class="attachment-frame" src="'.route('rekam-medis.file.view', [$record->id, 'hasil_lab']),
                false,
            );
    }

    public function test_nurse_can_load_patient_detail_as_json(): void
    {
        $nurse = User::factory()->create([
            'role' => 'perawat',
        ]);
        $patient = Pasien::create([
            'nama_lengkap' => 'Yohan',
            'jenis_kelamin' => 'L',
            'usia' => 23,
            'keluhan' => 'Batuk',
            'status' => 'menunggu',
        ]);

        $this->actingAs($nurse)
            ->getJson("/pasien/{$patient->id}")
            ->assertOk()
            ->assertJson([
                'success' => true,
                'nama_lengkap' => 'Yohan',
            ]);
    }

    public function test_nurse_gets_json_validation_message_when_processing_patient_without_initial_data(): void
    {
        $nurse = User::factory()->create([
            'role' => 'perawat',
        ]);
        $patient = Pasien::create([
            'nama_lengkap' => 'Yohan',
            'jenis_kelamin' => 'L',
            'usia' => 23,
            'keluhan' => 'Batuk',
            'status' => 'menunggu',
        ]);

        $this->actingAs($nurse)
            ->patchJson("/pasien/{$patient->id}/status", [
                'status' => 'diproses',
            ])
            ->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'Pilih dokter tujuan sebelum memproses pasien.',
            ]);
    }

    public function test_patient_access_requests_return_decrypted_complaint(): void
    {
        $patientUser = User::factory()->create([
            'role' => 'pasien',
        ]);
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'id_dokter' => 'D004',
        ]);
        $patient = Pasien::create([
            'user_id' => $patientUser->id,
            'nama_lengkap' => 'Yohan',
            'jenis_kelamin' => 'L',
            'usia' => 23,
            'keluhan' => 'Nyeri dada',
            'status' => 'diproses',
            'dokter_id' => $doctor->id,
        ]);

        AksesRekamMedis::create([
            'dokter_id' => $doctor->id,
            'pasien_id' => $patient->id,
            'status' => 'pending',
        ]);

        $this->actingAs($patientUser)
            ->getJson('/api/akses-requests')
            ->assertOk()
            ->assertJsonPath('0.pasien.keluhan', 'Nyeri dada');
    }

    public function test_doctor_can_store_medical_record_after_patient_grants_access(): void
    {
        $patientUser = User::factory()->create([
            'role' => 'pasien',
        ]);
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'id_dokter' => 'D005',
        ]);
        $patient = Pasien::create([
            'user_id' => $patientUser->id,
            'nama_lengkap' => 'Yohan',
            'jenis_kelamin' => 'L',
            'usia' => 23,
            'keluhan' => 'Batuk',
            'catatan_perawat' => 'Perlu pemeriksaan lanjutan.',
            'status' => 'diproses',
            'dokter_id' => $doctor->id,
        ]);

        AksesRekamMedis::create([
            'dokter_id' => $doctor->id,
            'pasien_id' => $patient->id,
            'status' => 'approved',
            'expired_at' => now()->addMinutes(30),
        ]);

        $this->actingAs($doctor)
            ->post('/rekam-medis', [
                'pasien_id' => $patient->id,
                'diagnosa' => 'ISPA ringan',
                'obat' => 'Paracetamol',
                'alergi' => 'Tidak ada',
                'rumah_sakit' => 'RSUD Banyumas',
                'tanggal_pemeriksaan' => now()->toDateString(),
            ])
            ->assertRedirect(route('dashboard.dokter'));

        $this->assertDatabaseCount('rekam_medis', 1);
        $this->assertSame('ISPA ringan', RekamMedis::firstOrFail()->diagnosa);
        $this->assertSame('selesai', $patient->fresh()->status);
    }

    public function test_doctor_gets_readable_message_for_oversized_rontgen_upload(): void
    {
        $patientUser = User::factory()->create([
            'role' => 'pasien',
        ]);
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'id_dokter' => 'D006',
        ]);
        $patient = Pasien::create([
            'user_id' => $patientUser->id,
            'nama_lengkap' => 'Yohan',
            'jenis_kelamin' => 'L',
            'usia' => 23,
            'keluhan' => 'Batuk',
            'catatan_perawat' => 'Perlu pemeriksaan lanjutan.',
            'status' => 'diproses',
            'dokter_id' => $doctor->id,
        ]);

        AksesRekamMedis::create([
            'dokter_id' => $doctor->id,
            'pasien_id' => $patient->id,
            'status' => 'approved',
            'expired_at' => now()->addMinutes(30),
        ]);

        $this->actingAs($doctor)
            ->from(route('rekam-medis.create', $patient))
            ->post('/rekam-medis', [
                'pasien_id' => $patient->id,
                'diagnosa' => 'ISPA ringan',
                'obat' => 'Paracetamol',
                'rumah_sakit' => 'RSUD Banyumas',
                'tanggal_pemeriksaan' => now()->toDateString(),
                'foto_rontgen' => UploadedFile::fake()->image('rontgen.jpg')->size(2049),
            ])
            ->assertRedirect(route('rekam-medis.create', $patient))
            ->assertSessionHasErrors([
                'foto_rontgen' => 'Foto rontgen maksimal 2 MB.',
            ]);
    }
}
