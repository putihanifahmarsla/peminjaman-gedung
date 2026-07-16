<?php

namespace App\Services\CSP;

use App\Models\Building;
use App\Models\RecommendationSession;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use App\Services\CSP\BacktrackingService;
use App\Services\CSP\ConstraintService;

class CspService
{
    public function __construct(
        protected BacktrackingService $backtrackingService,
        protected ConstraintService $constraintService
    ) {}

    // Melakukan pencarian backtracking untuk menemukan gedung yang valid
    public function getRecommendations(
        array $requestData,
        ?int $borrowingId = null,
        bool $saveLog = false
    ): Collection {

        // Algoritma dimulai
        $startTime = microtime(true);

        $checkedBuildings = 0;

        $backtrackingCount = 0;

        // Domain CSP
        $domain = Building::with([
            'facilities',
            'images'
        ])
            ->where('status', 'active')
            ->get();

        // LOGGER REKOMENDASI GEDUNG
        $session = null;

        if ($saveLog) {

            $session = RecommendationSession::create([
                'borrowing_id' => $borrowingId,
                'execution_time_ms' => 0,
                'checked_buildings' => 0,
                'valid_candidates' => 0,
                'backtracking_count' => 0,
                'solution_found' => false,
            ]);
        }

        // Pencarian Backtracking
        $validBuildings = collect();

        $this->backtrackingService
            ->backtrackSearch($domain, 0, $requestData, $session, $validBuildings, 1, $checkedBuildings, $backtrackingCount);

        // Soft Constraint
        $recommendations = $this->constraintService
            ->applySoftConstraints(
                $validBuildings,
                $requestData,
                $session
            );

        // LOGGER REKOMENDASI GEDUNG
        if ($saveLog && $session) {

            $executionTime = round(
                (microtime(true) - $startTime) * 1000,
                3
            );

            $session->update([
                'execution_time_ms' => $executionTime,
                'checked_buildings' => $checkedBuildings,
                'valid_candidates' => $recommendations->count(),
                'backtracking_count' => $backtrackingCount,
                'solution_found' => $recommendations->isNotEmpty(),
            ]);
        }

        return $recommendations;
    }

    // Memeriksa apakah tanggal mulai peminjaman valid (HC7)
    public function isPreRequisiteValid(string $startDate): bool
    {
        return Carbon::now()->startOfDay()
            ->diffInDays(Carbon::parse($startDate)->startOfDay(), false) >= 3;
    }
}
