<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class PasswordCodeController extends Controller
{
    public function show(Request $request): View
    {
        return view('auth.reset-with-code', [
            'email' => $request->query('email'),
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $email = strtolower(trim($validated['email']));
        $code = $validated['code'];

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $record) {
            return back()->withErrors(['code' => __('Code invalide ou expiré.')])->withInput($request->only('email'));
        }

        // Expiration: 30 minutes
        if (now()->diffInMinutes($record->created_at) > 30) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return back()->withErrors(['code' => __('Code expiré. Veuillez demander un nouveau code.')])->withInput($request->only('email'));
        }

        if (! Hash::check($code, $record->token)) {
            return back()->withErrors(['code' => __('Code invalide.')])->withInput($request->only('email'));
        }

        $user = User::where('email', $email)->first();
        if (! $user) {
            // Nettoyage et message générique
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return redirect()->route('login')->with('status', __('Mot de passe réinitialisé.'));
        }

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();

        event(new PasswordReset($user));

        // Invalider le code utilisé
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return redirect()->route('password.reset.success');
    }

    /**
     * Check only the code validity (AJAX JSON) without resetting password.
     */
    public function check(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required','email'],
            'code'  => ['required','digits:6'],
        ]);

        $email = strtolower(trim($validated['email']));
        $code  = $validated['code'];

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();
        if (! $record) {
            return response()->json(['ok' => false, 'message' => __('Code invalide ou expiré.')], 422);
        }
        if (now()->diffInMinutes($record->created_at) > 30) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return response()->json(['ok' => false, 'message' => __('Code expiré. Veuillez demander un nouveau code.')], 422);
        }
        if (! Hash::check($code, $record->token)) {
            return response()->json(['ok' => false, 'message' => __('Code invalide.')], 422);
        }

        return response()->json(['ok' => true]);
    }
}
