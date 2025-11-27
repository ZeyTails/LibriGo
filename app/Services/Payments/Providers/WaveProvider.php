<?php

namespace App\Services\Payments\Providers;

use App\Models\Order;
use App\Services\Payments\PaymentProvider;

class WaveProvider implements PaymentProvider
{
    public function init(Order $order): array
    {
        // Placeholder: Replace with Wave official API calls.
        // For now we mimic a redirect to a return URL with success.
        $reference = 'WAV-' . $order->id . '-' . time();
        $returnUrl = url(route('checkout.return', ['provider' => 'wave', 'status' => 'success', 'ref' => $reference], false));
        return [
            'reference' => $reference,
            'redirect_url' => $returnUrl,
        ];
    }

    public function handleWebhook(array $payload): array
    {
        // Parse real payload when wired. Here accept status parameter.
        $status = $payload['status'] ?? 'pending';
        $ref = $payload['ref'] ?? null;
        return [
            'status' => $status,
            'provider_txn_id' => $ref,
            'meta' => $payload,
        ];
    }
}

