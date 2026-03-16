<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\View;
use App\Services\OwnedDigitalService;
use App\Services\ActivePhysicalLoanService;
use App\Services\DashboardNotificationService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(OwnedDigitalService::class, fn ($app) => new OwnedDigitalService());
        $this->app->singleton(ActivePhysicalLoanService::class, fn ($app) => new ActivePhysicalLoanService());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Partager les ebooks numériques possédés sur les vues clés
        View::composer([
            'catalogue',
            'livewire.accueil',
            'books.show-digital',
            'livewire.cart-page',
        ], function ($view) {
            $ownedIds = app(OwnedDigitalService::class)->listOwnedIds();
            $physicalActiveIds = app(ActivePhysicalLoanService::class)->listActiveIds();
            $view->with('ownedDigitalIds', $ownedIds);
            $view->with('activePhysicalIds', $physicalActiveIds);
        });

        View::composer('layouts.dashboard-navigation', function ($view) {
            $user = auth()->user();

            $view->with('dashboardNotifications', $user
                ? app(DashboardNotificationService::class)->for($user)
                : collect());
        });

        // Use our custom Blade view for verification emails
        VerifyEmail::toMailUsing(function ($notifiable, string $url) {
            $firstName = $notifiable->first_name
                ?? (is_string($notifiable->name ?? null) ? explode(' ', $notifiable->name)[0] : '')
                ?? '';

            return (new MailMessage)
                ->subject('Bienvenue sur LibriGo – Confirmez votre compte')
                ->view('emails.verify-account', [
                    'confirmUrl' => $url,
                    'firstName'  => ucfirst($firstName),
                    'year'       => date('Y'),
                    'topBlob'    => asset('storage/img/Haut.svg'),
                    'leftBlob'   => asset('storage/img/Gauche.svg'),
                    'bottomBlob' => asset('storage/img/Bas.svg'),
                    'logoSrc'    => asset('storage/img/Librigo.svg'),
                    'logoSrcBase64' => 'data:image/svg+xml;base64,' . base64_encode(file_get_contents(public_path('storage/img/Librigo.svg'))),
                ]);
        });
    }
}
