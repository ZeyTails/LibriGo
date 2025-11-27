<?php

namespace App\Livewire\Cart;

use App\Models\Book;
use Livewire\Component;

class CartToggle extends Component
{
    public int $bookId;
    public bool $inCart = false;
    public bool $fullWidth = false;

    public function mount(int $bookId, bool $fullWidth = false): void
    {
        $this->bookId = $bookId;
        $this->fullWidth = $fullWidth;
        $this->syncInCart();
    }

    public function render()
    {
        return view('livewire.cart.cart-toggle');
    }

    public function toggle(): void
    {
        $items = session('cart.items', []);

        if ($this->inCart) {
            unset($items[$this->bookId]);
            $this->persist($items);
            $this->inCart = false;
            return;
        }

        $book = Book::find($this->bookId);
        if (!$book) return;
        $unitPrice = (int) ($book->discount_price ?? $book->price ?? 0);

        $items[$book->id] = [
            'id' => $book->id,
            'title' => $book->title,
            'author' => $book->author,
            'cover' => $book->cover,
            'year' => optional($book->publication_date)->format('Y'),
            'unit_price' => $unitPrice,
            'quantity' => 1,
        ];

        $this->persist($items);
        $this->inCart = true;
    }

    private function syncInCart(): void
    {
        $map = session('cart.items', []);
        $this->inCart = isset($map[$this->bookId]);
    }

    private function persist(array $items): void
    {
        $countDays = 0; $total = 0;
        foreach ($items as $it) {
            $countDays += (int) ($it['quantity'] ?? 0);
            $total += (int) ($it['unit_price'] ?? 0);
        }
        $books = is_array($items) ? count($items) : 0;
        session([
            'cart.items' => $items,
            'cart.count' => $books,
            'cart.amount' => $total,
        ]);
        try { session()->save(); } catch (\Throwable $e) { /* ignore */ }
        $this->dispatch('cart-updated', count: $books, amount: $total, items: array_values($items))
            ->toBrowser();
    }
}


