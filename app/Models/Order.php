<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reference',
        'status',
        'payment_method',
        'phone_prefix',
        'phone_number',
        'coupon_id',
        'coupon_code',
        'subtotal',
        'coupon_discount',
        'fee',
        'grand_total',
        'fee_rate',
        'currency',
        'placed_at',
    ];

    protected $casts = [
        'placed_at' => 'datetime',
        'status' => OrderStatus::class,
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public static function makeReference(): string
    {
        // LOAN-YYYYMMDD-XXXXXX (unique par jour)
        return 'LOAN-' . now()->format('Ymd') . '-' . str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }
}
