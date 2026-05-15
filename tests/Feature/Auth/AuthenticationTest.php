<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_legacy_role_login_urls_redirect_to_the_single_login_form(): void
    {
        foreach (['pasien', 'dokter', 'perawat', 'admin'] as $role) {
            $this->get("/login/{$role}")->assertRedirect('/login');
        }
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();
        session(['captcha' => 'ABCD']);

        $response = $this->post('/login', [
            'username' => $user->username,
            'password' => 'password',
            'captcha' => 'ABCD',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();
        session(['captcha' => 'ABCD']);

        $this->post('/login', [
            'username' => $user->username,
            'password' => 'wrong-password',
            'captcha' => 'ABCD',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
