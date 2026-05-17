<?php

namespace Tests\Feature;

use App\Events\RealtimeDataChanged;
use App\Models\AksesRekamMedis;
use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class RealtimeDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_changes_dispatch_realtime_scopes_for_linked_views(): void
    {
        $patientUser = User::factory()->create([
            'role' => 'pasien',
        ]);
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'id_dokter' => 'D-REALTIME',
        ]);

        Event::fake([RealtimeDataChanged::class]);

        Pasien::create([
            'user_id' => $patientUser->id,
            'nama_lengkap' => 'Pasien Realtime',
            'jenis_kelamin' => 'L',
            'usia' => 30,
            'keluhan' => 'Batuk',
            'status' => 'diproses',
            'dokter_id' => $doctor->id,
        ]);

        Event::assertDispatched(
            RealtimeDataChanged::class,
            fn (RealtimeDataChanged $event) => in_array('patient-dashboard', $event->scopes, true),
        );
        Event::assertDispatched(
            RealtimeDataChanged::class,
            fn (RealtimeDataChanged $event) => in_array('doctor-dashboard', $event->scopes, true),
        );
        Event::assertDispatched(
            RealtimeDataChanged::class,
            fn (RealtimeDataChanged $event) => in_array('nurse-dashboard', $event->scopes, true),
        );
    }

    public function test_doctor_records_page_exposes_json_payload_for_realtime_refresh(): void
    {
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'id_dokter' => 'D-RECORDS',
        ]);
        $patient = Pasien::create([
            'nama_lengkap' => 'Pasien Dokter',
            'jenis_kelamin' => 'P',
            'usia' => 28,
            'keluhan' => 'Kontrol',
            'status' => 'selesai',
            'dokter_id' => $doctor->id,
        ]);

        RekamMedis::create([
            'pasien_id' => $patient->id,
            'dokter_id' => $doctor->id,
            'diagnosa' => 'Baik',
            'obat' => 'Vitamin',
            'rumah_sakit' => 'RS Realtime',
            'tanggal_pemeriksaan' => now()->toDateString(),
        ]);

        $this->actingAs($doctor)
            ->getJson('/rekam-medis/saya')
            ->assertOk()
            ->assertJsonPath('summary.total_records', 1)
            ->assertJsonPath('data.0.patient_name', 'Pasien Dokter')
            ->assertJsonPath('latest_record.hospital', 'RS Realtime');
    }

    public function test_approved_access_page_exposes_json_payload_for_realtime_refresh(): void
    {
        $patientUser = User::factory()->create([
            'role' => 'pasien',
        ]);
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'id_dokter' => 'D-ACCESS',
        ]);
        $patient = Pasien::create([
            'user_id' => $patientUser->id,
            'nama_lengkap' => 'Pasien Akses',
            'jenis_kelamin' => 'L',
            'usia' => 31,
            'keluhan' => 'Pusing',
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
            ->getJson('/akses/approved')
            ->assertOk()
            ->assertJsonPath('summary.active_access_count', 1)
            ->assertJsonPath('summary.unique_patients', 1)
            ->assertJsonPath('data.0.patient_name', 'Pasien Akses')
            ->assertJsonPath('priority.patient_name', 'Pasien Akses');
    }

    public function test_shared_patient_records_page_exposes_json_payload_for_realtime_refresh(): void
    {
        $patientUser = User::factory()->create([
            'role' => 'pasien',
        ]);
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'id_dokter' => 'D-SHARED',
        ]);
        $patient = Pasien::create([
            'user_id' => $patientUser->id,
            'nama_lengkap' => 'Pasien Dibagikan',
            'jenis_kelamin' => 'P',
            'usia' => 29,
            'keluhan' => 'Kontrol',
            'status' => 'selesai',
            'dokter_id' => $doctor->id,
        ]);

        AksesRekamMedis::create([
            'dokter_id' => $doctor->id,
            'pasien_id' => $patient->id,
            'status' => 'approved',
            'expired_at' => now()->addMinutes(30),
        ]);

        RekamMedis::create([
            'pasien_id' => $patient->id,
            'dokter_id' => $doctor->id,
            'diagnosa' => 'Kontrol stabil',
            'obat' => 'Vitamin',
            'rumah_sakit' => 'RS Bersama',
            'tanggal_pemeriksaan' => now()->toDateString(),
        ]);

        $this->actingAs($doctor)
            ->getJson("/rekam-medis/pasien/{$patient->id}")
            ->assertOk()
            ->assertJsonPath('summary.total_records', 1)
            ->assertJsonPath('summary.latest_doctor', $doctor->name)
            ->assertJsonPath('data.0.hospital', 'RS Bersama');
    }
}
