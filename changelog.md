## [0.1.6] - 16-11-2025

### Ajouté

* **Pages Produit (Vues)**

  * `resources/views/books/show-physical.blade.php` — page produit papier, design mobile-first (alignement prix + sélecteur, badges, CTA).
  * `resources/views/books/show-digital.blade.php` — page produit numérique, responsive mobile (prix + actions sur une ligne, onglets, section Produit adaptée).

* **Avis & Notes (Livewire)**

  * `app/Livewire/BookReviews.php` — composant Livewire (création/mise à jour/suppression d’avis, calcul de la distribution, pagination).
  * `resources/views/livewire/book-reviews.blade.php` — interface avis (2 colonnes desktop, 1 colonne mobile avec séparateurs, conservation des retours à la ligne).

* **Favoris**

  * `app/Livewire/ToggleFavorite.php` — composant Livewire pour ajouter/retirer un favori.
  * `resources/views/livewire/toggle-favorite.blade.php` — bouton coeur + popover invité.
  * `app/Http/Controllers/FavoriteController.php` — endpoints d’ajout/suppression (si exposés).
  * Migration: `database/migrations/2025_11_04_000600_create_favorite_books_table.php`.

* **Modèles & Enum complémentaires**

  * `app/Enums/LicenceEnum.php` — types de licences numériques (DRM/NoDRM).
  * `app/Models/DigitalBook.php`, `app/Models/PhysicalBook.php` — modèles dédiés.
  * Fabriques: `database/factories/DigitalBookFactory.php`, `database/factories/PhysicalBookFactory.php`.
  * Migration: `database/migrations/2025_11_13_000700_add_licence_to_digital_books_table.php`.
  * Migration: `database/migrations/2025_11_02_000500_add_slug_to_books_table.php`.

* **Contrôleurs**

  * `app/Http/Controllers/BookController.php` — contrôleur de page produit (créé).

### Modifié

* **UI/UX — Produit (papier + numérique)**

  * Entêtes: regroupement note + étoiles + favoris + copie sur une même ligne, icônes alignés à droite en mobile.
  * Prix/actions: sur mobile, alignement sur une seule ligne, CTA principal en pleine largeur en dessous (papier), tailles adaptées.
  * Section “Produit”: grille 2 colonnes en mobile (libellés/valeurs), `break-words`, `text-right md:text-left`, largeur `w-full md:w-[60%]`.
  * Onglets: espacements `gap-6 sm:gap-[100px]`, textes `text-[16px] sm:text-[18px]`.
  * Titres: `text-[20px] sm:text-[24px]` pour une meilleure proportion en mobile.

* **Commentaires (Livewire)**

  * Rendu mobile: 1 colonne (Note/Distribution, Formulaire, Liste) avec séparateurs (`divide-y`), desktop conservé en 2 colonnes.
  * Texte des avis: support des retours à la ligne

* **Contrôleurs & Modèles**

  * `app/Http/Controllers/BookReviewController.php`, `app/Http/Controllers/CatalogueController.php` — ajustements.
  * `routes/web.php` — intégration des routes associées (produit/avis/favoris).
  * `app/Models/Book.php`, `app/Models/BookReview.php`, `app/Models/User.php` — mises à jour liées aux avis/favoris/slug.
  * `database/factories/BookFactory.php` — cohérence avec nouveaux champs.

* **Layout / Vues partagées**

  * `resources/views/accueil.blade.php`, `resources/views/catalogue.blade.php`, `resources/views/errors/404.blade.php` — retouches UI.
  * Layouts: `resources/views/layouts/{app,guest,plain}.blade.php`, `resources/views/layouts/navigation.blade.php`, `resources/views/layouts/footer.blade.php` — améliorations responsives et intégrations.