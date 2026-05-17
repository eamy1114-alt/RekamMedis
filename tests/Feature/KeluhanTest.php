<?php

namespace Tests\Feature;

use App\Models\Pasien;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeluhanTest extends TestCase
{
    use RefreshDatabase;

    public function test_complaint_form_prefills_readonly_age_from_patient_birth_date(): void
    {
        $patient = User::factory()->create([
            'role' => 'pasien',
            'tanggal_lahir' => '2000-01-01',
        ]);

        $expectedAge = Carbon::parse($patient->tanggal_lahir)->age;

        $this->actingAs($patient)
            ->get('/keluhan/create')
            ->assertOk()
            ->assertSee('value="'.$expectedAge.'" readonly', false);
    }

    public function test_complaint_submission_uses_age_from_patient_birth_date_instead_of_request_value(): void
    {
        $patient = User::factory()->create([
            'role' => 'pasien',
            'tanggal_lahir' => '2000-01-01',
        ]);

        $this->actingAs($patient)->post('/keluhan', [
            'nama_lengkap' => $patient->name,
            'usia' => 1,
            'jenis_kelamin' => 'L',
            'poli_tujuan' => 'Poli Umum',
            'keluhan' => 'Pusing sejak pagi.',
        ])->assertRedirect('/keluhan/riwayat');

        $this->assertSame(
            Carbon::parse($patient->tanggal_lahir)->age,
            (int) Pasien::latest('id')->firstOrFail()->usia,
        );
    }
}
