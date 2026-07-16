<?php

namespace App\Mail;

use App\Models\Borrowing;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class BorrowingRejectedMail extends Mailable
{
    public Borrowing $borrowing;

    public function __construct(Borrowing $borrowing)
    {
        $this->borrowing = $borrowing;
    }

    // Menentukan subjek email penolakan peminjaman
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'SIPEGE PNP - Pengajuan Peminjaman Ditolak'
        );
    }

    // Menentukan konten email penolakan peminjaman
    public function content(): Content
    {
        return new Content(
            view: 'emails.borrowing-rejected'
        );
    }
}
