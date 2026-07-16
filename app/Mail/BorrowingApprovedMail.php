<?php

namespace App\Mail;

use App\Models\Borrowing;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class BorrowingApprovedMail extends Mailable
{
    public Borrowing $borrowing;

    public function __construct(Borrowing $borrowing)
    {
        $this->borrowing = $borrowing;
    }

    // Menentukan subjek email persetujuan peminjaman
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'SIPEGE PNP - Pengajuan Peminjaman Disetujui'
        );
    }

    // Menentukan konten email persetujuan peminjaman
    public function content(): Content
    {
        return new Content(
            view: 'emails.borrowing-approved'
        );
    }
}
