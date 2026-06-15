## [0.1.12] - 18-03-2026

### Ajouté

* **Administration Filament**

  * `app/Filament/Resources/**`, `app/Providers/Filament/AdminPanelProvider.php` — panneau d'administration complet pour livres, avis, coupons, genres, prets, commandes, pedagogie et utilisateurs.

* **Statuts metier**

  * `app/Enums/LoanStatus.php`, `app/Enums/OrderStatus.php`, `app/Casts/LoanStatusCast.php`, `app/Casts/OrderStatusCast.php` — enums et casts pour fiabiliser les statuts de prets et commandes.

* **Gouvernance & tests admin**

  * `app/Policies/*.php`, `tests/Feature/Admin/AdminPolicyTest.php`, `tests/Feature/Admin/StatusNormalizationTest.php`, `tests/Unit/StatusEnumTest.php` — politiques d'acces admin et tests de regression associes.

* **Documentation projet**

  * `MANUEL_INSTALLATION.md`, `Manu_Inst.md`, `Manu_Inst.tex`, `docs/**`, `manu2.md` — documentation d'installation, diagrammes, SQL et cahiers projet.

### Modifie

* **Prets, commandes et dashboard**

  * `app/Http/Controllers/DashboardController.php`, `app/Http/Controllers/LoanRenewalRequestController.php`, `app/Models/Loan.php`, `app/Models/Order.php`, `app/Models/User.php` — gestion des renouvellements, supervision et consolidation des donnees metier.

* **Schema de donnees**

  * `database/migrations/2026_05_06_000002_add_pedagogical_resource_foreign_key_to_pedagogical_list_items_table.php`, `database/migrations/2026_05_07_000000_normalize_legacy_status_values.php`, `database/migrations/2026_05_08_000000_create_loan_renewal_requests_table.php` — normalisation des statuts et finalisation des tables de renouvellement/pedagogie.

## [0.1.11] - 16-03-2026

### Ajouté

* **Alertes et notifications**

  * `app/Http/Controllers/BookAvailabilityAlertController.php`, `app/Jobs/SendBookAvailabilityAlerts.php`, `app/Mail/BookAvailableMail.php`, `app/Notifications/LoanReminderNotification.php`, `routes/console.php` — alertes de disponibilite et rappels automatiques d'emprunt.

* **Ressources pedagogiques**

  * `app/Http/Controllers/PedagogicalResourceController.php`, `app/Livewire/PedagogicalResourceCreate.php`, `app/Livewire/PedagogicalResourceEdit.php`, `app/Models/PedagogicalResource.php`, `app/Models/PedagogicalResourceAttachment.php` — creation, edition et consultation de ressources pedagogiques.

* **Nouvelles donnees et vues utilisateur**

  * `app/Livewire/EbooksIndex.php`, `resources/views/ebooks/index.blade.php`, `resources/views/community/index.blade.php`, `resources/views/pedagogical-resources/*.blade.php` — bibliotheque d'ebooks, espace communaute et vues pedagogiques dediees.

### Modifie

* **Catalogue, dashboard et profil**

  * `app/Http/Controllers/CatalogueController.php`, `app/Http/Controllers/DashboardController.php`, `app/Http/Controllers/ProfileController.php`, `resources/views/catalogue.blade.php`, `resources/views/dashboard.blade.php`, `resources/views/settings/index.blade.php` — enrichissement des parcours, filtres et informations contextuelles.

* **Donnees et migrations associees**

  * `database/migrations/2026_03_13_120000_create_book_availability_alerts_table.php`, `database/migrations/2026_03_13_130000_create_notifications_table.php`, `database/migrations/2026_03_13_130100_add_reminder_timestamps_to_loans_table.php`, `database/migrations/2026_05_06_000000_create_pedagogical_resources_table.php`, `database/migrations/2026_05_06_000001_create_pedagogical_resource_attachments_table.php` — support base de donnees pour alertes, notifications et pedagogie.

## [0.1.10] - 13-03-2026

### Ajouté

* **Seeders de demonstration**

  * `database/seeders/DemoCouponsSeeder.php`, `database/seeders/DemoOrdersAndLoansSeeder.php`, `database/seeders/DemoUsersSeeder.php` — jeux de donnees de demonstration pour coupons, commandes, prets et utilisateurs.

* **Profil utilisateur**

  * `database/migrations/2026_03_10_000001_add_bio_to_users_table.php` — ajout d'une biographie utilisateur dans le profil.

### Modifie

* **Dashboard et espaces personnels**

  * `resources/views/dashboard.blade.php`, `resources/views/layouts/dashboard-navigation.blade.php`, `resources/views/settings/index.blade.php`, `resources/views/loans/index.blade.php` — ameliorations visuelles et structurelles des espaces utilisateur.

* **Profil, auth et tests**

  * `app/Http/Controllers/ProfileController.php`, `app/Http/Requests/ProfileUpdateRequest.php`, `resources/views/auth/reset-password.blade.php`, `resources/views/auth/reset-with-code.blade.php`, `tests/Feature/Auth/PasswordUpdateTest.php`, `tests/Feature/ProfileTest.php` — ajustements du profil, reinitialisation mot de passe et couverture de tests.

## [0.1.9] - 02-03-2026

### Ajouté

* **Coupons et suivi de consultation**

  * `app/Models/Coupon.php`, `app/Models/CouponUsage.php`, `app/Services/CouponService.php`, `app/Models/BookView.php`, `database/migrations/2026_05_05_000100_create_coupons_table.php`, `database/migrations/2026_05_05_000101_create_coupon_usages_table.php`, `database/migrations/2026_05_05_000102_add_coupon_columns_to_orders_table.php`, `database/migrations/2026_05_05_000103_create_book_views_table.php` — gestion des coupons, utilisation des remises et suivi des vues de livres.

* **Pages institutionnelles**

  * `resources/views/about.blade.php`, `resources/views/faq.blade.php`, `resources/views/settings/index.blade.php` — pages a propos, FAQ et parametres.

* **Iconographie et ressources UI**

  * `resources/views/components/icon/cart.blade.php`, `resources/views/components/icon/search.blade.php`, `resources/views/components/icon/user.blade.php` — icones reutilisables pour navigation et actions.

### Modifie

* **Accueil, catalogue et panier**

  * `app/Http/Controllers/BookController.php`, `app/Livewire/Accueil.php`, `app/Livewire/CartPage.php`, `resources/views/catalogue.blade.php`, `resources/views/livewire/accueil.blade.php`, `resources/views/livewire/cart-page.blade.php`, `resources/views/livewire/cart-badge.blade.php` — integration des coupons, ajustements du panier et enrichissement des vues.

* **Navigation et build**

  * `resources/js/app.js`, `resources/views/layouts/cart-navigation.blade.php`, `resources/views/layouts/dashboard-navigation.blade.php`, `resources/views/layouts/footer.blade.php`, `resources/views/layouts/navigation.blade.php`, `routes/web.php`, `vite.config.js` — navigation mise a jour et ajustements de bundling.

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
