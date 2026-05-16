<?php

namespace Tests\Feature;

use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserDashboardPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_dashboard_queue_uses_ten_rows_per_page(): void
    {
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'id_dokter' => 'D001',
        ]);

        foreach (range(1, 12) as $index) {
            Pasien::create([
                'nama_lengkap' => 'Pasien Dokter '.$index,
                'jenis_kelamin' => 'L',
                'usia' => 30,
                'keluhan' => 'Keluhan '.$index,
                'catatan_perawat' => 'Catatan '.$index,
                'status' => 'diproses',
                'dokter_id' => $doctor->id,
            ]);
        }

        $this->actingAs($doctor)
            ->get('/dashboard/dokter')
            ->assertOk()
            ->assertViewHas('antrianPasien', fn ($queue) => $queue->perPage() === 10 && $queue->count() === 10);

        $this->actingAs($doctor)
            ->getJson('/api/dashboard/dokter/queue')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('pagination.last_page', 2)
            ->assertJsonPath('pagination.total', 12);
    }

    public function test_nurse_dashboard_patients_use_ten_rows_per_page(): void
    {
        $nurse = User::factory()->create([
            'role' => 'perawat',
            'id_dokter' => 'N001',
        ]);

        foreach (range(1, 12) as $index) {
            Pasien::create([
                'nama_lengkap' => 'Pasien Perawat '.$index,
                'jenis_kelamin' => 'P',
                'usia' => 28,
                'keluhan' => 'Keluhan '.$index,
                'status' => 'menunggu',
                'perawat_id' => $nurse->id,
            ]);
        }

        $this->actingAs($nurse)
            ->get('/dashboard/perawat')
            ->assertOk()
            ->assertViewHas('pasiens', fn ($pasiens) => $pasiens->perPage() === 10 && $pasiens->count() === 10);

        $this->actingAs($nurse)
            ->getJson('/api/dashboard/perawat/patients')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('pagination.last_page', 2)
            ->assertJsonPath('pagination.total', 12);
    }

    public function test_patient_dashboard_records_and_complaints_use_ten_rows_per_page(): void
    {
        $patientUser = User::factory()->create([
            'role' => 'pasien',
        ]);
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'id_dokter' => 'D002',
        ]);

        foreach (range(1, 12) as $index) {
            $patient = Pasien::create([
                'user_id' => $patientUser->id,
                'nama_lengkap' => 'Pasien '.$index,
                'jenis_kelamin' => 'L',
                'usia' => 25,
                'keluhan' => 'Keluhan '.$index,
                'status' => 'menunggu',
            ]);

            RekamMedis::create([
                'pasien_id' => $patient->id,
                'dokter_id' => $doctor->id,
                'diagnosa' => 'Diagnosa '.$index,
                'obat' => 'Obat '.$index,
                'rumah_sakit' => 'Rumah Sakit '.$index,
                'tanggal_pemeriksaan' => now()->subDays($index),
            ]);
        }

        $this->actingAs($patientUser)
            ->get('/dashboard/pasien')
            ->assertOk()
            ->assertViewHas('rekamMedis', fn ($records) => $records->perPage() === 10 && $records->count() === 10)
            ->assertViewHas('riwayatKeluhan', fn ($complaints) => $complaints->perPage() === 10 && $complaints->count() === 10);

        $this->actingAs($patientUser)
            ->getJson('/api/dashboard/pasien/records')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('pagination.last_page', 2)
            ->assertJsonPath('pagination.total', 12);

        $this->actingAs($patientUser)
            ->getJson('/api/dashboard/pasien/complaints')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('pagination.last_page', 2)
            ->assertJsonPath('pagination.total', 12);
    }
}
