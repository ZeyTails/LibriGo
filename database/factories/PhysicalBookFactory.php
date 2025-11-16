<?php

namespace Database\Factories;

use App\Models\PhysicalBook;
use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PhysicalBook>
 */
class PhysicalBookFactory extends Factory
{
    protected $model = PhysicalBook::class;

    public function definition(): array
    {
        $faker = $this->faker;
        return [
            'book_id' => Book::factory(),
            'weight_g' => $faker->numberBetween(150, 1250),
            'height_cm' => $faker->randomFloat(2, 18, 30),
            'width_cm' => $faker->randomFloat(2, 11, 22),
            'thickness_cm' => $faker->randomFloat(2, 0.8, 5.0),
            'copies_total' => $faker->numberBetween(10, 120),
            'copies_available' => $faker->numberBetween(0, 100),
        ];
    }
}

