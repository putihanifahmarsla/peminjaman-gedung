<?php

namespace App\Services\CSP;

use Illuminate\Support\Collection;
use App\Services\CSP\ConstraintService;

class BacktrackingService
{
    public function __construct(
        protected ConstraintService $constraintService
    ) {}

    /**
     * Melakukan pencarian backtracking untuk menemukan
     * seluruh gedung yang memenuhi hard constraint.
     */
    public function backtrackSearch(
        Collection $domain,
        int $index,
        array $requestData,
        Collection &$validBuildings,
        int $step,
        int &$checkedBuildings,
        int &$backtrackingCount
    ): void {

        // Basis rekursi
        if ($index >= $domain->count()) {
            return;
        }

        $building = $domain[$index];

        // Menghitung jumlah gedung yang dievaluasi
        $checkedBuildings++;

        // Evaluasi hard constraint
        $isValid = $this->constraintService->checkHardConstraints(
            $building,
            $requestData,
            $step,
            $backtrackingCount
        );

        // Jika memenuhi seluruh hard constraint,
        // simpan sebagai kandidat valid
        if ($isValid) {
            $validBuildings->push($building);
        }

        // Lanjut ke kandidat berikutnya
        $this->backtrackSearch(
            $domain,
            $index + 1,
            $requestData,
            $validBuildings,
            $step + 1,
            $checkedBuildings,
            $backtrackingCount
        );
    }
}
