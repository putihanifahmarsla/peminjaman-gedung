<?php

namespace App\Jobs;

use App\Mail\BorrowingSubmittedMail;
use App\Models\Borrowing;
use App\Services\FonnteService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendBorrowingSubmittedNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Borrowing $borrowing
    ) {}

    // Menangani pengiriman notifikasi pengajuan peminjaman
    public function handle(FonnteService $fonnte): void
    {
        // Email
        Mail::to($this->borrowing->email)
            ->send(new BorrowingSubmittedMail($this->borrowing));

        // WhatsApp
        $message =
            "*Pengajuan Peminjaman Berhasil*\n\n" .
            "Halo {$this->borrowing->borrowing_name},\n\n" .
            "Pengajuan peminjaman gedung Anda telah berhasil dikirim.\n\n" .
            "Kode Peminjaman: {$this->borrowing->borrowing_code}\n\n" .
            "Silakan menunggu proses verifikasi dari admin.";

        $fonnte->send(
            $this->borrowing->phone_number,
            $message
        );
    }
}
