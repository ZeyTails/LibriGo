<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $categories = [
            'Littérature & Arts',
            'Sciences & Technologie',
            'Histoire & Civilisations',
            'Culture & Traditions africaines',
            'Philosophie & Religion',
            'Langues & Communication',
            'Économie & Société',
        ];

        $rows = array_map(function ($name) use ($now) {
            return [
                'name' => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }, $categories);

        DB::table('categories')->insertOrIgnore($rows);
    }
}

