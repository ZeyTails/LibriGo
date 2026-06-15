<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre mot de passe LibriGo a ete modifie',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.password-changed',
            with: [
                'firstName' => $this->user->first_name ?: $this->user->username,
                'year' => date('Y'),
                'topBlob' => asset('storage/img/Haut.svg'),
                'leftBlob' => asset('storage/img/Gauche.svg'),
                'bottomBlob' => asset('storage/img/Bas.svg'),
                'logoSrc' => asset('storage/img/Librigo.svg'),
                'logoSrcBase64' => 'data:image/svg+xml;base64,' . base64_encode(file_get_contents(public_path('storage/img/Librigo.svg'))),
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
