<?php

namespace Database\Seeders;

use App\Models\Building;
use Illuminate\Database\Seeder;

class BuildingSeeder extends Seeder
{
    public function run(): void
    {
        Building::insert([
            [
                'building_name' => 'Ruang Pertemuan Gedung PKM',
                'location' => 'Gedung PKM',
                'room_type' => 'Ruang Pertemuan',
                'capacity' => 2200,
                'description' => 'Ruang pertemuan Gedung PKM dengan kapasitas dari 300 orang hingga 2200 orang.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'building_name' => 'Ruang Pertemuan Gedung C',
                'location' => 'Gedung C',
                'room_type' => 'Ruang Pertemuan',
                'capacity' => 130,
                'description' => 'Ruang pertemuan Gedung C untuk kegiatan akademik dan pimpinan.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'building_name' => 'Ruang Pertemuan Gedung AC',
                'location' => 'Gedung AC',
                'room_type' => 'Ruang Pertemuan',
                'capacity' => 130,
                'description' => 'Ruang pertemuan Gedung AC untuk kegiatan kemahasiswaan dan kegiatan organisasi.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'building_name' => 'Ruang Pertemuan Gedung N',
                'location' => 'Gedung N',
                'room_type' => 'Ruang Pertemuan',
                'capacity' => 130,
                'description' => 'Ruang pertemuan Gedung N untuk kegiatan jurusan dan kegiatan organisasi.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'building_name' => 'Ruang Pertemuan Gedung X',
                'location' => 'Gedung X',
                'room_type' => 'Ruang Pertemuan',
                'capacity' => 50,
                'description' => 'Ruang pertemuan Gedung X untuk kegiatan akademik dan organisasi.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'building_name' => 'Ruang Theater 1',
                'location' => 'Gedung Theater',
                'room_type' => 'Theater',
                'capacity' => 80,
                'description' => 'Ruang Theater 1.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'building_name' => 'Ruang Theater 2',
                'location' => 'Gedung Theater',
                'room_type' => 'Theater',
                'capacity' => 80,
                'description' => 'Ruang Theater 2.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'building_name' => 'Ruang Kelas Gedung SBSN',
                'location' => 'Gedung SBSN',
                'room_type' => 'Ruang Kelas',
                'capacity' => 50,
                'description' => 'Ruang kelas Gedung SBSN.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'building_name' => 'Ruang Kelas Gedung E',
                'location' => 'Gedung E',
                'room_type' => 'Ruang Kelas',
                'capacity' => 30,
                'description' => 'Ruang kelas Gedung E.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'building_name' => 'Ruang Kelas Gedung F',
                'location' => 'Gedung F',
                'room_type' => 'Ruang Kelas',
                'capacity' => 30,
                'description' => 'Ruang kelas Gedung F.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
