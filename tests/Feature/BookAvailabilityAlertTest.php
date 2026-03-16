<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookAvailabilityAlert;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookAvailabilityAlertTest extends TestCase
{
    use RefreshDatabase;

    public function test_out_of_stock_physical_book_page_offers_availability_alert(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create([
            'edition_type' => 'Papier',
        ]);

        $book->physical()->update([
            'copies_total' => 3,
            'copies_available' => 0,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('books.show', [
                'book' => $book->id,
                'slug' => $book->slug,
            ]));

        $response
            ->assertOk()
            ->assertSee('En rupture')
            ->assertSee('Etre informe')
            ->assertDontSee('3 jours');
    }

    public function test_authenticated_user_can_subscribe_to_book_availability_alert(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create([
            'edition_type' => 'Papier',
        ]);

        $book->physical()->update([
            'copies_total' => 2,
            'copies_available' => 0,
        ]);

        $response = $this
            ->actingAs($user)
            ->from(route('books.show', ['book' => $book->id, 'slug' => $book->slug]))
            ->post(route('books.availability-alert.store', ['book' => $book->id]));

        $response
            ->assertRedirect(route('books.show', ['book' => $book->id, 'slug' => $book->slug]))
            ->assertSessionHas('status', 'availability-alert-created');

        $this->assertDatabaseHas('book_availability_alerts', [
            'book_id' => $book->id,
            'user_id' => $user->id,
        ]);

        $this->post(route('books.availability-alert.store', ['book' => $book->id]));

        $this->assertSame(
            1,
            BookAvailabilityAlert::query()
                ->where('book_id', $book->id)
                ->where('user_id', $user->id)
                ->count()
        );
    }
}
