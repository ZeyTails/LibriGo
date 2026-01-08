<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function store(Request $request, CartService $cartService): JsonResponse
    {
        $data = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'type' => ['required', 'in:physical,digital'],
            'days' => ['nullable', 'integer', 'min:0', 'max:120'],
        ]);

        $book = Book::with(['physical', 'digital'])->findOrFail($data['book_id']);
        $type = $data['type'];
        $days = $type === 'physical' ? max(1, (int) ($data['days'] ?? 1)) : 0;

        try {
            $cart = $cartService->addItem($book, $type, $days);
        } catch (\RuntimeException $e) {
            $cart = $cartService->get();

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'count' => $cart['count'] ?? 0,
                'totals' => $cart['totals'] ?? [],
            ], 422);
        }

        return response()->json([
            'status' => 'ok',
            'message' => 'Ajouté au panier.',
            'count' => $cart['count'],
            'totals' => $cart['totals'],
        ]);
    }

    public function destroy(Request $request, CartService $cartService): JsonResponse
    {
        $data = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'type' => ['required', 'in:physical,digital'],
        ]);

        $cart = $cartService->removeByBook((int) $data['book_id'], $data['type']);

        return response()->json([
            'status' => 'ok',
            'message' => 'Retiré du panier.',
            'count' => $cart['count'],
            'totals' => $cart['totals'],
        ]);
    }
}
