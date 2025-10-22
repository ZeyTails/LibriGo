<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\PasswordCodeController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    // Redirige l'ancien /register vers le flux Étudiant
    Route::get('register', function () {
        return redirect()->route('register.etudiant');
    })->name('register');

    // Page de login personnalisée (Livewire)
    Route::get('login', \App\Livewire\Auth\Login::class)
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    // Renvoyer le code (AJAX JSON)
    Route::post('password/code/resend', [PasswordResetLinkController::class, 'resend'])
        ->middleware('throttle:3,1')
        ->name('password.code.resend');

    // Vérification par code à 6 chiffres
    Route::get('password/code', [PasswordCodeController::class, 'show'])
        ->name('password.code');
    Route::post('password/code', [PasswordCodeController::class, 'verify'])
        ->name('password.code.verify');

    // Vérifier uniquement le code (AJAX JSON)
    Route::post('password/code/check', [PasswordCodeController::class, 'check'])
        ->middleware('throttle:6,1')
        ->name('password.code.check');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');

    // Page de succès après réinitialisation du mot de passe
    Route::get('reset-success', function () {
        return view('auth.reset-success');
    })->name('password.reset.success');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

