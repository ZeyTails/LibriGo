<?php

namespace App\Http\Controllers;

use App\Enums\LoanStatus;
use App\Models\Loan;
use App\Models\OrderItem;
use App\Models\ReadingProgress;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord avec les statistiques clés.
    */
    public function __invoke()
    {
        $userId = Auth::id();
        $period = request()->string('period', 'week')->value();
        $startDate = match ($period) {
            'month' => now()->startOfMonth(),
            'year' => now()->startOfYear(),
            'all' => null,
            default => now()->startOfWeek(), // semaine par défaut
        };

        // Pages lues sur les ebooks (approche simple : on borne par page_count si présent)
        $pagesRead = ReadingProgress::query()
            ->where('user_id', $userId)
            ->when($startDate, fn ($q) => $q->where('last_read_at', '>=', $startDate))
            ->get()
            ->sum(function ($row) {
                $current = (int) ($row->current_page ?? 0);
                $total = (int) ($row->page_count ?? 0);
                if ($total > 0) {
                    return min(max($current, 0), $total);
                }
                return max($current, 0);
            });

        // Emprunts physiques
        $totalLoans = Loan::where('user_id', $userId)
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate))
            ->count();

        $returned = Loan::where('user_id', $userId)
            ->whereNotNull('returned_at')
            ->when($startDate, fn ($q) => $q->where('returned_at', '>=', $startDate))
            ->count();

        $returnedLate = Loan::where('user_id', $userId)
            ->whereNotNull('returned_at')
            ->where('returned_on_time', false)
            ->when($startDate, fn ($q) => $q->where('returned_at', '>=', $startDate))
            ->count();

        $stats = [
            [
                'label' => 'Pages de Ebooks lues',
                'value' => $pagesRead,
                'icon' => 'book-open',
            ],
            [
                'label' => 'Livres empruntés',
                'value' => $totalLoans,
                'icon' => 'archive',
            ],
            [
                'label' => 'Livre rendu',
                'value' => $returned,
                'icon' => 'book-check',
            ],
            [
                'label' => 'Livre rendu en retard',
                'value' => $returnedLate,
                'icon' => 'hourglass',
            ],
        ];

        // Prêts en cours (les plus récents)
        $loans = Loan::query()
            ->with(['book', 'order.items', 'renewalRequests'])
            ->where('user_id', $userId)
            ->whereNull('returned_at')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(function ($loan) {
                // On ne décompte qu'après retrait/livraison
                $baseDate = $loan->pickup_at ?? $loan->starts_at;
                $due = $loan->due_at;
                $daysLeft = null;
                if ($baseDate && $due) {
                    $daysLeft = (int) now()->startOfDay()->diffInDays($due->copy()->startOfDay(), false);
                }
                $latestRenewalRequest = $loan->renewalRequests->sortByDesc('created_at')->first();
                $hasPendingRenewal = $loan->renewalRequests->contains(fn ($request) => $request->status === 'pending');
                $loanStatus = LoanStatus::normalize($loan->status);
                $canRequestRenewal = $daysLeft !== null
                    && $daysLeft > 3
                    && ! $hasPendingRenewal
                    && in_array($loanStatus, [LoanStatus::Reserved, LoanStatus::Active], true);

                return [
                    'id' => $loan->id,
                    'book_title' => $loan->book?->title ?? '—',
                    'book_id' => $loan->book_id,
                    'book_slug' => $loan->book?->slug ?? null,
                    'started_at' => $loan->starts_at ?? $loan->created_at,
                    'pickup_at' => $loan->pickup_at,
                    'days_left' => $daysLeft,
                    'status' => $loan->status?->value ?? null,
                    'order_id' => $loan->order_id,
                    'due_at' => $loan->due_at,
                    'can_request_renewal' => $canRequestRenewal,
                    'renewal_request' => $latestRenewalRequest ? [
                        'status' => $latestRenewalRequest->status,
                        'label' => match ($latestRenewalRequest->status) {
                            'approved' => 'Prolongation approuvee',
                            'rejected' => 'Prolongation refusee',
                            'cancelled' => 'Prolongation annulee',
                            default => 'Demande en attente',
                        },
                        'requested_days' => $latestRenewalRequest->requested_days,
                    ] : null,
                    'receipt' => $this->buildLoanReceipt($loan),
                ];
            });

        // Ebooks achetés (items digitaux)
        $ebooks = OrderItem::query()
            ->where('type', 'digital')
            ->whereHas('order', fn ($q) => $q->where('user_id', $userId))
            ->with(['order.items', 'book.digital'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                $book = $item->book;
                $digital = $book?->digital;
                $canRead = $book && $digital && ! empty($digital->file_path);
                return [
                    'id' => $item->id,
                    'book_title' => $item->title ?? '—',
                    'book_id' => $item->book_id,
                    'book_slug' => $item->book?->slug ?? \Illuminate\Support\Str::slug($item->title ?? ''),
                    'purchased_at' => $item->order?->placed_at ?? $item->created_at,
                    'price' => $item->line_total ?? 0,
                    'is_subscription' => ($item->line_total ?? 0) <= 0,
                    'can_read' => $canRead,
                    'receipt' => $this->buildOrderItemReceipt($item),
                ];
            });

        // Recommandations simples (top notés)
        $recommendations = Book::query()
            ->orderByDesc('avg_rating')
            ->orderByDesc('ratings_count')
            ->limit(12)
            ->get()
            ->map(function ($book) {
                return [
                    'id' => $book->id,
                    'title' => $book->title ?? '—',
                    'author' => $book->author ?? '',
                    'rating' => $book->avg_rating ?? 0,
                    'year' => optional($book->publication_date)->format('Y'),
                    'category' => $book->category?->name ?? '',
                    'cover' => $this->coverUrl($book->cover),
                    'slug' => $book->slug ?? \Illuminate\Support\Str::slug($book->title),
                ];
            });

        // Emprunts passés (rendus)
        $pastLoans = Loan::query()
            ->with(['book', 'order.items'])
            ->where('user_id', $userId)
            ->whereNotNull('returned_at')
            ->orderByDesc('returned_at')
            ->limit(5)
            ->get()
            ->map(function ($loan) {
                $penalty = ($loan->late_days ?? 0) > 0 ? ($loan->late_days * 200) : 0;
                $borrowedAt = $loan->starts_at ?? $loan->created_at;
                $dueAt = $loan->due_at;
                $durationDays = 7;
                if ($borrowedAt && $dueAt) {
                    $durationDays = max(3, $borrowedAt->diffInDays($dueAt) ?: 3);
                }

                return [
                    'id' => $loan->id,
                    'book_id' => $loan->book_id,
                    'book_slug' => $loan->book?->slug ?? Str::slug($loan->book?->title ?? ''),
                    'book_title' => $loan->book?->title ?? '—',
                    'book_author' => $loan->book?->author ?? '',
                    'cover' => $this->coverUrl($loan->book?->cover),
                    'borrowed_at' => $loan->starts_at ?? $loan->created_at,
                    'pickup_at' => $loan->pickup_at,
                    'returned_at' => $loan->returned_at,
                    'on_time' => (bool) $loan->returned_on_time,
                    'penalty' => $penalty,
                    'type' => 'physical',
                    'default_days' => $durationDays,
                    'receipt' => $this->buildLoanReceipt($loan),
                    'penalty_receipt' => $this->buildPenaltyReceipt($loan, $penalty),
                ];
            });

        return view('dashboard', compact('stats', 'period', 'loans', 'ebooks', 'recommendations', 'pastLoans'));
    }

    private function coverUrl(?string $coverSrc): ?string
    {
        if (! $coverSrc) {
            return null;
        }

        if (Str::startsWith($coverSrc, ['http://', 'https://'])) {
            return $coverSrc;
        }

        if (Str::startsWith($coverSrc, ['/', 'storage/'])) {
            return asset(ltrim($coverSrc, '/'));
        }

        return asset('storage/' . ltrim($coverSrc, '/'));
    }

    private function buildLoanReceipt(Loan $loan): ?array
    {
        if (! $loan->order) {
            return null;
        }

        $issuedAt = $loan->order->placed_at ?? $loan->created_at;
        $items = $loan->order->items;
        $hasPhysicalItems = $items->contains(fn (OrderItem $item) => ($item->type ?? 'digital') === 'physical');
        $hasDigitalItems = $items->contains(fn (OrderItem $item) => ($item->type ?? 'digital') === 'digital');

        return [
            'title' => 'Reçu d\'emprunt',
            'reference' => $loan->order->reference ?: ('LOAN-' . now()->format('Ymd') . '-' . str_pad((string) $loan->id, 6, '0', STR_PAD_LEFT)),
            'issued_at' => optional($issuedAt)->format('d/m/Y H:i'),
            'status_label' => $loan->returned_at
                ? ($loan->returned_on_time ? 'Rendu à temps' : 'En retard')
                : 'En cours',
            'payment_method' => (string) ($loan->order->payment_method ?: 'standard'),
            'currency' => (string) ($loan->order->currency ?: 'XOF'),
            'subtotal' => (float) ($loan->order->subtotal ?? 0),
            'fee' => (float) ($loan->order->fee ?? 0),
            'total' => (float) ($loan->order->grand_total ?? 0),
            'coupon_discount' => (float) ($loan->order->coupon_discount ?? 0),
            'borrowed_at' => optional($loan->starts_at ?? $loan->created_at)->format('d/m/Y'),
            'pickup_at' => optional($loan->pickup_at)->format('d/m/Y') ?: '—',
            'due_at' => optional($loan->due_at)->format('d/m/Y') ?: '—',
            'returned_at' => optional($loan->returned_at)->format('d/m/Y') ?: '—',
            'conditions' => collect([
                $hasPhysicalItems ? 'Les retards entraînent une pénalité de 200 FCFA / jour.' : null,
                $hasDigitalItems ? 'Les ebooks achetés restent accessibles depuis votre bibliothèque sans limite de temps.' : null,
            ])->filter()->values()->all(),
            'items' => $items->map(function (OrderItem $item) use ($loan, $issuedAt) {
                $isPhysical = ($item->type ?? 'digital') === 'physical';
                $discountRate = (float) ($item->discount_rate ?? 0);

                return [
                    'title' => (string) ($item->title ?? '—'),
                    'author' => (string) ($item->author ?? 'Auteur inconnu'),
                    'type' => $isPhysical ? 'Papier' : 'Ebook',
                    'borrowed_at' => optional($issuedAt)->format('d/m/Y') ?: '—',
                    'days' => $isPhysical ? max(3, (int) ($item->days ?? 3)) . ' jours' : 'Illimité',
                    'price_per_day' => $isPhysical ? (float) ($item->price_per_day ?? 0) : null,
                    'discount_label' => $discountRate > 0 ? '-' . (int) round($discountRate * 100) . '%' : '-',
                    'line_total' => (float) ($item->line_total ?? 0),
                    'return_label' => $isPhysical
                        ? (optional($loan->due_at)->format('d/m/Y') ?: '—')
                        : 'Illimité',
                ];
            })->values()->all(),
        ];
    }

    private function buildOrderItemReceipt(OrderItem $item): ?array
    {
        if (! $item->order) {
            return null;
        }

        $issuedAt = $item->order->placed_at ?? $item->created_at;
        $items = $item->order->items;
        $hasPhysicalItems = $items->contains(fn (OrderItem $orderItem) => ($orderItem->type ?? 'digital') === 'physical');
        $hasDigitalItems = $items->contains(fn (OrderItem $orderItem) => ($orderItem->type ?? 'digital') === 'digital');

        return [
            'title' => 'Reçu d\'achat',
            'reference' => $item->order->reference ?: ('ORDER-' . now()->format('Ymd') . '-' . str_pad((string) $item->id, 6, '0', STR_PAD_LEFT)),
            'issued_at' => optional($issuedAt)->format('d/m/Y H:i'),
            'status_label' => 'Paiement confirmé',
            'payment_method' => (string) ($item->order->payment_method ?: 'standard'),
            'currency' => (string) ($item->order->currency ?: 'XOF'),
            'subtotal' => (float) ($item->order->subtotal ?? 0),
            'fee' => (float) ($item->order->fee ?? 0),
            'total' => (float) ($item->order->grand_total ?? 0),
            'coupon_discount' => (float) ($item->order->coupon_discount ?? 0),
            'borrowed_at' => optional($issuedAt)->format('d/m/Y') ?: '—',
            'pickup_at' => '—',
            'due_at' => 'Accès illimité',
            'returned_at' => '—',
            'conditions' => collect([
                $hasPhysicalItems ? 'Les retards entraînent une pénalité de 200 FCFA / jour.' : null,
                $hasDigitalItems ? 'Les ebooks achetés restent accessibles depuis votre bibliothèque sans limite de temps.' : null,
            ])->filter()->values()->all(),
            'items' => $items->map(function (OrderItem $orderItem) use ($issuedAt) {
                $isPhysical = ($orderItem->type ?? 'digital') === 'physical';
                $discountRate = (float) ($orderItem->discount_rate ?? 0);

                return [
                    'title' => (string) ($orderItem->title ?? '—'),
                    'author' => (string) ($orderItem->author ?? 'Auteur inconnu'),
                    'type' => $isPhysical ? 'Papier' : 'Ebook',
                    'borrowed_at' => optional($issuedAt)->format('d/m/Y') ?: '—',
                    'days' => $isPhysical ? max(3, (int) ($orderItem->days ?? 3)) . ' jours' : 'Illimité',
                    'price_per_day' => $isPhysical ? (float) ($orderItem->price_per_day ?? 0) : null,
                    'discount_label' => $discountRate > 0 ? '-' . (int) round($discountRate * 100) . '%' : '-',
                    'line_total' => (float) ($orderItem->line_total ?? 0),
                    'return_label' => $isPhysical ? 'Voir date de retour' : 'Illimité',
                ];
            })->values()->all(),
        ];
    }

    private function buildPenaltyReceipt(Loan $loan, int|float $penalty): ?array
    {
        if ($penalty <= 0 || ! $loan->returned_at || $loan->returned_on_time) {
            return null;
        }

        $lateDays = max(1, (int) ($loan->late_days ?? 0));

        return [
            'title' => 'Reçu de pénalité',
            'reference' => 'PEN-' . now()->format('Ymd') . '-' . str_pad((string) $loan->id, 6, '0', STR_PAD_LEFT),
            'issued_at' => optional($loan->returned_at)->format('d/m/Y H:i'),
            'status_label' => 'Retard constaté',
            'payment_method' => 'penalty',
            'currency' => 'XOF',
            'subtotal' => (float) $penalty,
            'fee' => 0,
            'total' => (float) $penalty,
            'coupon_discount' => 0,
            'borrowed_at' => optional($loan->starts_at ?? $loan->created_at)->format('d/m/Y') ?: '—',
            'pickup_at' => optional($loan->pickup_at)->format('d/m/Y') ?: '—',
            'due_at' => optional($loan->due_at)->format('d/m/Y') ?: '—',
            'returned_at' => optional($loan->returned_at)->format('d/m/Y') ?: '—',
            'conditions' => [
                'Les pénalités de retard sont calculées à 200 FCFA / jour.',
                'Cette pénalité doit être régularisée avant un nouvel emprunt physique.',
            ],
            'footer_text' => 'Présentez ce reçu pour régulariser votre pénalité de retard.',
            'items' => [[
                'title' => (string) ($loan->book?->title ?? '—'),
                'author' => (string) ($loan->book?->author ?? 'Auteur inconnu'),
                'type' => 'Papier',
                'borrowed_at' => optional($loan->returned_at)->format('d/m/Y') ?: '—',
                'days' => $lateDays . ' jour' . ($lateDays > 1 ? 's' : '') . ' de retard',
                'price_per_day' => 200,
                'discount_label' => '-',
                'line_total' => (float) $penalty,
                'return_label' => optional($loan->returned_at)->format('d/m/Y') ?: '—',
            ]],
        ];
    }
}
