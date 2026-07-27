<?php

namespace App\Services\CSP;

use App\Models\Building;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CspService
{
    public function __construct(
        protected BacktrackingService $backtrackingService,
        protected ConstraintService $constraintService
    ) {}

    /**
     * Menjalankan proses rekomendasi menggunakan
     * Constraint Satisfaction Problem (CSP)
     * dan algoritma Backtracking.
     */
    public function getRecommendations(array $requestData): Collection
    {
        // Domain CSP (seluruh gedung aktif)
        $domain = Building::with([
            'facilities',
            'images'
        ])
        ->where('status', 'active')
        ->get();

        // Statistik pengujian
        $checkedBuildings = 0;
        $backtrackingCount = 0;

        // Menyimpan kandidat yang lolos hard constraint
        $validBuildings = collect();

        // Proses Backtracking
        $this->backtrackingService->backtrackSearch(
            $domain,
            0,
            $requestData,
            $validBuildings,
            1,
            $checkedBuildings,
            $backtrackingCount
        );

        // Soft Constraint (pemeringkatan)
        $recommendations = $this->constraintService->applySoftConstraints(
            $validBuildings,
            $requestData
        );

        return $recommendations;
    }

    /**
     * HC7
     * Pengajuan minimal H-3.
     */
    public function isPreRequisiteValid(string $startDate): bool
    {
        return Carbon::now()
            ->startOfDay()
            ->diffInDays(
                Carbon::parse($startDate)->startOfDay(),
                false
            ) >= 3;
    }
}
