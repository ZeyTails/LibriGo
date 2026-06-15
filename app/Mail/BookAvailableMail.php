<?php

namespace App\Mail;

use App\Models\Book;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookAvailableMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public Book $book,
        public int $availableCopies,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre livre est de nouveau disponible sur LibriGo',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.book-available',
            with: [
                'firstName' => $this->user->first_name ?: $this->user->username,
                'bookTitle' => $this->book->title,
                'bookUrl' => route('books.show', [
                    'book' => $this->book->id,
                    'slug' => $this->book->slug ?: \Illuminate\Support\Str::slug($this->book->title),
                ]),
                'availableCopies' => $this->availableCopies,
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
