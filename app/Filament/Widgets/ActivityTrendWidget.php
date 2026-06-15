<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\HandlesWidgetQueries;
use App\Models\Loan;
use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Collection;

class ActivityTrendWidget extends ChartWidget
{
    use HandlesWidgetQueries;

    protected static ?int $sort = 4;

    protected ?string $heading = 'Activite recente';

    protected ?string $description = 'Commandes et emprunts sur les 6 derniers mois';

    protected int | string | array $columnSpan = 'full';

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $months = collect(range(5, 0))
            ->map(fn (int $offset) => now()->copy()->startOfMonth()->subMonths($offset));

        $labels = $months
            ->map(fn ($month) => $month->format('m/Y'))
            ->all();

        return $this->safely(function () use ($months, $labels): array {
            $start = $months->first()->copy();

            $orders = Order::query()
                ->where(function ($query) use ($start): void {
                    $query->where('created_at', '>=', $start)
                        ->orWhere('placed_at', '>=', $start);
                })
                ->get(['created_at', 'placed_at']);

            $loans = Loan::query()
                ->where(function ($query) use ($start): void {
                    $query->where('created_at', '>=', $start)
                        ->orWhere('starts_at', '>=', $start);
                })
                ->get(['created_at', 'starts_at']);

            $ordersByMonth = $orders
                ->map(fn (Order $order) => ($order->placed_at ?? $order->created_at)?->copy()->startOfMonth()->format('Y-m'))
                ->filter()
                ->countBy();

            $loansByMonth = $loans
                ->map(fn (Loan $loan) => ($loan->starts_at ?? $loan->created_at)?->copy()->startOfMonth()->format('Y-m'))
                ->filter()
                ->countBy();

            return [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Commandes',
                        'data' => $this->buildMonthlySeries($months, $ordersByMonth),
                        'borderColor' => '#d97706',
                        'backgroundColor' => 'rgba(217, 119, 6, 0.12)',
                        'tension' => 0.35,
                    ],
                    [
                        'label' => 'Emprunts',
                        'data' => $this->buildMonthlySeries($months, $loansByMonth),
                        'borderColor' => '#0f766e',
                        'backgroundColor' => 'rgba(15, 118, 110, 0.12)',
                        'tension' => 0.35,
                    ],
                ],
            ];
        }, [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Commandes',
                    'data' => array_fill(0, count($labels), 0),
                ],
                [
                    'label' => 'Emprunts',
                    'data' => array_fill(0, count($labels), 0),
                ],
            ],
        ]);
    }

    protected function getOptions(): ?array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }

    protected function buildMonthlySeries(Collection $months, Collection $counts): array
    {
        return $months
            ->map(fn ($month) => (int) ($counts[$month->format('Y-m')] ?? 0))
            ->all();
    }
}
