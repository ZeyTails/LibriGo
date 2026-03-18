<?php

namespace Tests\Feature\Admin;

use App\Enums\LoanStatus;
use App\Enums\OrderStatus;
use App\Models\Book;
use App\Models\Category;
use App\Models\Genre;
use App\Models\GenreGroup;
use App\Models\Loan;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StatusNormalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_status_values_are_normalized_when_reading(): void
    {
        $user = User::factory()->create();
        $book = $this->makeBook();

        $orderId = DB::table('orders')->insertGetId([
            'user_id' => $user->id,
            'reference' => 'CMD-LEGACY-0001',
            'status' => 'pending',
            'payment_method' => 'standard',
            'subtotal' => 1200,
            'fee' => 0,
            'grand_total' => 1200,
            'fee_rate' => 0,
            'currency' => 'XOF',
            'placed_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $loanId = DB::table('loans')->insertGetId([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'order_id' => $orderId,
            'status' => 'reserved',
            'due_at' => now()->addDays(5),
            'returned_on_time' => 0,
            'late_days' => 0,
            'late_fee' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $order = Order::query()->findOrFail($orderId);
        $loan = Loan::query()->findOrFail($loanId);

        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame(LoanStatus::Reserved, $loan->status);
        $this->assertTrue(Order::query()->withStatus(OrderStatus::Pending)->whereKey($orderId)->exists());
        $this->assertTrue(Loan::query()->withStatus(LoanStatus::Reserved)->whereKey($loanId)->exists());
    }

    public function test_legacy_status_strings_are_normalized_when_writing(): void
    {
        $user = User::factory()->create();
        $book = $this->makeBook();

        $order = Order::query()->create([
            'user_id' => $user->id,
            'reference' => 'CMD-LEGACY-0002',
            'status' => OrderStatus::Pending,
            'payment_method' => 'standard',
            'subtotal' => 2200,
            'fee' => 0,
            'grand_total' => 2200,
            'fee_rate' => 0,
            'currency' => 'XOF',
            'placed_at' => now(),
        ]);

        $loan = Loan::query()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'order_id' => $order->id,
            'status' => LoanStatus::Reserved,
            'due_at' => now()->addDays(10),
            'returned_on_time' => false,
            'late_days' => 0,
            'late_fee' => 0,
        ]);

        $order->update(['status' => 'paid']);
        $loan->update(['status' => 'active']);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => OrderStatus::Paid->value,
        ]);

        $this->assertDatabaseHas('loans', [
            'id' => $loan->id,
            'status' => LoanStatus::Active->value,
        ]);
    }

    private function makeBook(): Book
    {
        $group = GenreGroup::query()->create([
            'name' => 'Sciences',
            'slug' => 'sciences',
            'position' => 1,
        ]);

        $category = Category::factory()->create();
        $genre = Genre::query()->create([
            'name' => 'Essai',
            'genre_group_id' => $group->id,
        ]);

        return Book::factory()->create([
            'category_id' => $category->id,
            'genre_id' => $genre->id,
        ]);
    }
}
