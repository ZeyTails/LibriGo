<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\BookReview;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'isbn', 'cover', 'title', 'subtitle', 'short_description', 'long_description',
        'language', 'category_id', 'genre_id', 'tags', 'publisher', 'author', 'publication_date',
        'page_count', 'edition_type', 'publication_city', 'publication_country', 'price', 'discount_price',
        'ratings_count', 'ratings_sum', 'avg_rating',
    ];

    protected $casts = [
        'publication_date' => 'date',
        'tags' => 'array',
        'avg_rating' => 'decimal:2',

    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function reviews()
    {
        return $this->hasMany(BookReview::class);
    }
}
