<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        // Enregistre l'intention d'onboarding selon la page émettrice
        $role = request()->string('role')->toString();
        $role = in_array($role, ['Student','Teacher'], true) ? $role : 'Student';
        session(['onboarding_role' => $role]);

        return Socialite::driver('google')
            ->scopes(['openid','profile','email'])
            ->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            $googleUser = Socialite::driver('google')->stateless()->user();
        }

        // 1) compte déjà lié à Google ?
        $user = User::where('provider', 'google')
            ->where('provider_id', $googleUser->getId())
            ->first();

        // 2) sinon, compte existant par email ?
        if (! $user) {
            $user = User::where('email', $googleUser->getEmail())->first();
        }

        if ($user) {
            // mets à jour les infos externes utiles (avatar, provider…) si tu veux
            $user->update([
                'provider'    => 'google',
                'provider_id' => $googleUser->getId(),
                'avatar'      => $googleUser->getAvatar(), // tu as déjà la colonne
                // 'email_verified_at' => now(), // (optionnel) si tu fais confiance à Google
            ]);

            Auth::login($user, remember: true);
            return redirect()->route('dashboard');
        }

        // 3) Nouveau : stocker temporairement ce que Google fournit et aller sur onboarding selon le rôle
        session([
            'google_user' => [
                'id'             => $googleUser->getId(),
                'name'           => $googleUser->getName(),
                'email'          => $googleUser->getEmail(),
                'avatar'         => $googleUser->getAvatar(),
                'email_verified' => $googleUser->user['email_verified'] ?? false,
            ]
        ]);
        $role = session('onboarding_role', 'Student');
        return $role === 'Teacher'
            ? redirect()->route('onboarding.teacher')
            : redirect()->route('onboarding.student');
    }
}
