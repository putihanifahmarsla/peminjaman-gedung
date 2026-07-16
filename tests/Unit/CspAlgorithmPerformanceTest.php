<?php

namespace Tests\Unit;

use App\Models\Borrowing;
use App\Models\Building;
use App\Models\RecommendationSession;
use App\Services\CSP\CspService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CspAlgorithmPerformanceTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    #[DataProvider('buildingDomainProvider')]
    public function test_skalabilitas_algoritma_csp(int $buildingCount): void
    {
        Building::factory()
            ->count($buildingCount)
            ->create([
                'status' => 'active',
                'capacity' => 500,
                'room_type' => 'aula',
            ]);

        $borrowing = Borrowing::factory()->create([
            'building_id' => Building::first()->id,
            'borrowing_type' => 'MAHASISWA',
            'participant_count' => 100,
        ]);

        $requestData = [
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

        ];

        $service = app(CspService::class);

        $service->getRecommendations(
            $requestData,
            $borrowing->id,
            true
        );

        $session = RecommendationSession::latest()->first();

        dump([
            'domain_size' => $buildingCount,
            'execution_time_ms' => $session->execution_time_ms,
            'checked_buildings' => $session->checked_buildings,
            'valid_candidates' => $session->valid_candidates,
            'backtracking_count' => $session->backtracking_count,
        ]);

        $this->assertNotNull($session);
    }

    public static function buildingDomainProvider(): array
    {
        return [
            [10],
            [50],
            [100],
        ];
    }
}
