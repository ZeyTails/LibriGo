## [0.1.8] - 08-01-2026

### Ajouté

* **Panier et commandes**

  * `app/Services/CartService.php`, `app/Http/Controllers/CartController.php` — gestion du panier en session (ajout/retrait, tarifs, frais, paiement).
  * `app/Livewire/CartPage.php`, `resources/views/cart/index.blade.php`, `resources/views/livewire/cart-page.blade.php`, `resources/views/layouts/cart-navigation.blade.php`, `resources/views/livewire/cart-badge.blade.php` — parcours panier en 3 étapes + navigation dédiée + badge.
  * `app/Models/Order.php`, `app/Models/OrderItem.php`, `database/migrations/2025_12_21_000800_create_orders_table.php`, `database/migrations/2025_12_21_000801_create_order_items_table.php` — commandes et lignes d'achat.
  * Routes `/panier`, `/cart/add`, `/cart/remove` — endpoints panier et page dédiée.

* **Emprunts physiques**

  * `app/Models/Loan.php`, `app/Enums/LoanStatus.php`, `database/migrations/2026_01_01_000900_create_loans_table.php` — suivi des prets, statuts, echeances et penalites.
  * `app/Livewire/LoansIndex.php`, `resources/views/loans/index.blade.php`, `resources/views/vendor/livewire/loans-pagination.blade.php`, `resources/views/vendor/pagination/loans.blade.php` — page "Mes prets" avec filtres et pagination.

* **Tableau de bord enrichi**

  * `app/Http/Controllers/DashboardController.php`, `resources/views/dashboard.blade.php` — stats lecture, prets en cours/passes, ebooks achetes, recommandations.

* **Services d'acces**

  * `app/Services/OwnedDigitalService.php`, `app/Services/ActivePhysicalLoanService.php`, `app/Providers/OwnedDigitalServiceProvider.php` — detection des ebooks acquis et prets actifs partagee aux vues.

### Modifie

* **Pages livres & catalogue**

  * `app/Http/Controllers/BookController.php` — detection d'acces numerique/locations actives + comptage des locations.
  * `resources/views/books/show-digital.blade.php`, `resources/views/books/show-physical.blade.php`, `resources/views/catalogue.blade.php`, `resources/views/livewire/accueil.blade.php` — actions panier/lecture, etats "deja acquis/indisponible", CTA contextualises.

* **Navigation & UX panier**

  * `resources/views/layouts/navigation.blade.php`, `resources/views/layouts/dashboard-navigation.blade.php` — integration badge panier et liens.
  * `resources/js/app.js`, `resources/css/app.css`, `vite.config.js` — interactions panier (AJAX add/remove, labels), styles et bundling.

* **Auth / redirections**

  * `app/Http/Controllers/Auth/AuthenticatedSessionController.php`, `app/Livewire/Auth/Login.php`, `routes/web.php` — support du parametre `redirect`, redirection post-login et nouvelles routes.
