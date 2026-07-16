<?php

namespace Tests\Feature;

use App\Models\Borrowing;
use App\Models\Building;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected Building $building;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($this->admin);

        $this->building = Building::factory()->create();
    }

    #[Test]
    public function admin_dapat_membuka_halaman_laporan()
    {
        $response = $this->get(route('admin.reports.index'));

        $response->assertOk();

        $response->assertViewHas('buildings');
        $response->assertViewHas('reports');
        $response->assertViewHas('pendingCount');
        $response->assertViewHas('approvedCount');
        $response->assertViewHas('rejectedCount');
    }

    #[Test]
    public function admin_dapat_filter_laporan_harian()
    {
        Borrowing::factory()->create([
            'building_id' => $this->building->id,
            'start_date' => '2030-10-10'
        ]);

        $response = $this->get(route(
            'admin.reports.index',
            [
                'report_type' => 'daily',
                'date' => '2030-10-10'
            ]
        ));

        $response->assertOk();
    }

    #[Test]
    public function admin_dapat_filter_laporan_bulanan()
    {
        Borrowing::factory()->create([
            'building_id' => $this->building->id,
            'start_date' => '2030-10-10'
        ]);

        $response = $this->get(route(
            'admin.reports.index',
            [
                'report_type' => 'monthly',
                'month' => '2030-10'
            ]
        ));

        $response->assertOk();
    }

    #[Test]
    public function admin_dapat_filter_laporan_tahunan()
    {
        Borrowing::factory()->create([
            'building_id' => $this->building->id,
            'start_date' => '2030-10-10'
        ]);

        $response = $this->get(route(
            'admin.reports.index',
            [
                'report_type' => 'yearly',
                'year' => '2030'
            ]
        ));

        $response->assertOk();
    }

    #[Test]
    public function admin_dapat_filter_laporan_berdasarkan_rentang_tanggal()
    {
        Borrowing::factory()->create([
            'building_id' => $this->building->id,
            'start_date' => '2030-10-10'
        ]);

        $response = $this->get(route(
            'admin.reports.index',
            [
                'report_type' => 'custom',
                'start_date' => '2030-10-01',
                'end_date' => '2030-10-31'
            ]
        ));

        $response->assertOk();
    }

    #[Test]
    public function admin_dapat_filter_laporan_berdasarkan_gedung()
    {
        Borrowing::factory()->create([
            'building_id' => $this->building->id
        ]);

        $response = $this->get(route(
            'admin.reports.index',
            [
                'report_type' => 'yearly',
                'year' => '2030',
                'building_id' => $this->building->id
            ]
        ));

        $response->assertOk();
    }

    #[Test]
    public function admin_dapat_filter_laporan_berdasarkan_status()
    {
        Borrowing::factory()->create([
            'building_id' => $this->building->id,
            'status' => 'approved'
        ]);

        $response = $this->get(route(
            'admin.reports.index',
            [
                'report_type' => 'yearly',
                'year' => '2030',
                'status' => 'approved'
            ]
        ));

        $response->assertOk();
    }

    #[Test]
    public function admin_dapat_export_laporan_pdf()
    {
        Borrowing::factory()->create([
            'building_id' => $this->building->id,
            'start_date' => '2030-10-10'
        ]);

        $response = $this->get(route(
            'admin.reports.print',
            [
                'report_type' => 'daily',
                'date' => '2030-10-10'
            ]
        ));

        $response->assertOk();

        $response->assertHeader(
            'content-disposition'
        );
    }

    #[Test]
    public function admin_dapat_export_laporan_excel()
    {
        Borrowing::factory()->create([
            'building_id' => $this->building->id
        ]);

        $response = $this->get(route(
            'admin.reports.export.excel',
            [
                'report_type' => 'yearly',
                'year' => '2030'
            ]
        ));

        $response->assertOk();

        $response->assertHeader(
            'content-disposition'
        );
    }
}
