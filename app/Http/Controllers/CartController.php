<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index()
    {
        $items = session('cart.items', []);
        $countDays = 0;
        $total = 0;
        foreach ($items as $it) {
            $countDays += (int) ($it['quantity'] ?? 0);
            $total += (int) ($it['unit_price'] ?? 0);
        }
        $books = is_array($items) ? count($items) : 0;
        session(['cart.count' => $books, 'cart.amount' => $total]);

        return view('panier', [
            'items' => $items,
            'count' => $books,
            'total' => $total,
        ]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);
        $qty = max(1, (int) ($data['quantity'] ?? 1));

        $book = Book::findOrFail($data['book_id']);
        $unitPrice = (int) ($book->discount_price ?? $book->price ?? 0);

        $items = session('cart.items', []);
        if (isset($items[$book->id])) {
            $items[$book->id]['quantity'] += $qty;
        } else {
            $items[$book->id] = [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'cover' => $book->cover,
                'year' => optional($book->publication_date)->format('Y'),
                'unit_price' => $unitPrice,
                'quantity' => $qty,
            ];
        }

        $this->persistCart($items);

        return back()->with('status', 'Livre ajoute au panier.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'book_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:0'],
        ]);
        $items = session('cart.items', []);
        $id = (int) $data['book_id'];
        $qty = (int) $data['quantity'];

        if (isset($items[$id])) {
            if ($qty <= 0) {
                unset($items[$id]);
            } else {
                $items[$id]['quantity'] = $qty;
            }
            $this->persistCart($items);
        }

        return back()->with('status', 'Panier mis a jour.');
    }

    public function remove(Request $request)
    {
        $data = $request->validate([
            'book_id' => ['required', 'integer'],
        ]);
        $items = session('cart.items', []);
        $id = (int) $data['book_id'];
        if (isset($items[$id])) {
            unset($items[$id]);
            $this->persistCart($items);
        }
        return back()->with('status', 'Article retire du panier.');
    }

    public function clear()
    {
        session()->forget(['cart.items', 'cart.count', 'cart.amount', 'cart.discount', 'cart.coupon_code']);
        return back()->with('status', 'Panier vide.');
    }

    public function applyCoupon(Request $request)
    {
        $data = $request->validate([
            'coupon' => ['required', 'string', 'max:50'],
        ]);

        $items = session('cart.items', []);
        if (empty($items)) {
            return back()->with('status', 'Votre panier est vide.');
        }

        $subtotal = 0;
        foreach ($items as $it) {
            $subtotal += (int) ($it['unit_price'] ?? 0);
        }

        $code = Str::upper(trim($data['coupon']));
        $discount = 0;
        $message = 'Code invalide.';

        if ($code === 'LIBRIGO10') {
            $discount = (int) round($subtotal * 0.10);
            $message = 'Code applique: -10%.';
        }

        if ($discount > 0) {
            session([
                'cart.discount' => min($discount, $subtotal),
                'cart.coupon_code' => $code,
            ]);
        } else {
            session()->forget(['cart.discount', 'cart.coupon_code']);
        }

        return back()->with('status', $message);
    }

    private function persistCart(array $items): void
    {
        $countDays = 0;
        $total = 0;
        foreach ($items as $it) {
            $countDays += (int) ($it['quantity'] ?? 0);
            $total += (int) ($it['unit_price'] ?? 0);
        }
        $books = is_array($items) ? count($items) : 0;

        $discount = (int) session('cart.discount', 0);
        $discountCode = session('cart.coupon_code');
        if ($total <= 0) {
            $discount = 0;
            $discountCode = null;
        } else {
            $discount = min($discount, $total);
        }

        session([
            'cart.items' => $items,
            'cart.count' => $books,
            'cart.amount' => $total,
            'cart.discount' => $discount,
            'cart.coupon_code' => $discountCode,
        ]);
    }
}


