<?php

namespace Tests\Unit;

use App\Models\Borrowing;
use App\Models\Building;
use App\Models\RecommendationSession;
use App\Services\CSP\CspService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CspSoftConstraintRankingTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function test_soft_constraint_perankingan_berdasarkan_capacity_gap()
    {
        Building::factory()->create([
            'building_name' => 'Gedung A',
            'capacity' => 120,
            'room_type' => 'aula',
            'status' => 'active',
        ]);

        Building::factory()->create([
            'building_name' => 'Gedung B',
            'capacity' => 300,
            'room_type' => 'aula',
            'status' => 'active',
        ]);

        Building::factory()->create([
            'building_name' => 'Gedung C',
            'capacity' => 150,
            'room_type' => 'aula',
            'status' => 'active',
        ]);

        $borrowing =
            Borrowing::factory()->create([
                'building_id' => Building::first()->id,
            ]);

        $requestData = $this->requestData([
            'participant_count' => 100,
            'borrowing_type' => 'MAHASISWA'
        ]);

        $service =
            app(CspService::class);

        $recommendations =
            $service->getRecommendations(
                $requestData,
                $borrowing->id,
                true
            );

        $this->assertEquals(
            'Gedung A',
            $recommendations
                ->first()
                ->building_name
        );

        $this->assertEquals(
            0,
            $recommendations
                ->first()
                ->priority_score
                ??
                0
        );
    }

    #[Test]
    public function test_soft_constraint_prioritas_gedung_n_bagi_dosen()
    {
        Building::factory()->create([
            'building_name' => 'Gedung A',
            'capacity' => 500,
            'room_type' => 'aula',
            'status' => 'active',
        ]);

        Building::factory()->create([
            'building_name' => 'Gedung N',
            'capacity' => 500,
            'room_type' => 'aula',
            'status' => 'active',
        ]);

        $borrowing =
            Borrowing::factory()->create([
                'building_id' => Building::first()->id
            ]);

        $requestData =
            $this->requestData([
                'participant_count' => 100,
                'borrowing_type' => 'DOSEN'
            ]);

        $service =
            app(CspService::class);

        $recommendations =
            $service->getRecommendations(
                $requestData,
                $borrowing->id,
                true
            );

        $this->assertEquals(
            'Gedung N',
            $recommendations
                ->first()
                ->building_name
        );

        $this->assertEquals(
            1,
            $recommendations
                ->first()
                ->priority_score
        );
    }

    #[Test]
    public function test_soft_constraint_prioritas_ruang_kelas_bagi_mahasiswa()
    {
        Building::factory()->create([
            'building_name' => 'Gedung Aula',
            'capacity' => 500,
            'room_type' => 'aula',
            'status' => 'active',
        ]);

        Building::factory()->create([
            'building_name' => 'Ruang Kelas 1',
            'capacity' => 50,
            'room_type' => 'kelas',
            'status' => 'active',
        ]);

        $borrowing =
            Borrowing::factory()->create([
                'building_id' => Building::first()->id
            ]);

        $requestData =
            $this->requestData([
                'participant_count' => 40,
                'borrowing_type' => 'MAHASISWA'
            ]);

        $service =
            app(CspService::class);

        $recommendations =
            $service->getRecommendations(
                $requestData,
                $borrowing->id,
                true
            );

        $this->assertEquals(
            'Ruang Kelas 1',
            $recommendations
                ->first()
                ->building_name
        );

        $this->assertEquals(
            1,
            $recommendations
                ->first()
                ->priority_score
        );
    }

    private function requestData(array $override = [])
    {
        return array_merge([
            'start_date' => Carbon::now()
                ->next(Carbon::SATURDAY)
                ->format('Y-m-d'),

            'end_date' => Carbon::now()
                ->next(Carbon::SATURDAY)
                ->format('Y-m-d'),

            'start_time' => '08:00',

            'end_time' => '10:00',

            'participant_count' => 100,

            'borrowing_type' => 'MAHASISWA',

        ], $override);
    }

    #[Test]
    public function test_tie_breaker_alfabetis_digunakan_jika_capacity_gap_dan_priority_sama()
    {
        Building::factory()->create([
            'building_name' => 'Gedung Z',
            'capacity' => 200,
            'room_type' => 'aula',
            'status' => 'active',
        ]);

        Building::factory()->create([
            'building_name' => 'Gedung A',
            'capacity' => 200,
            'room_type' => 'aula',
            'status' => 'active',
        ]);

        $borrowing = Borrowing::factory()->create([
            'building_id' => Building::first()->id,
        ]);

        $service = app(CspService::class);

        $recommendations =
            $service->getRecommendations(
                $this->requestData([
                    'participant_count' => 100,

                    // jangan gunakan UMUM karena HC9
                    'borrowing_type' => 'DOSEN',
                ]),
                $borrowing->id,
                true
            );

        $this->assertCount(
            2,
            $recommendations
        );

        $this->assertEquals(
            'Gedung A',
            $recommendations->first()->building_name
        );

        $this->assertEquals(
            'Gedung Z',
            $recommendations->get(1)->building_name
        );
    }
}
