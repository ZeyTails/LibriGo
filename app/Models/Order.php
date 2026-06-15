<?php

namespace App\Models;

use App\Casts\OrderStatusCast;
use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Builder;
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
        'status' => OrderStatusCast::class,
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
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

    public function scopeWithStatus(Builder $query, OrderStatus | string $status): Builder
    {
        return $query->whereIn('status', OrderStatus::databaseValues($status));
    }

    public function scopeWithStatuses(Builder $query, array $statuses): Builder
    {
        return $query->whereIn('status', OrderStatus::databaseValues($statuses));
    }

    public function scopeWithoutStatuses(Builder $query, array $statuses): Builder
    {
        return $query->whereNotIn('status', OrderStatus::databaseValues($statuses));
    }

    public static function paymentMethodOptions(): array
    {
        return [
            'wave' => 'Wave',
            'orange' => 'Orange Money',
            'mtn' => 'MTN Money',
            'moov' => 'Moov Money',
            'physical' => 'Paiement physique',
            'penalty' => 'Penalite',
            'standard' => 'Standard (legacy)',
            'mobile_money' => 'Mobile Money (legacy)',
            'cash' => 'Especes (legacy)',
        ];
    }

    public static function paymentMethodLabel(?string $method): string
    {
        return static::paymentMethodOptions()[$method ?? ''] ?? (string) $method;
    }

    public static function defaultPhonePrefix(?string $method): ?string
    {
        return match (strtolower((string) $method)) {
            'orange' => '07',
            'mtn' => '05',
            'moov' => '01',
            'wave' => '07',
            default => null,
        };
    }
}
