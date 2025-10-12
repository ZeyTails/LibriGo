<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TestMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'code',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.password-reset-code',
            with: [
                'confirmUrl' => url('/email/verify/example'),
                'firstName'  => 'Nourredine',
                'year'       => date('Y'),
                'topBlob'    => asset('storage/img/Haut.svg'),
                'leftBlob'   => asset('storage/img/Gauche.svg'),
                'bottomBlob' => asset('storage/img/Bas.svg'),
                'logoSrc'    => asset('storage/img/Librigo.svg'),
                'logoSrcBase64' => 'data:image/svg+xml;base64,' . base64_encode(file_get_contents(public_path('storage/img/Librigo.svg'))),

            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
