<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FacilityTest extends TestCase
{
    use RefreshDatabase;


    protected function adminLogin()
    {
        $admin = User::factory()->create();

        $this->actingAs($admin);

        return $admin;
    }


    /**
     * Admin dapat melihat daftar fasilitas
     */
    public function test_admin_dapat_melihat_daftar_fasilitas()
    {
        $this->adminLogin();

        Facility::factory()->count(3)->create();


        $response = $this->get(
            route('admin.facilities.index')
        );


        $response->assertStatus(200);

        $response->assertViewIs(
            'admin.facilities.index'
        );


        $response->assertViewHas('facilities');
    }



    /**
     * Admin dapat menambahkan fasilitas
     */
    public function test_admin_dapat_menambahkan_fasilitas()
    {
        $this->adminLogin();


        $response = $this->postJson(
            route('admin.facilities.store'),
            [
                'name' => 'AC Tambahan'
            ]
        );


        $response->assertStatus(200);


        $response->assertJson([
            'success' => true
        ]);


        $this->assertDatabaseHas(
            'facilities',
            [
                'name' => 'AC Tambahan'
            ]
        );
    }




    /**
     * Admin dapat mengubah fasilitas
     */
    public function test_admin_dapat_mengubah_fasilitas()
    {
        $this->adminLogin();


        $facility = Facility::factory()->create([
            'name' => 'LCD Lama'
        ]);



        $response = $this->putJson(
            route(
                'admin.facilities.update',
                $facility->id
            ),
            [
                'name' => 'LCD Baru'
            ]
        );



        $response->assertStatus(200);



        $this->assertDatabaseHas(
            'facilities',
            [
                'name'=>'LCD Baru'
            ]
        );
    }




    /**
     * Admin dapat menghapus fasilitas
     */
    public function test_admin_dapat_menghapus_fasilitas()
    {
        $this->adminLogin();


        $facility = Facility::factory()->create();



        $response = $this->deleteJson(
            route(
                'admin.facilities.destroy',
                $facility->id
            )
        );



        $response->assertStatus(200);



        $this->assertSoftDeleted(
            'facilities',
            [
                'id'=>$facility->id
            ]
        );
    }

}
