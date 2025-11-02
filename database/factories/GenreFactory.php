<?php

namespace Database\Factories;

use App\Models\Genre;
use App\Models\GenreGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Genre>
 */
class GenreFactory extends Factory
{
    protected $model = Genre::class;

    public function definition(): array
    {
        $groupId = GenreGroup::inRandomOrder()->value('id');
        return [
            'name' => ucfirst($this->faker->unique()->words(mt_rand(1, 3), true)),
            'genre_group_id' => $groupId,
        ];
    }
}

