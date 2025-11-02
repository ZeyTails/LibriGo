<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookReview extends Model
{
    use HasFactory;

    protected  = [
        'book_id', 'user_id', 'rating', 'comment',
    ];

    public function book()
    {
        return ->belongsTo(Book::class);
    }

    public function user()
    {
        return ->belongsTo(User::class);
    }
}
