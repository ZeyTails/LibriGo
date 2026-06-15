<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\BookReviewController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookAvailabilityAlertController;
use App\Http\Controllers\BookAccessController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanRenewalRequestController;
use App\Http\Controllers\PedagogicalResourceController;
use App\Http\Controllers\ReadingProgressController;
use App\Mail\TestMail;

Route::get('/', \App\Livewire\Accueil::class)->name('accueil');

// Catalogue public
Route::get('/catalogue', [CatalogueController::class, 'index'])->name('catalogue');
Route::get('/autocomplete/authors', [CatalogueController::class, 'authorsAutocomplete'])->name('authors.autocomplete');
Route::view('/panier', 'cart.index')->name('cart.index');
Route::view('/faq', 'faq')->name('faq');
Route::view('/a-propos', 'about')->name('about');
Route::post('/cart/add', [CartController::class, 'store'])->name('cart.add');
Route::delete('/cart/remove', [CartController::class, 'destroy'])->name('cart.remove');

// Détails produit (livre) avec URL id+slug
Route::get('/livre/{book}-{slug}', [BookController::class, 'show'])->where(['book' => '[0-9]+'])->name('books.show');
Route::get('/support-pedagogique/{resource}-{slug}', [PedagogicalResourceController::class, 'show'])
    ->where(['resource' => '[0-9]+'])
    ->name('pedagogical-resources.show');
// Lecteur protégé + flux de téléchargement signé
Route::get('/livre/{book}/lire', [BookAccessController::class, 'reader'])
    ->where(['book' => '[0-9]+'])
    ->name('books.reader');
Route::get('/livre/{book}/stream', [BookAccessController::class, 'stream'])
    ->where(['book' => '[0-9]+'])
    ->middleware('signed')
    ->name('books.stream');
Route::get('/livre/{book}/download', [BookAccessController::class, 'download'])
    ->where(['book' => '[0-9]+'])
    ->middleware('signed')
    ->name('books.download');

// Tableau de bord (authentifié)
Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/communaute', [ProfileController::class, 'community'])->name('community.index');
    Route::get('/parametres', [ProfileController::class, 'settings'])->name('settings.edit');
    Route::patch('/parametres', [ProfileController::class, 'update'])->name('settings.update');
    Route::delete('/parametres', [ProfileController::class, 'destroy'])->name('settings.destroy');
    Route::patch('/parametres/media', [ProfileController::class, 'updateMedia'])->name('settings.media.update');
    Route::delete('/parametres/sessions/{sessionId}', [ProfileController::class, 'destroySession'])->name('settings.sessions.destroy');

    // Mes prêts
    Route::get('/mes-prets', \App\Livewire\LoansIndex::class)->name('loans.index');
    Route::post('/mes-prets/prolongations', [LoanRenewalRequestController::class, 'store'])
        ->middleware('verified')
        ->name('loans.renewal-requests.store');
    Route::get('/mes-ebooks', \App\Livewire\EbooksIndex::class)->name('ebooks.index');
    Route::get('/mes-ebooks/supports-pedagogiques/creer', \App\Livewire\PedagogicalResourceCreate::class)->name('pedagogical-resources.create');
    Route::get('/mes-ebooks/supports-pedagogiques/{resource}/modifier', \App\Livewire\PedagogicalResourceEdit::class)->name('pedagogical-resources.edit');
    // Avis (note obligatoire, commentaire optionnel)
    Route::post('/books/{book}/review', [BookReviewController::class, 'store'])->name('books.review.store');
    Route::delete('/books/{book}/review', [BookReviewController::class, 'destroy'])->name('books.review.destroy');

    // Favoris
    Route::post('/books/{book}/favorite', [FavoriteController::class, 'store'])->name('books.favorite.store');
    Route::delete('/books/{book}/favorite', [FavoriteController::class, 'destroy'])->name('books.favorite.destroy');
    Route::post('/books/{book}/availability-alert', [BookAvailabilityAlertController::class, 'store'])
        ->whereNumber('book')
        ->name('books.availability-alert.store');

    // Progression de lecture
    Route::get('/books/{book}/progress', [ReadingProgressController::class, 'show'])
        ->whereNumber('book')
        ->name('books.progress.show');
    Route::post('/books/{book}/progress', [ReadingProgressController::class, 'store'])
        ->whereNumber('book')
        ->name('books.progress.store');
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
Route::view('/preview-404', 'errors.404');
Route::view('/preview-403', 'errors.403');
Route::view('/preview-500', 'errors.500');
Route::view('/preview-419', 'errors.419');
Route::view('/preview-429', 'errors.429');
Route::view('/preview-401', 'errors.401');

require __DIR__.'/auth.php';

// Ancienne URL /accueil -> redirigée vers la racine
Route::get('/accueil', function () {
    return redirect('/');
});
