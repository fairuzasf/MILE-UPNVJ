<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AktivitasDokumenMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $judulEmail,
        public string $namaPenerima,
        public string $deskripsi,
        public ?string $statusDokumen = null,
        public ?string $catatan = null,
        public ?string $urlTujuan = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[MILE-UPNVJ] ' . $this->judulEmail,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.aktivitas-dokumen',
        );
    }
}