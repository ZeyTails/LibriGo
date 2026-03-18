<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanRenewalRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'user_id',
        'requested_days',
        'current_due_at',
        'requested_due_at',
        'reason',
        'status',
        'reviewed_by_user_id',
        'reviewed_at',
        'admin_note',
    ];

    protected $casts = [
        'requested_days' => 'integer',
        'current_due_at' => 'datetime',
        'requested_due_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by_user_id');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public static function statusOptions(): array
    {
        return [
            'pending' => 'En attente',
            'approved' => 'Approuvee',
            'rejected' => 'Refusee',
            'cancelled' => 'Annulee',
        ];
    }

    public static function statusLabel(?string $status): string
    {
        return static::statusOptions()[$status ?? ''] ?? (string) $status;
    }

    public static function statusColor(?string $status): string
    {
        return match ($status) {
            'approved' => 'success',
            'rejected' => 'danger',
            'cancelled' => 'gray',
            default => 'warning',
        };
    }
}
