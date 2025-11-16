<?php

namespace Database\Factories;

use App\Models\DigitalBook;
use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DigitalBook>
 */
class DigitalBookFactory extends Factory
{
    protected $model = DigitalBook::class;

    public function definition(): array
    {
        $faker = $this->faker;
        return [
            'book_id' => Book::factory(),
            'modern_publisher' => $faker->company(),
            'modern_publication_date' => $faker->dateTimeBetween('-5 years', 'now'),
            'file_format' => $faker->randomElement(['pdf', 'epub', 'cbr']),
            'file_size_mb' => $faker->numberBetween(2, 120),
            'licence' => $faker->randomElement(['DRM', 'NoDRM']),
        ];
    }
}
