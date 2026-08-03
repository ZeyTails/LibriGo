<?php

namespace Database\Seeders;

use App\Enums\DepartmentEnum;
use App\Enums\LevelEnum;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoPlatformTablesSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('fr_FR');

        $this->clearTables();

        $users = User::query()->get();
        $students = $users->where('role', 'Student')->values();
        $teachers = $users->where('role', 'Teacher')->values();
        $admin = $users->firstWhere('role', 'Admin');
        $books = Book::query()->with(['digital', 'physical'])->get();
        $digitalBooks = $books->filter(fn (Book $book) => $book->digital !== null)->values();
        $physicalBooks = $books->filter(fn (Book $book) => $book->physical !== null)->values();
        $categories = DB::table('categories')->pluck('id')->all();

        if ($users->isEmpty() || $books->isEmpty()) {
            return;
        }

        $this->seedFavoriteBooks($students, $books, $faker);
        $this->seedAvailabilityAlerts($students, $physicalBooks, $faker);
        $this->seedReadingProgresses($students, $digitalBooks->isNotEmpty() ? $digitalBooks : $books, $faker);
        $this->seedBookViews($users, $books, $faker);
        $resourceIds = $this->seedPedagogicalResources($teachers, $categories, $faker);
        $this->seedPedagogicalListItems($students, $resourceIds, $faker);
        $this->seedNotifications($users, $books, $faker);
        $this->seedLoanRenewalRequests($students, $admin, $faker);
    }

    private function clearTables(): void
    {
        foreach ([
            'loan_renewal_requests',
            'notifications',
            'pedagogical_list_items',
            'pedagogical_resource_attachments',
            'pedagogical_resources',
            'book_views',
            'reading_progresses',
            'book_availability_alerts',
            'favorite_books',
        ] as $table) {
            DB::table($table)->delete();
        }
    }

    private function seedFavoriteBooks($students, $books, $faker): void
    {
        foreach ($students as $student) {
            $selection = $books->random(min($faker->numberBetween(2, 5), $books->count()));
            $selection = $selection instanceof Book ? collect([$selection]) : $selection;

            foreach ($selection as $book) {
                DB::table('favorite_books')->insert([
                    'user_id' => $student->id,
                    'book_id' => $book->id,
                    'created_at' => now()->subDays($faker->numberBetween(1, 45)),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    private function seedAvailabilityAlerts($students, $physicalBooks, $faker): void
    {
        if ($students->isEmpty() || $physicalBooks->isEmpty()) {
            return;
        }

        $books = $physicalBooks->take(min(6, $physicalBooks->count()));

        foreach ($books as $book) {
            $pickedUsers = $students->random(min(2, $students->count()));
            $pickedUsers = $pickedUsers instanceof User ? collect([$pickedUsers]) : $pickedUsers;

            foreach ($pickedUsers as $user) {
                DB::table('book_availability_alerts')->insert([
                    'book_id' => $book->id,
                    'user_id' => $user->id,
                    'notified_at' => $faker->boolean(50) ? now()->subDays($faker->numberBetween(1, 20)) : null,
                    'created_at' => now()->subDays($faker->numberBetween(5, 35)),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    private function seedReadingProgresses($students, $books, $faker): void
    {
        foreach ($students as $student) {
            $selection = $books->random(min($faker->numberBetween(2, 4), $books->count()));
            $selection = $selection instanceof Book ? collect([$selection]) : $selection;

            foreach ($selection as $book) {
                $pageCount = max(20, (int) ($book->page_count ?? $faker->numberBetween(80, 320)));
                $currentPage = $faker->numberBetween(1, $pageCount);
                $percentage = round(($currentPage / $pageCount) * 100, 3);
                $status = $percentage >= 95 ? 'completed' : 'in_progress';
                $startedAt = now()->subDays($faker->numberBetween(5, 60));
                $completedAt = $status === 'completed' ? now()->subDays($faker->numberBetween(0, 4)) : null;

                DB::table('reading_progresses')->insert([
                    'user_id' => $student->id,
                    'book_id' => $book->id,
                    'current_page' => $currentPage,
                    'page_count' => $pageCount,
                    'percentage' => $percentage,
                    'status' => $status,
                    'total_time_ms' => $faker->numberBetween(300000, 7200000),
                    'session_time_ms' => $faker->numberBetween(60000, 540000),
                    'last_read_at' => now()->subDays($faker->numberBetween(0, 7)),
                    'started_at' => $startedAt,
                    'completed_at' => $completedAt,
                    'metadata' => json_encode(['source' => 'demo-seeder'], JSON_UNESCAPED_UNICODE),
                    'created_at' => $startedAt,
                    'updated_at' => now(),
                ]);
            }
        }
    }

    private function seedBookViews($users, $books, $faker): void
    {
        foreach ($books->take(min(20, $books->count())) as $book) {
            $viewers = $users->random(min($faker->numberBetween(2, 5), $users->count()));
            $viewers = $viewers instanceof User ? collect([$viewers]) : $viewers;

            foreach ($viewers as $index => $user) {
                $viewedAt = now()->subDays($faker->numberBetween(0, 20))->setTime($faker->numberBetween(8, 22), $faker->numberBetween(0, 59));

                DB::table('book_views')->insert([
                    'book_id' => $book->id,
                    'user_id' => $user->id,
                    'session_id' => null,
                    'viewed_on' => $viewedAt->toDateString(),
                    'viewed_at' => $viewedAt,
                    'created_at' => $viewedAt,
                    'updated_at' => $viewedAt,
                ]);
            }
        }
    }

    /**
     * @return array<int, int>
     */
    private function seedPedagogicalResources($teachers, array $categories, $faker): array
    {
        if ($teachers->isEmpty()) {
            return [];
        }

        $resources = [
            ['title' => 'Introduction aux reseaux', 'type' => 'cours', 'file' => 'introduction-reseaux.pdf'],
            ['title' => 'Base de donnees relationnelles', 'type' => 'support', 'file' => 'base-donnees.pdf'],
            ['title' => 'Algorithmique avancee', 'type' => 'tp', 'file' => 'algorithmique-avancee.pdf'],
            ['title' => 'Architecture TCP IP', 'type' => 'cours', 'file' => 'architecture-tcp-ip.pdf'],
        ];

        $ids = [];

        foreach ($resources as $index => $resource) {
            $teacher = $teachers[$index % $teachers->count()];
            $createdAt = now()->subDays(20 - $index);
            $id = DB::table('pedagogical_resources')->insertGetId([
                'title' => $resource['title'],
                'slug' => Str::slug($resource['title']) . '-' . ($index + 1),
                'type' => $resource['type'],
                'description' => 'Ressource pedagogique de demonstration pour la plateforme LibriGo.',
                'cover' => null,
                'language' => 'fr',
                'page_count' => $faker->numberBetween(20, 140),
                'uploaded_by_user_id' => $teacher->id,
                'category_id' => $categories[array_rand($categories)] ?? null,
                'department_code' => DepartmentEnum::ITER->value,
                'specialization_code' => 'Reseaux et systemes',
                'course_name' => $resource['title'],
                'academic_year' => '2025-2026',
                'semester' => $faker->randomElement(['Semestre 1', 'Semestre 2']),
                'level' => LevelEnum::L3->value,
                'file_format' => 'pdf',
                'file_path' => 'pedagogical-resources/files/' . $resource['file'],
                'original_filename' => $resource['file'],
                'mime_type' => 'application/pdf',
                'file_size_bytes' => $faker->numberBetween(150000, 1200000),
                'visibility' => $faker->randomElement(['students', 'public']),
                'status' => 'approved',
                'is_downloadable' => true,
                'is_readable_online' => true,
                'published_at' => $createdAt->copy()->addDay(),
                'created_at' => $createdAt,
                'updated_at' => now(),
            ]);

            $ids[] = $id;

            DB::table('pedagogical_resource_attachments')->insert([
                'pedagogical_resource_id' => $id,
                'file_path' => 'pedagogical-resources/attachments/annexe-' . ($index + 1) . '.pdf',
                'original_filename' => 'annexe-' . ($index + 1) . '.pdf',
                'file_format' => 'pdf',
                'mime_type' => 'application/pdf',
                'file_size_bytes' => $faker->numberBetween(50000, 300000),
                'display_order' => 1,
                'created_at' => $createdAt,
                'updated_at' => now(),
            ]);
        }

        return $ids;
    }

    private function seedPedagogicalListItems($students, array $resourceIds, $faker): void
    {
        if ($students->isEmpty() || $resourceIds === []) {
            return;
        }

        foreach ($students->take(min(8, $students->count())) as $student) {
            $picked = collect($resourceIds)
                ->shuffle()
                ->take(min(2, count($resourceIds)))
                ->values();

            foreach ($picked as $resourceId) {
                DB::table('pedagogical_list_items')->insert([
                    'user_id' => $student->id,
                    'pedagogical_resource_id' => $resourceId,
                    'created_at' => now()->subDays($faker->numberBetween(1, 12)),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    private function seedNotifications($users, $books, $faker): void
    {
        foreach ($users as $user) {
            $book = $books[$faker->numberBetween(0, $books->count() - 1)];
            $createdAt = now()->subDays($faker->numberBetween(0, 10));

            DB::table('notifications')->insert([
                'id' => (string) Str::uuid(),
                'type' => 'App\\Notifications\\DemoNotification',
                'notifiable_type' => User::class,
                'notifiable_id' => $user->id,
                'data' => json_encode([
                    'title' => 'Nouvelle activite',
                    'message' => 'Le livre "' . $book->title . '" suscite de l interesse en ce moment.',
                ], JSON_UNESCAPED_UNICODE),
                'read_at' => $faker->boolean(55) ? $createdAt->copy()->addHours($faker->numberBetween(1, 24)) : null,
                'created_at' => $createdAt,
                'updated_at' => now(),
            ]);
        }
    }

    private function seedLoanRenewalRequests($students, ?User $admin, $faker): void
    {
        $loans = Loan::query()->whereIn('user_id', $students->pluck('id'))->take(8)->get();
        if ($loans->isEmpty()) {
            return;
        }

        $statuses = ['pending', 'approved', 'rejected', 'cancelled'];

        foreach ($loans as $index => $loan) {
            $status = $statuses[$index % count($statuses)];
            $createdAt = now()->subDays($faker->numberBetween(1, 18));
            $requestedDays = $faker->randomElement([3, 5, 7, 10]);
            $reviewedAt = $status === 'pending' ? null : $createdAt->copy()->addDays($faker->numberBetween(1, 3));

            DB::table('loan_renewal_requests')->insert([
                'loan_id' => $loan->id,
                'user_id' => $loan->user_id,
                'requested_days' => $requestedDays,
                'current_due_at' => $loan->due_at,
                'requested_due_at' => optional($loan->due_at)->copy()?->addDays($requestedDays),
                'reason' => 'Besoin de plus de temps pour terminer la lecture.',
                'status' => $status,
                'reviewed_by_user_id' => $reviewedAt ? $admin?->id : null,
                'reviewed_at' => $reviewedAt,
                'admin_note' => $status === 'pending' ? null : $this->adminNoteForStatus($status),
                'created_at' => $createdAt,
                'updated_at' => now(),
            ]);
        }
    }

    private function adminNoteForStatus(string $status): string
    {
        return match ($status) {
            'approved' => 'Demande approuvee pour permettre la poursuite de la lecture.',
            'rejected' => 'Demande rejetee car le delai maximal a deja ete atteint.',
            'cancelled' => 'Demande annulee a la demande de l utilisateur.',
            default => 'En attente de traitement.',
        };
    }
}
