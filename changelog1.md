## [0.1.6a] - 28-12-2025

### Ajouté

* **Lecteur numérique protégé**

  * `app/Http/Controllers/BookAccessController.php` — flux sécurisé PDF/EPUB (Range), URLs signées de stream et téléchargement NoDRM.
  * `resources/views/books/reader.blade.php`, `resources/js/reader.js` — lecteur intégré avec watermark, zoom/vue continue/plein écran, support EPUB/PDF.js, persistance zoom/page.
  * Routes `books.reader`, `books.stream`, `books.download` — accès protégé avec signature et expiration.

* **Suivi de lecture**

  * `app/Http/Controllers/ReadingProgressController.php`, `app/Models/ReadingProgress.php` — API JSON fetch/save (page courante, % lecture, temps de session).
  * Migration: `database/migrations/2024_05_04_000001_create_reading_progresses_table.php` — stockage progression + métadonnées par user+book (unique).

* **Stockage fichiers numériques**

  * Migration: `database/migrations/2025_12_20_000000_add_path_to_digital_books_table.php` — champs `file_path`/`original_filename` pour tracer les fichiers importés.

* **Accueil Livewire + navigation dashboard**

  * `app/Livewire/Accueil.php`, `resources/views/livewire/accueil.blade.php` — nouvelle page d’accueil (hero search + mini filtres, slider visuels, sections de sélection); route `/` bascule sur Livewire et supprime `resources/views/accueil.blade.php`.
  * `resources/views/layouts/dashboard-navigation.blade.php` — menu latéral dashboard (liens prêts/ebooks/support, bouton logout, toggle de largeur).
  * `resources/js/app.js` — barre de progression Livewire persistante + interactions hero (panneau filtres, navigation fluide).

### Modifié

* **Catalogue / tarification numérique**

  * `app/Http/Controllers/CatalogueController.php` — filtres multi valeurs (auteur/format/tags), prix effectif traitant les NoDRM comme gratuits pour filtres/tri, popularité via favoris, bornes min/max recalculées avec numérique.
  * `app/Models/Book.php`, `app/Models/DigitalBook.php` — attribut `effective_price` (NoDRM = 0), champs chemin/fichier original, requête `trending()` (favorites/avis) utilisée sur l’accueil.

* **Fiche livre numérique**

  * `resources/views/books/show-digital.blade.php` — boutons Lire/Télécharger selon licence/abonnement, gratuité NoDRM, URL signée pour download, calcul slug/couverture robuste.
  * `routes/web.php` — ajout routes lecteur/stream/download + endpoints progression (auth), racine pointant vers Livewire Accueil.

* **Layouts / UX**

  * `app/View/Components/AppLayout.php`, `resources/views/layouts/app.blade.php` — options pour masquer navigation/pied ou header pleine largeur, inclusion `lwProgress`/reader.js.
  * `resources/views/layouts/navigation.blade.php`, `resources/css/app.css` — nav sticky + panneau de recherche, badges compte/panier, styles du lecteur/progress bar.
  * `resources/views/dashboard.blade.php` — mise en page dashboard alignée sur la nouvelle navigation latérale.
  * `vite.config.js` — entrée `resources/js/reader.js` déclarée pour le bundling.

* **Connexion**

  * `app/Http/Requests/Auth/LoginRequest.php`, `app/Livewire/Auth/Login.php` — blocage des comptes créés via Google en connexion mot de passe + messages contextualisés.
