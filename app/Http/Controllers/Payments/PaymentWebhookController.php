<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Services\Payments\PaymentService;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function __invoke(Request $request, PaymentService $payments, string $provider)
    {
        $providerInstance = $payments->provider($provider);
        $parsed = $providerInstance->handleWebhook($request->all());

        $status = $parsed['status'] ?? 'pending';
        $providerTxnId = $parsed['provider_txn_id'] ?? null;
        $meta = $parsed['meta'] ?? [];

        // Try match order by provider reference or transaction id if present
        $order = Order::where('provider_reference', $providerTxnId)->latest()->first();
        if ($order) {
            // Update last transaction
            PaymentTransaction::create([
                'order_id' => $order->id,
                'provider' => $provider,
                'provider_txn_id' => $providerTxnId,
                'status' => $status,
                'amount' => $order->amount,
                'currency' => $order->currency,
                'meta' => $meta,
            ]);

            if ($status === 'success' || $status === 'paid') {
                $order->update(['status' => 'paid', 'paid_at' => now()]);
            } elseif ($status === 'failed') {
                $order->update(['status' => 'failed']);
            } elseif ($status === 'canceled') {
                $order->update(['status' => 'canceled']);
            }
        }

        return response()->json(['ok' => true]);
    }
}

