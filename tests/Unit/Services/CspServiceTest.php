<!--

namespace Tests\Unit\Services;

use App\Models\Borrowing;
use App\Models\Building;
use App\Models\BuildingSchedule;
use App\Models\RecommendationLog;
use App\Models\RecommendationSession;
use App\Services\CspService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CspServiceTest extends TestCase
{
    use RefreshDatabase;

    protected CspService $service;

    protected array $defaultRequest;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->service = app(CspService::class);

        Carbon::setTestNow(
            Carbon::parse('2026-07-01')
        );

        $this->defaultRequest = [

            'borrowing_type' => 'Mahasiswa',

            'event_type' => 'Rapat Organisasi',

            'participant_count' => 30,

            'start_date' => '2026-07-10',

            'end_date' => '2026-07-10',

            'start_time' => '08:00',

            'end_time' => '10:00',

        ];
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function makeRequest(array $override = []): array
    {
        return array_merge(
            $this->defaultRequest,
            $override
        );
    }

    private function createBorrowing(array $override = []): Borrowing
    {
        $building = Building::where('status', 'active')->first();

        return Borrowing::create(array_merge([

            'building_id' => $building->id,

            'borrowing_code' => 'TEST-' . uniqid(),

            'borrowing_name' => 'Testing CSP',

            'email' => 'test@mail.com',

            'phone_number' => '08123456789',

            'borrowing_type' => 'Mahasiswa',

            'identity_number' => '123456789',

            'institution' => 'PNP',

            'event_type' => 'Rapat',

            'participant_count' => 30,

            'start_date' => '2026-07-10',

            'end_date' => '2026-07-10',

            'start_time' => '08:00',

            'end_time' => '10:00',

            'status' => 'approved',

            'document' => 'dummy.pdf',

            'information' => '',

        ], $override));
    }

    #[Test]
    public function hc3_should_reject_invalid_time_range()
    {
        $recommendations = $this->service->getRecommendations(

            $this->makeRequest([

                'start_time' => '10:00',

                'end_time' => '09:00'

            ])

        );

        $this->assertEmpty($recommendations);
    }

    #[Test]
    public function hc4_should_reject_duration_less_than_one_hour()
    {
        $recommendations = $this->service->getRecommendations(

            $this->makeRequest([

                'start_time' => '08:00',

                'end_time' => '08:30'

            ])

        );

        $this->assertEmpty($recommendations);
    }

    #[Test]
    public function hc5_should_reject_outside_operational_hours()
    {
        $recommendations = $this->service->getRecommendations(

            $this->makeRequest([

                'start_time' => '06:00',

                'end_time' => '08:00'

            ])

        );

        $this->assertEmpty($recommendations);
    }

    #[Test]
    public function hc6_should_reject_gedung_c_for_student()
    {
        $building = Building::where('status', 'active')
            ->where('building_name', 'LIKE', '%GEDUNG C%')
            ->first();

        $this->assertNotNull($building);

        $recommendations = $this->service->getRecommendations(

            $this->makeRequest([
                'borrowing_type' => 'Mahasiswa'
            ])

        );

        $this->assertFalse(
            $recommendations->contains('id', $building->id)
        );
    }

    #[Test]
    public function hc7_should_accept_h_minus_three()
    {
        $this->assertTrue(

            $this->service->isPreRequisiteValid(
                '2026-07-04'
            )

        );
    }

    #[Test]
    public function hc7_should_reject_less_than_h_minus_three()
    {
        $this->assertFalse(

            $this->service->isPreRequisiteValid(
                '2026-07-02'
            )

        );
    }

    #[Test]
    public function hc8_should_reject_classroom_on_weekday()
    {
        $building = Building::where('status', 'active')
            ->where('room_type', 'kelas')
            ->first();

        $this->assertNotNull($building);

        $recommendations = $this->service->getRecommendations(

            $this->makeRequest([
                'start_date' => '2026-07-10',
                'end_date' => '2026-07-10'
            ])

        );

        $this->assertFalse(

            $recommendations->contains(
                'id',
                $building->id
            )

        );
    }

    #[Test]
    public function hc8_should_accept_classroom_on_weekend()
    {
        $building = Building::where('status', 'active')
            ->where('room_type', 'kelas')
            ->first();

        $this->assertNotNull($building);

        $recommendations = $this->service->getRecommendations(

            $this->makeRequest([
                'start_date' => '2026-07-11',
                'end_date' => '2026-07-11'
            ])

        );

        $this->assertTrue(

            $recommendations->contains(
                'id',
                $building->id
            )

        );
    }

    #[Test]
    public function hc9_should_reject_non_pkm_for_public_user()
    {
        $building = Building::where('status', 'active')
            ->where('building_name', 'NOT LIKE', '%PKM%')
            ->first();

        $this->assertNotNull($building);

        $recommendations = $this->service->getRecommendations(

            $this->makeRequest([
                'borrowing_type' => 'Umum'
            ])

        );

        $this->assertFalse(

            $recommendations->contains(
                'id',
                $building->id
            )

        );
    }

    #[Test]
    public function hc10_should_reject_small_student_event_on_pkm()
    {
        $building = Building::where('building_name', 'LIKE', '%PKM%')
            ->first();

        $this->assertNotNull($building);

        $recommendations = $this->service->getRecommendations(

            $this->makeRequest([

                'participant_count' => 100,

                'borrowing_type' => 'Mahasiswa'

            ])

        );

        $this->assertFalse(

            $recommendations->contains(
                'id',
                $building->id
            )

        );
    }

    #[Test]
    public function backtracking_should_check_all_active_buildings()
    {
        $borrowing = $this->createBorrowing();

        $this->service->getRecommendations(

            $this->makeRequest(),

            $borrowing->id

        );

        $session = $this->latestSession();

        $this->assertEquals(

            Building::where('status', 'active')->count(),

            $session->checked_buildings

        );
    }

    #[Test]
    public function backtracking_should_increment_counter()
    {
        $borrowing = $this->createBorrowing();

        $this->service->getRecommendations(

            $this->makeRequest(),

            $borrowing->id

        );

        $session = $this->latestSession();

        $this->assertGreaterThan(

            0,

            $session->backtracking_count

        );
    }

    #[Test]
    public function backtracking_should_mark_solution_found()
    {
        $borrowing = $this->createBorrowing();

        $this->service->getRecommendations(

            $this->makeRequest(),

            $borrowing->id

        );

        $session = $this->latestSession();

        $this->assertTrue(

            $session->solution_found

        );

        $this->assertGreaterThan(

            0,

            $session->valid_candidates

        );
    }

    #[Test]
    public function backtracking_should_return_empty_when_no_solution_exists()
    {
        $recommendations = $this->service->getRecommendations(

            $this->makeRequest([

                'participant_count' => 999999

            ])

        );

        $this->assertEmpty(

            $recommendations

        );
    }

    #[Test]
    public function backtracking_should_continue_until_solution_found()
    {
        $recommendations = $this->service->getRecommendations(

            $this->makeRequest([

                'participant_count' => 80

            ])

        );

        $this->assertNotEmpty(

            $recommendations

        );
    }

    #[Test]
    public function sc1_should_calculate_capacity_gap()
    {
        $recommendations = $this->service->getRecommendations(

            $this->makeRequest([
                'participant_count' => 120
            ])

        );

        $this->assertNotEmpty($recommendations);

        foreach ($recommendations as $building) {

            $this->assertEquals(

                abs($building->capacity - 120),

                $building->capacity_gap

            );
        }
    }

    #[Test]
    public function sc1_should_sort_by_capacity_gap()
    {
        $recommendations = $this->service->getRecommendations(

            $this->makeRequest([
                'participant_count' => 180
            ])

        );

        $previousGap = -1;

        foreach ($recommendations as $building) {

            if ($previousGap == -1) {

                $previousGap = $building->capacity_gap;

                continue;
            }

            $this->assertGreaterThanOrEqual(

                $previousGap,

                $building->capacity_gap

            );

            $previousGap = $building->capacity_gap;
        }
    }

    #[Test]
    public function sc2_should_prioritize_gedung_n()
    {
        $recommendations = $this->service->getRecommendations(

            $this->makeRequest([

                'borrowing_type' => 'Dosen',

                'participant_count' => 80

            ])

        );

        $gedungN = $recommendations

            ->first(function ($building) {

                return preg_match(
                    '/GEDUNG\s*N/i',
                    strtoupper($building->building_name)
                );
            });

        $this->assertNotNull($gedungN);

        $this->assertEquals(

            1,

            $gedungN->priority_score

        );
    }

    #[Test]
    public function sc3_should_prioritize_classroom()
    {
        $recommendations = $this->service->getRecommendations(

            $this->makeRequest([

                'participant_count' => 40,

                'borrowing_type' => 'Mahasiswa',

                'start_date' => '2026-07-11',

                'end_date' => '2026-07-11'

            ])

        );

        $classroom = $recommendations

            ->where('room_type', 'kelas')

            ->first();

        $this->assertNotNull($classroom);

        $this->assertEquals(

            1,

            $classroom->priority_score

        );
    }

    #[Test]
    public function sc_should_have_priority_score()
    {
        $recommendations = $this->service->getRecommendations(

            $this->makeRequest()

        );

        $this->assertTrue(

            $recommendations->every(

                fn($building) =>

                isset($building->priority_score)

            )

        );
    }

    #[Test]
    public function sc_should_have_capacity_gap()
    {
        $recommendations = $this->service->getRecommendations(

            $this->makeRequest()

        );

        $this->assertTrue(

            $recommendations->every(

                fn($building) =>

                isset($building->capacity_gap)

            )

        );
    }

    #[Test]
    public function recommendation_session_should_be_saved()
    {
        $borrowing = $this->createBorrowing();

        $this->service->getRecommendations(

            $this->makeRequest(),

            $borrowing->id

        );

        $session = RecommendationSession::latest()->first();

        $this->assertNotNull($session);

        $this->assertEquals(

            $borrowing->id,

            $session->borrowing_id

        );
    }

    #[Test]
    public function recommendation_session_should_store_execution_time()
    {
        $borrowing = $this->createBorrowing();

        $this->service->getRecommendations(

            $this->makeRequest(),

            $borrowing->id

        );

        $session = RecommendationSession::latest()->first();

        $this->assertGreaterThan(

            0,

            $session->execution_time_ms

        );
    }

    #[Test]
    public function recommendation_log_should_be_created()
    {
        $borrowing = $this->createBorrowing();

        $this->service->getRecommendations(

            $this->makeRequest(),

            $borrowing->id

        );

        $this->assertDatabaseCount(

            'recommendation_logs',

            RecommendationLog::count()

        );

        $this->assertGreaterThan(

            0,

            RecommendationLog::count()

        );
    }

    #[Test]
    public function recommendation_log_should_store_ranking()
    {
        $borrowing = $this->createBorrowing();

        $this->service->getRecommendations(

            $this->makeRequest(),

            $borrowing->id

        );

        $logs = RecommendationLog::whereNotNull(

            'ranking'

        )->get();

        $this->assertGreaterThan(

            0,

            $logs->count()

        );
    }

    #[Test]
    public function recommendation_log_should_store_priority_score()
    {
        $borrowing = $this->createBorrowing();

        $this->service->getRecommendations(

            $this->makeRequest(),

            $borrowing->id

        );

        $logs = RecommendationLog::whereNotNull(

            'priority_score'

        )->get();

        $this->assertGreaterThan(

            0,

            $logs->count()

        );
    }

    #[Test]
    public function recommendation_log_should_store_capacity_gap()
    {
        $borrowing = $this->createBorrowing();

        $this->service->getRecommendations(

            $this->makeRequest(),

            $borrowing->id

        );

        $logs = RecommendationLog::whereNotNull(

            'capacity_gap'

        )->get();

        $this->assertGreaterThan(

            0,

            $logs->count()

        );
    }
} -->
