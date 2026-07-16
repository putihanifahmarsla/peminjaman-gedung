<?php

namespace Database\Factories;

use App\Models\Borrowing;
use App\Models\Building;
use Illuminate\Database\Eloquent\Factories\Factory;

class BorrowingFactory extends Factory
{
    protected $model = Borrowing::class;

    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('+1 week', '+2 weeks');
        $endDate = (clone $startDate)->modify('+1 day');

        return [
            'building_id' => Building::factory(),
            'borrowing_code' => 'PMJ-' . strtoupper($this->faker->unique()->lexify('?????')),
            'borrowing_name' => $this->faker->sentence(3),
            'email' => $this->faker->email(),
            'phone_number' => $this->faker->phoneNumber(),
            'borrowing_type' => $this->faker->randomElement(['MAHASISWA', 'DOSEN', 'UMUM']),
            'identity_number' => $this->faker->numerify('################'),
            'institution' => $this->faker->company(),
            'event_type' => $this->faker->word(),
            'participant_count' => $this->faker->numberBetween(20, 500),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'start_time' => '08:00:00',
            'end_time' => '16:00:00',
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
            'document' => 'dummy_document.pdf',
            'information' => $this->faker->paragraph(),
        ];
    }
}
