<?php

namespace Tests\Feature\Admin;

use App\Enums\LoanStatus;
use App\Enums\OrderStatus;
use App\Models\Book;
use App\Models\BookAvailabilityAlert;
use App\Models\BookReview;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Genre;
use App\Models\GenreGroup;
use App\Models\Loan;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PedagogicalResource;
use App\Models\PedagogicalResourceAttachment;
use App\Models\ReadingProgress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AdminPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admin_can_use_class_level_admin_actions(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $student = User::factory()->create(['role' => 'Student']);

        foreach ($this->policyModelClasses() as $modelClass) {
            $this->assertTrue(Gate::forUser($admin)->check('viewAny', $modelClass), $modelClass . ' should be visible to admins.');
            $this->assertTrue(Gate::forUser($admin)->check('create', $modelClass), $modelClass . ' should be creatable by admins.');
            $this->assertFalse(Gate::forUser($student)->check('viewAny', $modelClass), $modelClass . ' should be hidden from non-admin users.');
            $this->assertFalse(Gate::forUser($student)->check('create', $modelClass), $modelClass . ' should not be creatable by non-admin users.');
        }
    }

    public function test_only_admin_can_manage_sensitive_admin_records(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $student = User::factory()->create(['role' => 'Student']);
        $book = $this->makeBook();

        $order = Order::query()->create([
            'user_id' => $student->id,
            'reference' => 'CMD-TEST-0001',
            'status' => OrderStatus::Pending,
            'payment_method' => 'standard',
            'subtotal' => 1500,
            'fee' => 0,
            'grand_total' => 1500,
            'fee_rate' => 0,
            'currency' => 'XOF',
            'placed_at' => now(),
        ]);

        $loan = Loan::query()->create([
            'user_id' => $student->id,
            'book_id' => $book->id,
            'order_id' => $order->id,
            'status' => LoanStatus::Reserved,
            'due_at' => now()->addDays(7),
            'returned_on_time' => false,
            'late_days' => 0,
            'late_fee' => 0,
        ]);

        $resource = PedagogicalResource::query()->create([
            'title' => 'Support reseaux',
            'slug' => 'support-reseaux',
            'type' => 'cours',
            'uploaded_by_user_id' => $admin->id,
            'category_id' => $book->category_id,
            'file_format' => 'pdf',
            'file_path' => 'pedagogie/support-reseaux.pdf',
            'original_filename' => 'support-reseaux.pdf',
            'visibility' => 'teachers',
            'status' => 'pending',
            'is_downloadable' => true,
            'is_readable_online' => true,
        ]);

        $this->assertTrue(Gate::forUser($admin)->check('update', $order));
        $this->assertTrue(Gate::forUser($admin)->check('update', $loan));
        $this->assertTrue(Gate::forUser($admin)->check('update', $resource));

        $this->assertFalse(Gate::forUser($student)->check('update', $order));
        $this->assertFalse(Gate::forUser($student)->check('update', $loan));
        $this->assertFalse(Gate::forUser($student)->check('update', $resource));
    }

    /**
     * @return array<int, class-string>
     */
    private function policyModelClasses(): array
    {
        return [
            Book::class,
            Category::class,
            Genre::class,
            GenreGroup::class,
            User::class,
            Loan::class,
            Order::class,
            OrderItem::class,
            Coupon::class,
            CouponUsage::class,
            PedagogicalResource::class,
            PedagogicalResourceAttachment::class,
            BookReview::class,
            BookAvailabilityAlert::class,
            ReadingProgress::class,
        ];
    }

    private function makeBook(): Book
    {
        $group = GenreGroup::query()->create([
            'name' => 'Litterature',
            'slug' => 'litterature',
            'position' => 1,
        ]);

        $category = Category::factory()->create();
        $genre = Genre::query()->create([
            'name' => 'Roman',
            'genre_group_id' => $group->id,
        ]);

        return Book::factory()->create([
            'category_id' => $category->id,
            'genre_id' => $genre->id,
        ]);
    }
}
