<?php

namespace App\Filament\Widgets\Concerns;

use Throwable;

trait HandlesWidgetQueries
{
    protected function safely(callable $callback, mixed $fallback): mixed
    {
        try {
            return $callback();
        } catch (Throwable) {
            return $fallback;
        }
    }

    protected function formatNumber(int | float $value, int $decimals = 0): string
    {
        return number_format($value, $decimals, '.', ' ');
    }
}
