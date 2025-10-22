<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use App\Enums\DepartmentEnum;
use App\Enums\LevelEnum;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;
use Illuminate\Validation\Rules;

class RegisterEtudiant extends Component
{
    public int $step = 1;

    /** Étape 1 */
    public string $email = '';
    public ?bool $emailUnique = null;

    /** Étape 2A (username) */
    public int $step2Phase = 1; // 1 = username, 2 = infos personnelles
    public string $username = '';
    public ?string $usernameStatus = null; // 'available' | 'taken' | null

    /** Étape 2B (infos personnelles) */
    public string $first_name = '';
    public string $last_name  = '';
    public string $gender     = ''; // 'Homme' | 'Femme' (ou 'Autre' si tu veux)
    public string $phone      = '';
    public string $level      = '';
    public string $major      = '';

    /** Étape 3 (mot de passe) */
    public string $password = '';
    public string $password_confirmation = '';
    public bool   $agreeTerms = false;

    /** Options (via enums) */
    public array $genderOptions = ['Homme','Femme'];
    public array $levelOptions  = [];
    public array $majorOptions  = [];

    public function mount(): void
    {
        $this->levelOptions = array_column(LevelEnum::cases(), 'value');
        $this->majorOptions = array_column(DepartmentEnum::cases(), 'value');
    }

    public function render()
    {
        return view('livewire.auth.register-etudiant')
            ->layout('layouts.plain');
    }

    /* -------------------- Règles par (sous)étape -------------------- */

    protected function rulesStep1(): array
    {
        return ['email' => ['required','email','max:100','unique:users,email']];
    }

    protected function rulesStep2A(): array
    {
        return ['username' => ['required','string','min:3','max:50','unique:users,username']];
    }

    protected function rulesStep2B(): array
    {
        return [
            'first_name' => ['required','string','max:50'],
            'last_name'  => ['required','string','max:50'],
            'gender'     => ['required','in:'.implode(',',$this->genderOptions)],
            'phone'      => ['required','regex:/^\d{1,10}$/'], // 1..10 chiffres
            'level'      => ['required','in:'.implode(',',$this->levelOptions)],
            'major'      => ['required','in:'.implode(',',$this->majorOptions)],
        ];
    }

    protected function rulesStep3(): array
    {
        return [
            'password'      => ['required','confirmed', Rules\Password::defaults()],
            'agreeTerms'    => ['accepted'],
        ];
    }

    protected array $validationAttributes = [
        'email'      => 'adresse e‑mail',
        'username'   => "nom d’utilisateur",
        'first_name' => 'prénom',
        'last_name'  => 'nom',
        'gender'     => 'genre',
        'phone'      => 'numéro',
        'level'      => 'niveau',
        'major'      => 'filière',
        'password'   => 'mot de passe',
        'agreeTerms' => 'conditions d’utilisation',
    ];

    /* -------------------- Réactivité champs -------------------- */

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

    /* -------------------- Navigation -------------------- */

    public function next(): void
    {
        if ($this->step === 1) {
            $this->validate($this->rulesStep1(), [], $this->validationAttributes);
            $this->step = 2;
            $this->step2Phase = 1;
            return;
        }

        if ($this->step === 2 && $this->step2Phase === 1) {
            $this->validate($this->rulesStep2A(), [], $this->validationAttributes);
            $this->step2Phase = 2; // Reste sur l'étape 2 mais passe au bloc "infos perso"
            return;
        }

        if ($this->step === 2 && $this->step2Phase === 2) {
            $this->validate($this->rulesStep2B(), [], $this->validationAttributes);
            $this->step = 3;
            return;
        }
    }

    public function back(): void
    {
        if ($this->step === 3) {
            // Depuis l'étape 3, on revient à l'étape 2B (infos perso)
            $this->step = 2;
            $this->step2Phase = 2;
            return;
        }

        if ($this->step === 2 && $this->step2Phase === 2) {
            $this->step2Phase = 1; // 2B -> 2A
            return;
        }

        if ($this->step > 1) {
            $this->step--;
        }
    }

    /* -------------------- Readiness (pour styles/boutons) -------------------- */

    public function getStep1ReadyProperty(): bool
    {
        return $this->email !== ''
            && filter_var($this->email, FILTER_VALIDATE_EMAIL)
            && $this->emailUnique === true;
    }

    public function getStep2AReadyProperty(): bool
    {
        return $this->username !== ''
            && mb_strlen($this->username) >= 3
            && $this->usernameStatus === 'available';
    }

    public function getStep2BReadyProperty(): bool
    {
        return trim($this->first_name) !== ''
            && trim($this->last_name)  !== ''
            && $this->gender !== ''
            && $this->phone  !== ''
            && $this->level  !== ''
            && $this->major  !== '';
    }

    public function getStep3ReadyProperty(): bool
    {
        return $this->password !== ''
            && $this->password === $this->password_confirmation
            && $this->agreeTerms === true;
    }

    /* -------------------- Soumission finale -------------------- */

    public function submit()
    {
        // Validation de sécurité (toutes les étapes)
        $this->validate($this->rulesStep1(), [], $this->validationAttributes);
        $this->validate($this->rulesStep2A(), [], $this->validationAttributes);
        $this->validate($this->rulesStep2B(), [], $this->validationAttributes);
        $this->validate($this->rulesStep3(), [], $this->validationAttributes);

        // Mapper le genre (UI FR -> DB EN)
        $dbGender = match ($this->gender) {
            'Homme' => 'Male',
            'Femme' => 'Female',
            default => null,
        };

        // Création utilisateur
        $user = User::create([
            'first_name' => $this->first_name,
            'last_name'  => $this->last_name,
            'username'   => $this->username,
            'email'      => $this->email,
            'phone'      => $this->phone ?: null,
            'gender'     => $dbGender,
            'password'   => Hash::make($this->password),
            'role'       => 'Student',
            'status'     => 'offline',
        ]);

        // Profil étudiant
        $user->student()->create([
            'major' => $this->major,
            'level' => $this->level,
        ]);

        // Émet l’évènement standard Laravel (utile si tu actives MustVerifyEmail plus tard)
        event(new Registered($user));

        // Login & redirect
        Auth::login($user, remember: true);

        return redirect()->route('dashboard');
    }
}
