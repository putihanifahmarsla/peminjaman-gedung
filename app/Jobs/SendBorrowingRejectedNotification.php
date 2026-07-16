<?php

namespace App\Jobs;

use App\Mail\BorrowingRejectedMail;
use App\Models\Borrowing;
use App\Services\FonnteService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendBorrowingRejectedNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Borrowing $borrowing
    ) {}

    // Menangani pengiriman notifikasi penolakan peminjaman
    public function handle(FonnteService $fonnte): void
    {
        // Email
        Mail::to($this->borrowing->email)
            ->send(new BorrowingRejectedMail($this->borrowing));

        // WhatsApp
        $message =
            "*Pengajuan Ditolak* ❌\n\n" .
            "Halo {$this->borrowing->borrowing_name},\n\n" .
            "Mohon maaf, pengajuan peminjaman gedung Anda *DITOLAK*.\n\n" .
            "Kode Peminjaman: {$this->borrowing->borrowing_code}\n\n" .
            "Alasan:\n{$this->borrowing->information}";

        $fonnte->send(
            $this->borrowing->phone_number,
            $message
        );
    }
}
