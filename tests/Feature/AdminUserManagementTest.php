<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_update_user(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)->post('/users', [
            'name' => 'Dokter Baru',
            'email' => 'dokter@example.com',
            'username' => 'dokterbaru',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'dokter',
            'id_dokter' => 'D009',
            'poli' => 'Poli Umum',
            'approved' => '1',
        ])->assertRedirect('/dashboard/admin');

        $doctor = User::where('email', 'dokter@example.com')->firstOrFail();

        $this->actingAs($admin)->put("/users/{$doctor->id}", [
            'name' => 'Dokter Baru Update',
            'email' => 'dokter@example.com',
            'username' => 'dokterbaru',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'dokter',
            'id_dokter' => 'D009',
            'poli' => 'Poli Anak',
            'approved' => '1',
        ])->assertRedirect('/dashboard/admin');

        $this->assertDatabaseHas('users', [
            'id' => $doctor->id,
            'name' => 'Dokter Baru Update',
            'poli' => 'Poli Anak',
        ]);
    }

    public function test_admin_can_update_user_without_changing_password(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);
        $patient = User::factory()->create([
            'role' => 'pasien',
            'nik' => '1234567890123456',
            'tanggal_lahir' => '2000-01-01',
        ]);

        $oldPassword = $patient->password;

        $this->actingAs($admin)->put("/users/{$patient->id}", [
            'name' => 'Pasien Update',
            'email' => $patient->email,
            'username' => $patient->username,
            'password' => '',
            'password_confirmation' => '',
            'role' => 'pasien',
            'nik' => '1234567890123456',
            'tanggal_lahir' => '2000-01-01',
        ])->assertRedirect('/dashboard/admin');

        $this->assertSame($oldPassword, $patient->fresh()->password);
        $this->assertSame('Pasien Update', $patient->fresh()->name);
    }

    public function test_admin_created_user_receives_initial_verification_email(): void
    {
        Notification::fake();

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)->post('/users', [
            'name' => 'Pasien Baru',
            'email' => 'pasienbaru@example.com',
            'username' => 'pasienbaru',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'pasien',
            'nik' => '1234567890123456',
            'tanggal_lahir' => '2000-01-01',
        ])->assertRedirect('/dashboard/admin');

        $patient = User::where('email', 'pasienbaru@example.com')->firstOrFail();

        Notification::assertSentTo($patient, VerifyEmail::class);
    }
}
