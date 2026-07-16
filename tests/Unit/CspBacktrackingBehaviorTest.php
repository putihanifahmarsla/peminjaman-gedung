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


class CspBacktrackingBehaviorTest extends TestCase
{

    use RefreshDatabase;

    #[Test]
    public function test_backtracking_mengevaluasi_kandidat_berikutnya_setelah_constraint_gagal()
    {
        $buildingA = Building::factory()->create([

            'building_name' => 'Gedung A',
            'capacity' => 50,
            'room_type' => 'aula',
            'status' => 'active',
        ]);

        $buildingB = Building::factory()->create([
            'building_name' => 'Gedung B',
            'capacity' => 500,
            'room_type' => 'aula',
            'status' => 'active',
        ]);

        $borrowing =
            Borrowing::factory()->create([
                'building_id' => $buildingA->id
            ]);

        $requestData = [
            'start_date' => Carbon::now()
                ->addDays(7)
                ->format('Y-m-d'),

            'end_date' => Carbon::now()
                ->addDays(7)
                ->format('Y-m-d'),

            'start_time' => '08:00',

            'end_time' => '10:00',

            'participant_count' => 300,

            'borrowing_type' => 'MAHASISWA',

        ];

        $service =
            app(CspService::class);

        $recommendations =
            $service->getRecommendations(
                $requestData,
                $borrowing->id,
                true
            );

        $this->assertFalse(
            $recommendations
                ->contains(
                    'id',
                    $buildingA->id
                )
        );

        $this->assertTrue(
            $recommendations
                ->contains(
                    'id',
                    $buildingB->id
                )
        );

        $session =
            RecommendationSession::latest()
            ->first();

        $this->assertNotNull(
            $session
        );

        $this->assertEquals(
            2,
            $session->checked_buildings
        );

        $this->assertGreaterThan(
            0,
            $session->backtracking_count
        );

        $this->assertTrue(
            (bool)
            $session->solution_found
        );
    }
}
