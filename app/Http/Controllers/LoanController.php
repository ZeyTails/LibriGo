<?php

namespace App\Http\Controllers;

use App\Enums\LoanStatus;
use App\Models\Loan;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LoanController extends Controller
{
    /**
     * Page "Mes prêts" avec filtres et pagination.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        $scope = $request->string('scope', 'all')->value();
        $range = $request->string('range', 'week')->value();
        $fromInput = $request->input('from');
        $toInput = $request->input('to');

        $from = $fromInput ? Carbon::parse($fromInput)->startOfDay() : null;
        $to = $toInput ? Carbon::parse($toInput)->endOfDay() : null;

        if (! $from && ! $to) {
            [$from, $to] = match ($range) {
                'month' => [now()->startOfMonth(), now()->endOfMonth()],
                'year' => [now()->startOfYear(), now()->endOfYear()],
                'all' => [null, null],
                default => [now()->startOfWeek(), now()->endOfWeek()],
            };
        }

        $query = Loan::query()
            ->with(['book', 'book.digital', 'book.physical', 'review'])
            ->where('user_id', $userId)
            ->orderByDesc('created_at');

        // Par défaut on affiche les emprunts passés (rendus)
        if ($scope === 'en-cours') {
            $query->whereNull('returned_at');
        } else {
            $query->whereNotNull('returned_at');
        }

        // Filtres principaux (onglets)
        if ($scope === 'livres') {
            $query->where(function ($q) {
                $q->whereHas('book.physical')->orWhereDoesntHave('book.digital');
            });
        }

        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }

        $loans = $query
            ->paginate(10)
            ->withQueryString()
            ->through(function (Loan $loan) {
                $borrowedAt = $loan->starts_at ?? $loan->created_at;
                $returnedAt = $loan->returned_at;
                $dueAt = $loan->due_at;
                $penalty = $loan->late_fee ?? (($loan->late_days ?? 0) * 200);
                $durationDays = 7;
                $daysLeft = null;

                if ($borrowedAt && $dueAt) {
                    $durationDays = max(3, $borrowedAt->diffInDays($dueAt) ?: 3);
                    $daysLeft = (int) now()->startOfDay()->diffInDays($dueAt->copy()->startOfDay(), false);
                }

                $statusLabel = $this->buildStatusLabel($loan, $returnedAt);
                $statusColor = $this->statusColor($statusLabel);

                return [
                    'id' => $loan->id,
                    'book_id' => $loan->book_id,
                    'book_slug' => $loan->book?->slug ?? Str::slug($loan->book?->title ?? ''),
                    'book_title' => $loan->book?->title ?? '—',
                    'book_author' => $loan->book?->author ?? '',
                    'cover' => $loan->book?->cover ?? null,
                    'borrowed_at' => $borrowedAt,
                    'returned_at' => $returnedAt,
                    'pickup_at' => $loan->pickup_at,
                    'due_at' => $dueAt,
                    'days_left' => $daysLeft,
                    'status_label' => $statusLabel,
                    'status_color' => $statusColor,
                    'penalty' => $penalty,
                    'review_note' => $loan->review?->rating,
                    'type' => $loan->book?->digital ? 'ebook' : 'livre',
                    'default_days' => $durationDays,
                    'on_time' => (bool) $loan->returned_on_time,
                    'can_extend' => $daysLeft !== null && $daysLeft > 3 && $loan->status !== LoanStatus::Overdue,
                ];
            });

        // Prêts en cours (pour la section ajoutée)
        $currentLoans = Loan::query()
            ->with(['book', 'book.digital', 'book.physical'])
            ->where('user_id', $userId)
            ->whereNull('returned_at')
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'current_page')
            ->withQueryString()
            ->through(function (Loan $loan) {
                $borrowedAt = $loan->starts_at ?? $loan->created_at;
                $dueAt = $loan->due_at;
                $daysLeft = null;
                if ($borrowedAt && $dueAt) {
                    $daysLeft = (int) now()->startOfDay()->diffInDays($dueAt->copy()->startOfDay(), false);
                }
                $statusLabel = $this->buildStatusLabel($loan, null);
                $statusColor = $this->statusColor($statusLabel);

                return [
                    'id' => $loan->id,
                    'book_id' => $loan->book_id,
                    'book_slug' => $loan->book?->slug ?? Str::slug($loan->book?->title ?? ''),
                    'book_title' => $loan->book?->title ?? '—',
                    'book_author' => $loan->book?->author ?? '',
                    'cover' => $loan->book?->cover ?? null,
                    'borrowed_at' => $borrowedAt,
                    'due_at' => $dueAt,
                    'days_left' => $daysLeft,
                    'status_label' => $statusLabel,
                    'status_color' => $statusColor,
                    'can_extend' => $daysLeft !== null && $daysLeft > 3 && $loan->status !== LoanStatus::Overdue,
                ];
            });

        // Ebooks possédés (achats digitaux)
        $ownedEbooks = OrderItem::query()
            ->where('type', 'digital')
            ->whereHas('order', fn ($q) => $q->where('user_id', $userId))
            ->with(['order', 'book.digital', 'book.category'])
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'ebook_page')
            ->withQueryString()
            ->through(function (OrderItem $item) {
                $book = $item->book;
                $digital = $book?->digital;
                $canRead = $book && $digital && ! empty($digital->file_path);

                return [
                    'id' => $item->id,
                    'book_id' => $item->book_id,
                    'book_slug' => $book?->slug ?? Str::slug($item->title ?? ''),
                    'title' => $item->title ?? $book?->title ?? '—',
                    'author' => $item->author ?? $book?->author ?? '',
                    'category' => $book?->category?->name ?? '',
                    'year' => optional($book?->publication_date)->format('Y') ?? ($item->year ?? ''),
                    'cover' => $item->cover ?? $book?->cover,
                    'purchased_at' => $item->order?->placed_at ?? $item->created_at,
                    'price' => $item->line_total ?? 0,
                    'is_subscription' => ($item->line_total ?? 0) <= 0,
                    'file_format' => $digital?->file_format,
                    'file_size' => $digital?->file_size_mb,
                    'licence' => $digital?->licence?->value ?? null,
                    'can_read' => $canRead,
                ];
            });

        return view('loans.index', [
            'loans' => $loans,
            'currentLoans' => $currentLoans,
            'ownedEbooks' => $ownedEbooks,
            'scope' => $scope,
            'range' => $range,
            'from' => $from,
            'to' => $to,
        ]);
    }

    private function buildStatusLabel(Loan $loan, ?Carbon $returnedAt): string
    {
        if ($returnedAt) {
            return $loan->returned_on_time ? 'Rendu à temps' : 'En retard';
        }

        return match ($loan->status) {
            LoanStatus::Overdue => 'En retard',
            LoanStatus::Active => 'En cours',
            LoanStatus::Reserved => 'Réservé',
            LoanStatus::Cancelled => 'Annulé',
            default => 'En attente',
        };
    }

    private function statusColor(string $label): string
    {
        return match ($label) {
            'Rendu à temps' => 'text-[#1abc9c]',
            'En retard' => 'text-[#e74c3c]',
            default => 'text-[#282773]'
        };
    }
}
