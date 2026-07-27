<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Jobs\SendBorrowingSubmittedNotification;
use App\Models\BlockedEmail;
use App\Models\Borrowing;
use App\Models\Building;
use App\Services\CSP\CspService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class BorrowingController extends Controller
{
    protected CspService $cspService;

    public function __construct(CspService $cspService)
    {
        $this->cspService = $cspService;
    }

    // Menampilkan halaman pengajuan peminjaman
    public function create()
    {
        return view('user.borrow.create');
    }

    // Mendapatkan rekomendasi gedung berdasarkan input pengguna
    public function getRecommendation(Request $request)
    {
        $validated = $request->validate([
            'borrowing_type' => 'required|string',
            'event_type' => 'required|string',
            'participant_count' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        // Durasi peminjaman minimal 1 jam
        $startTime = Carbon::parse($validated['start_time']);
        $endTime   = Carbon::parse($validated['end_time']);

        if ($startTime->diffInMinutes($endTime) < 60) {
            return response()->json([
                'success' => false,
                'message' => 'Durasi peminjaman minimal 1 jam.'
            ], 422);
        }

        // Peminjaman hanya dapat dilakukan pada jam operasional kampus
        $openTime = Carbon::createFromTimeString('07:00');
        $closeTime = Carbon::createFromTimeString('18:00');

        if (
            $startTime->lt($openTime) ||
            $endTime->gt($closeTime)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Peminjaman hanya dapat dilakukan pada jam operasional kampus (07.00 - 18.00).'
            ], 422);
        }

        // HC7 - Pengajuan minimal H-3
        if (!$this->cspService->isPreRequisiteValid($validated['start_date'])) {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan harus dilakukan minimal 3 hari sebelum kegiatan (H-3).'
            ], 422);
        }

        // Menghitung jumlah domain (gedung aktif)
        $domainSize = Building::where('status', 'active')->count();

        // Mulai Menghitung Waktu Eksekusi Algoritma
        $executionStart = microtime(true);

        $recommendations = $this->cspService->getRecommendations($validated);

        // Mengurutkan rekomendasi berdasarkan skor prioritas
        $recommendations = $recommendations->sortByDesc('priority_score');

        // Selesai Menghitung Waktu Eksekusi
        $executionTime = round(
            (microtime(true) - $executionStart) * 1000,
            3
        );

        if ($recommendations->isEmpty()) {

            return response()->json([
                'success' => false,
                'message' => 'Tidak ada gedung yang memenuhi seluruh constraint sistem.',
                'execution_time_ms' => $executionTime,
                'checked_buildings' => $domainSize,
                'valid_candidates' => 0,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Rekomendasi gedung berhasil ditemukan.',

            // Informasi pengujian
            'execution_time_ms' => $executionTime,
            'domain_size' => $domainSize,
            'valid_candidates' => $recommendations->count(),

            // Data rekomendasi
            'data' => $recommendations->map(function ($building) {
                return [
                    'id' => $building->id,
                    'building_name' => $building->building_name,
                    'location' => $building->campusBuilding->name ?? '-',
                    'room_type' => $building->room_type,
                    'capacity' => $building->capacity,
                    'priority_score' => $building->priority_score ?? 0,
                    'images' => $building->images->map(function ($img) {
                        return $img->image;
                    })->values(),
                ];
            })->values()
        ]);
    }

    // Menambahkan peminjaman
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
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'document' => 'required|file|mimes:pdf|max:2048',
            'g-recaptcha-response' => 'required',
        ]);

        // Verifikasi reCAPTCHA
        $captchaResponse = Http::asForm()->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'secret'   => config('recaptcha.secret_key'),
                'response' => $request->input('g-recaptcha-response'),
            ]
        );

        if (! ($captchaResponse->json('success') ?? false)) {
            return response()->json([
                'success' => false,
                'message' => 'Verifikasi reCAPTCHA gagal. Silakan coba lagi.',
            ], 422);
        }

        // Email diblokir
        if (BlockedEmail::where('email', $validated['email'])->exists()) {

            return response()->json([
                'success' => false,
                'message' => 'Email Anda telah diblokir sehingga tidak dapat mengajukan peminjaman.'
            ], 403);
        }

        // Masih memiliki pengajuan pending
        $pending = Borrowing::where('email', $validated['email'])
            ->where('status', 'pending')
            ->exists();

        if ($pending) {

            return response()->json([
                'success' => false,
                'message' => 'Anda masih memiliki pengajuan yang sedang diproses. Silakan tunggu hingga pengajuan sebelumnya selesai.'
            ], 422);
        }

        // Durasi peminjaman minimal 1 jam
        $startTime = Carbon::parse($validated['start_time']);
        $endTime   = Carbon::parse($validated['end_time']);

        if ($startTime->diffInMinutes($endTime) < 60) {

            return response()->json([
                'success' => false,
                'message' => 'Durasi peminjaman minimal 1 jam.'
            ], 422);
        }

        // Peminjaman hanya dapat dilakukan pada jam operasional kampus
        $openTime = Carbon::createFromTimeString('07:00');
        $closeTime = Carbon::createFromTimeString('18:00');

        if (
            $startTime->lt($openTime) ||
            $endTime->gt($closeTime)
        ) {

            return response()->json([
                'success' => false,
                'message' => 'Peminjaman hanya dapat dilakukan pada jam operasional kampus (07.00 - 18.00).'
            ], 422);
        }

        // HC7 - Pengajuan minimal H-3
        if (!$this->cspService->isPreRequisiteValid($validated['start_date'])) {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan harus dilakukan minimal 3 hari sebelum kegiatan.'
            ], 422);
        }

        // Validasi gedung dengan CSP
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

        // Simpan dokumen
        $documentPath = null;

        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')
                ->store('documents/borrowings', 'public');
        }

        // Generate kode peminjaman
        $lastBorrowing = Borrowing::latest('id')->first();

        $nextId = $lastBorrowing
            ? $lastBorrowing->id + 1
            : 1;

        $borrowingCode =
            'PMJ-' .
            date('Y') .
            '-' .
            str_pad($nextId, 6, '0', STR_PAD_LEFT);

        // Simpan peminjaman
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

        // $this->cspService->getRecommendations(
        //     $validated,
        //     $borrowing->id,
        //     true
        // );

        $borrowing->load('building');

        SendBorrowingSubmittedNotification::dispatch($borrowing);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan peminjaman berhasil dikirim.',
            'code' => $borrowingCode
        ]);
    }

    // Cek status peminjaman
    public function statusPage()
    {
        return view('user.borrow.status');
    }

    // Cek status peminjaman berdasarkan kode
    public function checkStatus(Request $request)
    {
        $keyword = trim($request->input('keyword'));

        if (empty($keyword)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode pengajuan wajib diisi.'
            ]);
        }

        $borrowing = Borrowing::with('building')
            ->where(function ($query) use ($keyword) {
                $query->where('borrowing_code', $keyword);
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
