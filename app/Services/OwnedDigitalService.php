<?php

namespace App\Services;

use App\Models\OrderItem;
use App\Enums\OrderStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class OwnedDigitalService
{
    /**
     * Retourne la liste des IDs de livres numériques déjà achetés par l'utilisateur.
     * Résultat mis en cache pour la session courante.
     *
     * @return array<int>
     */
    public function listOwnedIds(): array
    {
        $userId = Auth::id();
        if (!$userId) {
            return [];
        }

        $key = "owned_digital_ids_user_{$userId}";

        return Cache::remember($key, now()->addMinutes(15), function () use ($userId) {
            return OrderItem::query()
                ->where('type', 'digital')
                ->whereHas('order', function ($q) use ($userId) {
                    $q->where('user_id', $userId)
                        ->whereNotIn('status', [OrderStatus::Cancelled, OrderStatus::Failed]);
                })
                ->pluck('book_id')
                ->filter()
                ->unique()
                ->values()
                ->all();
        });
    }
}
