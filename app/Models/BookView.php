<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookView extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'user_id',
        'session_id',
        'viewed_on',
        'viewed_at',
    ];

    protected $casts = [
        'viewed_on' => 'date',
        'viewed_at' => 'datetime',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
