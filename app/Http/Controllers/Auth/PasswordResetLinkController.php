<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetCodeMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = strtolower(trim($request->input('email')));

        // Ne pas divulguer l'existence du compte dans la réponse
        $user = User::where('email', $email)->first();

        if ($user) {
            // Générer un code 6 chiffres
            $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            // Stocker un hash du code (sécurité) dans password_reset_tokens
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                [
                    'token' => Hash::make($code),
                    'created_at' => now(),
                ]
            );

            // Envoyer l'e-mail avec le code
            Mail::to($email)->send(new PasswordResetCodeMail(
                firstName: $user->first_name ?? $user->name ?? 'utilisateur',
                code: $code,
            ));
        }

        // Rediriger vers la page de saisie du code
        return redirect()->route('password.code', ['email' => $email])
            ->with('status', __('Un code de réinitialisation vous a été envoyé si l’adresse existe.'));
    }

    /**
     * Resend the 6-digit code (JSON response, for AJAX).
     */
    public function resend(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required','email'],
        ]);

        $email = strtolower(trim($validated['email']));

        $user = User::where('email', $email)->first();

        if ($user) {
            $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                [
                    'token' => Hash::make($code),
                    'created_at' => now(),
                ]
            );

            Mail::to($email)->send(new PasswordResetCodeMail(
                firstName: $user->first_name ?? $user->name ?? 'utilisateur',
                code: $code,
            ));
        }

        return response()->json(['ok' => true]);
    }
}
