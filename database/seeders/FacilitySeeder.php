<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            'Proyektor',
            'Sound System',
            'AC',
            'Monitor',
            'WiFi',
            'Ornamen'
        ];

        foreach ($facilities as $facility) {
            Facility::create(['name' => $facility]);
        }
    }
}
