<?php

namespace App\Services;

use App\Models\Book;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    private const SESSION_KEY = 'cart';

    /**
        * Retrieve current cart from session with sane defaults.
        */
    public function get(): array
    {
        $cart = Session::get(self::SESSION_KEY, []);
        $cart['items'] = $cart['items'] ?? [];
        $cart['coupon'] = is_array($cart['coupon'] ?? null) ? $cart['coupon'] : null;
        $cart['payment_method'] = $this->normalizeMethod($cart['payment_method'] ?? 'wave');
        $cart['totals'] = $cart['totals'] ?? [
            'subtotal' => 0.0,
            'discount' => 0.0,
            'fee_rate' => $this->feeRate($cart['payment_method']),
            'fee' => 0.0,
            'grand_total' => 0.0,
        ];

        return $this->recalculateTotals($cart);
    }

    /**
        * Add or replace an item in cart.
        */
    public function addItem(Book $book, string $type, int $days = 0): array
    {
        $type = $type === 'physical' ? 'physical' : 'digital';
        $cart = $this->get();
        $rowId = $this->rowId($book->id, $type);

        if ($type === 'physical') {
            $days = max(3, $days);
            $available = (int) optional($book->physical)->copies_available;
            if ($available <= 0) {
                throw new \RuntimeException('Aucun exemplaire papier disponible pour le moment.');
            }
        } else {
            $days = 0;
        }

        $item = $cart['items'][$rowId] ?? [];
        $item['book_id'] = $book->id;
        $item['type'] = $type;
        $item['title'] = $book->title;
        $item['author'] = $book->author;
        $item['year'] = optional($book->publication_date)->format('Y');
        $item['cover'] = $this->coverUrl($book);
        $item['days'] = $days;

        if ($type === 'physical') {
            $item['price_per_day'] = (float) ($book->discount_price ?? $book->price ?? 0);
            $item['discount_rate'] = $this->discountRate($days);
            $item['total'] = $this->roundCurrency($item['price_per_day'] * $days * (1 - $item['discount_rate']));
        } else {
            $price = (float) $book->effective_price;
            $item['unit_price'] = $price;
            $item['discount_rate'] = 0.0;
            $item['total'] = $this->roundCurrency($price);
        }

        $cart['items'][$rowId] = $item;

        return $this->persist($cart);
    }

    /**
        * Update rental days (physical only).
        */
    public function updateDays(string $rowId, int $days): array
    {
        $cart = $this->get();
        if (!isset($cart['items'][$rowId])) {
            return $cart;
        }
        $item = $cart['items'][$rowId];
        if (Arr::get($item, 'type') !== 'physical') {
            return $cart;
        }

        $days = max(3, $days);
        $item['days'] = $days;
        $item['discount_rate'] = $this->discountRate($days);
        $item['total'] = $this->roundCurrency($item['price_per_day'] * $days * (1 - $item['discount_rate']));
        $cart['items'][$rowId] = $item;

        return $this->persist($cart);
    }

    public function remove(string $rowId): array
    {
        $cart = $this->get();
        unset($cart['items'][$rowId]);

        return $this->persist($cart);
    }

    public function removeByBook(int $bookId, string $type): array
    {
        $type = $type === 'physical' ? 'physical' : 'digital';
        $rowId = $this->rowId($bookId, $type);
        return $this->remove($rowId);
    }

    public function hasItem(int $bookId, string $type): bool
    {
        $type = $type === 'physical' ? 'physical' : 'digital';
        $rowId = $this->rowId($bookId, $type);
        $cart = $this->get();
        return isset($cart['items'][$rowId]);
    }

    public function setPaymentMethod(string $method): array
    {
        $cart = $this->get();
        $cart['payment_method'] = $this->normalizeMethod($method ?: 'wave');

        return $this->persist($cart);
    }

    public function applyCoupon(string $code): array
    {
        $cart = $this->get();
        $resolved = app(CouponService::class)->resolveForCart($code, $cart, Auth::id());

        $cart['coupon'] = [
            'id' => $resolved['coupon']->id,
            'code' => $resolved['code'],
            'name' => $resolved['name'],
        ];

        return $this->persist($cart);
    }

    public function removeCoupon(): array
    {
        $cart = $this->get();
        $cart['coupon'] = null;

        return $this->persist($cart);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
        Session::forget('cart.count');
    }

    public function count(): int
    {
        return count($this->get()['items']);
    }

    private function persist(array $cart): array
    {
        $cart = $this->recalculateTotals($cart);
        Session::put(self::SESSION_KEY, $cart);
        Session::put('cart.count', $cart['count']);

        return $cart;
    }

    private function recalculateTotals(array $cart): array
    {
        $cart['payment_method'] = $this->normalizeMethod($cart['payment_method'] ?? 'wave');
        $items = $cart['items'] ?? [];
        $subtotal = 0.0;
        foreach ($items as $item) {
            $subtotal += (float) ($item['total'] ?? 0);
        }
        $discount = 0.0;
        $couponPayload = null;
        if (!empty($cart['coupon']['code']) && $subtotal > 0) {
            try {
                $resolved = app(CouponService::class)->resolveForCart(
                    (string) $cart['coupon']['code'],
                    ['items' => $items, 'totals' => ['subtotal' => $subtotal]],
                    Auth::id()
                );
                $discount = (float) $resolved['discount'];
                $couponPayload = [
                    'id' => $resolved['coupon']->id,
                    'code' => $resolved['code'],
                    'name' => $resolved['name'],
                ];
            } catch (\RuntimeException) {
                $discount = 0.0;
                $couponPayload = null;
            }
        }

        $subtotalAfterDiscount = $this->roundCurrency(max(0, $subtotal - $discount));
        $paymentMethod = $cart['payment_method'] ?? 'wave';
        $feeRate = $this->feeRate($paymentMethod);
        $fee = $this->roundCurrency($subtotalAfterDiscount * $feeRate);
        $grand = $this->roundCurrency($subtotalAfterDiscount + $fee);

        $cart['coupon'] = $couponPayload;

        $cart['totals'] = [
            'subtotal' => $this->roundCurrency($subtotal),
            'discount' => $this->roundCurrency($discount),
            'subtotal_after_discount' => $subtotalAfterDiscount,
            'fee_rate' => $feeRate,
            'fee' => $fee,
            'grand_total' => $grand,
        ];
        $cart['count'] = count($items);

        return $cart;
    }

    private function discountRate(int $days): float
    {
        if ($days >= 30) {
            return 0.25;
        }
        if ($days >= 14) {
            return 0.10;
        }

        return 0.0;
    }

    private function feeRate(string $paymentMethod): float
    {
        $method = strtolower($paymentMethod);
        $map = [
            'card' => 0.01,
            'standard' => 0.01,
            'mobile_money' => 0.015,
            'cash' => 0.0,
            'wave' => 0.015,
            'orange' => 0.015,
            'mtn' => 0.015,
            'moov' => 0.015,
            'physical' => 0.0,
        ];

        return $map[$method] ?? $map['wave'];
    }

    private function roundCurrency(float $value): float
    {
        return round(max(0, $value), 1);
    }

    private function coverUrl(Book $book): ?string
    {
        $coverSrc = $book->cover ?? null;
        if (!$coverSrc) {
            return null;
        }
        if (str_starts_with($coverSrc, 'http://') || str_starts_with($coverSrc, 'https://')) {
            return $coverSrc;
        }
        if (str_starts_with($coverSrc, '/')) {
            return asset(ltrim($coverSrc, '/'));
        }
        if (str_starts_with($coverSrc, 'storage/')) {
            return asset($coverSrc);
        }

        return asset('storage/' . ltrim($coverSrc, '/'));
    }

    private function rowId(int $bookId, string $type): string
    {
        return "{$type}-{$bookId}";
    }

    private function normalizeMethod(?string $method): string
    {
        $method = strtolower(trim((string) $method));
        $map = [
            'wave' => 'wave',
            'orange' => 'orange',
            'mtn' => 'mtn',
            'moov' => 'moov',
            'physical' => 'physical',
            'card' => 'wave',
            'standard' => 'wave',
            'mobile_money' => 'wave',
            'cash' => 'physical',
        ];

        return $map[$method] ?? 'wave';
    }
}
