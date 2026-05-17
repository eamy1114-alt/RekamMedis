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

    public function test_patient_complaint_history_uses_filters_and_five_rows_per_page(): void
    {
        $patientUser = User::factory()->create([
            'role' => 'pasien',
        ]);

        foreach (['menunggu', 'menunggu', 'menunggu', 'diproses', 'diproses', 'selesai', 'selesai'] as $index => $status) {
            Pasien::create([
                'user_id' => $patientUser->id,
                'nama_lengkap' => 'Pasien Riwayat '.($index + 1),
                'jenis_kelamin' => 'P',
                'usia' => 27,
                'keluhan' => 'Keluhan riwayat '.($index + 1),
                'status' => $status,
            ]);
        }

        $this->actingAs($patientUser)
            ->get('/keluhan/riwayat')
            ->assertOk()
            ->assertViewHas('riwayat', fn ($history) => $history->perPage() === 5 && $history->count() === 5)
            ->assertViewHas('summary', fn ($summary) => $summary === [
                'total' => 7,
                'active' => 5,
                'completed' => 2,
            ]);

        $this->actingAs($patientUser)
            ->getJson('/keluhan/riwayat?page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('pagination.current_page', 2)
            ->assertJsonPath('pagination.per_page', 5)
            ->assertJsonPath('pagination.total', 7);

        $this->actingAs($patientUser)
            ->getJson('/keluhan/riwayat?status=menunggu')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('filter', 'menunggu')
            ->assertJsonPath('pagination.per_page', 5)
            ->assertJsonPath('pagination.total', 3)
            ->assertJsonPath('summary.total', 7)
            ->assertJsonPath('summary.active', 5)
            ->assertJsonPath('summary.completed', 2);
    }

    public function test_patient_medical_records_page_uses_five_rows_per_page(): void
    {
        $patientUser = User::factory()->create([
            'role' => 'pasien',
        ]);
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'id_dokter' => 'D003',
        ]);
        $patient = Pasien::create([
            'user_id' => $patientUser->id,
            'nama_lengkap' => 'Pasien Rekam Medis',
            'jenis_kelamin' => 'P',
            'usia' => 29,
            'keluhan' => 'Keluhan',
            'status' => 'selesai',
        ]);

        foreach (range(1, 7) as $index) {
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
            ->get('/rekam-medis-saya')
            ->assertOk()
            ->assertViewHas('rekamMedis', fn ($records) => $records->perPage() === 5 && $records->count() === 5)
            ->assertViewHas('latestRecord', fn ($record) => $record !== null);

        $this->actingAs($patientUser)
            ->getJson('/rekam-medis-saya?page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('pagination.current_page', 2)
            ->assertJsonPath('pagination.per_page', 5)
            ->assertJsonPath('pagination.total', 7);
    }

    public function test_new_patient_can_open_empty_medical_records_page_before_creating_a_complaint(): void
    {
        $patientUser = User::factory()->create([
            'role' => 'pasien',
        ]);

        $this->actingAs($patientUser)
            ->get('/rekam-medis-saya')
            ->assertOk()
            ->assertViewHas('rekamMedis', fn ($records) => $records->perPage() === 5 && $records->total() === 0)
            ->assertViewHas('latestRecord', fn ($record) => $record === null)
            ->assertSee('Belum ada rekam medis untuk Anda.');

        $this->actingAs($patientUser)
            ->getJson('/rekam-medis-saya')
            ->assertOk()
            ->assertJsonCount(0, 'data')
            ->assertJsonPath('pagination.total', 0);
    }
}
