<?php

namespace Tests\Unit;

use App\Models\Borrowing;
use App\Models\Building;
use App\Models\BuildingSchedule;
use App\Models\RecommendationSession;
use App\Services\CSP\CspService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CspConstraintFailureTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function test_hc2_kapasitas_gedung_tidak_mencukupi()
    {
        $building = Building::factory()->create([
            'status' => 'active',
            'capacity' => 50,
            'room_type' => 'aula',
        ]);

        $borrowing = Borrowing::factory()->create([
            'building_id' => $building->id,
        ]);

        $requestData = $this->validRequest([
            'participant_count' => 300,
        ]);

        $session =
            $this->executeCsp(
                $requestData,
                $borrowing->id
            );

        $this->assertEquals(
            0,
            $session->valid_candidates
        );

        $this->assertEquals(
            1,
            $session->backtracking_count
        );

        $this->assertFalse(
            $session->solution_found
        );
    }

    #[Test]
    public function test_hc1_konflik_jadwal()
    {
        $building = Building::factory()->create([
            'status' => 'active',
            'capacity' => 500,
            'room_type' => 'aula',
        ]);

        $borrowing = Borrowing::factory()->create([
            'building_id' => $building->id,
        ]);

        BuildingSchedule::create([

            'building_id' => $building->id,
            'borrowing_id' => $borrowing->id,
            'schedule_date' =>
            Carbon::now()
                ->next(Carbon::SATURDAY)
                ->format('Y-m-d'),

            'start_time' => '08:00',

            'end_time' => '12:00',

        ]);

        $requestData = $this->validRequest([
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]);

        $session =
            $this->executeCsp(
                $requestData,
                $borrowing->id
            );

        $this->assertEquals(
            0,
            $session->valid_candidates
        );

        $this->assertEquals(
            1,
            $session->backtracking_count
        );

        $this->assertFalse(
            $session->solution_found
        );
    }

    #[Test]
    public function test_hc6_pembatasan_penggunaan_gedung_c()
    {
        $building = Building::factory()->create([
            'building_name' => 'Gedung C',
            'status' => 'active',
            'capacity' => 500,
            'room_type' => 'aula',
        ]);

        $borrowing = Borrowing::factory()->create([
            'building_id' => $building->id,
        ]);

        $requestData = $this->validRequest([
            'borrowing_type' => 'MAHASISWA',
        ]);

        $session =
            $this->executeCsp(
                $requestData,
                $borrowing->id
            );

        $this->assertEquals(
            0,
            $session->valid_candidates
        );

        $this->assertFalse(
            $session->solution_found
        );
    }

    #[Test]
    public function test_hc8_pembatasan_ruang_kelas_pada_hari_kerja()
    {
        $building = Building::factory()->create([
            'building_name' => 'Gedung A',
            'status' => 'active',
            'capacity' => 500,
            'room_type' => 'kelas',
        ]);

        $borrowing = Borrowing::factory()->create([
            'building_id' => $building->id,
        ]);

        $requestData = [

            'start_date' =>
            Carbon::now()
                ->next(Carbon::MONDAY)
                ->format('Y-m-d'),

            'end_date' =>
            Carbon::now()
                ->next(Carbon::MONDAY)
                ->format('Y-m-d'),

            'start_time' => '08:00',

            'end_time' => '10:00',

            'participant_count' => 50,

            'borrowing_type' => 'MAHASISWA',

        ];

        $session =
            $this->executeCsp(
                $requestData,
                $borrowing->id
            );

        $this->assertEquals(
            0,
            $session->valid_candidates
        );

        $this->assertFalse(
            $session->solution_found
        );
    }

    #[Test]
    public function test_hc9_pembatasan_akses_peminjam_umum()
    {
        $building = Building::factory()->create([
            'building_name' => 'Gedung A',
            'status' => 'active',
            'capacity' => 500,
            'room_type' => 'aula',
        ]);

        $borrowing = Borrowing::factory()->create([
            'building_id' => $building->id,
        ]);

        $requestData = $this->validRequest([
            'borrowing_type' => 'UMUM',
        ]);

        $session =
            $this->executeCsp(
                $requestData,
                $borrowing->id
            );

        $this->assertEquals(
            0,
            $session->valid_candidates
        );

        $this->assertFalse(
            $session->solution_found
        );
    }

    #[Test]
    private function executeCsp(
        array $requestData,
        int $borrowingId
    ) {

        $service =
            app(CspService::class);

        $service->getRecommendations(
            $requestData,
            $borrowingId,
            true
        );

        return RecommendationSession::latest()
            ->first();
    }

    #[Test]
    private function validRequest(array $override = [])
    {
        return array_merge([

            'start_date' =>
            Carbon::now()
                ->next(Carbon::SATURDAY)
                ->format('Y-m-d'),

            'end_date' =>
            Carbon::now()
                ->next(Carbon::SATURDAY)
                ->format('Y-m-d'),

            'start_time' => '08:00',

            'end_time' => '10:00',

            'participant_count' => 100,

            'borrowing_type' => 'MAHASISWA',

        ], $override);
    }
}
