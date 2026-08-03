<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookReview;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoBookReviewsSeeder extends Seeder
{
    private const COMMENTS = [
        5 => [
            'Excellent livre, très prenant du début à la fin.',
            'J ai beaucoup aimé l écriture et la profondeur des personnages.',
            'Une tres belle lecture, je le recommande sans hesitation.',
            'Livre marquant, avec une histoire forte et bien construite.',
        ],
        4 => [
            'Tres bon livre, lecture fluide et interessante.',
            'Belle decouverte, quelques longueurs mais ensemble reussi.',
            'Bon ouvrage, le sujet est bien traite.',
            'Lecture agreable avec plusieurs passages marquants.',
        ],
        3 => [
            'Lecture correcte dans l ensemble, sans etre un coup de coeur.',
            'Sujet interessant mais rythme un peu inegal.',
            'Le livre se lit bien, meme si certains passages m ont moins convaincu.',
            'Avis mitige, mais cela reste une lecture utile.',
        ],
    ];

    public function run(): void
    {
        BookReview::query()->delete();

        $users = User::query()
            ->whereIn('role', ['Student', 'Teacher'])
            ->get();

        $books = Book::query()->get();

        if ($users->isEmpty() || $books->isEmpty()) {
            return;
        }

        foreach ($books as $book) {
            $reviewCount = fake('fr_FR')->numberBetween(1, min(4, $users->count()));
            $selectedUsers = $users->random($reviewCount);
            $selectedUsers = $selectedUsers instanceof User ? collect([$selectedUsers]) : $selectedUsers;

            $ratings = [];

            foreach ($selectedUsers as $user) {
                $rating = fake('fr_FR')->randomElement([3, 4, 4, 5, 5]);
                $ratings[] = $rating;

                BookReview::query()->create([
                    'book_id' => $book->id,
                    'user_id' => $user->id,
                    'rating' => $rating,
                    'comment' => $this->randomComment($rating),
                ]);
            }

            $book->update([
                'ratings_count' => count($ratings),
                'ratings_sum' => array_sum($ratings),
                'avg_rating' => round(array_sum($ratings) / max(1, count($ratings)), 2),
            ]);
        }
    }

    private function randomComment(int $rating): string
    {
        $comments = self::COMMENTS[$rating] ?? self::COMMENTS[4];

        return $comments[array_rand($comments)];
    }
}
