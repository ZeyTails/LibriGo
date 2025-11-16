<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * Add the given book to the authenticated user's favorites.
     */
    public function store(Request $request, Book $book)
    {
        $user = $request->user();
        $user->favoriteBooks()->syncWithoutDetaching([$book->id]);

        if ($request->expectsJson()) {
            return response()->json(['status' => 'ok', 'favorited' => true]);
        }

        return back()->with('status', 'favorite_added');
    }

    /**
     * Remove the given book from the authenticated user's favorites.
     */
    public function destroy(Request $request, Book $book)
    {
        $user = $request->user();
        $user->favoriteBooks()->detach($book->id);

        if ($request->expectsJson()) {
            return response()->json(['status' => 'ok', 'favorited' => false]);
        }

        return back()->with('status', 'favorite_removed');
    }
}
