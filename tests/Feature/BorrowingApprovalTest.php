<?php

namespace Tests\Feature;

use App\Models\Borrowing;
use App\Models\Building;
use App\Models\BuildingSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BorrowingApprovalTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    protected function adminLogin()
    {
        $admin = User::factory()->create();

        $this->actingAs($admin);

        return $admin;
    }



    /**
     * Admin dapat melihat detail peminjaman
     */
    public function test_admin_dapat_melihat_detail_peminjaman()
    {

        $this->adminLogin();


        $borrowing =
            Borrowing::factory()->create();



        $response =
            $this->get(
                route(
                    'admin.borrowings.show',
                    $borrowing->id
                )
            );



        $response->assertStatus(200);



        $response->assertJsonStructure([
            'data'
        ]);
    }





    /**
     * Admin dapat menyetujui peminjaman
     * dan sistem membuat jadwal gedung
     */
    public function test_admin_dapat_menyetujui_peminjaman()
    {

        $this->adminLogin();


        $building =
            Building::factory()->create();



        $borrowing =
            Borrowing::factory()->create([
                'building_id' => $building->id,

                'status' => 'pending',

                'start_date' => now()
                    ->addDays(5)
                    ->format('Y-m-d'),

                'end_date' => now()
                    ->addDays(5)
                    ->format('Y-m-d'),

                'start_time' => '08:00',

                'end_time' => '12:00'
            ]);





        $response =
            $this->putJson(
                route(
                    'admin.borrowings.updateStatus',
                    $borrowing->id
                ),
                [
                    'status' => 'approved',

                    'information' =>
                    'Peminjaman disetujui'
                ]
            );




        $response->assertStatus(200);



        $this->assertDatabaseHas(
            'borrowings',
            [
                'id' => $borrowing->id,

                'status' => 'approved'
            ]
        );



        $this->assertDatabaseHas(
            'building_schedules',
            [
                'building_id' => $building->id,

                'borrowing_id' => $borrowing->id,

                'start_time' => '08:00',

                'end_time' => '12:00'
            ]
        );
    }







    /**
     * Sistem menolak persetujuan
     * jika jadwal gedung bentrok
     */
    public function test_peminjaman_ditolak_jika_terjadi_konflik_jadwal()
    {

        $this->adminLogin();



        $building =
            Building::factory()->create();




        $date =
            now()
            ->addDays(5)
            ->format('Y-m-d');



        // Buat peminjaman yang sudah disetujui

        $existingBorrowing =
            Borrowing::factory()->create([

                'building_id' => $building->id,

                'status' => 'approved',

                'start_date' => $date,

                'end_date' => $date,

                'start_time' => '09:00',

                'end_time' => '13:00'

            ]);



        // Jadwal yang sudah terpakai

        BuildingSchedule::create([

            'borrowing_id' => $existingBorrowing->id,

            'building_id' => $building->id,

            'schedule_date' => $date,

            'start_time' => '09:00',

            'end_time' => '13:00'

        ]);





        $borrowing =
            Borrowing::factory()->create([

                'building_id' => $building->id,

                'status' => 'pending',

                'start_date' => $date,

                'end_date' => $date,

                'start_time' => '10:00',

                'end_time' => '12:00'

            ]);







        $response =
            $this->putJson(
                route(
                    'admin.borrowings.updateStatus',
                    $borrowing->id
                ),

                [

                    'status' => 'approved',

                    'information' =>
                    'Setuju'

                ]

            );





        $response->assertStatus(422);



        $response->assertJson([

            'success' => false

        ]);



        $this->assertDatabaseHas(
            'borrowings',
            [

                'id' => $borrowing->id,

                'status' => 'pending'

            ]
        );
    }








    /**
     * Admin dapat menolak peminjaman
     */
    public function test_admin_dapat_menolak_peminjaman()
    {

        $this->adminLogin();



        $borrowing =
            Borrowing::factory()->create([

                'status' => 'pending'

            ]);





        $response =
            $this->putJson(
                route(
                    'admin.borrowings.updateStatus',
                    $borrowing->id
                ),

                [

                    'status' => 'rejected',

                    'information' =>
                    'Dokumen tidak sesuai'

                ]
            );




        $response->assertStatus(200);




        $this->assertDatabaseHas(
            'borrowings',
            [

                'id' => $borrowing->id,

                'status' => 'rejected'

            ]
        );
    }
}
