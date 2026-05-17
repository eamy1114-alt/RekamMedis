<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTablesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_users_use_ten_rows_per_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        User::factory()->count(12)->create([
            'role' => 'pasien',
        ]);

        $this->actingAs($admin)
            ->get('/dashboard/admin')
            ->assertOk()
            ->assertViewHas('users', fn ($users) => $users->perPage() === 10 && $users->count() === 10);

        $this->actingAs($admin)
            ->getJson('/api/dashboard/admin/users')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('pagination.current_page', 1)
            ->assertJsonPath('pagination.last_page', 2)
            ->assertJsonPath('pagination.total', 13);
    }

    public function test_data_vk_routes_are_removed(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get('/data-vk')
            ->assertNotFound();

        $this->actingAs($admin)
            ->getJson('/api/dashboard/admin/data-vk')
            ->assertNotFound();
    }
}
