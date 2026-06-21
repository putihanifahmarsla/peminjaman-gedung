<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class BorrowingApprovedMail extends Mailable
{
    public $borrowing;

    public function __construct($borrowing)
    {
        $this->borrowing = $borrowing;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'SIPEGE PNP - Pengajuan Peminjaman Disetujui'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.borrowing-approved'
        );
    }
}
