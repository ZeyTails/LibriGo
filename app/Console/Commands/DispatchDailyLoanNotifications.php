<?php

namespace App\Console\Commands;

use App\Enums\LoanStatus;
use App\Models\Loan;
use App\Notifications\LoanReminderNotification;
use Illuminate\Console\Command;

class DispatchDailyLoanNotifications extends Command
{
    protected $signature = 'librigo:dispatch-daily-loan-notifications';

    protected $description = 'Envoie les rappels quotidiens des prêts physiques et notifie les retards.';

    public function handle(): int
    {
        $dueSoonCount = $this->dispatchDueSoonReminders();
        $overdueCount = $this->dispatchOverdueNotifications();

        $this->info("Rappels envoyés : {$dueSoonCount} avant échéance, {$overdueCount} en retard.");

        return self::SUCCESS;
    }

    private function dispatchDueSoonReminders(): int
    {
        $sent = 0;
        $today = now()->startOfDay();
        $maxDueDate = $today->copy()->addDays(2)->endOfDay();

        Loan::query()
            ->with(['user', 'book'])
            ->whereNull('returned_at')
            ->whereNotNull('due_at')
            ->whereNull('due_soon_reminded_at')
            ->whereBetween('due_at', [$today, $maxDueDate])
            ->whereNotIn('status', [
                LoanStatus::Returned->value,
                LoanStatus::Cancelled->value,
                LoanStatus::Lost->value,
                LoanStatus::Overdue->value,
            ])
            ->chunkById(100, function ($loans) use (&$sent, $today) {
                foreach ($loans as $loan) {
                    if (!$loan->user) {
                        continue;
                    }

                    $daysLeft = $today->diffInDays($loan->due_at->copy()->startOfDay(), false);

                    $loan->user->notify(LoanReminderNotification::dueSoon($loan, $daysLeft));

                    $loan->forceFill([
                        'due_soon_reminded_at' => now(),
                    ])->save();

                    $sent++;
                }
            });

        return $sent;
    }

    private function dispatchOverdueNotifications(): int
    {
        $sent = 0;
        $today = now()->startOfDay();

        Loan::query()
            ->with(['user', 'book'])
            ->whereNull('returned_at')
            ->whereNotNull('due_at')
            ->where('due_at', '<', $today)
            ->whereNotIn('status', [
                LoanStatus::Returned->value,
                LoanStatus::Cancelled->value,
                LoanStatus::Lost->value,
            ])
            ->chunkById(100, function ($loans) use (&$sent, $today) {
                foreach ($loans as $loan) {
                    $lateDays = max(1, $loan->due_at->copy()->startOfDay()->diffInDays($today));

                    $loan->forceFill([
                        'status' => LoanStatus::Overdue,
                        'late_days' => $lateDays,
                        'late_fee' => $lateDays * 200,
                    ])->save();

                    if (!$loan->user || $loan->overdue_notified_at) {
                        continue;
                    }

                    $loan->user->notify(LoanReminderNotification::overdue($loan, $lateDays));

                    $loan->forceFill([
                        'overdue_notified_at' => now(),
                    ])->save();

                    $sent++;
                }
            });

        return $sent;
    }
}
