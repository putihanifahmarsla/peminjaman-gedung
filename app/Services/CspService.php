<?php

namespace App\Services;

use App\Models\Building;
use App\Models\BuildingSchedule;
use App\Models\RecommendationLog;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CspService
{
    /**
     * MAIN: CSP Recommendation Engine
     */
    public function getRecommendations(array $requestData, ?int $borrowingId = null): Collection
    {
        $domain = Building::where('status', 'active')->get();

        $validBuildings = collect();

        // start backtracking
        $this->backtrackSearch(
            $domain,
            0,
            $requestData,
            $borrowingId,
            $validBuildings,
            0
        );

        return $this->applySoftConstraints($validBuildings, $requestData, $borrowingId);
    }

    /**
     * BACKTRACKING (linear CSP simulation)
     */
    private function backtrackSearch(
        Collection $domain,
        int $index,
        array $requestData,
        ?int $borrowingId,
        Collection &$validBuildings,
        int $step
    ): void {
        if ($index >= $domain->count()) {
            return;
        }

        $building = $domain[$index];

        $isValid = $this->checkHardConstraints(
            $building,
            $requestData,
            $borrowingId,
            $step
        );

        if ($isValid) {
            $validBuildings->push($building);
        }

        $this->backtrackSearch(
            $domain,
            $index + 1,
            $requestData,
            $borrowingId,
            $validBuildings,
            $step + 1
        );
    }

    /**
     *(HC7) Pengajuan minimal H-3
     */
    public function isPreRequisiteValid(string $startDate): bool
    {
        return Carbon::now()->startOfDay()
            ->diffInDays(Carbon::parse($startDate)->startOfDay(), false) >= 3;
    }

    /**
     * HARD CONSTRAINT CHECKER
     */
    private function checkHardConstraints(
        Building $building,
        array $requestData,
        ?int $borrowingId,
        int $step
    ): bool {

        // HC1 - Konflik jadwal
        if (!$this->checkScheduleConflict($building, $requestData)) {

            $this->logRecommendation(
                $borrowingId,
                $building->id,
                $step,
                'invalid',
                'rejected',
                'SCHEDULE_CONFLICT',
                'Jadwal gedung bentrok (HC1)'
            );

            return false;
        }

        // HC2 - Kapasitas
        if ($building->capacity < (int)$requestData['participant_count']) {

            $this->logRecommendation(
                $borrowingId,
                $building->id,
                $step,
                'invalid',
                'rejected',
                'CAPACITY_LIMIT',
                'Kapasitas gedung tidak mencukupi (HC2)'
            );

            return false;
        }

        // HC3 - Waktu selesai harus lebih besar dari waktu mulai
        $startTime = Carbon::parse($requestData['start_time']);
        $endTime   = Carbon::parse($requestData['end_time']);

        if ($endTime->lte($startTime)) {

            $this->logRecommendation(
                $borrowingId,
                $building->id,
                $step,
                'invalid',
                'rejected',
                'INVALID_TIME_RANGE',
                'Waktu selesai harus lebih besar dari waktu mulai (HC3)'
            );

            return false;
        }

        // HC4 - Durasi peminjaman minimal 1 jam
        if ($startTime->diffInMinutes($endTime) < 60) {

            $this->logRecommendation(
                $borrowingId,
                $building->id,
                $step,
                'invalid',
                'rejected',
                'MIN_DURATION',
                'Durasi peminjaman minimal 1 jam (HC4)'
            );

            return false;
        }

        // HC5 - Jam operasional
        $openTime = Carbon::createFromTimeString('07:00');
        $closeTime = Carbon::createFromTimeString('18:00');

        if (
            $startTime->lt($openTime) ||
            $endTime->gt($closeTime)
        ) {

            $this->logRecommendation(
                $borrowingId,
                $building->id,
                $step,
                'invalid',
                'rejected',
                'OUTSIDE_OPERATIONAL_HOURS',
                'Peminjaman di luar jam operasional kampus (HC5)'
            );

            return false;
        }

        // HC6 - Gedung C tidak untuk mahasiswa/ormawa
        if (str_contains(strtoupper($building->building_name), 'GEDUNG C')) {

            $borrowerType = strtoupper($requestData['borrowing_type'] ?? '');

            if (in_array($borrowerType, ['MAHASISWA'])) {

                $this->logRecommendation(
                    $borrowingId,
                    $building->id,
                    $step,
                    'invalid',
                    'rejected',
                    'BUILDING_C_RESTRICTED',
                    'Gedung C tidak untuk mahasiswa/ormawa'
                );

                return false;
            }
        }

        // HC8 - Gedung E dan F hanya akhir pekan
        $buildingName = strtoupper($building->building_name);

        if (str_contains($buildingName, 'GEDUNG F') || str_contains($buildingName, 'GEDUNG E')) {

            $startDate = Carbon::parse($requestData['start_date']);
            $endDate = Carbon::parse($requestData['end_date']);

            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                if (!$date->isWeekend()) {

                    $this->logRecommendation(
                        $borrowingId,
                        $building->id,
                        $step,
                        'invalid',
                        'rejected',
                        'WEEKEND_ONLY',
                        'Gedung F/E hanya bisa digunakan saat akhir pekan'
                    );

                    return false;
                }
            }
        }

        // HC9 - Peminjam umum hanya untuk PKM
        $borrowerType = strtoupper($requestData['borrowing_type'] ?? '');

        if ($borrowerType === 'UMUM' && !str_contains($buildingName, 'PKM')) {

            $this->logRecommendation(
                $borrowingId,
                $building->id,
                $step,
                'invalid',
                'rejected',
                'PUBLIC_ONLY_PKM',
                'Peminjam umum hanya dapat menggunakan Gedung PKM'
            );

            return false;
        }

        // HC10 - PKM minimal 300 peserta untuk mahasiswa/ormawa
        if (str_contains($buildingName, 'PKM')) {

            $borrowerType = strtoupper($requestData['borrowing_type'] ?? '');

            if (
                in_array($borrowerType, ['MAHASISWA']) &&
                (int)$requestData['participant_count'] < 300
            ) {

                $this->logRecommendation(
                    $borrowingId,
                    $building->id,
                    $step,
                    'invalid',
                    'rejected',
                    'PKM_MIN_300_STUDENT',
                    'PKM hanya dapat digunakan mahasiswa/ormawa dengan minimal 300 peserta'
                );

                return false;
            }
        }

        // SUCCESS
        $this->logRecommendation(
            $borrowingId,
            $building->id,
            $step,
            'valid',
            'approved',
            'ALL_HARD_CONSTRAINT_PASSED',
            'Memenuhi seluruh hard constraint'
        );

        return true;
    }

    /**
     * CHECK SCHEDULE CONFLICT
     */
    private function checkScheduleConflict(Building $building, array $requestData): bool
    {
        return !BuildingSchedule::where('building_id', $building->id)
            ->whereBetween('schedule_date', [
                Carbon::parse($requestData['start_date'])->format('Y-m-d'),
                Carbon::parse($requestData['end_date'])->format('Y-m-d')
            ])
            ->where(function ($query) use ($requestData) {
                $query->where('start_time', '<', Carbon::parse($requestData['end_time'])->format('H:i:s'))
                    ->where('end_time', '>', Carbon::parse($requestData['start_time'])->format('H:i:s'));
            })
            ->exists();
    }

    /**
     * SOFT CONSTRAINT (SCORING)
     */
    private function applySoftConstraints(
        Collection $validBuildings,
        array $requestData,
        ?int $borrowingId = null
    ): Collection {
        $borrowerType = strtoupper($requestData['borrowing_type'] ?? '');
        $participantCount = (int)($requestData['participant_count'] ?? 0);

        $rankedBuildings = $validBuildings->map(function ($building) use ($borrowerType, $participantCount) {

            $score = 0;

            $name = strtoupper($building->building_name);

            // SC2
            if (
                str_contains($name, 'GEDUNG N') ||
                str_contains($name, 'GEDUNG AC')
            ) {
                if ($participantCount >= 60) {
                    $score += 1;
                }
            }

            // SC3
            if (
                str_contains($name, 'PKM') &&
                $participantCount >= 300
            ) {
                $score += 1;
            }

            // SC4
            if (
                str_contains($name, 'GEDUNG N') &&
                in_array($borrowerType, ['JURUSAN', 'DOSEN'])
            ) {
                $score += 1;
            }

            $building->priority_score = $score;

            return $building;
        })->sortByDesc('priority_score')->values();

        // simpan ranking
        if ($borrowingId) {

            foreach ($rankedBuildings as $index => $building) {

                RecommendationLog::where('borrowing_id', $borrowingId)
                    ->where('building_id', $building->id)
                    ->where('constraint_result', 'valid')
                    ->update([
                        'priority_score' => $building->priority_score,
                        'ranking' => $index + 1
                    ]);
            }
        }

        return $rankedBuildings;
    }

    /**
     * LOGGER CSP
     */
    private function logRecommendation(
        ?int $borrowingId,
        int $buildingId,
        int $step,
        string $constraintResult,
        string $status,
        ?string $reasonCode = null,
        ?string $reasonText = null
    ): void {
        if (!$borrowingId) return;

        RecommendationLog::create([
            'borrowing_id' => $borrowingId,
            'building_id' => $buildingId,
            'step' => $step,
            'constraint_result' => $constraintResult,
            'status' => $status,
            'reason_code' => $reasonCode,
            'recommendation_reason' => $reasonText,
        ]);
    }
}
