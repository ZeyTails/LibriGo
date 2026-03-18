<?php

namespace App\Filament\Widgets;

use App\Enums\LoanStatus;
use App\Enums\OrderStatus;
use App\Filament\Widgets\Concerns\HandlesWidgetQueries;
use App\Models\Loan;
use App\Models\Order;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OperationsOverviewWidget extends StatsOverviewWidget
{
    use HandlesWidgetQueries;

    protected static ?int $sort = 2;

    protected ?string $heading = 'Operations';

    protected ?string $description = 'Circulation des livres et commandes';

    protected function getStats(): array
    {
        $metrics = $this->safely(function (): array {
            $activeLoans = Loan::query()->withStatus(LoanStatus::Active)->count();
            $reservedLoans = Loan::query()->withStatus(LoanStatus::Reserved)->count();
            $overdueLoans = Loan::query()->withStatus(LoanStatus::Overdue)->count();
            $lateFees = (float) Loan::sum('late_fee');
            $openOrders = Order::query()->withStatuses([
                OrderStatus::Pending->value,
                OrderStatus::AwaitingPayment->value,
            ])->count();
            $validatedOrders = Order::query()->withStatuses([
                OrderStatus::Paid->value,
                OrderStatus::Completed->value,
            ])->count();
            $validatedRevenue = (float) Order::query()->withStatuses([
                OrderStatus::Paid->value,
                OrderStatus::Completed->value,
            ])->sum('grand_total');

            return compact(
                'activeLoans',
                'reservedLoans',
                'overdueLoans',
                'lateFees',
                'openOrders',
                'validatedOrders',
                'validatedRevenue',
            );
        }, [
            'activeLoans' => 0,
            'reservedLoans' => 0,
            'overdueLoans' => 0,
            'lateFees' => 0.0,
            'openOrders' => 0,
            'validatedOrders' => 0,
            'validatedRevenue' => 0.0,
        ]);

        return [
            Stat::make('Emprunts actifs', $this->formatNumber($metrics['activeLoans']))
                ->description($this->formatNumber($metrics['reservedLoans']) . ' reserves')
                ->icon(Heroicon::OutlinedArchiveBox)
                ->color('primary'),
            Stat::make('Retards', $this->formatNumber($metrics['overdueLoans']))
                ->description($this->formatNumber($metrics['lateFees']) . ' XOF de penalites')
                ->icon(Heroicon::OutlinedBellAlert)
                ->color('danger'),
            Stat::make('Commandes ouvertes', $this->formatNumber($metrics['openOrders']))
                ->description($this->formatNumber($metrics['validatedOrders']) . ' validees')
                ->icon(Heroicon::OutlinedShoppingCart)
                ->color('warning'),
            Stat::make('CA valide', $this->formatNumber($metrics['validatedRevenue']) . ' XOF')
                ->description($this->formatNumber($metrics['validatedOrders']) . ' commandes payees')
                ->icon(Heroicon::OutlinedTicket)
                ->color('success'),
        ];
    }
}
