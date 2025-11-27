<?php

namespace App\Services\Payments;

use App\Models\Order;

interface PaymentProvider
{
    /**
     * Initialize a payment with the PSP.
     * Return array with keys: redirect_url? (string), instructions? (string|array), reference (string)
     */
    public function init(Order $order): array;

    /** Validate incoming webhook payload, return [status, provider_txn_id, meta] */
    public function handleWebhook(array $payload): array;
}

