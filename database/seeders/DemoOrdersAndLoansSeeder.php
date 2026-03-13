<?php

namespace Database\Seeders;

use App\Enums\LoanStatus;
use App\Enums\OrderStatus;
use App\Models\Book;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Loan;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DemoOrdersAndLoansSeeder extends Seeder
{
    /** @var \Illuminate\Support\Collection<int, \App\Models\Book> */
    private Collection $physicalBooks;

    /** @var \Illuminate\Support\Collection<int, \App\Models\Book> */
    private Collection $digitalBooks;

    public function run(): void
    {
        $this->ensureBooks();

        $users = User::query()
            ->whereIn('role', ['Student', 'Teacher'])
            ->get();

        $coupons = Coupon::query()->get();

        if ($users->isEmpty() || $coupons->isEmpty()) {
            return;
        }

        $faker = fake('fr_FR');
        $seedTag = Str::upper(Str::random(6));
        $activeStatuses = [LoanStatus::Reserved, LoanStatus::Active, LoanStatus::Overdue, LoanStatus::Lost];

        for ($index = 1; $index <= 50; $index++) {
            $user = $users->random();
            $loanStatus = $this->randomLoanStatus();
            $physicalBook = $this->pickPhysicalBook($loanStatus);
            $rentalDays = $faker->numberBetween(3, 30);
            $placedAt = Carbon::instance($faker->dateTimeBetween('-7 months', 'now'));
            $physicalItem = $this->makePhysicalItemPayload($physicalBook, $rentalDays);

            $items = collect([$physicalItem]);

            if ($faker->boolean(60) && $this->digitalBooks->isNotEmpty()) {
                $items->push($this->makeDigitalItemPayload($this->digitalBooks->random()));
            }

            $coupon = $faker->boolean(35)
                ? $this->pickCouponForItems($coupons, $items)
                : null;

            $subtotal = round($items->sum('line_total'), 2);
            $couponDiscount = $coupon ? $this->computeCouponDiscount($coupon, $items) : 0.0;
            $subtotalAfterDiscount = round(max(0, $subtotal - $couponDiscount), 2);

            $paymentMethod = $faker->randomElement(['wave', 'orange', 'mtn', 'moov', 'physical']);
            $feeRate = $this->feeRate($paymentMethod);
            $fee = round($subtotalAfterDiscount * $feeRate, 2);
            $grandTotal = round($subtotalAfterDiscount + $fee, 2);

            $order = Order::query()->create([
                'user_id' => $user->id,
                'reference' => sprintf('DEMO-%s-%04d', $seedTag, $index),
                'status' => $this->orderStatusForLoan($loanStatus),
                'payment_method' => $paymentMethod,
                'phone_prefix' => $paymentMethod === 'physical' ? null : '05',
                'phone_number' => $paymentMethod === 'physical' ? null : substr($this->fakePhone($faker), -8),
                'coupon_id' => $coupon?->id,
                'coupon_code' => $coupon?->code,
                'subtotal' => $subtotal,
                'coupon_discount' => $couponDiscount,
                'fee' => $fee,
                'grand_total' => $grandTotal,
                'fee_rate' => $feeRate,
                'currency' => 'XOF',
                'placed_at' => $placedAt,
            ]);

            foreach ($items as $item) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'book_id' => $item['book_id'],
                    'type' => $item['type'],
                    'days' => $item['days'],
                    'unit_price' => $item['unit_price'],
                    'price_per_day' => $item['price_per_day'],
                    'discount_rate' => $item['discount_rate'],
                    'line_total' => $item['line_total'],
                    'title' => $item['title'],
                    'author' => $item['author'],
                    'year' => $item['year'],
                    'cover' => $item['cover'],
                ]);
            }

            if ($coupon && $couponDiscount > 0) {
                CouponUsage::query()->create([
                    'coupon_id' => $coupon->id,
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'discount_amount' => $couponDiscount,
                    'used_at' => $placedAt->copy(),
                ]);
            }

            $loanPayload = $this->makeLoanPayload($loanStatus, $placedAt, $rentalDays);

            Loan::query()->create([
                'user_id' => $user->id,
                'book_id' => $physicalBook->id,
                'order_id' => $order->id,
                'review_id' => null,
                'status' => $loanStatus,
                'starts_at' => $loanPayload['starts_at'],
                'pickup_at' => $loanPayload['pickup_at'],
                'due_at' => $loanPayload['due_at'],
                'returned_at' => $loanPayload['returned_at'],
                'returned_on_time' => $loanPayload['returned_on_time'],
                'late_days' => $loanPayload['late_days'],
                'late_fee' => $loanPayload['late_fee'],
                'renewal_requested_at' => $loanPayload['renewal_requested_at'],
                'renewals_count' => $loanPayload['renewals_count'],
                'delivery_method' => $loanPayload['delivery_method'],
                'pickup_location' => $loanPayload['pickup_location'],
                'contact_name' => $user->full_name,
            ]);

            if (in_array($loanStatus, $activeStatuses, true) && $physicalBook->physical) {
                $currentAvailable = (int) $physicalBook->physical->copies_available;
                if ($currentAvailable > 0) {
                    $physicalBook->physical->update([
                        'copies_available' => $currentAvailable - 1,
                    ]);
                    $physicalBook->setRelation('physical', $physicalBook->physical->fresh());
                }
            }
        }
    }

    private function ensureBooks(): void
    {
        $physicalCount = Book::query()
            ->whereHas('physical', fn ($query) => $query->where('copies_available', '>', 0))
            ->count();

        if ($physicalCount < 60) {
            Book::factory()
                ->count(60 - $physicalCount)
                ->state(['edition_type' => 'Papier'])
                ->create();
        }

        $digitalCount = Book::query()
            ->whereHas('digital')
            ->count();

        if ($digitalCount < 40) {
            Book::factory()
                ->count(40 - $digitalCount)
                ->state(['edition_type' => 'Numerique'])
                ->create();
        }

        $this->physicalBooks = Book::query()
            ->with('physical')
            ->whereHas('physical', fn ($query) => $query->where('copies_available', '>', 0))
            ->get();

        $this->digitalBooks = Book::query()
            ->with('digital')
            ->whereHas('digital')
            ->get();
    }

    private function makePhysicalItemPayload(Book $book, int $days): array
    {
        $pricePerDay = (float) ($book->discount_price ?? $book->price ?? 0);
        $discountRate = $this->discountRate($days);

        return [
            'book_id' => $book->id,
            'type' => 'physical',
            'days' => $days,
            'unit_price' => null,
            'price_per_day' => $pricePerDay,
            'discount_rate' => $discountRate,
            'line_total' => round($pricePerDay * $days * (1 - $discountRate), 2),
            'title' => $book->title,
            'author' => $book->author,
            'year' => optional($book->publication_date)->format('Y'),
            'cover' => $book->cover,
        ];
    }

    private function makeDigitalItemPayload(Book $book): array
    {
        $unitPrice = (float) $book->effective_price;

        return [
            'book_id' => $book->id,
            'type' => 'digital',
            'days' => 0,
            'unit_price' => $unitPrice,
            'price_per_day' => null,
            'discount_rate' => 0,
            'line_total' => round($unitPrice, 2),
            'title' => $book->title,
            'author' => $book->author,
            'year' => optional($book->publication_date)->format('Y'),
            'cover' => $book->cover,
        ];
    }

    private function pickPhysicalBook(LoanStatus $loanStatus): Book
    {
        $requiresAvailability = in_array($loanStatus, [LoanStatus::Reserved, LoanStatus::Active, LoanStatus::Overdue, LoanStatus::Lost], true);

        if (!$requiresAvailability) {
            return $this->physicalBooks->random();
        }

        $book = $this->physicalBooks
            ->filter(fn (Book $candidate) => (int) ($candidate->physical?->copies_available ?? 0) > 0)
            ->values();

        return $book->isNotEmpty() ? $book->random() : $this->physicalBooks->random();
    }

    private function pickCouponForItems(Collection $coupons, Collection $items): ?Coupon
    {
        $eligible = $coupons
            ->filter(fn (Coupon $coupon) => $this->computeCouponDiscount($coupon, $items) > 0)
            ->values();

        return $eligible->isNotEmpty() ? $eligible->random() : null;
    }

    private function computeCouponDiscount(Coupon $coupon, Collection $items): float
    {
        $subtotal = round($items->sum('line_total'), 2);
        if ($subtotal <= 0) {
            return 0.0;
        }

        $appliesTo = strtolower((string) $coupon->applies_to);
        $eligibleSubtotal = $subtotal;

        if ($appliesTo !== 'all') {
            $targetSubtotal = round(
                $items
                    ->filter(fn (array $item) => ($item['type'] ?? '') === $appliesTo)
                    ->sum('line_total'),
                2
            );

            if ($targetSubtotal <= 0) {
                return 0.0;
            }

            $eligibleSubtotal = $targetSubtotal;
        }

        if ($eligibleSubtotal < (float) $coupon->min_subtotal) {
            return 0.0;
        }

        $discount = strtolower((string) $coupon->discount_type) === 'fixed'
            ? (float) $coupon->discount_value
            : $eligibleSubtotal * ((float) $coupon->discount_value / 100);

        if (!is_null($coupon->max_discount_amount)) {
            $discount = min($discount, (float) $coupon->max_discount_amount);
        }

        return round(max(0, min($eligibleSubtotal, $discount)), 2);
    }

    private function orderStatusForLoan(LoanStatus $loanStatus): OrderStatus
    {
        return match ($loanStatus) {
            LoanStatus::Cancelled => OrderStatus::Cancelled,
            LoanStatus::Returned => OrderStatus::Completed,
            LoanStatus::Reserved => OrderStatus::AwaitingPayment,
            default => OrderStatus::Paid,
        };
    }

    private function makeLoanPayload(LoanStatus $loanStatus, Carbon $placedAt, int $rentalDays): array
    {
        $faker = fake('fr_FR');
        $startsAt = $placedAt->copy()->addDay();
        $pickupAt = $startsAt->copy()->addHours(random_int(2, 18));
        $dueAt = $pickupAt->copy()->addDays($rentalDays);
        $returnedAt = null;
        $returnedOnTime = false;
        $lateDays = 0;
        $lateFee = 0;
        $renewalRequestedAt = null;
        $renewalsCount = 0;

        switch ($loanStatus) {
            case LoanStatus::Reserved:
                $startsAt = null;
                $pickupAt = $placedAt->copy()->addDays(random_int(1, 4));
                $dueAt = $pickupAt->copy()->addDays($rentalDays);
                break;

            case LoanStatus::Active:
                $pickupAt = now()->copy()->subDays(random_int(1, 6));
                $startsAt = $pickupAt->copy()->subHours(random_int(1, 10));
                $dueAt = now()->copy()->addDays(random_int(3, 16));
                $renewalsCount = random_int(0, 1);
                $renewalRequestedAt = $renewalsCount > 0 ? $pickupAt->copy()->addDays(7) : null;
                break;

            case LoanStatus::Returned:
                $pickupAt = $placedAt->copy()->addDays(random_int(1, 3));
                $startsAt = $pickupAt->copy()->subHours(random_int(1, 6));
                $dueAt = $pickupAt->copy()->addDays($rentalDays);
                $returnedAt = $dueAt->copy()->addDays(random_int(-2, 5));
                $returnedOnTime = $returnedAt->lte($dueAt);
                $lateDays = $returnedOnTime ? 0 : $dueAt->diffInDays($returnedAt);
                $lateFee = $lateDays * 250;
                $renewalsCount = random_int(0, 2);
                $renewalRequestedAt = $renewalsCount > 0 ? $pickupAt->copy()->addDays(10) : null;
                break;

            case LoanStatus::Overdue:
                $pickupAt = now()->copy()->subDays(random_int(10, 25));
                $startsAt = $pickupAt->copy()->subHours(random_int(1, 6));
                $dueAt = now()->copy()->subDays(random_int(1, 12));
                $lateDays = $dueAt->diffInDays(now());
                $lateFee = $lateDays * 300;
                $renewalsCount = random_int(0, 1);
                $renewalRequestedAt = $renewalsCount > 0 ? $pickupAt->copy()->addDays(8) : null;
                break;

            case LoanStatus::Lost:
                $pickupAt = now()->copy()->subDays(random_int(20, 45));
                $startsAt = $pickupAt->copy()->subHours(random_int(1, 6));
                $dueAt = $pickupAt->copy()->addDays(random_int(7, 20));
                $lateDays = $dueAt->diffInDays(now());
                $lateFee = max(5000, $lateDays * 500);
                $renewalRequestedAt = null;
                $renewalsCount = random_int(0, 1);
                break;

            case LoanStatus::Cancelled:
                $startsAt = null;
                $pickupAt = null;
                $dueAt = null;
                break;
        }

        return [
            'starts_at' => $startsAt,
            'pickup_at' => $pickupAt,
            'due_at' => $dueAt,
            'returned_at' => $returnedAt,
            'returned_on_time' => $returnedOnTime,
            'late_days' => $lateDays,
            'late_fee' => $lateFee,
            'renewal_requested_at' => $renewalRequestedAt,
            'renewals_count' => $renewalsCount,
            'delivery_method' => $faker->randomElement(['retrait_bibliotheque', 'livraison_campus']),
            'pickup_location' => $faker->randomElement([
                'Bibliotheque centrale',
                'Campus Nord',
                'Campus Sud',
                'Point retrait principal',
            ]),
        ];
    }

    private function randomLoanStatus(): LoanStatus
    {
        return collect([
            LoanStatus::Reserved,
            LoanStatus::Active,
            LoanStatus::Active,
            LoanStatus::Returned,
            LoanStatus::Returned,
            LoanStatus::Returned,
            LoanStatus::Overdue,
            LoanStatus::Cancelled,
            LoanStatus::Lost,
        ])->random();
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
        return match (strtolower($paymentMethod)) {
            'wave', 'orange', 'mtn', 'moov', 'mobile_money' => 0.015,
            'card', 'standard' => 0.01,
            default => 0.0,
        };
    }

    private function fakePhone($faker): string
    {
        return '0' . $faker->numerify('#########');
    }
}
