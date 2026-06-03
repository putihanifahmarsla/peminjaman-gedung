<?php

namespace Database\Factories;

use App\Models\Building;
use Illuminate\Database\Eloquent\Factories\Factory;

class BuildingFactory extends Factory
{
    protected $model = Building::class;

    public function definition(): array
    {
        return [
            'building_name' => $this->faker->company() . ' Building',
            'location' => $this->faker->address(),
            'room_type' => $this->faker->randomElement(['Aula', 'Kelas']),
            'capacity' => $this->faker->numberBetween(50, 1000),
            'description' => $this->faker->sentence(),
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
