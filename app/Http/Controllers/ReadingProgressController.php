<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ReadingProgress;
use Illuminate\Http\Request;

class ReadingProgressController extends Controller
{
    public function show(Request $request, Book $book)
    {
        $progress = ReadingProgress::where('user_id', $request->user()->id)
            ->where('book_id', $book->id)
            ->first();

        return response()->json([
            'data' => $progress,
        ]);
    }

    public function store(Request $request, Book $book)
    {
        $payload = $request->validate([
            'current_page' => ['nullable', 'integer', 'min:1'],
            'page_count' => ['nullable', 'integer', 'min:1'],
            'percentage' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'string', 'max:50'],
            'total_time_ms' => ['nullable', 'integer', 'min:0'],
            'session_time_ms' => ['nullable', 'integer', 'min:0'],
            'metadata' => ['nullable', 'array'],
        ]);

        $progress = ReadingProgress::firstOrNew([
            'user_id' => $request->user()->id,
            'book_id' => $book->id,
        ]);

        $now = now();
        if (! $progress->exists) {
            $progress->started_at = $now;
        }

        $progress->current_page = $payload['current_page'] ?? $progress->current_page ?? 1;
        $progress->page_count = $payload['page_count'] ?? $progress->page_count;
        $progress->percentage = $payload['percentage'] ?? $progress->percentage;
        $progress->status = $payload['status'] ?? $progress->status ?? 'in_progress';
        $progress->metadata = $payload['metadata'] ?? $progress->metadata;

        if (isset($payload['session_time_ms'])) {
            $progress->session_time_ms = $payload['session_time_ms'];
            $progress->total_time_ms = ($progress->total_time_ms ?? 0) + $payload['session_time_ms'];
        }

        if ($progress->current_page && $progress->page_count && $progress->current_page >= $progress->page_count) {
            $progress->status = 'completed';
            $progress->completed_at ??= $now;
        }

        if ($progress->status === 'completed' && ! $progress->completed_at) {
            $progress->completed_at = $now;
        }

        $progress->last_read_at = $now;
        $progress->save();

        return response()->json([
            'data' => $progress->fresh(),
        ]);
    }
}
