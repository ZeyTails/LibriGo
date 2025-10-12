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

        // 3) Nouveau : stocker temporairement ce que Google fournit et aller sur /onboarding
        session([
            'google_user' => [
                'id'             => $googleUser->getId(),
                'name'           => $googleUser->getName(),
                'email'          => $googleUser->getEmail(),
                'avatar'         => $googleUser->getAvatar(),
                'email_verified' => $googleUser->user['email_verified'] ?? false,
            ]
        ]);

        return redirect()->route('onboarding.show');
    }
}
