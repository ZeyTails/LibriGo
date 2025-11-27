<?php

namespace App\Services\Payments\Providers;

use App\Models\Order;
use App\Services\Payments\PaymentProvider;

class OrangeMoneyProvider implements PaymentProvider
{
    public function init(Order $order): array
    {
        $reference = 'OM-' . $order->id . '-' . time();
        $returnUrl = url(route('checkout.return', ['provider' => 'om', 'status' => 'success', 'ref' => $reference], false));
        return [
            'reference' => $reference,
            'redirect_url' => $returnUrl,
        ];
    }

    public function handleWebhook(array $payload): array
    {
        $status = $payload['status'] ?? 'pending';
        $ref = $payload['ref'] ?? null;
        return [
            'status' => $status,
            'provider_txn_id' => $ref,
            'meta' => $payload,
        ];
    }
}

