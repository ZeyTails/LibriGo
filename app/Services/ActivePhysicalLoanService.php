<?php

namespace App\Services;

use App\Models\Loan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class ActivePhysicalLoanService
{
    /**
     * IDs des livres physiques en prêt actif (non rendus) pour l'utilisateur courant.
     *
     * @return array<int>
     */
    public function listActiveIds(): array
    {
        $userId = Auth::id();
        if (!$userId) {
            return [];
        }

        $key = "active_physical_loans_user_{$userId}";

        return Cache::remember($key, now()->addMinutes(15), function () use ($userId) {
            return Loan::query()
                ->where('user_id', $userId)
                ->whereNull('returned_at')
                ->pluck('book_id')
                ->filter()
                ->unique()
                ->values()
                ->all();
        });
    }
}
