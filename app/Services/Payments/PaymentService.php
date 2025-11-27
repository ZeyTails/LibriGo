<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;

class PaymentService
{
    public function createOrderFromCart(string $provider, ?string $phone = null): Order
    {
        $items = session('cart.items', []);
        $amount = 0;
        foreach ($items as $it) {
            $amount += ((int) ($it['unit_price'] ?? 0)) * (int) ($it['quantity'] ?? 0);
        }
        $fees = (int) round($amount * 0.01);
        $total = $amount + $fees;

        return Order::create([
            'user_id' => optional(auth()->user())->id,
            'amount' => $total,
            'currency' => 'XOF',
            'items' => $items,
            'phone' => $phone,
            'provider' => $provider,
            'status' => 'pending',
        ]);
    }

    public function provider(string $name): PaymentProvider
    {
        $name = Str::lower($name);
        return match ($name) {
            'wave' => App::make(\App\Services\Payments\Providers\WaveProvider::class),
            'om', 'orange', 'orange-money' => App::make(\App\Services\Payments\Providers\OrangeMoneyProvider::class),
            'mtn', 'momo' => App::make(\App\Services\Payments\Providers\MtnMomoProvider::class),
            'moov' => App::make(\App\Services\Payments\Providers\MoovMoneyProvider::class),
            default => App::make(\App\Services\Payments\Providers\WaveProvider::class),
        };
    }

    public function initiate(string $providerName, ?string $phone = null): array
    {
        $order = $this->createOrderFromCart($providerName, $phone);
        $provider = $this->provider($providerName);

        $result = $provider->init($order);

        // Save transaction
        PaymentTransaction::create([
            'order_id' => $order->id,
            'provider' => $providerName,
            'provider_txn_id' => $result['reference'] ?? null,
            'status' => 'initiated',
            'amount' => $order->amount,
            'currency' => $order->currency,
            'meta' => Arr::except($result, ['reference']),
        ]);

        // Persist provider ref on order if present
        if (!empty($result['reference'])) {
            $order->update(['provider_reference' => $result['reference']]);
        }

        return [$order, $result];
    }
}

