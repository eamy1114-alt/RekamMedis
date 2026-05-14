<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_open_internal_registration_pages(): void
    {
        $this->get('/register/admin')->assertRedirect('/login');
        $this->get('/register/dokter')->assertRedirect('/login');
        $this->get('/register/perawat')->assertRedirect('/login');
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
}
