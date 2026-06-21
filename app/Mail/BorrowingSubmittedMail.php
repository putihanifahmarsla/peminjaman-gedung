<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BorrowingSubmittedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $borrowing;

    public function __construct($borrowing)
    {
        $this->borrowing = $borrowing;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'SIPEGE PNP - Pengajuan Peminjaman Berhasil Diterima',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.borrowing-submitted',
        );
    }
}
