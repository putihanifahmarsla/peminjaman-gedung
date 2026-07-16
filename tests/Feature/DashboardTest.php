<?php

namespace Tests\Feature;

use App\Models\Borrowing;
use App\Models\Building;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function admin_dapat_membuka_dashboard()
    {
        $admin = User::factory()->create();

        $response = $this
            ->actingAs($admin)
            ->get(route('admin.dashboard'));

        $response
            ->assertOk()
            ->assertViewIs('admin.dashboard.index')
            ->assertViewHas('total')
            ->assertViewHas('pending')
            ->assertViewHas('approved')
            ->assertViewHas('rejected')
            ->assertViewHas('reports')
            ->assertViewHas('chartData')
            ->assertViewHas('currentYear');
    }

    #[Test]
    public function dashboard_menampilkan_statistik_peminjaman_dengan_benar()
    {
        $admin = User::factory()->create();

        $this->actingAs($admin);

        $building = Building::factory()->create();

        // 2 Approved
        Borrowing::factory()->count(2)->create([
            'building_id' => $building->id,
            'status' => 'approved',
            'start_date' => now()->format('Y-m-d'),
        ]);

        // 1 Pending
        Borrowing::factory()->create([
            'building_id' => $building->id,
            'status' => 'pending',
            'start_date' => now()->format('Y-m-d'),
        ]);

        // 1 Rejected
        Borrowing::factory()->create([
            'building_id' => $building->id,
            'status' => 'rejected',
            'start_date' => now()->format('Y-m-d'),
        ]);

        $response = $this->get(route('admin.dashboard'));

        $response
            ->assertOk()
            ->assertViewHas('total', 4)
            ->assertViewHas('approved', 2)
            ->assertViewHas('pending', 1)
            ->assertViewHas('rejected', 1);
    }
}
