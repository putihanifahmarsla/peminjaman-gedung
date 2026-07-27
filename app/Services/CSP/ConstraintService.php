<?php

namespace App\Services\CSP;

use App\Models\Building;
use App\Models\BuildingSchedule;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ConstraintService
{
    // Memeriksa apakah gedung memenuhi seluruh hard constraint
    public function checkHardConstraints(
        Building $building,
        array $requestData,
        int $step,
        int &$backtrackingCount
    ): bool {

        // HC1 - Konflik jadwal
        if (!$this->checkScheduleConflict($building, $requestData)) {

            $backtrackingCount++;

            return false;
        }

        // HC2 - Kapasitas
        if ($building->capacity < (int)$requestData['participant_count']) {

            $backtrackingCount++;

            return false;
        }

        // HC3 - Waktu selesai harus lebih besar dari waktu mulai
        $startTime = Carbon::parse($requestData['start_time']);
        $endTime   = Carbon::parse($requestData['end_time']);

        if ($endTime->lte($startTime)) {

            $backtrackingCount++;

            return false;
        }

        // HC4 - Durasi peminjaman minimal 1 jam
        if ($startTime->diffInMinutes($endTime) < 60) {

            $backtrackingCount++;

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

            return false;
        }

        // HC6 - Gedung C tidak untuk mahasiswa
        if (str_contains(strtoupper($building->building_name), 'GEDUNG C')) {

            $borrowerType = strtoupper($requestData['borrowing_type'] ?? '');

            if (in_array($borrowerType, ['MAHASISWA'])) {

                $backtrackingCount++;

                return false;
            }
        }

        // HC8 - Ruang kelas hanya akhir pekan
        if (strtolower($building->room_type) == 'kelas') {

            $date = Carbon::parse($requestData['start_date']);

            if (!$date->isWeekend()) {

                $backtrackingCount++;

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

                return false;
            }
        }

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
        array $requestData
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


        return $rankedBuildings;
    }
}
