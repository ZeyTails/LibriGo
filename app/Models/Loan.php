<?php

namespace App\Models;

use App\Casts\LoanStatusCast;
use App\Enums\LoanStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'order_id',
        'review_id',
        'status',
        'starts_at',
        'pickup_at',
        'due_at',
        'due_soon_reminded_at',
        'overdue_notified_at',
        'returned_at',
        'returned_on_time',
        'late_days',
        'late_fee',
        'renewal_requested_at',
        'renewals_count',
        'delivery_method',
        'pickup_location',
        'contact_name',
    ];

    protected $casts = [
        'status' => LoanStatusCast::class,
        'starts_at' => 'datetime',
        'pickup_at' => 'datetime',
        'due_at' => 'datetime',
        'due_soon_reminded_at' => 'datetime',
        'overdue_notified_at' => 'datetime',
        'returned_at' => 'datetime',
        'renewal_requested_at' => 'datetime',
        'returned_on_time' => 'boolean',
        'late_days' => 'integer',
        'late_fee' => 'integer',
        'renewals_count' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function review()
    {
        return $this->belongsTo(BookReview::class, 'review_id');
    }

    public function renewalRequests()
    {
        return $this->hasMany(LoanRenewalRequest::class)->latest();
    }

    public function scopeWithStatus(Builder $query, LoanStatus | string $status): Builder
    {
        return $query->whereIn('status', LoanStatus::databaseValues($status));
    }

    public function scopeWithStatuses(Builder $query, array $statuses): Builder
    {
        return $query->whereIn('status', LoanStatus::databaseValues($statuses));
    }

    public function scopeWithoutStatuses(Builder $query, array $statuses): Builder
    {
        return $query->whereNotIn('status', LoanStatus::databaseValues($statuses));
    }
}
