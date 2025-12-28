<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReadingProgress extends Model
{
    use HasFactory;

    protected $table = 'reading_progresses';

    protected $fillable = [
        'user_id',
        'book_id',
        'current_page',
        'page_count',
        'percentage',
        'status',
        'total_time_ms',
        'session_time_ms',
        'last_read_at',
        'started_at',
        'completed_at',
        'metadata',
    ];

    protected $casts = [
        'percentage' => 'float',
        'metadata' => 'array',
        'last_read_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
