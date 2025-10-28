<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $genres = [
            'Roman',
            'Poésie',
            'Conte / Fable',
            'Théâtre',
            'Biographie',
            'Essai',
            'Manuel pédagogique',
            'Article scientifique',
            'Bande dessinée',
            'Documentaire / Rapport',
            'Mémoire / Thèse académique',
        ];

        $rows = array_map(function ($name) use ($now) {
            return [
                'name' => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }, $genres);

        DB::table('genres')->insertOrIgnore($rows);
    }
}
