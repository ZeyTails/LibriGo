<?php

namespace App\Notifications;

use App\Models\Loan;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoanReminderNotification extends Notification
{
    public function __construct(
        public Loan $loan,
        public string $variant,
        public string $subjectLine,
        public string $title,
        public string $message,
        public string $actionUrl,
    ) {
    }

    public static function dueSoon(Loan $loan, int $daysLeft): self
    {
        $bookTitle = $loan->book?->title ?? 'votre livre';
        $suffix = $daysLeft <= 0
            ? 'aujourd\'hui'
            : 'dans ' . $daysLeft . ' ' . \Illuminate\Support\Str::plural('jour', $daysLeft);

        return new self(
            loan: $loan,
            variant: 'loan_due_soon',
            subjectLine: 'Rappel de retour sur LibriGo',
            title: 'Prêts de livres',
            message: 'Votre livre "' . $bookTitle . '" doit être retourné ' . $suffix . '.',
            actionUrl: route('loans.index')
        );
    }

    public static function overdue(Loan $loan, int $lateDays): self
    {
        $bookTitle = $loan->book?->title ?? 'votre livre';
        $suffix = $lateDays > 0
            ? ' depuis ' . $lateDays . ' ' . \Illuminate\Support\Str::plural('jour', $lateDays)
            : '';

        return new self(
            loan: $loan,
            variant: 'loan_overdue',
            subjectLine: 'Votre prêt est en retard sur LibriGo',
            title: 'Prêts de livres',
            message: 'Votre livre "' . $bookTitle . '" est en retard' . $suffix . '.',
            actionUrl: route('loans.index')
        );
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $firstName = $notifiable->first_name ?: ($notifiable->username ?? 'Lecteur');
        $dueAt = $this->loan->due_at?->format('d/m/Y');

        $mail = (new MailMessage)
            ->subject($this->subjectLine)
            ->greeting('Bonjour ' . $firstName . ',')
            ->line($this->message);

        if ($dueAt) {
            $mail->line('Date de retour prévue : ' . $dueAt . '.');
        }

        return $mail
            ->action('Voir mes prêts', $this->actionUrl)
            ->line('Merci d\'utiliser LibriGo.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'kind' => 'loan',
            'variant' => $this->variant,
            'loan_id' => $this->loan->id,
            'book_id' => $this->loan->book_id,
            'title' => $this->title,
            'message' => $this->message,
            'href' => $this->actionUrl,
        ];
    }
}
