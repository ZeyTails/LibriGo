<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Component;

class CartBadge extends Component
{
    public int $count = 0;
    public float $grandTotal = 0.0;

    protected $listeners = [
        'cart-refresh' => 'refresh',
        'cart-updated' => 'refresh',
    ];

    public function mount(CartService $cart): void
    {
        $this->sync($cart->get());
    }

    public function refresh(): void
    {
        $this->sync(app(CartService::class)->get());
    }

    private function sync(array $cart): void
    {
        $this->count = (int) ($cart['count'] ?? 0);
        $this->grandTotal = (float) ($cart['totals']['grand_total'] ?? 0);
    }

    public function render()
    {
        return view('livewire.cart-badge');
    }
}
