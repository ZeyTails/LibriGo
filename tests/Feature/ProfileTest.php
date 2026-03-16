<?php

namespace Tests\Feature;

use App\Enums\SpecializationEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/communaute');

        $response
            ->assertOk()
            ->assertSee('Communaute')
            ->assertSee('Rechercher un utilisateur', false);
    }

    public function test_community_search_returns_matching_users(): void
    {
        $user = User::factory()->create();
        $matchingUser = User::factory()->create([
            'username' => 'ZeyTails',
            'first_name' => 'Bamba',
            'last_name' => 'Mohamed',
        ]);
        $otherUser = User::factory()->create([
            'username' => 'AtlasReader',
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/communaute?q=Zey');

        $response
            ->assertOk()
            ->assertSee($matchingUser->username)
            ->assertDontSee($otherUser->username);
    }

    public function test_student_can_filter_community_by_same_level(): void
    {
        $user = User::factory()->create([
            'role' => 'Student',
        ]);
        $user->student()->create([
            'major' => 'ITER',
            'level' => 'Licence 3',
        ]);

        $sameLevelUser = User::factory()->create([
            'username' => 'same.level.reader',
            'role' => 'Student',
        ]);
        $sameLevelUser->student()->create([
            'major' => 'GCV',
            'level' => 'Licence 3',
        ]);

        $otherLevelUser = User::factory()->create([
            'username' => 'other.level.reader',
            'role' => 'Student',
        ]);
        $otherLevelUser->student()->create([
            'major' => 'ITER',
            'level' => 'Master 1',
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/communaute?filter=same_level');

        $response
            ->assertOk()
            ->assertSee('Même niveau')
            ->assertSee($sameLevelUser->username)
            ->assertDontSee($otherLevelUser->username);
    }

    public function test_student_can_filter_community_by_same_department(): void
    {
        $user = User::factory()->create([
            'role' => 'Student',
        ]);
        $user->student()->create([
            'major' => 'ITER',
            'level' => 'Licence 3',
        ]);

        $sameDepartmentUser = User::factory()->create([
            'username' => 'same.department.reader',
            'role' => 'Student',
        ]);
        $sameDepartmentUser->student()->create([
            'major' => 'ITER',
            'level' => 'Master 1',
        ]);

        $otherDepartmentUser = User::factory()->create([
            'username' => 'other.department.reader',
            'role' => 'Student',
        ]);
        $otherDepartmentUser->student()->create([
            'major' => 'GCV',
            'level' => 'Licence 3',
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/communaute?filter=same_department');

        $response
            ->assertOk()
            ->assertSee('Même département')
            ->assertSee($sameDepartmentUser->username)
            ->assertDontSee($otherDepartmentUser->username);
    }

    public function test_student_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create([
            'role' => 'Student',
            'gender' => 'Male',
        ]);

        $user->student()->create([
            'major' => 'ITER',
            'level' => 'Licence 1',
        ]);

        $response = $this
            ->actingAs($user)
            ->from('/parametres')
            ->patch('/parametres', [
                'username' => 'student.profile',
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => 'student.updated@example.com',
                'phone' => '0102030405',
                'gender' => 'Male',
                'bio' => 'Bio etudiant mise a jour',
                'student_major' => 'GMPE',
                'student_level' => 'Master 1',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/parametres');

        $user->refresh();

        $this->assertSame('student.profile', $user->username);
        $this->assertSame('student.updated@example.com', $user->email);
        $this->assertSame('0102030405', $user->phone);
        $this->assertSame('Bio etudiant mise a jour', $user->bio);
        $this->assertNull($user->email_verified_at);
        $this->assertSame('GMPE', $user->student->major);
        $this->assertSame('Master 1', $user->student->level);
    }

    public function test_teacher_profile_information_can_be_updated_without_changing_matricule(): void
    {
        $user = User::factory()->create([
            'role' => 'Teacher',
            'gender' => 'Female',
        ]);

        $user->teacher()->create([
            'departments' => ['ITER'],
            'specializations' => [SpecializationEnum::PHYSIQUE->value],
            'matricule' => 'UTT-2026AB123',
        ]);

        $response = $this
            ->actingAs($user)
            ->from('/parametres')
            ->patch('/parametres', [
                'username' => $user->username,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'phone' => '0607080910',
                'gender' => 'Female',
                'bio' => 'Bio professeur mise a jour',
                'teacher_departments' => ['SEG', 'GCV'],
                'teacher_specializations' => [
                    SpecializationEnum::PHYSIQUE->value,
                    SpecializationEnum::ECONOMIE_GENERALE->value,
                ],
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/parametres');

        $user->refresh();

        $this->assertSame('0607080910', $user->phone);
        $this->assertSame('Bio professeur mise a jour', $user->bio);
        $this->assertSame(['SEG', 'GCV'], $user->teacher->departments);
        $this->assertSame([
            SpecializationEnum::PHYSIQUE->value,
            SpecializationEnum::ECONOMIE_GENERALE->value,
        ], $user->teacher->specializations);
        $this->assertSame('UTT-2026AB123', $user->teacher->matricule);
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/parametres', [
                'password' => '12345678',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/parametres')
            ->delete('/parametres', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/parametres');

        $this->assertNotNull($user->fresh());
    }

    public function test_notification_preferences_can_be_updated(): void
    {
        $user = User::factory()->create([
            'subscriptions' => null,
        ]);

        $response = $this
            ->actingAs($user)
            ->from('/parametres')
            ->patch('/parametres', [
                'notifications_form' => '1',
                'notif_due_date' => '1',
                'notif_password_changed' => '1',
                'notif_recommendations' => '1',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/parametres');

        $user->refresh();

        $this->assertSame([
            'email' => [
                'due_date' => true,
                'promotions' => false,
                'password_changed' => true,
            ],
            'in_app' => [
                'recommendations' => true,
                'new_books' => false,
            ],
        ], $user->subscriptions);
    }
}
