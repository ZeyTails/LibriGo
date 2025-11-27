<?php
namespace App\Livewire\Cart;

use Illuminate\Support\Str;
use App\Models\Book;
use Livewire\Component;

class CartPage extends Component
{
    public array $items = [];
    public float $feesRate = 0.01; // 1%
    public ?string $coupon = null;
    public int $discount = 0;

    public function mount(): void
    {
        $sessionItems = session('cart.items', []);
        $this->items = array_values($sessionItems);
        $this->discount = (int) session('cart.discount', 0);
        $this->coupon = session('cart.coupon_code');
    }

    public function render()
    {
        return view('livewire.cart.cart-page')
            ->layout('layouts.app');
    }

    // Computed-like helpers
    public function getCountProperty(): int
    {
        $c = 0;
        foreach ($this->items as $it) {
            $c += (int) ($it['quantity'] ?? 0);
        }
        return $c;
    }

    public function getSubtotalProperty(): int
    {
        $s = 0;
        foreach ($this->items as $it) {
            $s += (int) ($it['unit_price'] ?? 0);
        }
        return $s;
    }

    public function getFeesProperty(): int
    {
        return (int) round($this->subtotal * $this->feesRate);
    }

    public function getTotalProperty(): int
    {
        return max(0, $this->subtotal + $this->fees - (int) $this->discount);
    }

    // Actions
    public function inc(int $bookId): void
    {
        $idx = $this->findIndexById($bookId);
        if ($idx === null) return;
        $this->items[$idx]['quantity'] = (int) ($this->items[$idx]['quantity'] ?? 0) + 1;
        $this->persist();
    }

    public function dec(int $bookId): void
    {
        $idx = $this->findIndexById($bookId);
        if ($idx === null) return;
        $q = max(0, (int) $this->items[$idx]['quantity'] - 1);
        if ($q === 0) {
            array_splice($this->items, $idx, 1);
        } else {
            $this->items[$idx]['quantity'] = $q;
        }
        $this->persist();
    }

    public function updateQty(int $bookId, $qty): void
    {
        $q = max(0, (int) $qty);
        $idx = $this->findIndexById($bookId);
        if ($idx === null) return;
        if ($q === 0) {
            array_splice($this->items, $idx, 1);
        } else {
            $this->items[$idx]['quantity'] = $q;
        }
        $this->persist();
    }

    public function remove(int $bookId): void
    {
        $idx = $this->findIndexById($bookId);
        if ($idx === null) return;
        array_splice($this->items, $idx, 1);
        $this->persist();
    }

    public function clear(): void
    {
        $this->items = [];
        $this->persist();
    }

    public function applyCoupon(): void
    {
        $code = trim((string) $this->coupon);
        if ($code !== '') {
            if (Str::upper($code) === 'LIBRIGO10') {
                $this->discount = (int) round($this->subtotal * 0.10);
                session()->flash('status', 'Code appliqué: -10%');
            } else {
                $this->discount = 0;
                session()->flash('status', 'Code invalide.');
            }
        }
        $this->persist(false);
    }

    public function proceedToPayment()
    {
        if ($this->count <= 0) return;
        return $this->redirect(route('checkout.payment'), navigate: true);
    }

    private function persist(bool $flash = true): void
    {
        $countDays = 0; $total = 0; $map = [];
        foreach ($this->items as $it) {
            $countDays += (int) ($it['quantity'] ?? 0);
            $total += (int) ($it['unit_price'] ?? 0);
            if (isset($it['id'])) { $map[(int) $it['id']] = $it; }
        }
        $books = count($map);
        session([
            'cart.items' => $map,
            'cart.count' => $books,
            'cart.amount' => $total,
        ]);
        try { session()->save(); } catch (\Throwable $e) { /* ignore */ }
        if ($flash) {
            session()->flash('status', 'Panier mis à jour.');
        }
    }

    private function findIndexById(int $id): ?int
    {
        foreach ($this->items as $i => $it) {
            if ((int) ($it['id'] ?? 0) === $id) return $i;
        }
        return null;
    }

    public function getSuggestionsProperty()
    {
        return Book::query()
            ->orderByDesc('avg_rating')
            ->orderByDesc('ratings_count')
            ->limit(6)
            ->get(['id','title','author','cover','price','discount_price','avg_rating','publication_date']);
    }
}


