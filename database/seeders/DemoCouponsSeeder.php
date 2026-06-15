<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoCouponsSeeder extends Seeder
{
    public function run(): void
    {
        $seedTag = Str::upper(Str::random(4));
        $now = now();
        $definitions = [
            ['WELCOME10', 'Bienvenue 10%', 'percent', 10, 5000, 0, 'all'],
            ['WELCOME20', 'Bienvenue 20%', 'percent', 20, 12000, 0, 'all'],
            ['DIGI15', 'Promo ebooks 15%', 'percent', 15, 9000, 2000, 'digital'],
            ['PAPER10', 'Promo papier 10%', 'percent', 10, 15000, 3000, 'physical'],
            ['PAPER25', 'Promo papier 25%', 'percent', 25, 25000, 10000, 'physical'],
            ['FIX500', 'Reduction fixe 500', 'fixed', 500, null, 2500, 'all'],
            ['FIX1000', 'Reduction fixe 1000', 'fixed', 1000, null, 6000, 'all'],
            ['STUDENT5', 'Avantage etudiant', 'percent', 5, 5000, 0, 'all'],
            ['DIGI2000', 'Ebooks -2000', 'fixed', 2000, null, 9000, 'digital'],
            ['PAPER1500', 'Papier -1500', 'fixed', 1500, null, 8000, 'physical'],
        ];

        collect($definitions)->each(function (array $definition, int $index) use ($seedTag, $now) {
            [$code, $name, $discountType, $discountValue, $maxDiscountAmount, $minSubtotal, $appliesTo] = $definition;

            Coupon::query()->create([
                'code' => sprintf('%s-%s', $code, $seedTag),
                'name' => $name,
                'description' => $name,
                'discount_type' => $discountType,
                'discount_value' => $discountValue,
                'max_discount_amount' => $maxDiscountAmount,
                'min_subtotal' => $minSubtotal,
                'applies_to' => $appliesTo,
                'usage_limit' => 30 + ($index * 10),
                'usage_limit_per_user' => 1,
                'is_active' => true,
                'starts_at' => $now->copy()->subDays(15),
                'ends_at' => $now->copy()->addDays(120),
            ]);
        });
    }
}
