<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenreGroupSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $groups = [
            ['name' => 'Récits imaginaires', 'slug' => 'recits-imaginaires', 'position' => 1],
            ['name' => 'Écrits poétiques', 'slug' => 'ecrits-poetiques', 'position' => 2],
            ['name' => 'Textes scientifiques', 'slug' => 'textes-scientifiques', 'position' => 3],
            ['name' => 'Ouvrages pédagogiques', 'slug' => 'ouvrages-pedagogiques', 'position' => 4],
            ['name' => 'Vies racontées', 'slug' => 'vies-racontees', 'position' => 5],
        ];

        foreach ($groups as $g) {
            DB::table('genre_groups')->updateOrInsert(
                ['slug' => $g['slug']],
                ['name' => $g['name'], 'position' => $g['position'], 'updated_at' => $now, 'created_at' => $now]
            );
        }

        $groupByName = DB::table('genre_groups')->pluck('id', 'name');

        $mapping = [
            'Récits imaginaires' => [
                'Roman',
                'Conte / Fable',
                'Théâtre',
                'Bande dessinée',
            ],
            'Écrits poétiques' => [
                'Poésie',
                'Essai',
            ],
            'Textes scientifiques' => [
                'Article scientifique',
                'Mémoire / Thèse académique',
            ],
            'Ouvrages pédagogiques' => [
                'Manuel pédagogique',
                'Documentaire / Rapport',
            ],
            'Vies racontées' => [
                'Biographie',
                'Roman autobiographique',
            ],
        ];

        // S'assurer que tous les genres existent (ajoute Roman autobiographique manquant)
        $allGenres = collect($mapping)->flatten()->unique()->values();
        foreach ($allGenres as $name) {
            DB::table('genres')->updateOrInsert(
                ['name' => $name],
                ['updated_at' => $now, 'created_at' => $now]
            );
        }

        // Appliquer la clé étrangère groupée
        foreach ($mapping as $groupName => $genres) {
            $groupId = $groupByName[$groupName] ?? null;
            if (!$groupId) {
                continue;
            }
            DB::table('genres')
                ->whereIn('name', $genres)
                ->update(['genre_group_id' => $groupId, 'updated_at' => $now]);
        }
    }
}

