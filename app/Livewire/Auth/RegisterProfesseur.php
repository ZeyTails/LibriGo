<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use App\Models\Teacher;
use App\Enums\DepartmentEnum;
use App\Enums\SpecializationEnum;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;
use Illuminate\Validation\Rules;

class RegisterProfesseur extends Component
{
    public int $step = 1;

    // Step 1
    public string $email = '';
    public ?bool $emailUnique = null;

    // Step 2 phases
    public int $step2Phase = 1; // 1=username, 2=infos perso, 3=deps & filières

    // Step 2A (username)
    public string $username = '';
    public ?string $usernameStatus = null; // available | taken | null

    // Step 2B (infos personnelles)
    public string $first_name = '';
    public string $last_name  = '';
    public string $gender     = '';
    public string $phone      = '';

    // Matricule
    public string $matriculePrefix = 'UTT-';
    public string $matriculeSuffix = ''; // format: YYYYIIXXX (sans tirets)
    public ?string $matriculeError = null;

    // Step 2C (départements et filières)
    public array $departments = [];
    public array $specializations = [];

    // Step 3 (mot de passe)
    public string $password = '';
    public string $password_confirmation = '';
    public bool   $agreeTerms = false;

    // Options
    public array $genderOptions = ['Homme','Femme'];
    public array $departmentOptions = [];
    public array $specializationOptions = [];

    public function mount(): void
    {
        $this->departmentOptions = array_column(DepartmentEnum::cases(), 'value');
        $this->specializationOptions = array_column(SpecializationEnum::cases(), 'value');
    }

    public function render()
    {
        return view('livewire.auth.register-professeur')->layout('layouts.plain');
    }

    // Helpers
    public function getExpectedInitialsProperty(): string
    {
        $ln = trim($this->last_name);
        $fn = trim($this->first_name);
        $i1 = $ln !== '' ? mb_strtoupper(mb_substr($ln, 0, 1)) : '';
        $i2 = $fn !== '' ? mb_strtoupper(mb_substr($fn, 0, 1)) : '';
        return $i1.$i2;
    }

    public function getMatriculeProperty(): string
    {
        $suffix = trim($this->matriculeSuffix);
        return $this->matriculePrefix . $suffix;
    }

    // Validation rules per (sub)step
    protected function rulesStep1(): array
    {
        return [
            'email' => ['required','email','max:100','unique:users,email'],
        ];
    }

    protected function rulesStep2A(): array
    {
        return [
            'username' => ['required','string','min:3','max:50','unique:users,username'],
        ];
    }

    protected function rulesStep2B(): array
    {
        return [
            'first_name'      => ['required','string','max:50'],
            'last_name'       => ['required','string','max:50'],
            'gender'          => ['required','in:'.implode(',', $this->genderOptions)],
            'phone'           => ['required','regex:/^\d{1,10}$/'],
            // Suffixe saisi sans tirets; unicité vérifiée sur la concat complète
            'matriculeSuffix' => ['required','regex:/^\d{4}[A-Z]{2}[A-Z0-9]{3}$/'],
        ];
    }

    protected function rulesStep2C(): array
    {
        $deps = implode(',', $this->departmentOptions);
        $spec = implode(',', $this->specializationOptions);
        return [
            'departments'       => ['required','array','min:1'],
            'departments.*'     => ['in:'.$deps],
            'specializations'   => ['required','array','min:1'],
            'specializations.*' => ['in:'.$spec],
        ];
    }

    protected function rulesStep3(): array
    {
        return [
            'password'    => ['required','confirmed', Rules\Password::defaults()],
            'agreeTerms'  => ['accepted'],
        ];
    }

    protected array $validationAttributes = [
        'email'           => 'adresse e‑mail',
        'username'        => "nom d’utilisateur",
        'first_name'      => 'prénom',
        'last_name'       => 'nom',
        'gender'          => 'genre',
        'phone'           => 'numéro',
        'matriculeSuffix' => 'matricule',
        'departments'     => 'départements',
        'specializations' => 'filières',
        'password'        => 'mot de passe',
        'agreeTerms'      => 'conditions d’utilisation',
    ];

    protected array $messages = [
        'matriculeSuffix.required' => 'Matricule invalide',
        'matriculeSuffix.regex'    => 'Matricule invalide',
    ];

    // Reactivity
    public function updatedEmail($value): void
    {
        $this->email = trim(mb_strtolower($value));
        if ($this->email === '' || !filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->emailUnique = null;
            return;
        }
        $this->emailUnique = ! User::where('email', $this->email)->exists();
    }

    public function updatedUsername($value): void
    {
        $this->username = trim($value);
        if ($this->username === '' || mb_strlen($this->username) < 3) {
            $this->usernameStatus = null;
            return;
        }
        $this->usernameStatus = User::where('username', $this->username)->exists()
            ? 'taken' : 'available';
    }

    public function updatedPhone($value): void
    {
        $digits = preg_replace('/\D+/', '', (string) $value);
        $this->phone = mb_substr($digits, 0, 10);
    }

    public function updatedMatriculeSuffix($value): void
    {
        // Uppercase, retire un éventuel préfixe saisi, garde uniquement alphanumérique
        $value = mb_strtoupper((string)$value);
        $value = preg_replace('/^UTT-/', '', $value);
        $value = preg_replace('/[^A-Z0-9]/', '', $value); // pas de tirets après UTT-
        $this->matriculeSuffix = mb_substr($value, 0, 9); // 4+2+3
        $this->validateMatricule();
    }

    protected function validateMatricule(): void
    {
        $this->matriculeError = null;
        $suffix = $this->matriculeSuffix;

        // Attendre longueur complète (4+2+3)
        if (mb_strlen($suffix) < 9) {
            return;
        }

        if (!preg_match('/^\d{4}[A-Z]{2}[A-Z0-9]{3}$/', $suffix)) {
            $this->matriculeError = 'Matricule invalide';
            return;
        }

        // Vérifie les initiales au milieu (positions 4-5)
        if ($this->expectedInitials !== '' && mb_substr($suffix, 4, 2) !== $this->expectedInitials) {
            // Message simple demandé: "Matricule invalide"
            $this->matriculeError = 'Matricule invalide';
            return;
        }

        // Unicité (sur concat complète)
        if (Teacher::where('matricule', $this->matricule)->exists()) {
            $this->matriculeError = 'Ce matricule est déjà utilisé';
        }
    }

    // Génération supprimée de l'UI; méthode retirée pour éviter toute utilisation

    // Navigation
    public function next(): void
    {
        if ($this->step === 1) {
            $this->validate($this->rulesStep1(), [], $this->validationAttributes);
            $this->step = 2; $this->step2Phase = 1; return;
        }

        if ($this->step === 2 && $this->step2Phase === 1) {
            $this->validate($this->rulesStep2A(), [], $this->validationAttributes);
            $this->step2Phase = 2; return;
        }

        if ($this->step === 2 && $this->step2Phase === 2) {
            $this->validate($this->rulesStep2B(), [], $this->validationAttributes);
            if ($this->matriculeError === null) {
                $this->step2Phase = 3; return;
            }
        }

        if ($this->step === 2 && $this->step2Phase === 3) {
            $this->validate($this->rulesStep2C(), [], $this->validationAttributes);
            $this->step = 3; return;
        }
    }

    public function back(): void
    {
        if ($this->step === 3) { $this->step = 2; $this->step2Phase = 3; return; }
        if ($this->step === 2 && $this->step2Phase === 3) { $this->step2Phase = 2; return; }
        if ($this->step === 2 && $this->step2Phase === 2) { $this->step2Phase = 1; return; }
        if ($this->step > 1) { $this->step--; }
    }

    // Readiness flags (for buttons styling)
    public function getStep1ReadyProperty(): bool
    {
        return $this->email !== '' && filter_var($this->email, FILTER_VALIDATE_EMAIL) && $this->emailUnique === true;
    }

    public function getStep2AReadyProperty(): bool
    {
        return $this->username !== '' && mb_strlen($this->username) >= 3 && $this->usernameStatus === 'available';
    }

    public function getStep2BReadyProperty(): bool
    {
        return trim($this->first_name) !== ''
            && trim($this->last_name) !== ''
            && $this->gender !== ''
            && $this->phone !== ''
            && mb_strlen($this->matriculeSuffix) === 9
            && $this->matriculeError === null;
    }

    public function getStep2CReadyProperty(): bool
    {
        return count($this->departments) > 0 && count($this->specializations) > 0;
    }

    public function getStep3ReadyProperty(): bool
    {
        return $this->password !== '' && $this->password === $this->password_confirmation && $this->agreeTerms === true;
    }

    public function submit()
    {
        // Validate all
        $this->validate($this->rulesStep1(), [], $this->validationAttributes);
        $this->validate($this->rulesStep2A(), [], $this->validationAttributes);
        $this->validate($this->rulesStep2B(), [], $this->validationAttributes);
        $this->validate($this->rulesStep2C(), [], $this->validationAttributes);
        $this->validate($this->rulesStep3(), [], $this->validationAttributes);

        // Sécurité: re-check unicité matricule complète
        $this->validateMatricule();
        if ($this->matriculeError !== null) {
            $this->addError('matriculeSuffix', $this->matriculeError);
            $this->step = 2; $this->step2Phase = 2;
            return;
        }

        $dbGender = match ($this->gender) { 'Homme' => 'Male', 'Femme' => 'Female', default => null };

        $user = User::create([
            'first_name' => $this->first_name,
            'last_name'  => $this->last_name,
            'username'   => $this->username,
            'email'      => $this->email,
            'phone'      => $this->phone ?: null,
            'gender'     => $dbGender,
            'password'   => Hash::make($this->password),
            'role'       => 'Teacher',
            'status'     => 'offline',
        ]);

        $user->teacher()->create([
            'departments'     => array_values($this->departments),
            'specializations' => array_values($this->specializations),
            'matricule'       => $this->matricule,
        ]);

        event(new Registered($user));
        Auth::login($user, remember: true);
        return redirect()->route('dashboard');
    }
}
