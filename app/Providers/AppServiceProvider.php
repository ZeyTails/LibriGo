<?php

namespace App\Providers;

use App\Models\Book;
use App\Models\BookAvailabilityAlert;
use App\Models\BookReview;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Genre;
use App\Models\GenreGroup;
use App\Models\Loan;
use App\Models\LoanRenewalRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PedagogicalResource;
use App\Models\PedagogicalResourceAttachment;
use App\Models\ReadingProgress;
use App\Models\User;
use App\Policies\BookAvailabilityAlertPolicy;
use App\Policies\BookPolicy;
use App\Policies\BookReviewPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\CouponPolicy;
use App\Policies\CouponUsagePolicy;
use App\Policies\GenreGroupPolicy;
use App\Policies\GenrePolicy;
use App\Policies\LoanPolicy;
use App\Policies\LoanRenewalRequestPolicy;
use App\Policies\OrderItemPolicy;
use App\Policies\OrderPolicy;
use App\Policies\PedagogicalResourceAttachmentPolicy;
use App\Policies\PedagogicalResourcePolicy;
use App\Policies\ReadingProgressPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Gate;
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
        Gate::policy(Book::class, BookPolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Genre::class, GenrePolicy::class);
        Gate::policy(GenreGroup::class, GenreGroupPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Loan::class, LoanPolicy::class);
        Gate::policy(LoanRenewalRequest::class, LoanRenewalRequestPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(OrderItem::class, OrderItemPolicy::class);
        Gate::policy(Coupon::class, CouponPolicy::class);
        Gate::policy(CouponUsage::class, CouponUsagePolicy::class);
        Gate::policy(PedagogicalResource::class, PedagogicalResourcePolicy::class);
        Gate::policy(PedagogicalResourceAttachment::class, PedagogicalResourceAttachmentPolicy::class);
        Gate::policy(BookReview::class, BookReviewPolicy::class);
        Gate::policy(BookAvailabilityAlert::class, BookAvailabilityAlertPolicy::class);
        Gate::policy(ReadingProgress::class, ReadingProgressPolicy::class);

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
