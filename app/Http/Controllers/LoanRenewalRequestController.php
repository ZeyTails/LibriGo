<?php

namespace App\Http\Controllers;

use App\Enums\LoanStatus;
use App\Models\Loan;
use App\Models\LoanRenewalRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanRenewalRequestController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $payload = $request->validate([
            'loan_id' => ['required', 'integer', 'exists:loans,id'],
            'requested_days' => ['required', 'integer', 'min:1', 'max:30'],
            'reason' => ['required', 'string', 'max:1500'],
        ], [], [
            'loan_id' => 'emprunt',
            'requested_days' => 'nombre de jours',
            'reason' => 'motif',
        ]);

        $loan = Loan::query()
            ->whereKey($payload['loan_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $loanStatus = LoanStatus::normalize($loan->status);
        $daysLeft = $loan->due_at
            ? (int) now()->startOfDay()->diffInDays($loan->due_at->copy()->startOfDay(), false)
            : null;

        if (! in_array($loanStatus, [LoanStatus::Reserved, LoanStatus::Active], true) || ! filled($loan->due_at)) {
            return back()
                ->withInput()
                ->withErrors(['loan_id' => 'Cet emprunt ne peut pas etre prolonge pour le moment.']);
        }

        if ($daysLeft === null || $daysLeft <= 3) {
            return back()
                ->withInput()
                ->withErrors(['loan_id' => 'La prolongation doit etre demandee plus de 3 jours avant l\'echeance.']);
        }

        if ($loan->renewalRequests()->where('status', 'pending')->exists()) {
            return back()
                ->withInput()
                ->withErrors(['loan_id' => 'Une demande de prolongation est deja en attente pour cet emprunt.']);
        }

        LoanRenewalRequest::query()->create([
            'loan_id' => $loan->id,
            'user_id' => Auth::id(),
            'requested_days' => (int) $payload['requested_days'],
            'current_due_at' => $loan->due_at,
            'requested_due_at' => $loan->due_at?->copy()->addDays((int) $payload['requested_days']),
            'reason' => trim((string) $payload['reason']),
            'status' => 'pending',
        ]);

        $loan->update([
            'renewal_requested_at' => now(),
        ]);

        return back()->with('renewal_request_success', 'Votre demande de prolongation a bien ete envoyee.');
    }
}
