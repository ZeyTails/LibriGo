<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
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
