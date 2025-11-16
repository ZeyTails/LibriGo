<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\BookReview;
use Illuminate\Support\Str;
use App\Models\PhysicalBook;
use App\Models\DigitalBook;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'isbn', 'cover', 'title', 'slug', 'subtitle', 'short_description', 'long_description',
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

    public function physical()
    {
        return $this->hasOne(PhysicalBook::class);
    }

    public function digital()
    {
        return $this->hasOne(DigitalBook::class);
    }

    /**
     * Effective price considering DRM-free digital editions.
     * NoDRM => free (0), otherwise uses discount_price or price.
     */
    public function getEffectivePriceAttribute(): int
    {
        $base = (int) ($this->discount_price ?? $this->price ?? 0);
        $licence = optional($this->digital)->licence;
        if ($licence === \App\Enums\LicenceEnum::NoDRM) {
            return 0;
        }
        return $base;
    }

    /**
     * Users who marked this book as favorite.
     */
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorite_books')->withTimestamps();
    }

    /**
     * Automatically set slug when title is set (for convenience).
     */
    public function setTitleAttribute($value): void
    {
        $this->attributes['title'] = $value;
        // Only set slug if not explicitly provided in attributes
        if (! array_key_exists('slug', $this->attributes) || empty($this->attributes['slug'])) {
            $this->attributes['slug'] = Str::slug($value);
        }
    }
}
