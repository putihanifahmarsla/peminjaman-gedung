<?php

namespace Tests\Feature;

use App\Jobs\SendBorrowingApprovedNotification;
use App\Jobs\SendBorrowingRejectedNotification;
use App\Models\Borrowing;
use App\Models\Building;
use App\Models\BuildingSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AdminModuleTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($this->admin);
    }

    #[Test]
    public function admin_dapat_membuka_dashboard()
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertOk();
    }

    #[Test]
    public function admin_dapat_melihat_daftar_peminjaman()
    {
        Borrowing::factory()->count(3)->create();

        $response = $this->get(route('admin.borrowings.index'));

        $response->assertOk();
    }

    #[Test]
    public function admin_dapat_mencari_peminjaman()
    {
        Borrowing::factory()->create([
            'borrowing_name' => 'Seminar Nasional'
        ]);

        Borrowing::factory()->create([
            'borrowing_name' => 'Rapat'
        ]);

        $response = $this->get(route('admin.borrowings.index', [
            'search' => 'Seminar'
        ]));

        $response->assertOk();
        $response->assertSee('Seminar');
        $response->assertDontSee('Rapat');
    }

    #[Test]
    public function admin_dapat_filter_status()
    {
        Borrowing::factory()->create([
            'status' => 'approved'
        ]);

        Borrowing::factory()->create([
            'status' => 'pending'
        ]);

        $response = $this->get(route('admin.borrowings.index', [
            'status' => 'approved'
        ]));

        $response->assertOk();
    }

    #[Test]
    public function admin_dapat_melihat_detail_peminjaman()
    {
        $borrowing = Borrowing::factory()->create();

        $response = $this->getJson(
            route('admin.borrowings.show', $borrowing->id)
        );

        $response
            ->assertOk()
            ->assertJson([
                'success' => true
            ]);
    }

    #[Test]
    public function admin_dapat_menyetujui_peminjaman()
    {
        Queue::fake();

        $building = Building::factory()->create();

        $borrowing = Borrowing::factory()->create([
            'building_id' => $building->id,
            'status' => 'pending'
        ]);

        $response = $this->putJson(
            route('admin.borrowings.updateStatus', $borrowing->id),
            [
                'status' => 'approved',
                'information' => 'Disetujui'
            ]
        );

        $response->assertOk();

        $this->assertDatabaseHas('borrowings', [
            'id' => $borrowing->id,
            'status' => 'approved'
        ]);

        Queue::assertPushed(
            SendBorrowingApprovedNotification::class
        );
    }

    #[Test]
    public function admin_dapat_menolak_peminjaman()
    {
        Queue::fake();

        $borrowing = Borrowing::factory()->create([
            'status' => 'pending'
        ]);

        $response = $this->putJson(
            route('admin.borrowings.updateStatus', $borrowing->id),
            [
                'status' => 'rejected',
                'information' => 'Ditolak'
            ]
        );

        $response->assertOk();

        $this->assertDatabaseHas('borrowings', [
            'status' => 'rejected'
        ]);

        Queue::assertPushed(
            SendBorrowingRejectedNotification::class
        );
    }

    #[Test]
    public function admin_tidak_dapat_menyetujui_jika_jadwal_bentrok()
    {
        $building = Building::factory()->create();

        $borrowing = Borrowing::factory()->create([
            'building_id' => $building->id,
            'status' => 'pending',
            'start_date' => '2030-10-10',
            'end_date' => '2030-10-10',
            'start_time' => '08:00',
            'end_time' => '10:00'
        ]);

        BuildingSchedule::create([
            'borrowing_id' => $borrowing->id,
            'building_id' => $building->id,
            'schedule_date' => '2030-10-10',
            'start_time' => '09:00',
            'end_time' => '11:00'
        ]);

        $response = $this->putJson(
            route('admin.borrowings.updateStatus', $borrowing->id),
            [
                'status' => 'approved',
                'information' => 'Approve'
            ]
        );

        $response->assertStatus(422);

        $response->assertJson([
            'success' => false
        ]);
    }

    #[Test]
    public function admin_dapat_melihat_jadwal_penggunaan()
    {
        $building = Building::factory()->create();

        $borrowing = Borrowing::factory()->create([
            'building_id' => $building->id
        ]);

        BuildingSchedule::create([
            'borrowing_id' => $borrowing->id,
            'building_id' => $building->id,
            'schedule_date' => today(),
            'start_time' => '08:00',
            'end_time' => '10:00'
        ]);

        $response = $this->getJson(
            route('admin.borrowings.calendarEvents')
        );

        $response->assertOk();
    }

    #[Test]
    public function admin_dapat_membuka_halaman_laporan()
    {
        $response = $this->get(route('admin.reports.index'));

        $response->assertOk();
    }

    #[Test]
    public function admin_dapat_filter_laporan_harian()
    {
        Borrowing::factory()->create([
            'start_date' => today()
        ]);

        $response = $this->get(route(
            'admin.reports.index',
            [
                'report_type' => 'daily',
                'date' => today()->format('Y-m-d')
            ]
        ));

        $response->assertOk();
    }

    #[Test]
    public function admin_dapat_export_pdf()
    {
        Borrowing::factory()->create();

        $response = $this->get(route(
            'admin.reports.print',
            [
                'report_type' => 'daily',
                'date' => today()->format('Y-m-d')
            ]
        ));

        $response->assertOk();
    }

    #[Test]
    public function admin_dapat_export_excel()
    {
        Borrowing::factory()->create();

        $response = $this->get(route(
            'admin.reports.export.excel',
            [
                'report_type' => 'daily',
                'date' => today()->format('Y-m-d')
            ]
        ));

        $response->assertOk();
    }
}
