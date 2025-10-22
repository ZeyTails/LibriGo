<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use App\Enums\DepartmentEnum;
use App\Enums\LevelEnum;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OnboardingStudent extends Component
{
    public string $username = '';
    public ?string $usernameStatus = null; // available | taken | null
    public string $gender = '';
    public string $phone  = '';
    public string $level  = '';
    public string $major  = '';

    public array $levelOptions = [];
    public array $majorOptions = [];

    public function mount()
    {
        if (! session()->has('google_user')) {
            return redirect()->route('login');
        }
        if (session('onboarding_role', 'Student') !== 'Student') {
            return redirect()->route('onboarding.teacher');
        }
        $this->levelOptions = array_column(LevelEnum::cases(), 'value');
        $this->majorOptions = array_column(DepartmentEnum::cases(), 'value');
    }

    public function render()
    {
        return view('livewire.auth.onboarding-student')->layout('layouts.plain');
    }

    public function updatedUsername($value): void
    {
        $this->username = trim($value);
        if ($this->username === '' || mb_strlen($this->username) < 3) {
            $this->usernameStatus = null; return;
        }
        $this->usernameStatus = User::where('username', $this->username)->exists() ? 'taken' : 'available';
    }

    public function updatedPhone($value): void
    {
        $digits = preg_replace('/\D+/', '', (string)$value);
        $this->phone = mb_substr($digits, 0, 10);
    }

    public function getReadyProperty(): bool
    {
        return $this->username !== '' && mb_strlen($this->username) >= 3 && $this->usernameStatus === 'available'
            && $this->gender !== '' && $this->phone !== '' && $this->level !== '' && $this->major !== '';
    }

    public function submit()
    {
        $google = session('google_user');
        if (! $google) return redirect()->route('login');

        $this->validate([
            'username' => ['required','string','min:3','max:50','unique:users,username'],
            'gender'   => ['required','in:Male,Female'],
            'phone'    => ['nullable','regex:/^\d{1,10}$/'],
            'level'    => ['required','in:'.implode(',', $this->levelOptions)],
            'major'    => ['required','in:'.implode(',', $this->majorOptions)],
        ], [], [
            'username' => "nom d’utilisateur",
            'gender'   => 'genre',
            'phone'    => 'numéro',
            'level'    => 'niveau',
            'major'    => 'filière',
        ]);

        [$first, $last] = $this->splitName($google['name'] ?? '');
        $user = User::create([
            'first_name' => $first ?: '',
            'last_name'  => $last ?: '',
            'username'   => $this->username,
            'email'      => $google['email'],
            'phone'      => $this->phone ?: null,
            'gender'     => $this->gender ?: null,
            'password'   => Hash::make(Str::random(32)),
            'avatar'     => $google['avatar'] ?? null,
            'role'       => 'Student',
            'status'     => 'offline',
            'provider'   => 'google',
            'provider_id'=> $google['id'] ?? null,
            'email_verified_at'=> ($google['email_verified'] ?? false) ? now() : null,
        ]);

        $user->student()->create([
            'major' => $this->major,
            'level' => $this->level,
        ]);

        session()->forget('google_user');
        session()->forget('onboarding_role');
        Auth::login($user, remember: true);
        return redirect()->route('dashboard');
    }

    private function splitName(?string $name): array
    {
        if (!$name) return [null, null];
        $parts = preg_split('/\s+/', trim($name));
        $first = array_shift($parts);
        $last  = implode(' ', $parts);
        return [$first, $last ?: null];
    }
}

