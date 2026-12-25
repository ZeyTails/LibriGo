<p align="center">
  <img src="public/favicon.svg" alt="LibriGo" width="120" />
</p>

<h1 align="center">LibriGo</h1>

<p align="center">
  <strong>Bibliothèque numérique et physique</strong> — location de livres papier, achat & lecture d'eBooks, ressources pédagogiques et communauté, le tout dans une seule application Laravel.
</p>

<p align="center">
  <a href="#-fonctionnalites">Fonctionnalités</a> ·
  <a href="#-captures-decran">Captures d'écran</a> ·
  <a href="#-stack-technique">Stack technique</a> ·
  <a href="#-installation">Installation</a> ·
  <a href="#-donnees-de-demonstration">Données de démo</a> ·
  <a href="#-tests">Tests</a>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white" alt="PHP 8.4" />
  <img src="https://img.shields.io/badge/Laravel-11-F9324C?logo=laravel&logoColor=white" alt="Laravel 11" />
  <img src="https://img.shields.io/badge/Livewire-3.6-4E56A6?logo=livewire&logoColor=white" alt="Livewire 3" />
  <img src="https://img.shields.io/badge/Filament-4.8-FDAC4F?logo=filament&logoColor=white" alt="Filament 4" />
  <img src="https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind CSS 3" />
  <img src="https://img.shields.io/badge/license-MIT-green" alt="Licence MIT" />
</p>

---

## Présentation

**LibriGo** est une application web de bibliothèque conçue pour une université : un catalogue public, la **location de livres papier**, l'**achat et la lecture en ligne d'eBooks** (PDF & EPUB), des **ressources pédagogiques** pour les enseignants, et un espace **communauté**. Le tout est piloté par un **panneau d'administration Filament**.

L'expérience utilisateur est fluide grâce à **Livewire** (navigation SPA via **Turbo**), un **lecteur intégré** avec sauvegarde de la progression, des **notifications** en temps réel et un **tableau de bord** personnalisé.

---

## Fonctionnalités

### Côté visiteur
- Catalogue public avec recherche, filtres, tris et vues grille / liste
- Fiches livres détaillées (papier et numérique) avec avis, notes et recommandations
- Panier mixte : location papier, achat ebook, coupons et frais selon le moyen de paiement
- Inscription différenciée étudiant / enseignant (onboarding par profil)
- Connexion classique, par email ou **Google OAuth**

### Côté membre
- Tableau de bord : statistiques de lecture, prêts en cours, historique, ebooks
- Bibliothèque personnelle `Mes ebooks` avec progression de lecture et favoris
- Espace `Mes prêts` : échéances, retards, pénalités et **demandes de prolongation**
- Lecteur intégré PDF / EPUB : reprise de lecture, zoom, plein écran, progression synchronisée
- Accès sécurisé aux fichiers via **URLs signées** et téléchargement réservé aux titres `NoDRM`
- Notifications in-app et email (disponibilités, paiements, rappels de prêt)
- Espace communauté et paramètres avancés du compte (avatar, bannière, sessions actives, préférences)

### Côté enseignant
- Dépôt et édition de **supports pédagogiques** avec pièces jointes
- Consultation des ressources publiées et gestion d'une liste pédagogique personnelle

### Côté administrateur
Panneau Filament (`/admin`) pour gérer :
- Utilisateurs, catégories, genres et groupes de genres
- Livres, éditions papier et numériques
- Commandes, lignes de commande, prêts et prolongations
- Coupons, avis, alertes de disponibilité et progression de lecture
- Ressources pédagogiques (modération) + widgets de pilotage

---

## Captures d'écran

| Accueil | Catalogue |
|:---:|:---:|
| <img src="docs/screenshots/01-accueil.png" alt="Accueil" width="400" /> | <img src="docs/screenshots/02-catalogue.png" alt="Catalogue" width="400" /> |

| Dashboard | Lecteur intégré |
|:---:|:---:|
| <img src="docs/screenshots/06-dashboard.png" alt="Dashboard" width="400" /> | <img src="docs/screenshots/11-lecteur.png" alt="Lecteur intégré" width="400" /> |

> Retrouvez l'ensemble des captures (panier, fiche livre, connexion, mes eBooks/prêts, communauté, paramètres et panneau admin) dans le dossier [`docs/screenshots/`](docs/screenshots/).

---

## Stack technique

### Backend
- **PHP** ^8.2
- **Laravel** ^11.0
- **Livewire** ^3.6 — composants réactifs
- **Turbo Laravel** ^2.3 — navigation SPA
- **Filament** ^4.8 — panneau d'administration
- **Laravel Socialite** + fournisseur Google
- Notifications, jobs, scheduler et queues Laravel

### Frontend
- **Vite** ^5
- **Tailwind CSS** ^3.1
- **Alpine.js** ^3.4
- **PDF.js** — rendu PDF
- **ePub.js** — rendu EPUB
- **localForage** — cache de lecture hors-ligne

### Services & outillage
- MySQL / MariaDB
- Mailpit (emails en local)
- PHPUnit (tests)
- Laravel Pint (formatage)

---

## Installation

### Prérequis

- PHP `8.2+`
- Composer
- Node.js `18+`
- MySQL ou MariaDB
- Mailpit (recommandé pour tester les emails)

### 1. Cloner et installer les dépendances

```bash
git clone https://github.com/ZeyTails/LibriGo librigo && cd librigo
composer install
npm install
```

### 2. Configurer l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

Variables importantes à vérifier dans `.env` :

```env
APP_NAME=LibriGo
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=librigo
DB_USERNAME=root
DB_PASSWORD=

APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr
APP_FAKER_LOCALE=fr_FR

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local

MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025

GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

### 3. Initialiser la base et le stockage

```bash
php artisan migrate --seed
php artisan storage:link
```

`storage:link` est nécessaire pour servir logos, couvertures, avatars, bannières et ressources via le disque `public`.

### 4. Lancer le projet

Ouvre idéalement 4 terminaux :

```bash
php artisan serve
```

```bash
npm run dev
```

```bash
php artisan queue:work
```

```bash
php artisan schedule:work
```

Avec cette configuration :

- l'application est servie sur `http://localhost:8000`
- Mailpit est accessible sur `http://localhost:8025`
- les jobs gèrent les emails de vérification et les alertes de disponibilité
- le scheduler déclenche le rappel quotidien des prêts physiques à `08:00`

---

## Données de démonstration

Le seeding principal (`php artisan db:seed`) alimente toute l'application :

| Seeders | Contenu |
|---|---|
| `CategorySeeder`, `GenreSeeder`, `GenreGroupSeeder` | Structure du catalogue |
| `BookSeeder` | Livres papier + numériques (couvertures, fichiers) |
| `DemoUsersSeeder` | 1 admin, 10 étudiants, 4 enseignants |
| `DemoCouponsSeeder` | Coupons de réduction |
| `DemoBookReviewsSeeder` | Avis et notes sur les livres |
| `DemoOrdersAndLoansSeeder` | Commandes, prêts et historiques |
| `DemoPlatformTablesSeeder` | Favoris, vues, progressions, ressources pédagogiques, alertes, notifications |

### Comptes de démonstration

| Rôle | Email | Mot de passe |
|---|---|---|
| **Admin** | généré automatiquement | `00000000` |
| **Étudiants / Enseignants** | générés automatiquement | `12345678` |

> Les emails de démo sont générés aléatoirement. Pour retrouver le compte admin : `php artisan tinker --execute="echo \DB::table('users')->where('role','Admin')->value('email');"`

---

## Tests

```bash
php artisan test          # toute la suite (PHPUnit)
./vendor/bin/phpunit      # variante directe
```

La suite couvre notamment : authentification, vérification d'email, réinitialisation de mot de passe, profil utilisateur, alertes de disponibilité, règles d'accès admin et normalisation des statuts.

## Qualité de code

```bash
./vendor/bin/pint --test  # vérifier le style
./vendor/bin/pint         # corriger automatiquement
```

---

## Structure utile du projet

```text
app/
├── Console/                 # Commandes Artisan et taches planifiees
├── Filament/                # Ressources et widgets du panneau admin
├── Http/Controllers/        # Controleurs web
├── Jobs/                    # Jobs de queue
├── Livewire/                # Composants reactifs
├── Models/                  # Modeles Eloquent
├── Notifications/           # Notifications mail + database
└── Services/                # Logique metier (panier, coupons, dashboard, acces)

database/
├── migrations/              # Schema applicatif
└── seeders/                 # Donnees de demonstration

resources/
├── js/                      # app.js, reader.js, bootstrap.js
├── css/                     # Tailwind et styles globaux
└── views/                   # Vues Blade et pages Livewire

routes/
├── web.php
├── auth.php
└── console.php
```

---

## Sécurité

- Vérification d'email obligatoire
- Fichiers numériques servis via **URLs signées**
- Téléchargement restreint selon la licence (`DRM` / `NoDRM`)
- Notifications et sessions gérées côté serveur
- Panneau Filament réservé aux comptes admin vérifiés

---

## Licence

Projet étudiant à vocation pédagogique — **MIT**.

<sub>Projet réalisé dans le cadre d'un Projet Tutoré — Groupe 1.</sub>
