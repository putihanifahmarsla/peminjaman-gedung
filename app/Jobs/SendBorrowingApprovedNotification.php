<?php

namespace App\Jobs;

use App\Mail\BorrowingApprovedMail;
use App\Models\Borrowing;
use App\Services\FonnteService;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendBorrowingApprovedNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Borrowing $borrowing
    ) {}

    // Menangani pengiriman notifikasi persetujuan peminjaman
    public function handle(FonnteService $fonnte): void
    {
        // Email
        Mail::to($this->borrowing->email)
            ->send(new BorrowingApprovedMail($this->borrowing));

        // WhatsApp
        $message =
            "*Pengajuan Disetujui* ✅\n\n" .
            "Halo {$this->borrowing->borrowing_name},\n\n" .
            "Pengajuan peminjaman gedung Anda telah *DISETUJUI*.\n\n" .
            "Kode Peminjaman : {$this->borrowing->borrowing_code}\n" .
            "Gedung : {$this->borrowing->building->building_name}\n" .
            "Tanggal : " .
            Carbon::parse($this->borrowing->start_date)
            ->locale('id')
            ->translatedFormat('d F Y') .
            "\n" .
            "Waktu : " .
            Carbon::parse($this->borrowing->start_time)->format('H.i') .
            " - " .
            Carbon::parse($this->borrowing->end_time)->format('H.i') .
            " WIB\n\n" .
            "Silakan datang sesuai jadwal yang telah ditentukan.";

        $fonnte->send(
            $this->borrowing->phone_number,
            $message
        );
    }
}
