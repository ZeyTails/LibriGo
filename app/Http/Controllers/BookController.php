<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Book;
use App\Models\BookAvailabilityAlert;
use App\Models\BookView;
use App\Models\Loan;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a book product page.
     * URL pattern: /livre/{book}-{slug}
     */
    public function show(Request $request, Book $book, string $slug)
    {
        // Eager load common relations
        $book->load(['category', 'genre', 'physical', 'digital']);

        // Ensure canonical slug
        $canonicalSlug = $book->slug ?: \Illuminate\Support\Str::slug($book->title);
        if ($slug !== $canonicalSlug) {
            return redirect()->route('books.show', ['book' => $book->id, 'slug' => $canonicalSlug], 301);
        }

        $this->trackDailyView($request, $book);

        // Build recommendations (>=10) with 70% similar (genre/category) + 30% discovery
        $limit = 10;
        $similarTarget = (int) ceil($limit * 0.7); // 7
        $discoverTarget = max(0, $limit - $similarTarget); // 3

        $selectedIds = [$book->id];
        $similar = collect();

        // 1) Similar by genre if available, else by category
        if ($book->genre_id) {
            $similar = Book::query()
                ->where('id', '<>', $book->id)
                ->where('genre_id', $book->genre_id)
                ->inRandomOrder()
                ->limit($similarTarget)
                ->get();
        } elseif ($book->category_id) {
            $similar = Book::query()
                ->where('id', '<>', $book->id)
                ->where('category_id', $book->category_id)
                ->inRandomOrder()
                ->limit($similarTarget)
                ->get();
        }

        $selectedIds = array_merge($selectedIds, $similar->pluck('id')->all());

        // 1b) If not enough similar by genre, try to fill with same category
        if ($similar->count() < $similarTarget && $book->category_id) {
            $need = $similarTarget - $similar->count();
            $fill = Book::query()
                ->whereNotIn('id', $selectedIds)
                ->where('category_id', $book->category_id)
                ->inRandomOrder()
                ->limit($need)
                ->get();
            if ($fill->isNotEmpty()) {
                $similar = $similar->concat($fill);
                $selectedIds = array_merge($selectedIds, $fill->pluck('id')->all());
            }
        }

        // 2) Discovery: outside of current genre/category when possible
        $discoverQuery = Book::query()->whereNotIn('id', $selectedIds);
        if ($book->genre_id) {
            $gid = $book->genre_id;
            $discoverQuery->where(function ($q) use ($gid) {
                $q->whereNull('genre_id')->orWhere('genre_id', '!=', $gid);
            });
        } elseif ($book->category_id) {
            $cid = $book->category_id;
            $discoverQuery->where(function ($q) use ($cid) {
                $q->whereNull('category_id')->orWhere('category_id', '!=', $cid);
            });
        }
        $discover = $discoverQuery->inRandomOrder()->limit($discoverTarget)->get();

        // 2b) If still not enough, fill with anything else
        $selectedIds = array_merge($selectedIds, $discover->pluck('id')->all());
        $totalSoFar = $similar->count() + $discover->count();
        if ($totalSoFar < $limit) {
            $fill = Book::query()
                ->whereNotIn('id', $selectedIds)
                ->inRandomOrder()
                ->limit($limit - $totalSoFar)
                ->get();
            $discover = $discover->concat($fill);
        }

        $recommendations = $similar->concat($discover)->take($limit);

        // Choose dedicated view depending on type
        // Prepare reviews + distribution
        $book->loadMissing(['reviews.user']);
        // Liste des commentaires (pour fallback SSR): afficher uniquement ceux avec texte
        $reviewsQuery = $book->reviews()
            ->whereNotNull('comment')
            ->whereRaw("TRIM(comment) <> ''")
            ->latest();
        $reviews = $reviewsQuery->paginate(6)->withQueryString();

        // Distribution 1..5
        $rawDist = $book->reviews()
            ->selectRaw('rating, COUNT(*) as cnt')
            ->groupBy('rating')
            ->pluck('cnt', 'rating');
        $ratingDistribution = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
        foreach ($ratingDistribution as $k => $v) {
            $ratingDistribution[$k] = (int) ($rawDist[$k] ?? 0);
        }
        $maxDistribution = max(1, max($ratingDistribution));

        $userReview = null;
        if ($request->user()) {
            $userReview = $book->reviews()->where('user_id', $request->user()->id)->first();
        }

        $physicalRentalsCount = 0;
        if ($book->physical) {
            $physicalRentalsCount = OrderItem::query()
                ->where('book_id', $book->id)
                ->where('type', 'physical')
                ->whereHas('order', function ($query) {
                    $query->whereNotIn('status', [OrderStatus::Cancelled, OrderStatus::Failed]);
                })
                ->count();
        }

        if ($book->physical) {
            $hasActivePhysicalLoan = false;
            $hasAvailabilityAlert = false;
            if ($request->user()) {
                $hasActivePhysicalLoan = Loan::query()
                    ->where('book_id', $book->id)
                    ->where('user_id', $request->user()->id)
                    ->whereNull('returned_at')
                    ->exists();

                $hasAvailabilityAlert = BookAvailabilityAlert::query()
                    ->where('book_id', $book->id)
                    ->where('user_id', $request->user()->id)
                    ->whereNull('notified_at')
                    ->exists();
            }
            return view('books.show-physical', [
                'book' => $book,
                'recommendations' => $recommendations,
                'reviews' => $reviews,
                'ratingDistribution' => $ratingDistribution,
                'maxDistribution' => $maxDistribution,
                'userReview' => $userReview,
                'physicalRentalsCount' => $physicalRentalsCount,
                'hasActivePhysicalLoan' => $hasActivePhysicalLoan,
                'hasAvailabilityAlert' => $hasAvailabilityAlert,
            ]);
        }
        if ($book->digital) {
            $hasDigitalAccess = false;
            if ($request->user()) {
                $hasDigitalAccess = OrderItem::query()
                    ->where('book_id', $book->id)
                    ->where('type', 'digital')
                    ->whereHas('order', function ($query) use ($request) {
                        $query->where('user_id', $request->user()->id)
                            ->whereNotIn('status', [OrderStatus::Cancelled, OrderStatus::Failed]);
                    })
                    ->exists();
            }
            return view('books.show-digital', [
                'book' => $book,
                'recommendations' => $recommendations,
                'reviews' => $reviews,
                'ratingDistribution' => $ratingDistribution,
                'maxDistribution' => $maxDistribution,
                'userReview' => $userReview,
                'hasDigitalAccess' => $hasDigitalAccess,
            ]);
        }

        // Fallback: decide based on edition_type if available
        $type = strtolower((string) $book->edition_type);
        if (in_array($type, ['physique', 'physical', 'papier'])) {
            $hasActivePhysicalLoan = false;
            $hasAvailabilityAlert = false;
            if ($request->user()) {
                $hasActivePhysicalLoan = Loan::query()
                    ->where('book_id', $book->id)
                    ->where('user_id', $request->user()->id)
                    ->whereNull('returned_at')
                    ->exists();

                $hasAvailabilityAlert = BookAvailabilityAlert::query()
                    ->where('book_id', $book->id)
                    ->where('user_id', $request->user()->id)
                    ->whereNull('notified_at')
                    ->exists();
            }
            return view('books.show-physical', [
                'book' => $book,
                'recommendations' => $recommendations,
                'reviews' => $reviews,
                'ratingDistribution' => $ratingDistribution,
                'maxDistribution' => $maxDistribution,
                'userReview' => $userReview,
                'physicalRentalsCount' => $physicalRentalsCount,
                'hasActivePhysicalLoan' => $hasActivePhysicalLoan,
                'hasAvailabilityAlert' => $hasAvailabilityAlert,
            ]);
        }
        if (in_array($type, ['numerique', 'numérique', 'digital', 'ebook'])) {
            $hasDigitalAccess = false;
            if ($request->user()) {
                $hasDigitalAccess = OrderItem::query()
                    ->where('book_id', $book->id)
                    ->where('type', 'digital')
                    ->whereHas('order', function ($query) use ($request) {
                        $query->where('user_id', $request->user()->id)
                            ->whereNotIn('status', [OrderStatus::Cancelled, OrderStatus::Failed]);
                    })
                    ->exists();
            }
            return view('books.show-digital', [
                'book' => $book,
                'recommendations' => $recommendations,
                'reviews' => $reviews,
                'ratingDistribution' => $ratingDistribution,
                'maxDistribution' => $maxDistribution,
                'userReview' => $userReview,
                'hasDigitalAccess' => $hasDigitalAccess,
            ]);
        }

        // If unknown, render a generic detail page using the physical template
        return view('books.show-physical', [
            'book' => $book,
            'recommendations' => $recommendations,
            'reviews' => $reviews,
            'ratingDistribution' => $ratingDistribution,
            'maxDistribution' => $maxDistribution,
            'userReview' => $userReview,
            'physicalRentalsCount' => $physicalRentalsCount,
        ]);
    }

    private function trackDailyView(Request $request, Book $book): void
    {
        $day = now()->toDateString();
        $sessionId = $request->session()->getId();

        if ($request->user()) {
            BookView::query()->firstOrCreate(
                [
                    'book_id' => $book->id,
                    'user_id' => $request->user()->id,
                    'viewed_on' => $day,
                ],
                [
                    'session_id' => null,
                    'viewed_at' => now(),
                ]
            );

            return;
        }

        BookView::query()->firstOrCreate(
            [
                'book_id' => $book->id,
                'session_id' => $sessionId,
                'viewed_on' => $day,
            ],
            [
                'viewed_at' => now(),
            ]
        );
    }
}
