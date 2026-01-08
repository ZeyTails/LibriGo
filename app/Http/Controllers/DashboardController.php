<?php

namespace App\Http\Controllers;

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
                ];
            });

        // Ebooks achetés (items digitaux)
        $ebooks = OrderItem::query()
            ->where('type', 'digital')
            ->whereHas('order', fn ($q) => $q->where('user_id', $userId))
            ->with(['order', 'book.digital'])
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
                    'cover' => $book->cover,
                    'slug' => $book->slug ?? \Illuminate\Support\Str::slug($book->title),
                ];
            });

        // Emprunts passés (rendus)
        $pastLoans = Loan::query()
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
                    'cover' => $loan->book?->cover ?? null,
                    'borrowed_at' => $loan->starts_at ?? $loan->created_at,
                    'pickup_at' => $loan->pickup_at,
                    'returned_at' => $loan->returned_at,
                    'on_time' => (bool) $loan->returned_on_time,
                    'penalty' => $penalty,
                    'type' => 'physical',
                    'default_days' => $durationDays,
                ];
            });

        return view('dashboard', compact('stats', 'period', 'loans', 'ebooks', 'recommendations', 'pastLoans'));
    }
}
