<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SecurityAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_open_public_staff_registration_but_not_admin_registration(): void
    {
        $this->get('/register/admin')->assertRedirect('/login');
        $this->get('/register/dokter')->assertOk();
        $this->get('/register/perawat')->assertOk();
    }

    public function test_unverified_staff_cannot_access_sensitive_ajax_data(): void
    {
        $perawat = User::factory()->unverified()->create([
            'role' => 'perawat',
        ]);

        $this->actingAs($perawat)
            ->get('/api/pasiens')
            ->assertRedirect('/email/verify');
    }

    public function test_public_staff_registration_creates_active_account_and_sends_verification_email(): void
    {
        Notification::fake();

        $this->post('/register/dokter', [
            'name' => 'Dokter Baru',
            'id_dokter' => 'D100',
            'poli' => 'Poli Umum',
            'email' => 'doctor100@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect('/login');

        $this->assertDatabaseHas('users', [
            'email' => 'doctor100@example.com',
            'role' => 'dokter',
        ]);

        $doctor = User::where('email', 'doctor100@example.com')->firstOrFail();

        $this->assertNotNull($doctor->approved_at);
        Notification::assertSentTo($doctor, VerifyEmail::class);
    }

    public function test_security_headers_allow_configured_pusher_websocket_origin(): void
    {
        config()->set('broadcasting.default', 'pusher');
        config()->set('broadcasting.connections.pusher.options.ws_host', 'ws-ap1.pusher.com');
        config()->set('broadcasting.connections.pusher.options.port', 443);
        config()->set('broadcasting.connections.pusher.options.scheme', 'https');

        $response = $this->get('/')->assertOk();

        $this->assertStringContainsString(
            "connect-src 'self' wss://ws-ap1.pusher.com:443;",
            $response->headers->get('content-security-policy'),
        );
    }
}
