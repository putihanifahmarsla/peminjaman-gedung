<?php

namespace App\Services\CSP;

use App\Models\RecommendationSession;
use Illuminate\Support\Collection;
use App\Services\CSP\ConstraintService;

class BacktrackingService
{
    public function __construct(
        protected ConstraintService $constraintService
    ) {}

    // Melakukan pencarian backtracking untuk menemukan gedung yang valid
    public function backtrackSearch(
        Collection $domain,
        int $index,
        array $requestData,
        ?RecommendationSession $session,
        Collection &$validBuildings,
        int $step,
        int &$checkedBuildings,
        int &$backtrackingCount
    ): void {

        if ($index >= $domain->count()) {
            return;
        }

        $building = $domain[$index];

        // Menambah penghitung setiap kali satu gedung mulai dievaluasi
        $checkedBuildings++;

        $isValid = $this->constraintService
            ->checkHardConstraints(
                $building,
                $requestData,
                $session,
                $step,
                $backtrackingCount
            );

        if ($isValid) {
            $validBuildings->push($building);
        }

        // Melakukan pencarian backtracking
        $this->backtrackSearch(
            $domain,
            $index + 1,
            $requestData,
            $session,
            $validBuildings,
            $step + 1,
            $checkedBuildings,
            $backtrackingCount
        );
    }
}
