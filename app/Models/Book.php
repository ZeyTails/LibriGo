<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\BookReview;
use Illuminate\Support\Str;
use App\Models\PhysicalBook;
use App\Models\DigitalBook;
use Illuminate\Support\Facades\DB;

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

    public function views()
    {
        return $this->hasMany(BookView::class);
    }

    public function availabilityAlerts()
    {
        return $this->hasMany(BookAvailabilityAlert::class);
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

    /**
     * Query top trending books over a recent window using available signals.
     * Signals (14 days window by default):
     *  - Recent favorites count
     *  - Recent reviews count
     *  - Global rating signal: avg_rating and ratings_count
     *
     * Returns a Builder so callers can paginate/limit if desired.
     */
    public static function trendingQuery(int $days = 14)
    {
        $since = now()->subDays(max(1, $days));

        $favSub = DB::table('favorite_books')
            ->select('book_id', DB::raw('COUNT(*) as recent_favs'))
            ->where('created_at', '>=', $since)
            ->groupBy('book_id');

        $revSub = DB::table('book_reviews')
            ->select('book_id', DB::raw('COUNT(*) as recent_reviews'))
            ->where('created_at', '>=', $since)
            ->groupBy('book_id');

        $viewSub = DB::table('book_views')
            ->select('book_id', DB::raw('COUNT(*) as recent_views'))
            ->where('viewed_on', '>=', $since->toDateString())
            ->groupBy('book_id');

        // Trend score: simple weighted blend of signals
        // You can tune weights later once you have more events
        $scoreExpr = implode(' + ', [
            'COALESCE(f.recent_favs,0) * 3',
            'COALESCE(r.recent_reviews,0) * 2',
            'COALESCE(v.recent_views,0) * 1',
            // rating_boost = avg_rating * (1 + ratings_count/10)
            'COALESCE(books.avg_rating,0) * (1 + (COALESCE(books.ratings_count,0) / 10))'
        ]);

        return static::query()
            ->leftJoinSub($favSub, 'f', 'f.book_id', '=', 'books.id')
            ->leftJoinSub($revSub, 'r', 'r.book_id', '=', 'books.id')
            ->leftJoinSub($viewSub, 'v', 'v.book_id', '=', 'books.id')
            ->select('books.*')
            ->selectRaw('COALESCE(f.recent_favs,0) as recent_favs')
            ->selectRaw('COALESCE(r.recent_reviews,0) as recent_reviews')
            ->selectRaw('COALESCE(v.recent_views,0) as recent_views')
            ->selectRaw("($scoreExpr) as trend_score")
            ->orderByDesc('trend_score')
            ->orderByDesc('recent_favs')
            ->orderByDesc('recent_reviews')
            ->orderByDesc('recent_views')
            ->orderByDesc('avg_rating')
            ->orderByDesc('ratings_count')
            ->latest('books.updated_at');
    }

    /**
     * Convenience: fetch top N trending books.
     */
    public static function trending(int $limit = 8, int $days = 14)
    {
        return static::trendingQuery($days)->limit($limit)->get();
    }
}
