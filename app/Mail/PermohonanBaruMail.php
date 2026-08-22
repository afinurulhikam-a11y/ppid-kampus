<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Pemberitahuan ke petugas PPID bahwa ada permohonan baru masuk. Dipakai baik
 * oleh permintaan informasi maupun pernyataan keberatan.
 */
class PermohonanBaruMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, string|null>  $rincian  Label kolom => isinya.
     */
    public function __construct(
        public string $jenis,
        public string $nomorRegistrasi,
        public array $rincian,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->jenis.' Baru - '.$this->nomorRegistrasi,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.permohonan-baru',
        );
    }
}
