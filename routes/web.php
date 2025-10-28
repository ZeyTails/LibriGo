<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;

Route::get('/', function () {
    return view('accueil');
})->name('accueil');

Route::get('/catalogue', function () {
    return view('dashboard', ['turbo' => true]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

// Onboarding spécifique par profil (Livewire)
Route::get('/onboarding/etudiant', \App\Livewire\Auth\OnboardingStudent::class)->name('onboarding.student');
Route::get('/onboarding/professeur', \App\Livewire\Auth\OnboardingTeacher::class)->name('onboarding.teacher');

// Les anciennes vues/contrôleurs onboarding legacy ont été retirés

Route::get('/mail-test', function () {
    Mail::to('test@example.com')->send(new TestMail());
    return 'Mail envoyé ! Vérifie http://localhost:8025';
});

Route::get('/register/etudiant', \App\Livewire\Auth\RegisterEtudiant::class)
    ->name('register.etudiant');
Route::get('/register/professeur', \App\Livewire\Auth\RegisterProfesseur::class)
    ->name('register.professeur');

// Pour la visualisation des erreurs
Route::view('/preview-404', 'errors.404', ['turbo' => true]);
Route::view('/preview-403', 'errors.403');
Route::view('/preview-500', 'errors.500', ['turbo' => true]);
Route::view('/preview-419', 'errors.419', ['turbo' => true]);
Route::view('/preview-429', 'errors.429', ['turbo' => true]);
Route::view('/preview-401', 'errors.401', ['turbo' => true]);

require __DIR__.'/auth.php';

// Ancienne URL /accueil -> redirigée vers la racine
Route::get('/accueil', function () {
    return redirect('/');
});
