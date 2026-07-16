<?php

namespace App\Services;

use App\Models\Building;
use App\Models\BuildingSchedule;
use App\Models\RecommendationLog;
use App\Models\RecommendationSession;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CspService1
{
    /**
     * MAIN: CSP Recommendation Engine
     */
    public function getRecommendations(
        array $requestData,
        ?int $borrowingId = null,
        bool $saveLog = false
    ): Collection {
        /*
    |--------------------------------------------------------------------------
    | Start Algorithm
    |--------------------------------------------------------------------------
    */

        $startTime = microtime(true);

        $checkedBuildings = 0;

        $backtrackingCount = 0;

        /*
    |--------------------------------------------------------------------------
    | Domain CSP
    |--------------------------------------------------------------------------
    */

        $domain = Building::with([
            'facilities',
            'images'
        ])
            ->where('status', 'active')
            ->get();

        /*
    |--------------------------------------------------------------------------
    | Recommendation Session
    |--------------------------------------------------------------------------
    */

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

        /*
    |--------------------------------------------------------------------------
    | Backtracking
    |--------------------------------------------------------------------------
    */

        $validBuildings = collect();

        $this->backtrackSearch($domain, 0, $requestData, $session, $validBuildings, 1, $checkedBuildings, $backtrackingCount);

        /*
    |--------------------------------------------------------------------------
    | Soft Constraint
    |--------------------------------------------------------------------------
    */

        $recommendations = $this->applySoftConstraints(

            $validBuildings,

            $requestData,

            $session

        );

        /*
    |--------------------------------------------------------------------------
    | Update Recommendation Session
    |--------------------------------------------------------------------------
    */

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

    /**
     * BACKTRACKING (linear CSP simulation)
     */
    private function backtrackSearch(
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

        /*
    |--------------------------------------------------------------------------
    | Satu gedung diperiksa
    |--------------------------------------------------------------------------
    */

        $checkedBuildings++;

        $isValid = $this->checkHardConstraints(

            $building,

            $requestData,

            $session,

            $step,

            $backtrackingCount

        );

        if ($isValid) {
            $validBuildings->push($building);
        }

        /*
    |--------------------------------------------------------------------------
    | Backtracking
    |--------------------------------------------------------------------------
    */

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
        ?RecommendationSession $session,
        int $step,
        int &$backtrackingCount
    ): bool {

        // HC1 - Konflik jadwal
        if (!$this->checkScheduleConflict($building, $requestData)) {

            $backtrackingCount++;
            $this->logRecommendation(
                $session,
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

            $backtrackingCount++;
            $this->logRecommendation(
                $session,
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

            $backtrackingCount++;
            $this->logRecommendation(
                $session,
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

            $backtrackingCount++;
            $this->logRecommendation(
                $session,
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

            $backtrackingCount++;
            $this->logRecommendation(
                $session,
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

                $backtrackingCount++;
                $this->logRecommendation(
                    $session,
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

        if (strtolower($building->room_type) == 'kelas') {

            $date = Carbon::parse($requestData['start_date']);

            if (!$date->isWeekend()) {

                $backtrackingCount++;

                $this->logRecommendation(
                    $session,
                    $building->id,
                    $step,
                    'invalid',
                    'rejected',
                    'WEEKEND_ONLY',
                    'Ruang kelas hanya dapat digunakan pada hari Sabtu atau Minggu (HC8)'
                );

                return false;
            }
        }

        $borrowerType = strtoupper($requestData['borrowing_type'] ?? '');

        $allowedBuildings = [
            'PKM',
            'THEATER'
        ];

        $buildingName = strtoupper(trim($building->building_name));

        $isAllowedForPublic = collect($allowedBuildings)
            ->contains(fn($keyword) => str_contains($buildingName, $keyword));

        if ($borrowerType === 'UMUM' && !$isAllowedForPublic) {

            $backtrackingCount++;

            $this->logRecommendation(
                $session,
                $building->id,
                $step,
                'invalid',
                'rejected',
                'PUBLIC_ONLY_ALLOWED_BUILDINGS',
                'Peminjam umum hanya dapat menggunakan Gedung PKM atau Theater (HC9)'
            );

            return false;
        }

        // HC10 - PKM minimal 300 peserta untuk mahasiswa/ormawa
        if (str_contains($building->building_name, 'PKM')) {

            $borrowerType = strtoupper($requestData['borrowing_type'] ?? '');

            if (
                in_array($borrowerType, ['MAHASISWA']) &&
                (int)$requestData['participant_count'] < 300
            ) {

                $backtrackingCount++;
                $this->logRecommendation(
                    $session,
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
            $session,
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
        ?RecommendationSession $session
    ): Collection {

        $borrowerType = strtoupper($requestData['borrowing_type'] ?? '');
        $participantCount = (int) ($requestData['participant_count'] ?? 0);

        $rankedBuildings = $validBuildings->map(function ($building) use ($borrowerType, $participantCount) {

            $score = 0;

            $name = strtoupper($building->building_name);

            /*
        ===========================================================
        SC1
        Hitung Capacity Gap
        ===========================================================
        */
            $building->capacity_gap = abs(
                $building->capacity - $participantCount
            );

            /*
        ===========================================================
        SC2
        Prioritas Gedung N
        ===========================================================
        */
            if (
                str_contains($name, 'GEDUNG N') &&
                in_array($borrowerType, ['DOSEN'])
            ) {
                $score++;
            }

            /*
        ===========================================================
        SC3
        Prioritas Ruang Kelas
        ===========================================================
        */
            if (
                $borrowerType == 'MAHASISWA' &&
                $participantCount <= 50 &&
                strtolower($building->room_type) == 'kelas'
            ) {
                $score++;
            }

            $building->priority_score = $score;

            return $building;
        })

            ->sort(function ($a, $b) {

                /*
        ===========================================================
        PRIORITAS SORTING

        1. Capacity Gap terkecil
        2. Priority Score terbesar
        3. Nama gedung
        ===========================================================
        */

                if ($a->capacity_gap != $b->capacity_gap) {
                    return $a->capacity_gap <=> $b->capacity_gap;
                }

                if ($a->priority_score != $b->priority_score) {
                    return $b->priority_score <=> $a->priority_score;
                }

                return strcmp($a->building_name, $b->building_name);
            })

            ->values();

        /*
    ===========================================================
    Logger Soft Constraint
    ===========================================================
    */

        logger()->info('Hasil Soft Constraint', [

            'ranking' => $rankedBuildings->map(function ($b) {

                return [

                    'gedung' => $b->building_name,

                    'capacity' => $b->capacity,

                    'capacity_gap' => $b->capacity_gap,

                    'priority_score' => $b->priority_score

                ];
            })->toArray()

        ]);

        /*
    ===========================================================
    Update Recommendation Log
    ===========================================================
    */

        if ($session) {

            foreach ($rankedBuildings as $index => $building) {

                RecommendationLog::where(
                    'recommendation_session_id',
                    $session->id
                )
                    ->where(
                        'building_id',
                        $building->id
                    )
                    ->update([

                        'priority_score' => $building->priority_score,

                        'capacity_gap' => $building->capacity_gap,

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
        ?RecommendationSession $session,
        int $buildingId,
        int $step,
        string $constraintResult,
        string $status,
        ?string $reasonCode = null,
        ?string $reasonText = null
    ): void {

        if (!$session) {
            return;
        }

        RecommendationLog::create([

            'recommendation_session_id' => $session->id,

            'building_id' => $buildingId,

            'step' => $step,

            'constraint_result' => $constraintResult,

            'status' => $status,

            'reason_code' => $reasonCode,

            'recommendation_reason' => $reasonText,

        ]);
    }
}
