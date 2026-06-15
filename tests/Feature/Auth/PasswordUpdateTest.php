<?php

namespace Tests\Feature\Auth;

use App\Mail\PasswordChangedMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_can_be_updated(): void
    {
        Mail::fake();

        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/parametres')
            ->put('/password', [
                'current_password' => '12345678',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/parametres');

        $this->assertTrue(Hash::check('new-password', $user->refresh()->password));
        Mail::assertSent(PasswordChangedMail::class);
    }

    public function test_correct_password_must_be_provided_to_update_password(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/parametres')
            ->put('/password', [
                'current_password' => 'wrong-password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('updatePassword', 'current_password')
            ->assertRedirect('/parametres');
    }

    public function test_password_changed_email_is_not_sent_when_preference_is_disabled(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'subscriptions' => [
                'email' => [
                    'password_changed' => false,
                ],
            ],
        ]);

        $response = $this
            ->actingAs($user)
            ->from('/parametres')
            ->put('/password', [
                'current_password' => '12345678',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/parametres');

        Mail::assertNothingSent();
    }
}
