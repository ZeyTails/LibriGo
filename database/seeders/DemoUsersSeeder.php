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
    public function run(): void
    {
        $faker = fake('fr_FR');
        $seedTag = now()->format('ymdHis') . Str::lower(Str::random(4));
        $hasBioColumn = Schema::hasColumn('users', 'bio');
        $departmentValues = array_column(DepartmentEnum::cases(), 'value');
        $levelValues = array_column(LevelEnum::cases(), 'value');
        $specializationValues = array_column(SpecializationEnum::cases(), 'value');

        for ($index = 1; $index <= 7; $index++) {
            $payload = [
                'first_name' => $faker->firstName(),
                'last_name' => $faker->lastName(),
                'username' => sprintf('etu%s%02d', $seedTag, $index),
                'email' => sprintf('etudiant.%02d.%s@librigo.test', $index, $seedTag),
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

        for ($index = 1; $index <= 3; $index++) {
            $firstName = $faker->firstName();
            $lastName = $faker->lastName();
            $initials = Str::upper(Str::substr($lastName, 0, 1) . Str::substr($firstName, 0, 1));

            $payload = [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'username' => sprintf('prof%s%02d', $seedTag, $index),
                'email' => sprintf('prof.%02d.%s@librigo.test', $index, $seedTag),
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
        return '0' . $faker->numerify('#########');
    }
}
