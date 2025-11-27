<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'amount', 'currency', 'items', 'phone',
        'provider', 'status', 'provider_reference', 'meta', 'paid_at'
    ];

    protected $casts = [
        'items' => 'array',
        'meta' => 'array',
        'paid_at' => 'datetime',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }
}

