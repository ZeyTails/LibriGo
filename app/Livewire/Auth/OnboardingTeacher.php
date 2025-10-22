<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use App\Models\Teacher;
use App\Enums\DepartmentEnum;
use App\Enums\SpecializationEnum;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OnboardingTeacher extends Component
{
    public int $phase = 1; // 1A, 1B (2)

    public string $username = '';
    public ?string $usernameStatus = null; // available | taken | null
    public string $gender = '';
    public string $phone  = '';

    public string $matriculePrefix = 'UTT-';
    public string $matriculeSuffix = ''; // YYYYIIXXX (no dashes)
    public ?string $matriculeError = null;

    public array $departments = [];
    public array $specializations = [];

    public array $departmentOptions = [];
    public array $specializationOptions = [];

    public string $expectedInitials = '';
    public string $expectedFirst = '';
    public string $expectedSecond = '';

    public function mount()
    {
        if (! session()->has('google_user')) {
            return redirect()->route('login');
        }
        if (session('onboarding_role', 'Student') !== 'Teacher') {
            return redirect()->route('onboarding.student');
        }
        $google = session('google_user');
        [$first, $last] = $this->splitName($google['name'] ?? '');
        $i1 = $last ? mb_strtoupper(mb_substr(trim($last), 0, 1)) : '';
        $i2 = $first ? mb_strtoupper(mb_substr(trim($first), 0, 1)) : '';
        $this->expectedInitials = $i1.$i2;
        $this->expectedFirst = $i1;
        $this->expectedSecond = $i2;

        $this->departmentOptions = array_column(DepartmentEnum::cases(), 'value');
        $this->specializationOptions = array_column(SpecializationEnum::cases(), 'value');
    }

    public function render()
    {
        return view('livewire.auth.onboarding-teacher')->layout('layouts.plain');
    }

    public function getMatriculeProperty(): string
    {
        return $this->matriculePrefix . $this->matriculeSuffix;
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

    public function updatedMatriculeSuffix($value): void
    {
        $value = mb_strtoupper((string)$value);
        $value = preg_replace('/^UTT-/', '', $value);
        $value = preg_replace('/[^A-Z0-9]/', '', $value);
        $this->matriculeSuffix = mb_substr($value, 0, 9);
        $this->validateMatricule();
    }

    protected function validateMatricule(): void
    {
        $this->matriculeError = null;
        $s = $this->matriculeSuffix;
        if (mb_strlen($s) < 9) return;
        if (!preg_match('/^\d{4}[A-Z]{2}[A-Z0-9]{3}$/', $s)) {
            $this->matriculeError = 'Matricule invalide';
            return;
        }
        // Initiales partielles: si une seule est connue, on n'impose que celle‑ci
        $first = $this->expectedFirst;
        $second = $this->expectedSecond;
        if ($first !== '' && $second !== '') {
            if (mb_substr($s, 4, 2) !== ($first.$second)) { $this->matriculeError = 'Matricule invalide'; return; }
        } elseif ($first !== '' && $second === '') {
            if (mb_substr($s, 4, 1) !== $first) { $this->matriculeError = 'Matricule invalide'; return; }
        } elseif ($first === '' && $second !== '') {
            if (mb_substr($s, 5, 1) !== $second) { $this->matriculeError = 'Matricule invalide'; return; }
        }
        if (Teacher::where('matricule', $this->matricule)->exists()) {
            $this->matriculeError = 'Ce matricule est déjà utilisé';
        }
    }

    public function getPhase1ReadyProperty(): bool
    {
        return $this->username !== '' && mb_strlen($this->username) >= 3 && $this->usernameStatus === 'available'
            && $this->gender !== '' && $this->phone !== ''
            && mb_strlen($this->matriculeSuffix) === 9 && $this->matriculeError === null;
    }

    public function getPhase2ReadyProperty(): bool
    {
        return count($this->departments) > 0 && count($this->specializations) > 0;
    }

    public function next(): void
    {
        if ($this->phase === 1 && $this->phase1Ready) $this->phase = 2;
    }

    public function back(): void
    {
        if ($this->phase === 2) $this->phase = 1;
    }

    public function submit()
    {
        $google = session('google_user');
        if (! $google) return redirect()->route('login');

        $this->validate([
            'username' => ['required','string','min:3','max:50','unique:users,username'],
            'gender'   => ['required','in:Male,Female'],
            'phone'    => ['nullable','regex:/^\d{1,10}$/'],
            'matriculeSuffix' => ['required','regex:/^\d{4}[A-Z]{2}[A-Z0-9]{3}$/'],
            'departments'       => ['required','array','min:1'],
            'departments.*'     => ['in:'.implode(',', $this->departmentOptions)],
            'specializations'   => ['required','array','min:1'],
            'specializations.*' => ['in:'.implode(',', $this->specializationOptions)],
        ], [], [
            'username' => "nom d’utilisateur",
            'gender'   => 'genre',
            'phone'    => 'numéro',
            'matriculeSuffix' => 'matricule',
            'departments'     => 'départements',
            'specializations' => 'filières',
        ]);

        $this->validateMatricule();
        if ($this->matriculeError !== null) {
            $this->addError('matriculeSuffix', $this->matriculeError);
            $this->phase = 1; return;
        }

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
            'role'       => 'Teacher',
            'status'     => 'offline',
            'provider'   => 'google',
            'provider_id'=> $google['id'] ?? null,
            'email_verified_at'=> ($google['email_verified'] ?? false) ? now() : null,
        ]);

        $user->teacher()->create([
            'departments'     => array_values($this->departments),
            'specializations' => array_values($this->specializations),
            'matricule'       => $this->matricule,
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
