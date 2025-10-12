<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordResetCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $firstName;
    public string $code;

    public function __construct(string $firstName, string $code)
    {
        $this->firstName = $firstName;
        $this->code = $code;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Code de réinitialisation de votre mot de passe – LibriGo',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.password-reset-code',
            with: [
                'firstName'  => $this->firstName,
                'code'       => $this->code,
                'year'       => date('Y'),
                'topBlob'    => asset('storage/img/Haut.svg'),
                'leftBlob'   => asset('storage/img/Gauche.svg'),
                'bottomBlob' => asset('storage/img/Bas.svg'),
                'logoSrc'    => asset('storage/img/Librigo.svg'),
                'logoSrcBase64' => 'data:image/svg+xml;base64,' . base64_encode(file_get_contents(public_path('storage/img/Librigo.svg'))),
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

