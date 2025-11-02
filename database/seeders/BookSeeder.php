<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $count = (int) env('SEED_BOOKS', 200);

        // Créer des livres
        Book::factory($count)->create();
    }
}

