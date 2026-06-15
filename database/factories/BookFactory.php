<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Category;
use App\Models\Genre;
use App\Models\PhysicalBook;
use App\Models\DigitalBook;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    protected $model = Book::class;

    public function configure()
    {
        return $this->afterCreating(function (Book $book) {
            if ($book->edition_type === 'Papier') {
                PhysicalBook::factory()->create(['book_id' => $book->id]);
            } else {
                DigitalBook::factory()->create(['book_id' => $book->id]);
            }
        });
    }

    public function definition(): array
    {
        $faker = $this->faker;

        // Ensure related IDs exist; fallback to create if empty when running in isolation
        $categoryId = Category::inRandomOrder()->value('id') ?? Category::factory()->create()->id;
        $genreId = Genre::inRandomOrder()->value('id') ?? Genre::factory()->create()->id;

        $title = rtrim($faker->unique()->sentence(mt_rand(3, 6)), '.') ;
        $subtitle = $faker->boolean(40) ? rtrim($faker->sentence(mt_rand(3, 7)), '.') : null;
        $author = $faker->name();
        $publisher = $faker->company();

        // Ratings
        $ratingsCount = $faker->numberBetween(0, 450);
        $avg = $ratingsCount === 0 ? null : round($faker->randomFloat(2, 2.0, 4.9), 2);
        $ratingsSum = $ratingsCount === 0 ? 0 : (int) round(($avg ?? 0) * $ratingsCount);

        $isbn13 = $faker->unique()->isbn13();

        // Price logic
        $price = $faker->numberBetween(100, 350);
        $discount = $faker->boolean(30)
            ? $faker->numberBetween((int) ceil($price * 0.6), $price - 10)
            : null;

        // Remote placeholder cover to avoid storage dependencies
        $cover = $faker->boolean(85)
            ? sprintf('https://picsum.photos/seed/%s/360/480', Str::slug($isbn13))
            : null;

        return [
            'isbn' => $isbn13,
            'cover' => $cover,
            'title' => $title,
            'slug' => Str::slug($title),
            'subtitle' => $subtitle,
            'short_description' => $faker->paragraph(),
            'long_description' => $faker->paragraphs(asText: true),
            'language' => $faker->randomElement(['fr', 'en']),

            'category_id' => $categoryId,
            'genre_id' => $genreId,
            'tags' => $faker->randomElements([
                'afrique', 'jeunesse', 'scolaire', 'universitaire', 'culture', 'poésie', 'roman', 'histoire', 'sciences'
            ], $faker->numberBetween(0, 4)),

            'publisher' => $publisher,
            'author' => $author,
            'publication_date' => $faker->dateTimeBetween('-15 years', 'now'),
            'page_count' => $faker->numberBetween(80, 850),
            'edition_type' => $faker->randomElement(['Papier', 'Numerique']),
            'publication_city' => $faker->city(),
            'publication_country' => $faker->country(),
            'price' => $price,
            'discount_price' => $discount,

            'ratings_count' => $ratingsCount,
            'ratings_sum' => $ratingsSum,
            'avg_rating' => $avg,
        ];
    }
}
