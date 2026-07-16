<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BuildingTest extends TestCase
{
    use RefreshDatabase;

    protected function adminLogin()
    {
        $admin = User::factory()->create();

        $this->actingAs($admin);

        return $admin;
    }

    #[Test]
    public function test_admin_dapat_melihat_daftar_gedung()
    {
        $this->adminLogin();

        Building::factory()->count(3)->create();

        $response = $this->get(
            route('admin.buildings.index')
        );

        $response->assertStatus(200);

        $response->assertViewHas(
            'buildings'
        );
    }

#[Test]
    public function test_admin_dapat_menambahkan_gedung()
    {
        $this->adminLogin();

        $facility = Facility::factory()->create();

        $response = $this->postJson(
            route('admin.buildings.store'),
            [
                'building_name' => 'Gedung Test',
                'location' => 'Kampus Utama',
                'latitude' => '1.000',
                'longitude' => '104.000',
                'capacity' => 200,
                'room_type' => 'Aula',
                'status' => 'active',
                'description' => 'Gedung testing',
                'facilities' => [
                    $facility->id
                ],

                // karena controller meminta minimal 1 gambar
                'images' => [
                    \Illuminate\Http\Testing\File::image(
                        'gedung.jpg'
                    )
                ]
            ]
        );

        $response->assertStatus(200);

        $this->assertDatabaseHas(
            'buildings',
            [
                'building_name' => 'Gedung Test'
            ]
        );
    }

#[Test]
    public function test_admin_dapat_update_gedung()
    {
        $this->adminLogin();

        $building =
            Building::factory()->create([
                'building_name' => 'Gedung Lama'
            ]);

        $response =
            $this->putJson(
                route(
                    'admin.buildings.update',
                    $building->id
                ),
                [
                    'building_name' => 'Gedung Baru',
                    'location' => 'Lokasi Baru',
                    'capacity' => 300,
                    'room_type' => 'Aula',
                    'status' => 'active'
                ]
            );

        $response->assertStatus(200);

        $this->assertDatabaseHas(
            'buildings',
            [
                'building_name' => 'Gedung Baru'
            ]
        );
    }

#[Test]
    public function test_admin_dapat_menghapus_gedung()
    {
        $this->adminLogin();

        $building =
            Building::factory()->create();

        $response =
            $this->deleteJson(
                route(
                    'admin.buildings.destroy',
                    $building->id
                )
            );

        $response->assertStatus(200);

        $this->assertSoftDeleted(
            'buildings',
            [
                'id' => $building->id
            ]
        );
    }
}
