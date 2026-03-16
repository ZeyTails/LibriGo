<?php

namespace App\Livewire;

use App\Enums\LoanStatus;
use App\Models\Loan;
use App\Models\OrderItem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class LoansIndex extends Component
{
    use WithPagination;

    public string $scope = 'all';
    public string $range = 'week';
    public string $from = '';
    public string $to = '';

    protected $paginationTheme = 'tailwind';

    protected $queryString = [
        'scope' => ['except' => 'all'],
        'range' => ['except' => 'week'],
        'from' => ['except' => ''],
        'to' => ['except' => ''],
    ];

    public function mount(): void
    {
        if (($this->from !== '' || $this->to !== '') && $this->range !== 'custom') {
            $this->range = 'custom';
        }
    }

    public function paginationView()
    {
        return 'livewire::loans-pagination';
    }

    public function setScope(string $scope): void
    {
        $this->scope = $scope;
        $this->resetAllPages();
    }

    public function updatedScope(): void
    {
        $this->resetAllPages();
    }

    public function updatedRange(string $value): void
    {
        if ($value !== 'custom') {
            $this->from = '';
            $this->to = '';
        }
        $this->resetAllPages();
    }

    public function applyFilters(): void
    {
        $this->resetAllPages();
    }

    private function resetAllPages(): void
    {
        $this->resetPage();
        $this->resetPage('current_page');
        $this->resetPage('ebook_page');
    }

    private function resolveDateRange(): array
    {
        $from = $this->from ? Carbon::parse($this->from)->startOfDay() : null;
        $to = $this->to ? Carbon::parse($this->to)->endOfDay() : null;

        if (! $from && ! $to && $this->range !== 'custom') {
            [$from, $to] = match ($this->range) {
                'month' => [now()->startOfMonth(), now()->endOfMonth()],
                'year' => [now()->startOfYear(), now()->endOfYear()],
                'all' => [null, null],
                default => [now()->startOfWeek(), now()->endOfWeek()],
            };
        }

        return [$from, $to];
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
            default => 'text-[#282773]',
        };
    }

    public function render()
    {
        $userId = Auth::id();
        [$fromDate, $toDate] = $this->resolveDateRange();

        $showPastLoans = in_array($this->scope, ['all', 'livres'], true);
        $showCurrentLoans = in_array($this->scope, ['all', 'en-cours'], true);
        $showOwnedEbooks = in_array($this->scope, ['all', 'ebooks'], true);

        $loans = Loan::query()
            ->with(['book', 'book.digital', 'book.physical', 'review', 'order.items'])
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->when($showPastLoans, fn ($q) => $q->whereNotNull('returned_at'))
            ->when(! $showPastLoans, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($this->scope === 'livres', function ($q) {
                $q->where(function ($sub) {
                    $sub->whereHas('book.physical')->orWhereDoesntHave('book.digital');
                });
            })
            ->when($fromDate, fn ($q) => $q->whereDate('created_at', '>=', $fromDate))
            ->when($toDate, fn ($q) => $q->whereDate('created_at', '<=', $toDate))
            ->paginate(10)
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
                    'receipt' => $this->buildLoanReceipt($loan),
                    'penalty_receipt' => $this->buildPenaltyReceipt($loan, $penalty),
                ];
            });

        $currentLoans = Loan::query()
            ->with(['book', 'book.digital', 'book.physical', 'order.items'])
            ->where('user_id', $userId)
            ->whereNull('returned_at')
            ->orderByDesc('created_at')
            ->when(! $showCurrentLoans, fn ($q) => $q->whereRaw('1 = 0'))
            ->paginate(10, ['*'], 'current_page')
            ->through(function (Loan $loan) {
                $borrowedAt = $loan->starts_at ?? $loan->created_at;
                $dueAt = $loan->due_at;
                $daysLeft = null;
                $baseDate = $loan->pickup_at ?? $loan->starts_at;
                if ($baseDate && $dueAt) {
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
                    'pickup_at' => $loan->pickup_at,
                    'due_at' => $dueAt,
                    'days_left' => $daysLeft,
                    'status_label' => $statusLabel,
                    'status_color' => $statusColor,
                    'can_extend' => $daysLeft !== null && $daysLeft > 3 && $loan->status !== LoanStatus::Overdue,
                    'receipt' => $this->buildLoanReceipt($loan),
                ];
            });

        $ownedEbooks = OrderItem::query()
            ->where('type', 'digital')
            ->whereHas('order', fn ($q) => $q->where('user_id', $userId))
            ->with(['order.items', 'book.digital', 'book.category'])
            ->orderByDesc('created_at')
            ->when(! $showOwnedEbooks, fn ($q) => $q->whereRaw('1 = 0'))
            ->paginate(10, ['*'], 'ebook_page')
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
                    'receipt' => $this->buildOrderItemReceipt($item),
                ];
            });

        return view('loans.index', [
            'loans' => $loans,
            'currentLoans' => $currentLoans,
            'ownedEbooks' => $ownedEbooks,
            'scope' => $this->scope,
            'range' => $this->range,
            'from' => $this->from,
            'to' => $this->to,
        ])->layout('layouts.app', [
            'showNavigation' => false,
            'showFooter' => false,
            'fullWidthHeader' => true,
        ]);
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
            'status_label' => $this->buildStatusLabel($loan, $loan->returned_at),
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
                $days = $isPhysical ? max(3, (int) ($item->days ?? 3)) . ' jours' : 'Illimité';

                return [
                    'title' => (string) ($item->title ?? '—'),
                    'author' => (string) ($item->author ?? 'Auteur inconnu'),
                    'type' => $isPhysical ? 'Papier' : 'Ebook',
                    'borrowed_at' => optional($issuedAt)->format('d/m/Y') ?: '—',
                    'days' => $days,
                    'price_per_day' => $isPhysical ? (float) ($item->price_per_day ?? 0) : null,
                    'discount_label' => $discountRate > 0 ? '-' . (int) round($discountRate * 100) . '%' : '-',
                    'line_total' => (float) ($item->line_total ?? 0),
                    'return_label' => $isPhysical
                        ? optional($loan->due_at)->format('d/m/Y') ?: '—'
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
        $issuedAt = $loan->returned_at;
        $bookTitle = $loan->book?->title ?? '—';
        $bookAuthor = $loan->book?->author ?? 'Auteur inconnu';

        return [
            'title' => 'Reçu de pénalité',
            'reference' => 'PEN-' . now()->format('Ymd') . '-' . str_pad((string) $loan->id, 6, '0', STR_PAD_LEFT),
            'issued_at' => optional($issuedAt)->format('d/m/Y H:i'),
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
                'title' => $bookTitle,
                'author' => $bookAuthor,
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
