## [0.1.5] - 02-11-2025

### Ajouté

* **Catalogue (Routes, Contrôleurs, UI)**

  * Routes: `/catalogue` (liste publique) et `/autocomplete/authors` (auto-complétion auteurs, il s'agit d'une API).
  * Contrôleur: `app/Http/Controllers/CatalogueController.php` — recherche texte (titre/auteur/sous-titre) avec normalisation, filtres multi-valeurs (catégorie, genre, tags, format), auteur (chaîne ou liste), langue, année, fourchettes de prix (prix/discount), tris (titre, auteur, plus récents, prix croissant/décroissant), modes d’affichage liste/grille, pagination configurable (`per_page` avec option "all").
  * Vue: `resources/views/catalogue.blade.php` — intégration des filtres, bascule liste/grille, tris, sélecteur d’affichage.
  * Partials: `resources/views/partials/catalogue-filters.blade.php` — filtres responsives et persistants.
  * Pagination: `resources/views/vendor/pagination/catalogue.blade.php` — pagination mobile simplifiée + pagination numérique desktop.

* **Avis & Notes (DB + Contrôleur)**

  * Migration: `database/migrations/2025_10_30_000400_create_book_reviews_table.php` (table `book_reviews`, clé unique `book_id`+`user_id`, cascade sur suppression, index sur note).
  * Migration: `database/migrations/2025_10_30_000401_add_rating_columns_to_books_table.php` (colonnes `ratings_count`, `ratings_sum`, `avg_rating` sur `books`).
  * Modèle: `app/Models/BookReview.php` (squelette du modèle des avis).
  * Contrôleur: `app/Http/Controllers/BookReviewController.php` — création/mise à jour/suppression d’avis avec recomputation atomique des agrégats (`ratings_*`, `avg_rating`).
  * Routes protégées: `POST /books/{book}/review`, `DELETE /books/{book}/review`.

* **Catalogue (Modèles, Fabriques, Seeders)**

  * Modèles: `app/Models/Book.php` (relations catégorie/genre/avis, casts), `app/Models/Category.php`, `app/Models/Genre.php`, `app/Models/GenreGroup.php`.
  * Fabriques: `database/factories/BookFactory.php` (jeux de données réalistes: prix, rabais, tags, couverture Picsum, notes synthétiques), `GenreFactory.php`, `CategoryFactory.php`.
  * Seeders: `database/seeders/BookSeeder.php` (nombre via `SEED_BOOKS`), `GenreGroupSeeder.php` (groupes et mappage des genres).
  * Migration: `database/migrations/2025_10_29_000300_create_genre_groups_table.php` (table `genre_groups` + FK optionnelle `genres.genre_group_id`).

* **Navigation & UX**

  * `resources/views/layouts/navigation.blade.php` — ajout du lien Catalogue, toggle de recherche, améliorations mobile, cohérence Livewire SPA.

### Modifié

* **Schéma & Données**

  * Ajustements des migrations: `create_teachers_table.php`, `create_books_table.php`, `create_physical_books_table.php`, `create_digital_books_table.php` pour alignement avec les nouvelles entités/colonnes.
  * `database/seeders/DatabaseSeeder.php` — appel des nouveaux seeders (`GenreGroupSeeder`, `BookSeeder`).

* **Routes**

  * `routes/web.php` — ajout des routes Catalogue, auto-complétion auteurs et endpoints Avis; maintien des routes d’onboarding et des previews d’erreurs.

* **UI / Styles / Build**

  * `resources/css/app.css` — styles complémentaires pour le Catalogue et la navigation.
  * `tailwind.config.js` — ajustements pour nouvelles vues/composants.

* **Dépendances / Divers**

  * `composer.json` / `composer.lock` — mise à jour de dépendances.
  * `app/Models/User.php` — ajustements mineurs.

### Supprimé

* **Migration obsolète**

  * `database/migrations/2025_10_18_000001_add_matricule_to_teachers_table.php` — retirée.

