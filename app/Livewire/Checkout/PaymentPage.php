<?php

namespace App\Livewire\Checkout;

use Livewire\Component;

class PaymentPage extends Component
{
    public string $method = '';
    public string $phone = '';
    public string $prefix = '';
    public array $prefixes = [];

    public function mount(): void
    {
        // Default to Wave selected so the prefix/number area is visible de suite
        if ($this->method === '') {
            $this->method = 'wave';
        }
        $this->setPrefixesForMethod($this->method);
        if ($this->prefix === '' && !empty($this->prefixes)) {
            $this->prefix = $this->prefixes[0];
        }
    }

    public function render()
    {
        $items = session('cart.items', []);
        $days = 0; $subtotal = 0;
        foreach ($items as $it) {
            $days += (int) ($it['quantity'] ?? 0);
            $subtotal += (int) ($it['unit_price'] ?? 0);
        }
        $books = is_array($items) ? count($items) : 0;
        $fees = (int) round($subtotal * 0.01);
        $total = $subtotal + $fees;
        return view('livewire.checkout.payment-page', compact('items', 'days', 'books', 'subtotal', 'fees', 'total'))
            ->layout('layouts.app');
    }

    public function updatedMethod($value): void
    {
        $this->setPrefixesForMethod($value);
    }

    private function setPrefixesForMethod(?string $method): void
    {
        $map = [
            'wave' => ['01','05','07'],
            'om' => ['07'],
            'mtn' => ['05'],
            'moov' => ['01'],
            'cash' => [],
        ];
        $m = strtolower((string) $method);
        $this->prefixes = $map[$m] ?? [];
        if (!in_array($this->prefix, $this->prefixes, true)) {
            $this->prefix = $this->prefixes[0] ?? '';
        }
    }

    public function pay()
    {
        $rules = [
            'method' => ['required', 'string'],
            'phone' => ['nullable', 'string'],
        ];
        if (!empty($this->prefixes)) {
            $rules['prefix'] = ['required', 'in:'.implode(',', $this->prefixes)];
        }
        $this->validate($rules, [], [
            'method' => 'moyen de paiement',
            'phone' => 'tÃ©lÃ©phone',
            'prefix' => 'prÃ©fixe',
        ]);

        $svc = app(\App\Services\Payments\PaymentService::class);
        $digits = preg_replace('/\D+/', '', (string) $this->phone);
        $fullPhone = ($this->prefix ? $this->prefix : '').$digits;
        [$order, $result] = $svc->initiate($this->method, $fullPhone ?: null);

        if (!empty($result['redirect_url'])) {
            return redirect()->away($result['redirect_url']);
        }
        if (!empty($result['instructions'])) {
            session()->flash('status', is_string($result['instructions']) ? $result['instructions'] : 'Suivez les instructions affichÃ©es.');
            return null;
        }
        session()->flash('status', 'Paiement initiÃ©.');
        return null;
    }

    public function remove(int $bookId): void
    {
        $items = session('cart.items', []);
        if (isset($items[$bookId])) {
            unset($items[$bookId]);

            $count = 0; $total = 0;
            foreach ($items as $it) {
                $count += (int) ($it['quantity'] ?? 0);
                $total += (int) ($it['unit_price'] ?? 0);
            }

            session([
                'cart.items' => $items,
                'cart.count' => $count,
                'cart.amount' => $total,
            ]);

            // Notifier l'en-tÃªte pour mettre Ã  jour le badge
            $this->dispatch('cart-updated', count: $count, amount: $total, items: array_values($items));
            session()->flash('status', 'Article retirÃ© du panier.');
        }
    }

    public function increment(int $bookId): void
    {
        $items = session('cart.items', []);
        if (isset($items[$bookId])) {
            $items[$bookId]['quantity'] = (int) ($items[$bookId]['quantity'] ?? 0) + 1;
            $this->recalcAndDispatch($items);
        }
    }

    public function decrement(int $bookId): void
    {
        $items = session('cart.items', []);
        if (isset($items[$bookId])) {
            $current = (int) ($items[$bookId]['quantity'] ?? 0);
            $q = max(1, $current - 1);
            $items[$bookId]['quantity'] = $q > 0 ? $q : 1;
            $this->recalcAndDispatch($items);
        }
    }

    private function recalcAndDispatch(array $items): void
    {
        $total = 0;
        foreach ($items as $it) {
            $total += (int) ($it['unit_price'] ?? 0);
        }
        session([
            'cart.items' => $items,
            'cart.count' => is_array($items) ? count($items) : 0,
            'cart.amount' => $total,
        ]);
        $this->dispatch('cart-updated', count: (is_array($items) ? count($items) : 0), amount: $total, items: array_values($items));
    }
}


