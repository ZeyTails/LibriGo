## [0.1.4] - 28-10-2025

### Ajouté

* **Catalogue (DB)**

  * Migrations: `database/migrations/2025_10_27_000100_create_categories_table.php`, `2025_10_27_000101_create_genres_table.php`, `2025_10_27_000200_create_books_table.php` (ISBN unique, méta: éditeur, auteur, date de parution, pages, prix…), `2025_10_27_000201_create_physical_books_table.php` et `2025_10_27_000202_create_digital_books_table.php` (relations 1–1 avec `books`).
  * Seeders: `database/seeders/CategorySeeder.php` et `GenreSeeder.php` — insertion initiale de catégories et genres.
  * `DatabaseSeeder` — appel des seeders Catégories/Genres.

* **Routes & Pages**

  * Route d’accueil `/` → vue `resources/views/accueil.blade.php` (nom `accueil`) + redirection de l’ancienne URL `/accueil` vers `/`.
  * Routes de prévisualisation des pages d’erreur: `/preview-401/403/404/419/429/500`.
  * Ajout d’un point de test email: `/mail-test` (envoi via `TestMail`).

* **UI / Layouts**

  * Nouveau pied de page responsive `resources/views/layouts/footer.blade.php` (sections Liens utiles, Découvrir, Aide, Légal, Newsletter; comportement dépliable sur mobile).
  * Barre de progression Livewire SPA (haut de page) — intégration via `#lwProgress` + persistance et hooks Livewire.
  * Nouvelle page d’accueil `resources/views/accueil.blade.php`.
  * Pages d’erreur dédiées: `resources/views/errors/401.blade.php`, `403.blade.php`, `404.blade.php`, `419.blade.php`, `429.blade.php`, `500.blade.php`.

### Modifié

* **Routes**

  * `routes/web.php` — accueil → `accueil`, ajout des routes de preview erreurs, test mail, et maintien des routes d’onboarding par rôle (`onboarding.student` / `onboarding.teacher`).

* **Auth / Vues**

  * Ajustements UI/UX des vues Livewire Auth: `resources/views/livewire/auth/login.blade.php`, `onboarding-teacher.blade.php`, `register-professeur.blade.php`.

* **Layouts / UI**

  * `resources/views/layouts/app.blade.php` — inclusion du footer + barre de progression.
  * `resources/views/layouts/navigation.blade.php` — navigation unifiée (desktop/mobile), styles actifs, compteur panier, animations menu mobile.
  * `resources/views/layouts/guest.blade.php`, `resources/views/layouts/plain.blade.php` — intégration de la barre de progression et ajustements mineurs.
  * `resources/css/app.css` — police locale “Outfit”, styles nav, barre de progression, animations menu mobile.
  * `resources/js/app.js` — logique de barre de progression pour navigation Livewire et liens `wire:navigate`.
  * `tailwind.config.js`, `vite.config.js` — ajustements de build/config UI.
  * `public/site.webmanifest` — mise à jour des métadonnées/icônes.

* **Modèles / Migrations**

  * `database/migrations/2025_10_18_000001_add_matricule_to_teachers_table.php` — sécurisation idempotente (ajout de `matricule` uniquement s’il n’existe pas) + gestion de l’unicité au rollback.

### Supprimé

* **Legacy vues Auth**

  * `resources/views/auth/login.blade.php` — retirée (remplacée par la vue Livewire `livewire/auth/login.blade.php`).
  * `resources/views/auth/onboarding.blade.php` — retirée (onboarding désormais par rôle via Livewire).

