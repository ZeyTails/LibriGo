<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Enums\DepartmentEnum;
use App\Enums\LevelEnum;
use App\Enums\SpecializationEnum;
// Pas d'email de confirmation pour OAuth Google

class OnboardingController extends Controller
{
    public function show()
    {
        $google = session('google_user');
        if (! $google) return redirect()->route('login');

        return view('auth.onboarding', [
            'google'          => $google,
            'departments'     => array_column(DepartmentEnum::cases(), 'value'),
            'levels'          => array_column(LevelEnum::cases(), 'value'),
            'specializations' => array_column(SpecializationEnum::cases(), 'value'),
        ]);
    }

    public function store(Request $request)
    {
        $google = session('google_user');
        if (! $google) return redirect()->route('login');

        $depValues  = implode(',', array_column(DepartmentEnum::cases(), 'value'));
        $lvlValues  = implode(',', array_column(LevelEnum::cases(), 'value'));
        $specValues = implode(',', array_column(SpecializationEnum::cases(), 'value'));

        $validated = $request->validate([
            'username' => ['required','string','max:50','unique:users,username'],
            'role'     => ['required','in:Student,Teacher'],
            'phone'    => ['nullable','string','max:20'],
            'gender'   => ['nullable','in:Male,Female'],

            // Student
            'major' => [Rule::requiredIf(fn()=> $request->role==='Student'), 'in:'.$depValues],
            'level' => [Rule::requiredIf(fn()=> $request->role==='Student'), 'in:'.$lvlValues],

            // Teacher
            'departments'       => [Rule::requiredIf(fn()=> $request->role==='Teacher'),'array','min:1'],
            'departments.*'     => ['in:'.$depValues],
            'specializations'   => [Rule::requiredIf(fn()=> $request->role==='Teacher'),'array','min:1'],
            'specializations.*' => ['in:'.$specValues],
        ]);

        // Création du User final (sans toucher à avatar, qui existe déjà)
        [$first, $last] = self::splitName($google['name']);

        $user = User::create([
            'first_name'       => $first ?: '',
            'last_name'        => $last ?: '',
            'username'         => $validated['username'],
            'email'            => $google['email'],
            'phone'            => $validated['phone'] ?? null,
            'gender'           => $validated['gender'] ?? null,
            'password'         => Hash::make(Str::random(32)), // non utilisé, c’est du OAuth
            'avatar'           => $google['avatar'],
            'role'             => $validated['role'],
            'status'           => 'offline',
            'provider'         => 'google',
            'provider_id'      => $google['id'],
            'email_verified_at'=> $google['email_verified'] ? now() : null,
        ]);

        if ($user->role === 'Student') {
            $user->student()->create([
                'major' => $validated['major'],
                'level' => $validated['level'],
            ]);
        } else {
            $user->teacher()->create([
                'departments'     => array_values($validated['departments']),
                'specializations' => array_values($validated['specializations']),
            ]);
        }

        session()->forget('google_user');
        Auth::login($user, remember: true);
        // Compte Google: pas d'email de confirmation, éventuel email de bienvenue possible ici

        return redirect()->route('dashboard');
    }

    private static function splitName(?string $name): array
    {
        if (!$name) return [null, null];
        $parts = preg_split('/\s+/', trim($name));
        $first = array_shift($parts);
        $last  = implode(' ', $parts);
        return [$first, $last ?: null];
    }
}
