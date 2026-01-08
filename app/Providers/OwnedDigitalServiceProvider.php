<?php

namespace App\Providers;

use App\Services\OwnedDigitalService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class OwnedDigitalServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(OwnedDigitalService::class, fn ($app) => new OwnedDigitalService());
    }

    public function boot(): void
    {
        View::composer([
            'catalogue',
            'livewire.accueil',
            'books.show-digital',
            'livewire.cart-page',
        ], function ($view) {
            $ownedIds = app(OwnedDigitalService::class)->listOwnedIds();
            $view->with('ownedDigitalIds', $ownedIds);
        });
    }
}
