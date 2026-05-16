<?php

namespace Tests\Feature;

use App\Models\DataVK;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTablesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_data_vk_and_users_use_ten_rows_per_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        foreach (range(1, 12) as $index) {
            DataVK::create([
                'tanggal' => '2026-05-'.str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                'nama_pasien' => 'Pasien '.$index,
                'diagnosa' => 'Diagnosa '.$index,
                'tindakan' => 'SPONTAN',
                'nama_dokter' => 'Dokter '.$index,
            ]);
        }

        User::factory()->count(12)->create([
            'role' => 'pasien',
        ]);

        $this->actingAs($admin)
            ->get('/dashboard/admin')
            ->assertOk()
            ->assertViewHas('dataVK', fn ($dataVK) => $dataVK->perPage() === 10 && $dataVK->count() === 10)
            ->assertViewHas('users', fn ($users) => $users->perPage() === 10 && $users->count() === 10);

        $this->actingAs($admin)
            ->getJson('/api/dashboard/admin/data-vk')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('pagination.current_page', 1)
            ->assertJsonPath('pagination.last_page', 2)
            ->assertJsonPath('pagination.total', 12);

        $this->actingAs($admin)
            ->getJson('/api/dashboard/admin/users')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('pagination.current_page', 1)
            ->assertJsonPath('pagination.last_page', 2)
            ->assertJsonPath('pagination.total', 13);
    }
}
