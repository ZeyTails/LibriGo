<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;

class Login extends Component
{
    public int $step = 1; // 1: email, 2: password

    public string $email = '';
    public string $password = '';
    public bool $remember = true;

    public ?bool $emailValid = null; // null = inconnu, true/false
    public ?string $authError = null;

    public function render()
    {
        return view('livewire.auth.login')
            ->layout('layouts.plain');
    }

    public function updatedEmail($value): void
    {
        $value = trim(mb_strtolower((string) $value));
        $this->email = $value;
        $this->authError = null;

        if ($this->email === '' || !filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->emailValid = null;
            return;
        }
        // On valide simplement le format ici; l'existence en BDD sera gérée à la soumission
        $this->emailValid = true;
    }

    public function next(): void
    {
        $this->validate([
            'email' => ['required', 'email'],
        ], [], [
            'email' => 'adresse e‑mail',
        ]);

        $this->step = 2;
        $this->authError = null;
    }

    public function back(): void
    {
        if ($this->step > 1) {
            $this->step--;
            $this->authError = null;
        }
    }

    public function submit()
    {
        $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [], [
            'email' => 'adresse e‑mail',
            'password' => 'mot de passe',
        ]);

        // Empêcher la connexion par mot de passe si le compte est lié à Google
        $existing = User::where('email', $this->email)->first();
        if ($existing && $existing->provider === 'google') {
            $this->authError = 'Ce compte est lié à Google. Veuillez vous connecter avec Google.';
            // Rester à l'étape 2 pour afficher l'erreur clairement
            $this->step = 2;
            return;
        }

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            $this->authError = __('auth.failed');
            // Rester à l'étape 2 et afficher l'erreur
            $this->step = 2;
            return;
        }

        request()->session()->regenerate();

        $target = $this->redirectTo ?? request()->session()->pull('url.intended');

        return redirect()->intended($target ?: route('dashboard'));
    }

    // Helpers pour l'UI
    public function getStep1ReadyProperty(): bool
    {
        return $this->email !== '' && filter_var($this->email, FILTER_VALIDATE_EMAIL);
    }

    public function getStep2ReadyProperty(): bool
    {
        return $this->password !== '';
    }
}
