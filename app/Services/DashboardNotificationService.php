<?php

namespace App\Services;

use App\Enums\LoanStatus;
use App\Enums\OrderStatus;
use App\Models\Book;
use App\Models\BookAvailabilityAlert;
use App\Models\Loan;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Str;

class DashboardNotificationService
{
    public function for(User $user): Collection
    {
        $cacheKey = 'dashboard_notifications:' . $user->id;

        $notifications = Cache::remember($cacheKey, now()->addSeconds(45), function () use ($user) {
            return collect()
                ->merge($this->storedNotifications($user))
                ->merge($this->loanNotifications($user))
                ->merge($this->availabilityNotifications($user))
                ->merge($this->orderNotifications($user))
                ->values()
                ->all();
        });

        $notifications = collect($notifications)
            ->merge($this->securityNotifications($user));

        return $notifications
            ->sortByDesc('sort_at')
            ->take(6)
            ->values()
            ->map(function (array $notification): array {
                $timestamp = $notification['timestamp'];

                return [
                    'id' => $notification['id'],
                    'kind' => $notification['kind'],
                    'title' => $notification['title'],
                    'message' => $notification['message'],
                    'href' => $notification['href'],
                    'time_label' => $timestamp
                        ->copy()
                        ->locale(config('app.locale', 'fr'))
                        ->diffForHumans(),
                    'timestamp_iso' => $timestamp->toIso8601String(),
                ];
            });
    }

    private function loanNotifications(User $user): Collection
    {
        return Loan::query()
            ->where('user_id', $user->id)
            ->with('book:id,title,slug')
            ->latest('updated_at')
            ->limit(8)
            ->get()
            ->map(fn (Loan $loan) => $this->mapLoanNotification($loan))
            ->filter()
            ->take(2)
            ->values();
    }

    private function mapLoanNotification(Loan $loan): ?array
    {
        $title = $loan->book?->title ?? 'ce livre';
        $timestamp = $loan->returned_at
            ?? $loan->updated_at
            ?? $loan->due_at
            ?? $loan->created_at
            ?? now();

        return match ($loan->status) {
            LoanStatus::Returned => $this->recentReturnedNotification($loan, $title),
            LoanStatus::Reserved => $this->make(
                id: 'loan-reserved-' . $loan->id . '-' . $this->stamp($timestamp),
                kind: 'loan',
                title: 'Prêts de livres',
                message: 'Votre demande de prêt pour "' . $title . '" a été acceptée.',
                href: route('loans.index'),
                timestamp: $timestamp
            ),
            LoanStatus::Cancelled => $this->make(
                id: 'loan-cancelled-' . $loan->id . '-' . $this->stamp($timestamp),
                kind: 'loan',
                title: 'Prêts de livres',
                message: 'Votre demande de prêt pour "' . $title . '" a été refusée.',
                href: route('loans.index'),
                timestamp: $timestamp
            ),
            default => null,
        };
    }

    private function recentReturnedNotification(Loan $loan, string $title): ?array
    {
        if (!$loan->returned_at || $loan->returned_at->lt(now()->subDays(10))) {
            return null;
        }

        return $this->make(
            id: 'loan-returned-' . $loan->id . '-' . $this->stamp($loan->returned_at),
            kind: 'loan',
            title: 'Prêts de livres',
            message: 'Le retour de votre livre "' . $title . '" a bien été validé.',
            href: route('loans.index'),
            timestamp: $loan->returned_at
        );
    }

    private function availabilityNotifications(User $user): Collection
    {
        return BookAvailabilityAlert::query()
            ->where('user_id', $user->id)
            ->whereNotNull('notified_at')
            ->with('book:id,title,slug')
            ->latest('notified_at')
            ->limit(2)
            ->get()
            ->map(function (BookAvailabilityAlert $alert): ?array {
                if (!$alert->book || !$alert->notified_at) {
                    return null;
                }

                return $this->make(
                    id: 'availability-' . $alert->id . '-' . $this->stamp($alert->notified_at),
                    kind: 'availability',
                    title: 'Disponibilité des livres',
                    message: 'Le livre physique "' . $alert->book->title . '" est de nouveau disponible.',
                    href: $this->bookUrl($alert->book),
                    timestamp: $alert->notified_at
                );
            })
            ->filter()
            ->values();
    }

    private function storedNotifications(User $user): Collection
    {
        static $hasNotificationsTable = null;
        $hasNotificationsTable ??= Schema::hasTable('notifications');

        if (! $hasNotificationsTable) {
            return collect();
        }

        return $user->notifications()
            ->latest()
            ->limit(6)
            ->get()
            ->map(fn (DatabaseNotification $notification) => $this->mapStoredNotification($notification))
            ->filter()
            ->values();
    }

    private function mapStoredNotification(DatabaseNotification $notification): ?array
    {
        $data = $notification->data;
        if (!is_array($data)) {
            return null;
        }

        $title = trim((string) ($data['title'] ?? ''));
        $message = trim((string) ($data['message'] ?? ''));
        $href = trim((string) ($data['href'] ?? route('settings.edit')));
        $kind = trim((string) ($data['kind'] ?? 'security'));

        if ($title === '' || $message === '') {
            return null;
        }

        return $this->make(
            id: (string) $notification->id,
            kind: $kind,
            title: $title,
            message: $message,
            href: $href,
            timestamp: $notification->created_at ?? now()
        );
    }

    private function orderNotifications(User $user): Collection
    {
        $orders = Order::query()
            ->where('user_id', $user->id)
            ->with(['items.book:id,title,slug'])
            ->orderByDesc('updated_at')
            ->limit(6)
            ->get();

        $notifications = collect();

        $latestPayment = $orders->first(function (Order $order) {
            return in_array($order->status, [OrderStatus::Paid, OrderStatus::Completed, OrderStatus::Failed], true);
        });

        if ($latestPayment) {
            $notifications->push($this->make(
                id: 'payment-' . $latestPayment->id . '-' . $this->stamp($latestPayment->updated_at ?? $latestPayment->placed_at ?? now()),
                kind: 'payment',
                title: 'Abonnements & paiements',
                message: $latestPayment->status === OrderStatus::Failed
                    ? 'Le paiement de ' . $this->money((float) $latestPayment->grand_total, (string) $latestPayment->currency) . ' a rencontré un problème.'
                    : 'Votre paiement de ' . $this->money((float) $latestPayment->grand_total, (string) $latestPayment->currency) . ' a bien été confirmé.',
                href: route('loans.index'),
                timestamp: $latestPayment->updated_at ?? $latestPayment->placed_at ?? now()
            ));
        }

        $latestEbookOrder = $orders->first(function (Order $order) {
            return in_array($order->status, [OrderStatus::Paid, OrderStatus::Completed], true)
                && $order->items->contains(fn ($item) => $item->type === 'digital');
        });

        if ($latestEbookOrder) {
            $ebookItem = $latestEbookOrder->items->first(fn ($item) => $item->type === 'digital');
            $ebookTitle = $ebookItem?->book?->title ?? $ebookItem?->title ?? 'votre ebook';

            $notifications->push($this->make(
                id: 'ebook-' . $latestEbookOrder->id . '-' . $this->stamp($latestEbookOrder->updated_at ?? $latestEbookOrder->placed_at ?? now()),
                kind: 'ebook',
                title: 'Les eBooks',
                message: 'Votre achat de l\'ebook "' . $ebookTitle . '" est disponible dans votre bibliothèque.',
                href: route('loans.index', ['scope' => 'ebooks']),
                timestamp: $latestEbookOrder->updated_at ?? $latestEbookOrder->placed_at ?? now()
            ));
        }

        return $notifications->values();
    }

    private function securityNotifications(User $user): Collection
    {
        $notifications = collect();

        if (session('status') === 'password-updated') {
            $notifications->push($this->make(
                id: 'security-password-' . $user->id . '-' . now()->getTimestamp(),
                kind: 'security',
                title: 'Compte & sécurité',
                message: 'Votre mot de passe a bien été modifié.',
                href: route('settings.edit'),
                timestamp: now()
            ));
        }

        if ($user->email_verified_at) {
            $verifiedAt = $user->email_verified_at instanceof Carbon
                ? $user->email_verified_at
                : Carbon::parse($user->email_verified_at);

            $notifications->push($this->make(
                id: 'security-email-' . $user->id . '-' . $this->stamp($verifiedAt),
                kind: 'security',
                title: 'Compte & sécurité',
                message: 'Votre adresse email a bien été vérifiée.',
                href: route('settings.edit'),
                timestamp: $verifiedAt
            ));
        }

        if (config('session.driver') === 'database' && Schema::hasTable('sessions')) {
            $currentSessionId = request()->session()->getId();
            $recentSession = DB::table('sessions')
                ->where('user_id', $user->id)
                ->where('id', '!=', $currentSessionId)
                ->orderByDesc('last_activity')
                ->first();

            if ($recentSession && !empty($recentSession->last_activity)) {
                $sessionAt = Carbon::createFromTimestamp((int) $recentSession->last_activity);

                $notifications->push($this->make(
                    id: 'security-session-' . $recentSession->id . '-' . $this->stamp($sessionAt),
                    kind: 'security',
                    title: 'Compte & sécurité',
                    message: 'Une nouvelle session a été détectée sur ' . $this->deviceLabel((string) ($recentSession->user_agent ?? '')) . '.',
                    href: route('settings.edit'),
                    timestamp: $sessionAt
                ));
            }
        }

        return $notifications
            ->sortByDesc('sort_at')
            ->take(2)
            ->values();
    }

    private function deviceLabel(string $userAgent): string
    {
        $ua = strtolower($userAgent);

        return match (true) {
            str_contains($ua, 'iphone') => 'iPhone',
            str_contains($ua, 'ipad') => 'iPad',
            str_contains($ua, 'android') => 'Android',
            str_contains($ua, 'windows') => 'Windows',
            str_contains($ua, 'mac os') || str_contains($ua, 'macintosh') => 'macOS',
            str_contains($ua, 'linux') => 'Linux',
            default => 'un autre appareil',
        };
    }

    private function bookUrl(Book $book): string
    {
        $slug = $book->slug ?: Str::slug($book->title);

        return route('books.show', [
            'book' => $book->id,
            'slug' => $slug,
        ]);
    }

    private function money(float $amount, string $currency): string
    {
        $label = strtoupper($currency) === 'XOF' ? 'FCFA' : strtoupper($currency);

        return number_format($amount, 0, ',', ' ') . ' ' . $label;
    }

    private function stamp(Carbon $timestamp): int
    {
        return $timestamp->getTimestamp();
    }

    private function make(
        string $id,
        string $kind,
        string $title,
        string $message,
        string $href,
        Carbon $timestamp
    ): array {
        return [
            'id' => $id,
            'kind' => $kind,
            'title' => $title,
            'message' => $message,
            'href' => $href,
            'timestamp' => $timestamp,
            'sort_at' => $timestamp->getTimestamp(),
        ];
    }
}
