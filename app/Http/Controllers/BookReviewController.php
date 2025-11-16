<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookReviewController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $data = $request->validate([
            'rating' => ['required','integer','min:1','max:5'],
            'comment' => ['nullable','string'],
        ], [
            'rating.required' => 'Veuillez mettre une note.',
            'rating.min' => 'Veuillez mettre une note.',
            'rating.integer' => 'Veuillez mettre une note.',
        ]);

        // Normaliser les commentaires vides (espaces uniquement)
        if (array_key_exists('comment', $data)) {
            $trimmed = trim((string) $data['comment']);
            $data['comment'] = $trimmed === '' ? null : $trimmed;
        }

        $userId = $request->user()->id;

        DB::transaction(function () use ($book, $userId, $data) {
            $existing = BookReview::where('book_id', $book->id)->where('user_id', $userId)->first();

            if ($existing) {
                $delta = (int) $data['rating'] - (int) $existing->rating;
                $existing->fill($data)->save();
                if ($delta !== 0) {
                    $book->ratings_sum = (int) $book->ratings_sum + $delta;
                }
            } else {
                BookReview::create([
                    'book_id' => $book->id,
                    'user_id' => $userId,
                    'rating' => $data['rating'],
                    'comment' => $data['comment'] ?? null,
                ]);
                $book->ratings_count = (int) $book->ratings_count + 1;
                $book->ratings_sum = (int) $book->ratings_sum + (int) $data['rating'];
            }

            $book->avg_rating = $book->ratings_count > 0
                ? round($book->ratings_sum / max(1, $book->ratings_count), 2)
                : null;
            $book->save();
        });

        if ($request->expectsJson()) {
            $review = BookReview::where('book_id', $book->id)
                ->where('user_id', $userId)
                ->with('user')
                ->first();

            return response()->json([
                'status' => 'ok',
                'message' => 'Votre avis a été enregistré.',
                'review' => $review ? [
                    'id' => $review->id,
                    'rating' => (int) $review->rating,
                    'comment' => $review->comment,
                    'user_name' => $review->user?->full_name ?? ($review->user?->username ?? 'Utilisateur'),
                    'created_at' => optional($review->created_at)->diffForHumans(),
                    'updated' => ($review->updated_at && $review->updated_at != $review->created_at),
                ] : null,
                'book' => [
                    'avg_rating' => $book->avg_rating,
                    'ratings_count' => (int) $book->ratings_count,
                ],
            ]);
        }

        return back()->with('success', 'Votre avis a été enregistré.');
    }

    public function destroy(Request $request, Book $book)
    {
        $userId = $request->user()->id;

        DB::transaction(function () use ($book, $userId) {
            $existing = BookReview::where('book_id', $book->id)->where('user_id', $userId)->first();
            if (!$existing) return;

            $old = (int) $existing->rating;
            $existing->delete();

            $book->ratings_count = max(0, (int) $book->ratings_count - 1);
            $book->ratings_sum = max(0, (int) $book->ratings_sum - $old);
            $book->avg_rating = $book->ratings_count > 0
                ? round($book->ratings_sum / max(1, $book->ratings_count), 2)
                : null;
            $book->save();
        });

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => 'Votre avis a été supprimé.',
                'book' => [
                    'avg_rating' => $book->avg_rating,
                    'ratings_count' => (int) $book->ratings_count,
                ],
            ]);
        }

        return back()->with('success', 'Votre avis a été supprimé.');
    }
}
