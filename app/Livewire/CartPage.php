<?php

namespace App\Livewire;

use App\Enums\LoanStatus;
use App\Enums\OrderStatus;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PhysicalBook;
use App\Services\CartService;
use App\Services\CouponService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CartPage extends Component
{
    public array $cart = [];
    public string $paymentMethod = 'wave';
    public string $phonePrefix = '';
    public string $phoneNumber = '';
    public string $couponCode = '';
    public int $step = 1;
    public array $recommendationIds = [];
    public string $recommendationsKey = '';
    public ?int $lastOrderId = null;
    protected ?Collection $recommendationCache = null;

    protected $listeners = [
        'cart-updated' => 'hydrateCart',
        'cart-refresh' => 'hydrateCart',
    ];

    public function mount(CartService $cartService): void
    {
        $this->cart = $cartService->get();
        $this->paymentMethod = $this->normalizePaymentMethod($this->cart['payment_method'] ?? 'wave');
        $this->couponCode = (string) ($this->cart['coupon']['code'] ?? '');
        $this->setDefaultPrefix($this->paymentMethod);
        $this->step = $this->resolveStep((int) request()->query('step', 1));
        $this->recommendationsKey = $this->cartSignature();
        $this->storeRecommendations($this->buildRecommendations());
    }

    public function goToStep(int $step): void
    {
        $this->step = $this->resolveStep($step);
    }

    public function updatedPaymentMethod(string $value): void
    {
        $value = $this->normalizePaymentMethod($value);
        $this->paymentMethod = $value;
        $this->setDefaultPrefix($value);
        $this->resetErrorBag(['phonePrefix', 'phoneNumber']);
        $this->phoneNumber = '';
        $this->cart = app(CartService::class)->setPaymentMethod($value);
        $this->step = $this->resolveStep($this->step);
    }

    public function incrementDays(string $rowId): void
    {
        $item = $this->cart['items'][$rowId] ?? null;
        if (!$this->isPhysicalItem($item)) {
            return;
        }

        $current = $this->normalizePhysicalDays((int) ($item['days'] ?? 3));
        $next = $this->stepUpDays($current);
        $this->updateDays($rowId, $next);
    }

    public function decrementDays(string $rowId): void
    {
        $item = $this->cart['items'][$rowId] ?? null;
        if (!$this->isPhysicalItem($item)) {
            return;
        }

        $current = $this->normalizePhysicalDays((int) ($item['days'] ?? 3));
        $next = $this->stepDownDays($current);
        $this->updateDays($rowId, $next);
    }

    public function updateDays(string $rowId, int $days): void
    {
        $cart = app(CartService::class)->updateDays($rowId, $days);
        $this->cart = $cart;
        $this->dispatch('cart-updated');
    }

    public function remove(string $rowId): void
    {
        $cart = app(CartService::class)->remove($rowId);
        $this->cart = $cart;

        if (empty($cart['items'])) {
            $this->step = 1;
            $this->dispatch('cart-updated');
            return;
        }

        $this->step = $this->resolveStep($this->step);
        $this->dispatch('cart-updated');
    }

    public function hydrateCart(): void
    {
        $cart = app(CartService::class)->get();
        $this->cart = $cart;
        $this->couponCode = (string) ($cart['coupon']['code'] ?? '');
        $this->paymentMethod = $this->normalizePaymentMethod($cart['payment_method'] ?? $this->paymentMethod);
        $this->setDefaultPrefix($this->paymentMethod);
        $this->step = $this->resolveStep($this->step);
        $this->maybeRefreshRecommendations();
    }

    public function applyCoupon(): void
    {
        $code = strtoupper(trim($this->couponCode));
        if ($code === '') {
            $this->addError('couponCode', 'Veuillez saisir un code promo.');
            return;
        }

        try {
            $this->cart = app(CartService::class)->applyCoupon($code);
            $this->couponCode = (string) ($this->cart['coupon']['code'] ?? $code);
            $this->resetErrorBag('couponCode');
            $this->dispatch('cart-updated');
        } catch (\RuntimeException $e) {
            $this->addError('couponCode', $e->getMessage());
        }
    }

    public function removeCoupon(): void
    {
        $this->cart = app(CartService::class)->removeCoupon();
        $this->couponCode = '';
        $this->resetErrorBag('couponCode');
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        return view('livewire.cart-page', [
            'recommendations' => $this->recommendationsCollection(),
            'cartBooks' => $this->cartBooksMap(),
            'lastOrder' => $this->lastOrderId
                ? Order::query()->with('items')->find($this->lastOrderId)
                : null,
        ]);
    }

    public function placeOrder(): void
    {
        if (!Auth::check()) {
            $this->redirect(route('login'), navigate: true);
            return;
        }

        $cart = app(CartService::class)->get();
        if (empty($cart['items'])) {
            return;
        }

        $method = $this->normalizePaymentMethod($this->paymentMethod);
        $this->paymentMethod = $method;
        $needsPhone = $method !== 'physical';
        if ($needsPhone) {
            $this->validate([
                'phonePrefix' => ['required', 'regex:/^[0-9]{2,3}$/'],
                'phoneNumber' => ['required', 'regex:/^[0-9]{8}$/'],
            ]);
        }

        $reference = Order::makeReference();
        while (Order::query()->where('reference', $reference)->exists()) {
            $reference = Order::makeReference();
        }

        $order = null;

        try {
            DB::transaction(function () use ($cart, $method, $needsPhone, $reference, &$order) {
                $status = $method === 'physical'
                    ? OrderStatus::AwaitingPayment
                    : OrderStatus::Paid;

                $order = Order::query()->create([
                    'user_id' => Auth::id(),
                    'reference' => $reference,
                    'status' => $status,
                    'payment_method' => $method,
                    'phone_prefix' => $needsPhone ? $this->phonePrefix : null,
                    'phone_number' => $needsPhone ? $this->phoneNumber : null,
                    'coupon_id' => $cart['coupon']['id'] ?? null,
                    'coupon_code' => $cart['coupon']['code'] ?? null,
                    'subtotal' => (float) ($cart['totals']['subtotal'] ?? 0),
                    'coupon_discount' => (float) ($cart['totals']['discount'] ?? 0),
                    'fee' => (float) ($cart['totals']['fee'] ?? 0),
                    'grand_total' => (float) ($cart['totals']['grand_total'] ?? 0),
                    'fee_rate' => (float) ($cart['totals']['fee_rate'] ?? 0),
                    'currency' => 'XOF',
                    'placed_at' => now(),
                ]);

                app(CouponService::class)->consumeForOrder($order, $cart, Auth::id());

                foreach ($cart['items'] as $item) {
                    if (($item['type'] ?? '') === 'physical' && !empty($item['book_id'])) {
                        $physical = PhysicalBook::query()
                            ->where('book_id', $item['book_id'])
                            ->lockForUpdate()
                            ->first();
                        if (!$physical || $physical->copies_available <= 0) {
                            throw new \RuntimeException('Stock insuffisant pour un livre physique.');
                        }
                        $physical->decrement('copies_available');
                    }

                    $orderItem = OrderItem::query()->create([
                        'order_id' => $order->id,
                        'book_id' => $item['book_id'] ?? null,
                        'type' => $item['type'] ?? 'digital',
                        'days' => (int) ($item['days'] ?? 0),
                        'unit_price' => $item['unit_price'] ?? null,
                        'price_per_day' => $item['price_per_day'] ?? null,
                        'discount_rate' => (float) ($item['discount_rate'] ?? 0),
                        'line_total' => (float) ($item['total'] ?? 0),
                        'title' => $item['title'] ?? null,
                        'author' => $item['author'] ?? null,
                        'year' => $item['year'] ?? null,
                        'cover' => $item['cover'] ?? null,
                    ]);

                    // Créer un emprunt pour les livres physiques
                    if (($item['type'] ?? '') === 'physical' && !empty($item['book_id'])) {
                        $days = max(3, (int) ($item['days'] ?? 3));
                        Loan::query()->create([
                            'user_id' => Auth::id(),
                            'book_id' => $item['book_id'],
                            'order_id' => $order->id,
                            'status' => LoanStatus::Reserved,
                            'due_at' => Date::now()->addDays($days),
                            'returned_on_time' => false,
                            'late_days' => 0,
                            'late_fee' => 0,
                        ]);
                    }
                }
            });
        } catch (\RuntimeException $e) {
            $this->dispatch('notify', type: 'error', message: $e->getMessage());
            return;
        }

        if (!$order) {
            return;
        }

        app(CartService::class)->clear();
        $this->cart = app(CartService::class)->get();
        $this->lastOrderId = $order->id;
        $this->step = 3;
    }

    protected function buildRecommendations(): Collection
    {
        $items = collect($this->cart['items'] ?? []);
        $limit = 8;
        $recommendations = collect();

        $cartBookIds = $items->pluck('book_id')->filter()->unique()->values();
        $exclude = $cartBookIds->all();

        $genreIds = collect();
        $categoryIds = collect();

        if ($cartBookIds->isNotEmpty()) {
            $cartMeta = Book::query()
                ->whereIn('id', $cartBookIds)
                ->select(['id', 'genre_id', 'category_id'])
                ->get();
            $genreIds = $cartMeta->pluck('genre_id')->filter()->unique()->values();
            $categoryIds = $cartMeta->pluck('category_id')->filter()->unique()->values();
        }

        if ($genreIds->isNotEmpty()) {
            $chunk = $this->fetchBooks($exclude, $limit - $recommendations->count(), function (Builder $query) use ($genreIds) {
                $query->whereIn('genre_id', $genreIds);
            });
            $recommendations = $recommendations->concat($chunk);
            $exclude = array_merge($exclude, $chunk->pluck('id')->all());
        }

        if ($recommendations->count() < $limit && $categoryIds->isNotEmpty()) {
            $chunk = $this->fetchBooks($exclude, $limit - $recommendations->count(), function (Builder $query) use ($categoryIds) {
                $query->whereIn('category_id', $categoryIds);
            });
            $recommendations = $recommendations->concat($chunk);
            $exclude = array_merge($exclude, $chunk->pluck('id')->all());
        }

        if ($recommendations->count() < $limit) {
            $chunk = $this->fetchBooks($exclude, $limit - $recommendations->count());
            $recommendations = $recommendations->concat($chunk);
        }

        return $recommendations;
    }

    protected function fetchBooks(array $excludeIds, int $limit, ?callable $constraint = null): Collection
    {
        if ($limit <= 0) {
            return collect();
        }

        $query = Book::query()
            ->with(['digital'])
            ->when(!empty($excludeIds), fn (Builder $q) => $q->whereNotIn('id', $excludeIds))
            ->inRandomOrder()
            ->limit($limit);

        if ($constraint) {
            $constraint($query);
        }

        return $query->get();
    }

    protected function maybeRefreshRecommendations(): void
    {
        $signature = $this->cartSignature();
        if ($signature === $this->recommendationsKey) {
            return;
        }

        $this->recommendationsKey = $signature;
        $this->storeRecommendations($this->buildRecommendations());
    }

    protected function cartSignature(): string
    {
        $items = collect($this->cart['items'] ?? [])
            ->map(fn ($row) => (($row['type'] ?? '') . '-' . ($row['book_id'] ?? '')))
            ->filter()
            ->sort()
            ->values()
            ->implode('|');

        return md5($items);
    }

    protected function storeRecommendations(Collection $collection): void
    {
        $this->recommendationIds = $collection->pluck('id')->all();
        $this->recommendationCache = $collection;
    }

    protected function recommendationsCollection(): Collection
    {
        if ($this->recommendationCache instanceof Collection) {
            return $this->recommendationCache;
        }

        if (empty($this->recommendationIds)) {
            return collect();
        }

        $books = Book::query()
            ->with(['digital'])
            ->whereIn('id', $this->recommendationIds)
            ->get()
            ->keyBy('id');

        $ordered = collect($this->recommendationIds)
            ->map(fn ($id) => $books->get($id))
            ->filter();

        $this->recommendationCache = $ordered;

        return $ordered;
    }

    protected function normalizePaymentMethod(string $method): string
    {
        $allowed = ['wave', 'orange', 'mtn', 'moov', 'physical'];
        $method = strtolower($method);

        return in_array($method, $allowed, true) ? $method : 'wave';
    }

    protected function hasCartItems(): bool
    {
        return !empty($this->cart['items']);
    }

    protected function resolveStep(?int $step = null): int
    {
        $value = max(1, min(3, (int) ($step ?? $this->step ?? 1)));
        $hasItems = $this->hasCartItems();

        if (!$hasItems && !$this->lastOrderId) {
            return 1;
        }

        if ($value === 2 && !$hasItems) {
            return 1;
        }

        if ($value === 3 && !$this->lastOrderId) {
            return $hasItems ? 2 : 1;
        }

        return $value;
    }

    protected function setDefaultPrefix(string $method): void
    {
        $value = strtolower($method);
        if ($value === 'orange') {
            $this->phonePrefix = '07';
            return;
        }
        if ($value === 'mtn') {
            $this->phonePrefix = '05';
            return;
        }
        if ($value === 'moov') {
            $this->phonePrefix = '01';
            return;
        }
        if ($value === 'wave') {
            $this->phonePrefix = $this->phonePrefix ?: '07';
            return;
        }
        $this->phonePrefix = '';
    }

    protected function cartBooksMap(): Collection
    {
        $ids = collect($this->cart['items'] ?? [])
            ->pluck('book_id')
            ->filter()
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return collect();
        }

        return Book::query()
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');
    }

    protected function isPhysicalItem(?array $item): bool
    {
        return is_array($item) && (($item['type'] ?? '') === 'physical');
    }

    protected function normalizePhysicalDays(int $days): int
    {
        return max(3, $days);
    }

    protected function stepUpDays(int $days): int
    {
        $days = $this->normalizePhysicalDays($days);
        if ($days < 14) {
            return $days + 1;
        }
        $candidate = $days + 7;
        return $candidate === 28 ? 30 : $candidate;
    }

    protected function stepDownDays(int $days): int
    {
        $days = $this->normalizePhysicalDays($days);
        if ($days <= 3) {
            return 3;
        }
        if ($days > 30) {
            return $days - 7;
        }
        if ($days === 30) {
            return 21;
        }
        if ($days > 14) {
            return $days - 7;
        }

        return max(3, $days - 1);
    }
}
