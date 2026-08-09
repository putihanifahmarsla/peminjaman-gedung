<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendBorrowingApprovedNotification;
use App\Jobs\SendBorrowingRejectedNotification;
use App\Models\BlockedEmail;
use App\Models\Borrowing;
use App\Models\BuildingSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    // Menampilkan daftar peminjaman
    public function index(Request $request)
    {
        $query = Borrowing::with('building')->orderBy('created_at', 'desc');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('borrowing_name', 'like', "%{$search}%")
                    ->orWhereHas('building', function ($q2) use ($search) {
                        $q2->where('building_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $borrowings = $query->paginate(5)->onEachSide(1)->appends($request->query());

        return view('admin.borrowings.index', compact('borrowings'));
    }

    // Menampilkan detail peminjaman
    public function show(int $id)
    {
        $borrowing = Borrowing::with('building')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $borrowing->id,
                'borrowing_code' => $borrowing->borrowing_code,
                'borrowing_name' => $borrowing->borrowing_name,
                'email' => $borrowing->email,
                'phone_number' => $borrowing->phone_number,
                'borrowing_type' => $borrowing->borrowing_type,
                'event_type' => $borrowing->event_type,
                'participant_count' => $borrowing->participant_count,

                'start_date' => Carbon::parse($borrowing->start_date)
                    ->translatedFormat('j F Y'),

                'end_date' => Carbon::parse($borrowing->end_date)
                    ->translatedFormat('j F Y'),

                'start_time' => Carbon::parse($borrowing->start_time)
                    ->format('H.i'),

                'end_time' => Carbon::parse($borrowing->end_time)
                    ->format('H.i'),

                'status' => $borrowing->status,
                'information' => $borrowing->information,
                'document' => $borrowing->document,

                'building' => [
                    'id' => $borrowing->building->id ?? null,
                    'building_name' => $borrowing->building->building_name ?? '-',
                    'room_type' => $borrowing->building->room_type ?? '-',
                    'location' => $borrowing->building?->campusBuilding?->name ?? '-',
                ],

                'is_blocked' => BlockedEmail::where(
                    'email',
                    $borrowing->email
                )->exists(),
            ]
        ]);
    }

    // Mengubah status peminjaman
    public function updateStatus(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'information' => 'required|string|max:500'
        ]);

        $borrowing = Borrowing::findOrFail($id);

        if ($borrowing->status === 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Peminjaman sudah disetujui, tidak dapat diubah.'
            ]);
        }

        if ($borrowing->status === 'rejected') {
            return response()->json([
                'success' => false,
                'message' => 'Peminjaman sudah ditolak, tidak dapat diubah.'
            ]);
        }

        if ($request->status === 'approved') {

            $conflict = BuildingSchedule::where('building_id', $borrowing->building_id)
                ->whereBetween('schedule_date', [
                    $borrowing->start_date,
                    $borrowing->end_date
                ])
                ->where(function ($query) use ($borrowing) {
                    $query->where(function ($q) use ($borrowing) {
                        $q->where('start_time', '<', $borrowing->end_time)
                            ->where('end_time', '>', $borrowing->start_time);
                    });
                })
                ->exists();

            if ($conflict) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gedung sudah digunakan pada tanggal dan jam tersebut. Pengajuan tidak dapat disetujui.'
                ], 422);
            }
        }

        $borrowing->update([
            'status' => $request->status,
            'information' => $request->information,
            'verified_by' => Auth::id(),
        ]);

        $borrowing->refresh();
        $borrowing->load('building');

        if ($request->status === 'approved') {

            BuildingSchedule::where(
                'borrowing_id',
                $borrowing->id
            )->delete();

            $startDate = Carbon::parse($borrowing->start_date);
            $endDate   = Carbon::parse($borrowing->end_date);

            while ($startDate->lte($endDate)) {

                BuildingSchedule::create([
                    'borrowing_id'  => $borrowing->id,
                    'building_id'   => $borrowing->building_id,
                    'schedule_date' => $startDate->format('Y-m-d'),
                    'start_time'    => $borrowing->start_time,
                    'end_time'      => $borrowing->end_time,
                ]);

                $startDate->addDay();
            }
            $borrowing->load('building');

            SendBorrowingApprovedNotification::dispatch($borrowing);
        } else {

            BuildingSchedule::where(
                'borrowing_id',
                $borrowing->id
            )->delete();

            SendBorrowingRejectedNotification::dispatch($borrowing);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status peminjaman berhasil diperbarui.'
        ]);
    }

    // Menampilkan kalender peminjaman
    public function calendarEvents()
    {
        $schedules = BuildingSchedule::with([
            'building',
            'borrowing'
        ])->get();

        $events = [];

        foreach ($schedules as $schedule) {

            $date = Carbon::parse($schedule->schedule_date)->format('Y-m-d');

            $endDateTime = Carbon::parse(
                $date . ' ' . $schedule->end_time
            );

            $isPast = $endDateTime->lt(now());

            $events[] = [
                'title' => ($isPast ? '[Selesai] ' : '[Aktif] ')
                    . ($schedule->building->building_name ?? '-')
                    . ' - '
                    . ($schedule->borrowing->borrowing_name ?? '-'),

                'start' => $date . 'T' . $schedule->start_time,

                'end' => $date . 'T' . $schedule->end_time,

                'backgroundColor' => $isPast
                    ? '#94a3b8'
                    : '#459b86',

                'textColor' => '#ffffff'
            ];
        }

        return response()->json($events);
    }
}
