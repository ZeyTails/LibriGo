<?php

namespace Database\Seeders;

use App\Enums\DepartmentEnum;
use App\Enums\LevelEnum;
use App\Enums\SpecializationEnum;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DemoUsersSeeder extends Seeder
{
    private const IVORIAN_FIRST_NAMES = [
        'Jean', 'Mariam', 'Nadia', 'Serge', 'Aminata', 'Yao', 'Mireille', 'Wilfried',
        'Prisca', 'Armand', 'Clarisse', 'Landry', 'Murielle', 'Boris', 'Grâce', 'Brice',
        'Carine', 'Didier', 'Estelle', 'Fabrice', 'Gisèle', 'N' . "'" . 'Guessan', 'Hervé', 'Inès',
    ];

    private const IVORIAN_LAST_NAMES = [
        'Koffi', 'Kouassi', 'Konan', 'Yao', 'Aka', 'Bamba', 'Coulibaly', 'Traoré',
        'Ouattara', 'Kouadio', 'N' . "'" . 'Guessan', 'Ahoua', 'Assi', 'Kacou', 'Zadi', 'Kouamé',
        'Niamké', 'Amani', 'Tano', 'Kéita', 'Boni', 'Gnahoré', 'Dago', 'N' . "'" . 'Dri',
    ];

    private const MAIL_DOMAINS = [
        'gmail.com', 'icloud.com', 'yahoo.fr', 'outlook.com',
    ];

    public function run(): void
    {
        $faker = fake('fr_FR');
        $seedTag = now()->format('ymdHis') . Str::lower(Str::random(4));
        $hasBioColumn = Schema::hasColumn('users', 'bio');
        $departmentValues = array_column(DepartmentEnum::cases(), 'value');
        $levelValues = array_column(LevelEnum::cases(), 'value');
        $specializationValues = array_column(SpecializationEnum::cases(), 'value');
        $usedEmails = [];
        $usedUsernames = [];

        $this->createAdminUser($faker, $hasBioColumn, $usedEmails, $usedUsernames);

        for ($index = 1; $index <= 10; $index++) {
            [$firstName, $lastName] = $this->makeIvorianIdentity($faker, $index);

            $payload = [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'username' => $this->uniqueUsername($firstName, $lastName, $index, $usedUsernames),
                'email' => $this->uniqueEmail($firstName, $lastName, $faker, $usedEmails),
                'phone' => $this->fakePhone($faker),
                'password' => '12345678',
                'registered_at' => Carbon::instance($faker->dateTimeBetween('-10 months', '-2 weeks')),
                'last_login' => Carbon::instance($faker->dateTimeBetween('-20 days', 'now')),
                'status' => $faker->randomElement(['online', 'offline']),
                'gender' => $faker->randomElement(['Male', 'Female']),
                'role' => 'Student',
                'email_verified_at' => now(),
            ];

            if ($hasBioColumn) {
                $payload['bio'] = $faker->sentence(12);
            }

            $user = User::query()->create($payload);

            $user->student()->create([
                'major' => $faker->randomElement($departmentValues),
                'level' => $faker->randomElement($levelValues),
            ]);
        }

        for ($index = 1; $index <= 4; $index++) {
            [$firstName, $lastName] = $this->makeIvorianIdentity($faker, $index + 20);
            $initials = Str::upper(Str::substr($lastName, 0, 1) . Str::substr($firstName, 0, 1));

            $payload = [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'username' => $this->uniqueUsername($firstName, $lastName, $index + 30, $usedUsernames),
                'email' => $this->uniqueEmail($firstName, $lastName, $faker, $usedEmails),
                'phone' => $this->fakePhone($faker),
                'password' => '12345678',
                'registered_at' => Carbon::instance($faker->dateTimeBetween('-14 months', '-1 month')),
                'last_login' => Carbon::instance($faker->dateTimeBetween('-30 days', 'now')),
                'status' => $faker->randomElement(['online', 'offline']),
                'gender' => $faker->randomElement(['Male', 'Female']),
                'role' => 'Teacher',
                'email_verified_at' => now(),
            ];

            if ($hasBioColumn) {
                $payload['bio'] = $faker->sentence(16);
            }

            $user = User::query()->create($payload);

            $user->teacher()->create([
                'departments' => $faker->randomElements($departmentValues, random_int(1, 2)),
                'specializations' => $faker->randomElements($specializationValues, random_int(2, 4)),
                'matricule' => sprintf(
                    'UTT-%s%s%s%02d',
                    now()->format('Y'),
                    $initials,
                    Str::upper(Str::substr($seedTag, -2)),
                    $index
                ),
            ]);
        }
    }

    private function fakePhone($faker): string
    {
        return $faker->randomElement(['01', '05', '07']) . $faker->numerify('########');
    }

    /**
     * @param array<string, bool> $usedEmails
     * @param array<string, bool> $usedUsernames
     */
    private function createAdminUser($faker, bool $hasBioColumn, array &$usedEmails, array &$usedUsernames): void
    {
        $firstName = 'Ahou';
        $lastName = 'Konan';

        $payload = [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'username' => $this->uniqueUsername($firstName, $lastName, 99, $usedUsernames),
            'email' => $this->uniqueEmail($firstName, $lastName, $faker, $usedEmails),
            'phone' => '0700000000',
            'password' => '00000000',
            'registered_at' => now()->subMonths(12),
            'last_login' => now()->subDays(1),
            'status' => 'online',
            'gender' => 'Male',
            'role' => 'Admin',
            'email_verified_at' => now(),
        ];

        if ($hasBioColumn) {
            $payload['bio'] = 'Administrateur de demonstration LibriGo.';
        }

        User::query()->create($payload);
    }

    /**
     * @return array{0:string,1:string}
     */
    private function makeIvorianIdentity($faker, int $offset): array
    {
        $firstName = self::IVORIAN_FIRST_NAMES[$offset % count(self::IVORIAN_FIRST_NAMES)];
        $lastName = self::IVORIAN_LAST_NAMES[($offset * 3) % count(self::IVORIAN_LAST_NAMES)];

        if ($faker->boolean(35)) {
            $firstName = self::IVORIAN_FIRST_NAMES[array_rand(self::IVORIAN_FIRST_NAMES)];
            $lastName = self::IVORIAN_LAST_NAMES[array_rand(self::IVORIAN_LAST_NAMES)];
        }

        return [$firstName, $lastName];
    }

    /**
     * @param array<string, bool> $usedEmails
     */
    private function uniqueEmail(string $firstName, string $lastName, $faker, array &$usedEmails): string
    {
        $baseA = $this->normalizeEmailPart($lastName . $firstName);
        $baseB = $this->normalizeEmailPart($firstName . $lastName);

        do {
            $local = $faker->boolean()
                ? $baseA . $faker->numberBetween(10, 99)
                : $baseB . $faker->numberBetween(10, 99);
            $email = $local . '@' . $faker->randomElement(self::MAIL_DOMAINS);
        } while (isset($usedEmails[$email]));

        $usedEmails[$email] = true;

        return $email;
    }

    /**
     * @param array<string, bool> $usedUsernames
     */
    private function uniqueUsername(string $firstName, string $lastName, int $index, array &$usedUsernames): string
    {
        $base = $this->normalizeEmailPart($firstName . $lastName);
        $candidate = $base . str_pad((string) $index, 2, '0', STR_PAD_LEFT);
        $suffix = 2;

        while (isset($usedUsernames[$candidate])) {
            $candidate = $base . str_pad((string) ($index + $suffix), 2, '0', STR_PAD_LEFT);
            $suffix++;
        }

        $usedUsernames[$candidate] = true;

        return $candidate;
    }

    private function normalizeEmailPart(string $value): string
    {
        return Str::of(Str::ascii($value))
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', '')
            ->toString();
    }
}
