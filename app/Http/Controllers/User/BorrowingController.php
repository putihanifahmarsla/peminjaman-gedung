<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CspService;
use App\Models\Borrowing;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    protected CspService $cspService;

    public function __construct(CspService $cspService)
    {
        $this->cspService = $cspService;
    }

    public function create()
    {
        return view('user.borrow.create');
    }

    /**
     * Mendapatkan rekomendasi gedung berdasarkan CSP
     */
    public function getRecommendation(Request $request)
    {
        $validated = $request->validate([
            'borrowing_type' => 'required|string',
            'event_type' => 'required|string',
            'participant_count' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        // HC4 - Pengajuan minimal H-3
        if (!$this->cspService->isPreRequisiteValid($validated['start_date'])) {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan harus dilakukan minimal 3 hari sebelum kegiatan (H-3).'
            ], 422);
        }

        $recommendations = $this->cspService->getRecommendations($validated);

        if ($recommendations->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada gedung yang memenuhi seluruh constraint sistem.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Rekomendasi gedung berhasil ditemukan.',
            'data' => $recommendations->map(function ($building) {
                return [
                    'id' => $building->id,
                    'building_name' => $building->building_name,
                    'location' => $building->location,
                    'room_type' => $building->room_type,
                    'capacity' => $building->capacity,
                    'priority_score' => $building->priority_score ?? 0,
                ];
            })->values()
        ]);
    }

    /**
     * Menyimpan pengajuan peminjaman
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'building_id' => 'required|exists:buildings,id',
            'borrowing_name' => 'required|string|max:255',
            'borrowing_type' => 'required|string',
            'phone_number' => 'required|string|max:20',
            'identity_number' => 'required|string|max:50',
            'email' => 'required|email',
            'institution' => 'nullable|string|max:255',
            'event_type' => 'required|string',
            'participant_count' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'required',
            'end_time' => 'required',
            'document' => 'required|file|mimes:pdf|max:2048',
        ]);


        /**
         * HC4
         * Validasi ulang H-3
         */
        if (!$this->cspService->isPreRequisiteValid($validated['start_date'])) {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan harus dilakukan minimal 3 hari sebelum kegiatan.'
            ], 422);
        }

        /**
         * Jalankan ulang CSP
         * untuk memastikan building_id yang dipilih
         * memang hasil rekomendasi sistem
         */
        $recommendations = $this->cspService->getRecommendations($validated);

        $isValidBuilding = $recommendations
            ->pluck('id')
            ->contains($validated['building_id']);

        if (!$isValidBuilding) {
            return response()->json([
                'success' => false,
                'message' => 'Gedung yang dipilih tidak memenuhi constraint sistem.'
            ], 422);
        }

        /**
         * Upload Dokumen
         */
        $documentPath = null;

        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')
                ->store('documents/borrowings', 'public');
        }

        /**
         * Generate Kode Peminjaman
         * Format: PMJ-2026-000001
         */
        $lastBorrowing = Borrowing::latest('id')->first();

        $nextId = $lastBorrowing
            ? $lastBorrowing->id + 1
            : 1;

        $borrowingCode =
            'PMJ-' .
            date('Y') .
            '-' .
            str_pad($nextId, 6, '0', STR_PAD_LEFT);

        /**
         * Simpan Pengajuan
         */
        $borrowing = Borrowing::create([
            'building_id' => $validated['building_id'],
            'borrowing_code' => $borrowingCode,
            'borrowing_name' => $validated['borrowing_name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'borrowing_type' => $validated['borrowing_type'],
            'identity_number' => $validated['identity_number'],
            'institution' => $validated['institution'],
            'event_type' => $validated['event_type'],
            'participant_count' => $validated['participant_count'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'status' => 'pending',
            'document' => $documentPath,
            'information' => '',
        ]);

        $this->cspService->getRecommendations(
            $validated,
            $borrowing->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan peminjaman berhasil dikirim.',
            'code' => $borrowingCode
        ]);
    }

    /**
     * Halaman cek status
     */
    public function statusPage()
    {
        return view('user.borrow.status');
    }

    /**
     * Cek status peminjaman berdasarkan kode
     */
    public function checkStatus(Request $request)
    {
        $keyword = trim($request->input('keyword'));

        if (empty($keyword)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode pengajuan atau email wajib diisi.'
            ]);
        }

        $borrowing = Borrowing::with('building')
            ->where(function ($query) use ($keyword) {
                $query->where('borrowing_code', $keyword)
                    ->orWhere('email', $keyword);
            })
            ->latest('created_at')
            ->first();

        if (!$borrowing) {
            return response()->json([
                'success' => false,
                'message' => 'Data pengajuan tidak ditemukan.'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'code' => $borrowing->borrowing_code,

                'event_type' => $borrowing->event_type,

                'location' => $borrowing->building->building_name ?? '-',

                'room' => $borrowing->building->room_type ?? '-',

                'date_time' =>
                Carbon::parse($borrowing->start_date)->translatedFormat('d F Y')
                    . ', ' .
                    Carbon::parse($borrowing->start_time)->format('H.i')
                    . ' - ' .
                    Carbon::parse($borrowing->end_time)->format('H.i'),

                'participant_count' =>
                $borrowing->participant_count . ' orang',

                'submit_date' =>
                $borrowing->created_at->translatedFormat('d F Y, H:i'),

                'borrower_type' =>
                $borrowing->borrowing_type,

                'borrower_name' =>
                $borrowing->borrowing_name,

                'email' =>
                $borrowing->email,

                'status' =>
                $borrowing->status,

                'information' =>
                $borrowing->information
                    ?: 'Menunggu proses verifikasi pengelola.'
            ]
        ]);
    }
}
