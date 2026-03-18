<?php

namespace App\Casts;

use App\Enums\LoanStatus;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class LoanStatusCast implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?LoanStatus
    {
        return LoanStatus::normalize($value);
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        return LoanStatus::normalize($value)?->value ?? (filled($value) ? (string) $value : null);
    }
}
