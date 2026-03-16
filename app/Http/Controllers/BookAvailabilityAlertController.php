<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookAvailabilityAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookAvailabilityAlertController extends Controller
{
    public function store(Request $request, Book $book): RedirectResponse
    {
        if (!$book->physical) {
            return back();
        }

        if ((int) $book->physical->copies_available > 0) {
            return back()->with('status', 'availability-alert-book-in-stock');
        }

        BookAvailabilityAlert::query()->updateOrCreate(
            [
                'book_id' => $book->id,
                'user_id' => $request->user()->id,
            ],
            [
                'notified_at' => null,
            ]
        );

        return back()->with('status', 'availability-alert-created');
    }
}
