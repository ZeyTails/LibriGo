<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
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
require __DIR__.'/auth.php';
