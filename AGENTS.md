# AGENTS.md — Guide pour Agents IA

Ce document décrit l'architecture, les conventions et les bonnes pratiques pour travailler sur le projet **LibriGo**.

---

## Vue d'ensemble du projet

**LibriGo** est une application web de gestion et lecture de livres numériques développée avec le framework **Laravel 11**. Le projet est conçu pour offrir une expérience utilisateur fluide de type Netflix, avec navigation sans rechargement de page.

### Fonctionnalités principales

- Authentification complète (inscription/connexion classique et via Google OAuth)
- Consultation du catalogue de livres avec filtres et recherche
- Lecture de fichiers **PDF** et **EPUB** directement dans le navigateur
- Système de panier pour l'achat de livres numériques et l'emprunt de livres physiques
- Système de prêts physiques avec suivi des échéances et pénalités
- Notifications in-app (cloche) et par e-mail
- Tableau de bord utilisateur avec statistiques de lecture et recommandations
- Suivi de la progression de lecture
- Système d'avis et de notation des livres
- Gestion des favoris

---

## Stack technique

### Backend (PHP / Laravel)

| Composant | Version / Package |
|-----------|-------------------|
| PHP | ^8.2 |
| Laravel | ^11.0 |
| Authentification | `laravel/breeze` ^2.3 |
| OAuth Google | `laravel/socialite` ^5.23 + `socialiteproviders/google` ^4.1 |
| Composants réactifs | `livewire/livewire` ^3.6 |
| Navigation SPA | `tonysm/turbo-laravel` ^2.3 |
| Icônes | `blade-ui-kit/blade-heroicons` ^2.6, `mallardduck/blade-boxicons` ^2.4 |

### Frontend (JavaScript / CSS)

| Composant | Version / Package |
|-----------|-------------------|
| Bundler | Vite ^5.0 |
| CSS | Tailwind CSS ^3.1.0 + `@tailwindcss/forms` ^0.5.2 |
| JS Framework léger | Alpine.js ^3.4.2 |
| Lecteur PDF | `pdfjs-dist` ^5.4.54 |
| Lecteur EPUB | `epubjs` ^0.3.93 |
| Storage local | `localforage` ^1.10.0 |

### Base de données et services

- **MySQL/MariaDB** via XAMPP (base de données principale)
- **Mailpit** (serveur SMTP local pour tester les e-mails — interface web sur http://localhost:8025)
- **phpMyAdmin** (gestion graphique de la base de données)

---

## Structure du projet

```
LibriGo/
├── app/
│   ├── Enums/              # Énumérations PHP 8.2 (LoanStatus, LicenceEnum, etc.)
│   ├── Http/
│   │   ├── Controllers/    # Contrôleurs (Auth/, BookController, CartController, etc.)
│   │   └── Requests/       # Form Requests (LoginRequest, ProfileUpdateRequest)
│   ├── Jobs/               # Jobs en queue (SendEmailVerification)
│   ├── Livewire/           # Composants Livewire (Accueil, Auth/*, CartPage, etc.)
│   ├── Mail/               # Classes Mailable
│   ├── Models/             # Modèles Eloquent (Book, User, Loan, Order, etc.)
│   ├── Providers/          # Service Providers (AppServiceProvider, etc.)
│   ├── Services/           # Services métier (CartService, OwnedDigitalService, etc.)
│   └── View/
│       └── Components/     # Composants Blade (AppLayout, GuestLayout, etc.)
├── config/                 # Fichiers de configuration Laravel
├── database/
│   ├── factories/          # Factories pour les tests
│   ├── migrations/         # Migrations de base de données
│   └── seeders/            # Seeders (CategorySeeder, BookSeeder, etc.)
├── lang/
│   └── fr.json             # Traductions en français
├── public/                 # Assets publics, point d'entrée index.php
├── resources/
│   ├── css/
│   │   └── app.css         # Styles Tailwind + police Outfit
│   ├── fonts/
│   │   └── Outfit-VariableFont_wght.ttf
│   ├── js/
│   │   ├── app.js          # Scripts principaux (progress bar, panier AJAX)
│   │   ├── bootstrap.js    # Initialisation Axios
│   │   └── reader.js       # Lecteur PDF/EPUB (pdfjs-dist + epubjs)
│   └── views/              # Templates Blade
│       ├── auth/           # Pages d'authentification
│       ├── books/          # Pages de détail livre et lecteur
│       ├── cart/           # Page panier
│       ├── components/     # Composants Blade réutilisables
│       ├── emails/         # Templates d'emails
│       ├── errors/         # Pages d'erreur (401, 403, 404, etc.)
│       ├── layouts/        # Layouts principaux (app, guest, navigation, footer)
│       ├── livewire/       # Templates des composants Livewire
│       ├── loans/          # Page "Mes prêts"
│       ├── profile/        # Pages de profil utilisateur
│       └── vendor/         # Templates surchargés de vendors (pagination)
├── routes/
│   ├── auth.php            # Routes d'authentification (Breeze)
│   ├── console.php         # Commandes Artisan
│   └── web.php             # Routes web principales
├── tests/
│   ├── Feature/            # Tests fonctionnels (Auth, Profile)
│   ├── Unit/               # Tests unitaires
│   └── TestCase.php
├── mailpit/                # Dossier pour Mailpit (local)
├── .env                    # Variables d'environnement (APP_LOCALE=fr)
├── composer.json           # Dépendances PHP
├── package.json            # Dépendances Node.js
├── tailwind.config.js      # Configuration Tailwind
├── vite.config.js          # Configuration Vite
└── phpunit.xml             # Configuration PHPUnit
```

---

## Configuration requise

### Variables d'environnement (.env)

Les variables clés à configurer :

```env
APP_NAME=LibriGo
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost
APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=librigo
DB_USERNAME=root
DB_PASSWORD=

# Pour Mailpit (SMTP local)
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_FROM_ADDRESS="support@glibrigo.com"

# Google OAuth (optionnel)
GOOGLE_CLIENT_ID=xxx
GOOGLE_CLIENT_SECRET=xxx
GOOGLE_REDIRECT_URI=http://localhost/auth/google/callback

QUEUE_CONNECTION=database
SESSION_DRIVER=database
CACHE_STORE=database
```

---

## Commandes de build et développement

### Installation initiale

```bash
# 1. Installer les dépendances PHP
composer install

# 2. Copier le fichier d'environnement
cp .env.example .env

# 3. Générer la clé d'application
php artisan key:generate

# 4. Créer la base de données SQLite (pour certains environnements)
touch database/database.sqlite

# 5. Exécuter les migrations
php artisan migrate

# 6. Installer les dépendances Node.js
npm install
```

### Développement

```bash
# Lancer le serveur de développement Vite (hot reload)
npm run dev

# En parallèle, lancer le serveur Laravel
php artisan serve

# Ou avec Sail (Docker)
./vendor/bin/sail up
```

### Build de production

```bash
# Compiler et optimiser les assets
npm run build
```

### Base de données

```bash
# Exécuter les migrations
php artisan migrate

# Exécuter les migrations avec seeders
php artisan migrate --seed

# Réinitialiser la base de données (drop + migrate + seed)
php artisan migrate:fresh --seed

# Seeder spécifique
php artisan db:seed --class=BookSeeder
```

### Cache et optimisation (production)

```bash
# Optimiser l'application
php artisan optimize

# Vider les caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

---

## Tests

Le projet utilise **PHPUnit** pour les tests.

### Configuration

- Fichier de configuration : `phpunit.xml`
- Tests fonctionnels dans : `tests/Feature/`
- Tests unitaires dans : `tests/Unit/`

### Exécuter les tests

```bash
# Tous les tests
php artisan test

# Ou avec PHPUnit directement
./vendor/bin/phpunit

# Tests d'une suite spécifique
./vendor/bin/phpunit --testsuite Unit
./vendor/bin/phpunit --testsuite Feature

# Test spécifique
./vendor/bin/phpunit tests/Feature/Auth/AuthenticationTest.php

# Avec couverture de code (si Xdebug activé)
./vendor/bin/phpunit --coverage-html coverage
```

### Structure des tests existants

- `tests/Feature/Auth/` : Tests d'authentification (login, register, reset password, email verification)
- `tests/Feature/ProfileTest.php` : Tests de gestion de profil

---

## Conventions de code

### PHP

- **PSR-12** : Le projet utilise `laravel/pint` pour le formatage
- **Namespaces** : `App\` pour le code applicatif, `Database\` pour factories/seeders
- **Enumérations** : Utiliser des enums PHP 8.2 dans `app/Enums/`
- **Modèles** : Utiliser les accessors/mutators et les casts pour la transformation de données

### Formatage automatique

```bash
# Vérifier le style de code
./vendor/bin/pint --test

# Corriger automatiquement
./vendor/bin/pint
```

### Blade / HTML

- Utiliser les composants Blade réutilisables dans `resources/views/components/`
- Les layouts principaux sont dans `resources/views/layouts/`
- Les vues Livewire sont dans `resources/views/livewire/`

### JavaScript

- ES6+ avec modules
- IIFE (Immediately Invoked Function Expressions) pour éviter la pollution globale
- Utiliser `data-*` attributes pour la communication JS/PHP

### CSS / Tailwind

- Utiliser les classes utilitaires Tailwind
- Configuration personnalisée dans `tailwind.config.js` :
  - Police : Outfit (variable font)
  - Breakpoints personnalisés : `lg: 1216px`, `pc: 1270px`
- Les styles spécifiques sont dans `resources/css/app.css`

---

## Architecture et patterns

### Organisation du code métier

1. **Contrôleurs** : Gèrent la logique HTTP, délèguent au services
2. **Services** : Contiennent la logique métier réutilisable (`app/Services/`)
3. **Modèles** : Définissent les relations et les règles de données
4. **Livewire** : Composants réactifs pour l'interactivité sans rechargement
5. **Jobs** : Traitements asynchrones (emails, etc.)

### Points d'attention spécifiques

#### Système de panier (`CartService`)

- Stockage en session
- Supporte deux types d'articles :
  - **Physique** : Emprunt avec durée (minimum 3 jours), tarification journalière
  - **Numérique** : Achat définitif (DRM ou NoDRM)
- Remises automatiques : 10% à 14 jours, 25% à 30 jours
- Frais de transaction selon mode de paiement

#### Lecteur de livres (`reader.js`)

- Support PDF via `pdfjs-dist` (rendu canvas + text layer)
- Support EPUB via `epubjs` (rendu dans un iframe stylisé)
- Fonctionnalités :
  - Navigation page par page ou mode continu
  - Zoom (0.35x à 4x)
  - Plein écran
  - Pan avec la touche Espace
  - Suivi de progression automatique
  - Watermark utilisateur
- URLs signées pour la sécurité des fichiers

#### Authentification

- Laravel Breeze comme base
- Onboarding spécifique selon le rôle (Étudiant / Professeur)
- Reset password par code à 6 chiffres (pas uniquement par lien)
- Vérification d'email obligatoire (`MustVerifyEmail`)

### Routes importantes

| Route | Description |
|-------|-------------|
| `/` | Page d'accueil (Livewire Accueil) |
| `/catalogue` | Catalogue public avec filtres |
| `/livre/{id}-{slug}` | Détail d'un livre |
| `/livre/{id}/lire` | Lecteur intégré |
| `/panier` | Page panier |
| `/mes-prets` | Liste des emprunts (authentifié) |
| `/dashboard` | Tableau de bord utilisateur |
| `/auth/google` | Connexion OAuth Google |

---

## Considérations de sécurité

1. **URLs signées** : Les routes `/livre/{id}/stream` et `/download` utilisent `middleware('signed')` pour sécuriser l'accès aux fichiers
2. **CSRF** : Toutes les requêtes POST/DELETE incluent le token CSRF
3. **Protection lecteur** :
   - Désactivation du clic droit
   - Blocage des raccourcis Ctrl+S et Ctrl+P
   - Watermark avec le nom de l'utilisateur
4. **Rate limiting** : Appliqué sur les routes de reset password (`throttle`)
5. **XSS** : Échappement automatique par Blade (`{{ }}`)

---

## Déploiement

### Prérequis serveur

- PHP 8.2+
- Extensions PHP : mbstring, xml, ctype, json, tokenizer, openssl, pdo_mysql, bcmath
- MySQL 8.0+ ou MariaDB 10.6+
- Node.js 18+ (pour le build des assets)

### Checklist de déploiement

1. Configurer les variables d'environnement (`.env`)
2. Installer les dépendances : `composer install --optimize-autoloader --no-dev`
3. Générer la clé : `php artisan key:generate`
4. Optimiser : `php artisan optimize`
5. Exécuter les migrations : `php artisan migrate --force`
6. Build des assets : `npm ci && npm run build`
7. Configurer le serveur web (Apache/Nginx) pour pointer vers `public/`
8. Configurer les permissions sur `storage/` et `bootstrap/cache/`
9. Configurer le supervisor pour les queues (si nécessaire)

---

## Localisation

- Langue par défaut : **français** (`APP_LOCALE=fr`)
- Fichiers de traduction : `lang/fr.json`
- Faker configuré pour `fr_FR`

---

## Notes de développement

### Livewire et navigation SPA

Le projet utilise `wire:navigate` pour une navigation fluide sans rechargement. La barre de progression personnalisée est gérée dans `app.js`.

### Queues et Jobs

Les emails sont envoyés via des jobs en queue (`QUEUE_CONNECTION=database`). Pour le développement local, utiliser :

```bash
# Traiter les jobs en temps réel
php artisan queue:work

# Ou pour un seul job
php artisan queue:work --once
```

### Mailpit (développement)

- SMTP : `127.0.0.1:1025`
- Interface web : http://localhost:8025
- Tous les emails envoyés en local sont interceptés par Mailpit

---

## Contact et informations

Projet étudiant — usage personnel et pédagogique.
