<?php

namespace App\Services\CSP;

use App\Models\Building;
use App\Models\BuildingSchedule;
use App\Models\RecommendationLog;
use App\Models\RecommendationSession;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ConstraintService
{
    // Memeriksa apakah gedung memenuhi seluruh hard constraint
    public function checkHardConstraints(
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

        // HC6 - Gedung C tidak untuk mahasiswa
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
                    'Gedung C tidak untuk mahasiswa'
                );

                return false;
            }
        }

        // HC8 - Ruang kelas hanya akhir pekan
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

        // HC9 - Peminjam umum hanya dapat menggunakan Gedung PKM atau Theater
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

        // HC10 - PKM minimal 300 peserta untuk mahasiswa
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
                    'PKM hanya dapat digunakan mahasiswa dengan minimal 300 peserta'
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

    // Memeriksa jadwal konflik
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

    // Memeriksa soft constraint
    public function applySoftConstraints(
        Collection $validBuildings,
        array $requestData,
        ?RecommendationSession $session
    ): Collection {

        $borrowerType = strtoupper($requestData['borrowing_type'] ?? '');
        $participantCount = (int) ($requestData['participant_count'] ?? 0);

        $rankedBuildings = $validBuildings->map(function ($building) use ($borrowerType, $participantCount) {

            $score = 0;

            $name = strtoupper($building->building_name);

            // SC1 Hitung Capacity Gap
            $building->capacity_gap = abs(
                $building->capacity - $participantCount
            );

            // SC2 Prioritas Gedung N
            if (
                str_contains($name, 'GEDUNG N') &&
                in_array($borrowerType, ['DOSEN'])
            ) {
                $score++;
            }

            // SC3 Prioritas Ruang Kelas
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

                // PRIORITAS SORTING
                // 1. Capacity Gap terkecil
                // 2. Priority Score terbesar
                // 3. Nama gedung
                if ($a->capacity_gap != $b->capacity_gap) {
                    return $a->capacity_gap <=> $b->capacity_gap;
                }

                if ($a->priority_score != $b->priority_score) {
                    return $b->priority_score <=> $a->priority_score;
                }

                return strcmp($a->building_name, $b->building_name);
            })

            ->values();

        // LOGGER HASIL SOFT CONSTRAINT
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

        // UPDATE LOG REKOMENDASI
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

    // LOGGER REKOMENDASI GEDUNG
    private function logRecommendation(
        ?RecommendationSession $session,
        int $buildingId,
        int $step,
        string $constraintResult,
        string $status,
        ?string $reasonCode = null,
        ?string $reasonText = null
    ): void {

        logger()->info('LOG DIPANGGIL');

        if (!$session) {
            logger()->info('SESSION NULL');
            return;
        }

        logger()->info('CREATE LOG', [
            'session' => $session->id,
            'building' => $buildingId
        ]);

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
