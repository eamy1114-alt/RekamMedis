<?php

namespace Tests\Feature;

use App\Models\EmailChangeRequest;
use App\Models\User;
use App\Notifications\VerifyNewEmailCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_patient_profile_information_can_be_updated_without_changing_email_immediately(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'role' => 'pasien',
            'username' => 'pasien_lama',
            'nik' => '1234567890123456',
            'tanggal_lahir' => '1995-01-02',
        ]);

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Pasien Baru',
                'email' => 'baru@example.com',
                'username' => 'pasien_baru',
                'nik' => '6543210987654321',
                'tanggal_lahir' => '1997-03-04',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Pasien Baru', $user->name);
        $this->assertSame('pasien_baru', $user->username);
        $this->assertSame('6543210987654321', $user->nik);
        $this->assertSame('1997-03-04', $user->tanggal_lahir);
        $this->assertNotSame('baru@example.com', $user->email);

        $this->assertDatabaseHas('email_change_requests', [
            'user_id' => $user->id,
            'new_email' => 'baru@example.com',
        ]);

        Notification::assertSentOnDemand(VerifyNewEmailCode::class);
    }

    public function test_user_can_upload_profile_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'role' => 'pasien',
        ]);

        $this->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'username' => $user->username,
                'profile_photo' => UploadedFile::fake()->image('avatar.jpg', 320, 320),
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertNotNull($user->profile_photo_path);
        $this->assertSame('/storage/'.$user->profile_photo_path, $user->profile_photo_url);
        Storage::disk('public')->assertExists($user->profile_photo_path);
    }

    public function test_staff_cannot_change_locked_profile_fields(): void
    {
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'username' => 'D001',
            'id_dokter' => 'D001',
            'poli' => 'Poli Umum',
        ]);

        $this->actingAs($doctor)
            ->patch('/profile', [
                'name' => 'Dokter Baru',
                'email' => $doctor->email,
                'username' => 'dokter_baru',
                'id_dokter' => 'D999',
                'poli' => 'Poli Anak',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $doctor->refresh();

        $this->assertSame('Dokter Baru', $doctor->name);
        $this->assertSame('D001', $doctor->username);
        $this->assertSame('D001', $doctor->id_dokter);
        $this->assertSame('Poli Umum', $doctor->poli);
    }

    public function test_email_change_requires_valid_code_before_email_is_updated(): void
    {
        $user = User::factory()->create([
            'email' => 'lama@example.com',
        ]);

        EmailChangeRequest::create([
            'user_id' => $user->id,
            'new_email' => 'baru@example.com',
            'code_hash' => Hash::make('123456'),
            'expires_at' => now()->addMinutes(10),
        ]);

        $this->actingAs($user)
            ->post('/profile/email-change/verify', [
                'code' => '000000',
            ])
            ->assertSessionHasErrors('code');

        $this->assertSame('lama@example.com', $user->fresh()->email);

        $this->actingAs($user)
            ->post('/profile/email-change/verify', [
                'code' => '123456',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('baru@example.com', $user->email);
        $this->assertNotNull($user->email_verified_at);
        $this->assertDatabaseMissing('email_change_requests', [
            'user_id' => $user->id,
        ]);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
                'username' => $user->username,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }

    public function test_last_admin_cannot_delete_their_account(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'password',
            ])
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertAuthenticatedAs($admin);
        $this->assertNotNull($admin->fresh());
    }

    public function test_admin_can_delete_their_account_when_another_admin_exists(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->delete('/profile', [
                'password' => 'password',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($admin->fresh());
    }
}
