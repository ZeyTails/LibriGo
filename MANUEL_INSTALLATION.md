# Manuel d'Installation - LibriGo

> **Version** : 1.0  
> **Date** : Mars 2026  
> **Application** : LibriGo - Gestion et lecture de livres numériques

---

## Table des matières

1. [Prérequis](#1-prérequis)
2. [Installation de l'environnement](#2-installation-de-lenvironnement)
3. [Configuration du projet](#3-configuration-du-projet)
4. [Installation des dépendances](#4-installation-des-dépendances)
5. [Configuration de la base de données](#5-configuration-de-la-base-de-données)
6. [Configuration des services additionnels](#6-configuration-des-services-additionnels)
7. [Compilation des assets](#7-compilation-des-assets)
8. [Lancement de l'application](#8-lancement-de-lapplication)
9. [Vérification de l'installation](#9-vérification-de-linstallation)
10. [Résolution des problèmes courants](#10-résolution-des-problèmes-courants)

---

## 1. Prérequis

### Logiciels requis

| Logiciel | Version minimale | Description |
|----------|------------------|-------------|
| PHP | 8.2 | Langage de programmation serveur |
| Composer | 2.x | Gestionnaire de dépendances PHP |
| Node.js | 18.x | Environnement d'exécution JavaScript |
| NPM | 9.x | Gestionnaire de paquets Node.js |
| MySQL | 8.0+ ou MariaDB 10.6+ | Base de données relationnelle |
| Git | 2.x | Système de contrôle de version |

### Extensions PHP requises

Les extensions suivantes doivent être activées dans votre fichier `php.ini` :

```ini
extension=mbstring
extension=xml
extension=ctype
extension=json
extension=tokenizer
extension=openssl
extension=pdo_mysql
extension=bcmath
extension=fileinfo
extension=gd
extension=intl
```

> **Note** : Sur Windows avec XAMPP, ces extensions sont généralement déjà présentes mais commentées. Décommentez-les en supprimant le point-virgule (`;`) en début de ligne.

---

## 2. Installation de l'environnement

### Option A : XAMPP (Windows recommandé)

1. **Télécharger XAMPP** depuis [https://www.apachefriends.org](https://www.apachefriends.org)
2. **Installer XAMPP** avec les composants suivants :
   - ☑ Apache
   - ☑ MySQL
   - ☑ PHP
   - ☑ phpMyAdmin
3. **Démarrer les services** via le panneau de contrôle XAMPP :
   - Cliquer sur "Start" pour Apache
   - Cliquer sur "Start" pour MySQL

### Option B : Installation manuelle (Linux/Mac)

```bash
# Ubuntu/Debian
sudo apt update
sudo apt install php8.2 php8.2-mbstring php8.2-xml php8.2-ctype php8.2-json php8.2-tokenizer php8.2-openssl php8.2-pdo php8.2-mysql php8.2-bcmath php8.2-gd php8.2-intl
sudo apt install mysql-server
sudo apt install nodejs npm
sudo apt install composer
```

---

## 3. Configuration du projet

### 3.1 Cloner ou extraire le projet

```bash
# Si vous utilisez Git
git clone <url-du-repository> LibriGo
cd LibriGo

# Ou extrayez l'archive ZIP dans le dossier souhaité
```

### 3.2 Positionner le projet

Vous avez **deux options** pour faire fonctionner le projet :

**Option A : Utiliser le serveur PHP intégré de Laravel (recommandé)**

Aucune contrainte de dossier. Vous pouvez placer le projet où vous voulez :
```
C:/Users/VotreNom/Documents/Projets/LibriGo/
D:/Dev/LibriGo/
C:/xampp/htdocs/LibriGo/  (fonctionne aussi ici)
```

> C'est l'option la plus simple. Le serveur Laravel sera lancé avec `php artisan serve`.

**Option B : Utiliser Apache via XAMPP**

Si vous préférez utiliser le serveur Apache de XAMPP :
```bash
# Déplacer ou copier le dossier dans htdocs
mv LibriGo C:/xampp/htdocs/
# ou
copy LibriGo C:/xampp/htdocs/
```

**Structure attendue** :
```
C:/xampp/htdocs/LibriGo/
├── app/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── vendor/           (sera créé par Composer)
├── node_modules/     (sera créé par NPM)
└── ...
```

> Avec cette option, l'application sera accessible via `http://localhost/LibriGo/public`

### 3.3 Créer le fichier d'environnement

```bash
# Copier le fichier exemple
copy .env.example .env

# Éditer le fichier .env avec vos paramètres
```

### 3.4 Configuration minimale du fichier `.env`

```env
# Informations de l'application
APP_NAME=LibriGo
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost/LibriGo/public

# Clé d'application (sera générée à l'étape suivante)
APP_KEY=

# Configuration de la base de données
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=librigo
DB_USERNAME=root
DB_PASSWORD=

# Configuration email (Mailpit pour le développement)
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_FROM_ADDRESS="support@librigo.com"
MAIL_FROM_NAME="${APP_NAME}"

# Configuration des sessions et cache
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

# Google OAuth (optionnel - pour la connexion Google)
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost/LibriGo/public/auth/google/callback
```

---

## 4. Installation des dépendances

### 4.1 Dépendances PHP (Composer)

```bash
# Dans le dossier du projet
cd C:/xampp/htdocs/LibriGo

# Installer les dépendances PHP
composer install

# Générer la clé d'application
php artisan key:generate
```

> **Durée estimée** : 2 à 5 minutes selon votre connexion.

### 4.2 Dépendances JavaScript (NPM)

```bash
# Installer les dépendances Node.js
npm install
```

> **Durée estimée** : 1 à 3 minutes.

---

## 5. Configuration de la base de données

### 5.1 Créer la base de données

**Via phpMyAdmin** :
1. Ouvrir http://localhost/phpmyadmin
2. Cliquer sur "Nouvelle base de données"
3. Nommer la base : `librigo`
4. Cliquer sur "Créer"

**Via ligne de commande** :
```bash
# Se connecter à MySQL
mysql -u root -p

# Créer la base de données
CREATE DATABASE librigo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### 5.2 Exécuter les migrations

```bash
# Créer les tables de la base de données
php artisan migrate
```

Vous devriez voir un message confirmant la création des tables :
```
INFO  Preparing database.  

Creating migration table ........................................ 10.23ms DONE

INFO  Running migrations.  

2014_10_12_000000_create_users_table ............................ 25.12ms DONE
2014_10_12_100000_create_password_resets_table .................. 15.34ms DONE
... (liste des migrations)
```

### 5.3 Peupler la base de données (optionnel mais recommandé)

```bash
# Exécuter les seeders pour avoir des données de test
php artisan db:seed

# Ou tout en une commande (migrate + seed)
php artisan migrate --seed
```

Les seeders créeront :
- Des catégories de livres
- Des livres de démonstration
- Des utilisateurs de test

### 5.4 Créer le lien symbolique pour le stockage

```bash
# Créer le lien symbolique entre public/storage et storage/app/public
php artisan storage:link
```

Cette commande permet d'accéder aux fichiers uploadés (couvertures de livres, avatars, etc.) via le dossier `public/`.

---

## 6. Configuration des services additionnels

### 6.1 Mailpit (serveur SMTP local)

Mailpit permet de tester l'envoi d'emails en développement sans les envoyer réellement.

> **Note** : Mailpit est déjà inclus dans le projet (version Windows) dans le dossier `mailpit/`. Aucune installation supplémentaire n'est nécessaire.

**Lancement** :
```bash
# Se rendre dans le dossier mailpit
cd mailpit

# Lancer Mailpit (version Windows)
mailpit.exe

# L'interface web est accessible sur http://localhost:8025
# Le serveur SMTP écoute sur le port 1025
```

> **Alternative** : Si vous ne souhaitez pas utiliser Mailpit, vous pouvez modifier le `.env` avec `MAIL_MAILER=log` pour écrire les emails dans les logs.

### 6.2 File d'attente (Queues)

Pour traiter les emails et jobs en arrière-plan :

```bash
# Ouvrir un terminal supplémentaire
# Dans le dossier du projet
php artisan queue:work

# Laisser ce terminal ouvert en parallèle du serveur
```

---

## 7. Compilation des assets

### 7.1 Mode développement (avec hot reload)

```bash
# Compiler les assets et surveiller les modifications
npm run dev
```

Laissez cette commande active pendant le développement. Elle recompilera automatiquement les fichiers CSS/JS à chaque modification.

### 7.2 Mode production

```bash
# Compiler et optimiser pour la production
npm run build
```

Cette commande minifie et optimise les assets pour un déploiement en production.

---

## 8. Lancement de l'application

### 8.1 Lancer le serveur Laravel

```bash
# Dans un nouveau terminal
cd C:/xampp/htdocs/LibriGo

# Lancer le serveur de développement Laravel
php artisan serve

# Par défaut, l'application sera accessible sur http://127.0.0.1:8000
```

### 8.2 Accéder à l'application

Ouvrez votre navigateur et accédez à :

```
http://127.0.0.1:8000
```

Ou si vous utilisez XAMPP sans `artisan serve` :

```
http://localhost/LibriGo/public
```

---

## 9. Vérification de l'installation

### 9.1 Points de contrôle

| Élément | URL/Commande | Résultat attendu |
|---------|--------------|------------------|
| Page d'accueil | http://127.0.0.1:8000 | Affichage du catalogue |
| Connexion | http://127.0.0.1:8000/login | Formulaire de connexion |
| Inscription | http://127.0.0.1:8000/register | Formulaire d'inscription |
| Base de données | `php artisan migrate:status` | Liste des migrations exécutées |
| Mailpit | http://localhost:8025 | Interface de gestion des emails |

### 9.2 Test rapide

```bash
# Vérifier l'état de l'application
php artisan about

# Vérifier la connexion à la base de données
php artisan db:monitor

# Lancer les tests (optionnel)
php artisan test
```

### 9.3 Comptes de test

Si vous avez exécuté les seeders, les comptes suivants sont disponibles :

| Email | Mot de passe | Rôle |
|-------|--------------|------|
| admin@librigo.com | password | Administrateur |
| user@librigo.com | password | Utilisateur standard |

---

## 10. Résolution des problèmes courants

### Erreur : "Vite manifest not found"

**Cause** : Les assets n'ont pas été compilés.

**Solution** :
```bash
npm run build
```

### Erreur : "SQLSTATE[HY000] [1049] Unknown database"

**Cause** : La base de données n'existe pas.

**Solution** :
```bash
# Créer la base de données manuellement
mysql -u root -p -e "CREATE DATABASE librigo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Puis relancer les migrations
php artisan migrate
```

### Erreur : "No application encryption key has been specified"

**Cause** : La clé APP_KEY n'a pas été générée.

**Solution** :
```bash
php artisan key:generate
```

### Erreur : "Class 'PDO' not found"

**Cause** : L'extension PDO MySQL n'est pas activée.

**Solution** :
1. Ouvrir `C:/xampp/php/php.ini`
2. Décommenter (retirer le `;`) : `extension=pdo_mysql`
3. Redémarrer Apache

### Erreur : "Permission denied" sur storage/

**Cause** : Droits d'accès insuffisants.

**Solution** (Linux/Mac) :
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
chown -R www-data:www-data storage
```

**Solution** (Windows) :
- Vérifier que le dossier `storage` est accessible en écriture
- Exécuter le terminal en tant qu'administrateur si nécessaire

### Les emails ne sont pas envoyés

**Vérifications** :
1. Mailpit est-il lancé ? (`mailpit.exe`)
2. La configuration `.env` est-elle correcte ?
3. Avez-vous vidé le cache ? `php artisan config:clear`

### Les images ne s'affichent pas

**Solution** :
```bash
# Créer le lien symbolique pour le stockage
php artisan storage:link
```

---

## Récapitulatif des commandes essentielles

```bash
# === INSTALLATION ===
composer install              # Installer les dépendances PHP
npm install                   # Installer les dépendances JS
copy .env.example .env        # Créer le fichier d'environnement
php artisan key:generate      # Générer la clé d'application
php artisan migrate --seed    # Créer les tables et peupler
php artisan storage:link      # Lier le dossier storage

# === DÉVELOPPEMENT ===
php artisan serve             # Lancer le serveur Laravel
npm run dev                   # Compiler les assets (mode dev)
mailpit.exe                   # Lancer le serveur SMTP local
php artisan queue:work        # Traiter les jobs en file d'attente

# === PRODUCTION ===
npm run build                 # Compiler les assets (mode prod)
php artisan optimize          # Optimiser l'application
php artisan config:cache      # Mettre en cache la configuration
php artisan route:cache       # Mettre en cache les routes

# === MAINTENANCE ===
php artisan cache:clear       # Vider le cache
php artisan config:clear      # Vider le cache de configuration
php artisan view:clear        # Vider le cache des vues
php artisan migrate:status    # Voir l'état des migrations
```

---

## Support et documentation

- **Documentation Laravel** : https://laravel.com/docs/11.x
- **Documentation Tailwind CSS** : https://tailwindcss.com/docs
- **Documentation Livewire** : https://livewire.laravel.com/docs

---

*Document créé pour LibriGo - Projet de gestion de bibliothèque numérique*
