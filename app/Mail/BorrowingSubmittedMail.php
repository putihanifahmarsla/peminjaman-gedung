<?php

namespace App\Mail;

use App\Models\Borrowing;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BorrowingSubmittedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Borrowing $borrowing;

    public function __construct(Borrowing $borrowing)
    {
        $this->borrowing = $borrowing;
    }

    // Menentukan subjek email pengajuan peminjaman
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'SIPEGE PNP - Pengajuan Peminjaman Berhasil Diterima',
        );
    }

    // Menentukan konten email pengajuan peminjaman
    public function content(): Content
    {
        return new Content(
            view: 'emails.borrowing-submitted',
        );
    }
}
