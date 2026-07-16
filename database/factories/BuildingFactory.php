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
            'building_name' => fake()->company() . ' Building',
            'location' => fake()->address(),
            'latitude' => '-0.9145',
            'longitude' => '100.4661',
            'room_type' => fake()->randomElement(['aula', 'kelas']),
            'capacity' => fake()->numberBetween(50, 500),
            'description' => fake()->sentence(),
            'status' => 'active',
        ];
    }

    public function classroom()
    {
        return $this->state(fn() => [
            'room_type' => 'kelas'
        ]);
    }

    public function meetingRoom()
    {
        return $this->state(fn() => [
            'room_type' => 'aula'
        ]);
    }

    public function inactive()
    {
        return $this->state(fn() => [
            'status' => 'inactive'
        ]);
    }
}
