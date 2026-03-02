<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;

class CouponService
{
    /**
     * Validate a coupon against cart context and return normalized coupon payload.
     *
     * @return array{coupon:\App\Models\Coupon,code:string,name:?string,discount:float}
     */
    public function resolveForCart(string $rawCode, array $cart, ?int $userId = null, bool $lockCoupon = false): array
    {
        $code = strtoupper(trim($rawCode));
        if ($code === '') {
            throw new \RuntimeException('Veuillez saisir un code promo.');
        }

        $query = Coupon::query()->where('code', $code);
        if ($lockCoupon) {
            $query->lockForUpdate();
        }

        $coupon = $query->first();
        if (!$coupon || !$coupon->is_active) {
            throw new \RuntimeException('Ce code promo est invalide ou inactif.');
        }

        $now = now();
        if ($coupon->starts_at && $now->lt($coupon->starts_at)) {
            throw new \RuntimeException('Ce code promo n\'est pas encore disponible.');
        }

        if ($coupon->ends_at && $now->gt($coupon->ends_at)) {
            throw new \RuntimeException('Ce code promo a expiré.');
        }

        $items = collect($cart['items'] ?? []);
        if ($items->isEmpty()) {
            throw new \RuntimeException('Ajoutez un article avant d\'appliquer un code promo.');
        }

        $subtotal = round((float) ($cart['totals']['subtotal'] ?? $items->sum(fn (array $item) => (float) ($item['total'] ?? 0))), 2);
        if ($subtotal <= 0) {
            throw new \RuntimeException('Le panier ne permet pas d\'appliquer ce code promo.');
        }

        $appliesTo = strtolower((string) ($coupon->applies_to ?? 'all'));
        $eligibleSubtotal = $subtotal;
        if ($appliesTo !== 'all') {
            $hasTarget = $items->contains(fn (array $item) => (($item['type'] ?? '') === $appliesTo));
            if (!$hasTarget) {
                throw new \RuntimeException('Ce coupon ne s\'applique pas aux articles présents dans le panier.');
            }

            $eligibleSubtotal = round($items
                ->filter(fn (array $item) => (($item['type'] ?? '') === $appliesTo))
                ->sum(fn (array $item) => (float) ($item['total'] ?? 0)), 2);
        }

        $minSubtotal = (float) ($coupon->min_subtotal ?? 0);
        if ($minSubtotal > 0 && $eligibleSubtotal < $minSubtotal) {
            throw new \RuntimeException('Le montant minimum pour ce coupon est de ' . number_format($minSubtotal, 0, ',', ' ') . ' fcfa.');
        }

        $usageCount = $this->usageCountQuery($coupon->id, null)->count();
        if (!is_null($coupon->usage_limit) && $usageCount >= (int) $coupon->usage_limit) {
            throw new \RuntimeException('Ce coupon a atteint sa limite d\'utilisation.');
        }

        if ($userId && !is_null($coupon->usage_limit_per_user)) {
            $userUsage = $this->usageCountQuery($coupon->id, $userId)->count();
            if ($userUsage >= (int) $coupon->usage_limit_per_user) {
                throw new \RuntimeException('Vous avez atteint la limite d\'utilisation de ce coupon.');
            }
        }

        $discount = $this->computeDiscount($coupon, $eligibleSubtotal);
        if ($discount <= 0) {
            throw new \RuntimeException('Ce coupon ne donne aucune remise sur votre panier actuel.');
        }

        return [
            'coupon' => $coupon,
            'code' => $coupon->code,
            'name' => $coupon->name,
            'discount' => $discount,
        ];
    }

    public function consumeForOrder(Order $order, array $cart, ?int $userId = null): void
    {
        $rawCode = (string) ($cart['coupon']['code'] ?? '');
        if ($rawCode === '') {
            return;
        }

        $resolved = $this->resolveForCart($rawCode, $cart, $userId, true);
        $coupon = $resolved['coupon'];
        $discount = (float) $resolved['discount'];

        CouponUsage::query()->create([
            'coupon_id' => $coupon->id,
            'user_id' => $userId,
            'order_id' => $order->id,
            'discount_amount' => $discount,
            'used_at' => now(),
        ]);

        $order->forceFill([
            'coupon_id' => $coupon->id,
            'coupon_code' => $coupon->code,
            'coupon_discount' => $discount,
        ])->save();
    }

    private function usageCountQuery(int $couponId, ?int $userId): Builder
    {
        return CouponUsage::query()
            ->where('coupon_id', $couponId)
            ->when($userId, fn (Builder $query) => $query->where('user_id', $userId));
    }

    private function computeDiscount(Coupon $coupon, float $subtotal): float
    {
        $type = strtolower((string) $coupon->discount_type);
        $value = (float) $coupon->discount_value;

        $discount = match ($type) {
            'fixed' => $value,
            default => $subtotal * max(0, min(100, $value)) / 100,
        };

        $maxDiscount = $coupon->max_discount_amount;
        if (!is_null($maxDiscount)) {
            $discount = min($discount, (float) $maxDiscount);
        }

        return round(max(0, min($subtotal, $discount)), 2);
    }
}
