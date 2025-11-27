<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentReturnController extends Controller
{
    public function __invoke(Request $request, string $provider)
    {
        $status = $request->query('status', 'pending');
        $ref = $request->query('ref');

        $order = Order::where('provider_reference', $ref)->latest()->first();
        if ($order) {
            if ($status === 'success') {
                $order->update(['status' => 'paid', 'paid_at' => now()]);
                // Clear cart on successful payment
                session()->forget(['cart.items', 'cart.count', 'cart.amount']);
            } elseif ($status === 'canceled') {
                $order->update(['status' => 'canceled']);
            } elseif ($status === 'failed') {
                $order->update(['status' => 'failed']);
            }
        }

        return redirect()->to('/paiement')->with('status', 'Retour de paiement: ' . $status);
    }
}

