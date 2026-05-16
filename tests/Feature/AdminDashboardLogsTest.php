<?php

namespace Tests\Feature;

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardLogsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_and_log_api_use_ten_rows_per_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        foreach (range(1, 12) as $index) {
            LogAktivitas::create([
                'user_id' => $admin->id,
                'aktivitas' => 'Aktivitas '.$index,
                'ip_address' => '127.0.0.1',
                'detail' => 'Detail '.$index,
            ]);
        }

        $this->actingAs($admin)
            ->get('/dashboard/admin')
            ->assertOk()
            ->assertViewHas('logs', fn ($logs) => $logs->perPage() === 10 && $logs->count() === 10);

        $this->actingAs($admin)
            ->getJson('/api/dashboard/admin/logs')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('pagination.current_page', 1)
            ->assertJsonPath('pagination.last_page', 2)
            ->assertJsonPath('pagination.total', 12);

        $this->actingAs($admin)
            ->getJson('/api/dashboard/admin/logs?page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('pagination.current_page', 2);
    }
}
