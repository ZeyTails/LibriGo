# Manuel d'installation de LibriGo

**Application :** LibriGo  
**Nature :** application web de gestion et de consultation de livres  
**Framework :** Laravel 11  
**Version du document :** 1.0  
**Date :** Mars 2026

---

## Sommaire

1. Introduction (ou préambule)  
1.1. Objectifs et méthodes  
1.2. Documents de référence  
2. Guide de lecture  
3. Concepts de base  
4. Installation du matériel  
5. Paramétrage du système  
6. Installation du logiciel  
7. Paramétrage du logiciel  
8. Installation des données  
9. Autres informations  
10. Annexes  
11. Glossaire  
12. Références  
13. Index

---

## 1. Introduction (ou préambule)

Le présent document décrit la procédure d'installation locale de l'application **LibriGo**. Il a été rédigé dans le but de présenter, de manière structurée et exploitable, les étapes nécessaires à la mise en service du projet sur un poste de travail.

LibriGo est une application web développée avec le framework Laravel. Son installation repose sur un environnement PHP, une base de données MySQL ou MariaDB, ainsi qu'un ensemble de dépendances backend et frontend.

### 1.1. Objectifs et méthodes

Les objectifs du présent manuel sont les suivants :

- décrire les prérequis nécessaires à l'installation ;
- préciser l'environnement logiciel attendu ;
- présenter les étapes de configuration ;
- permettre une vérification simple du bon fonctionnement de l'application.

La méthode retenue consiste à présenter l'installation dans un ordre logique :

1. préparation de l'environnement ;
2. installation des dépendances ;
3. configuration du système et de l'application ;
4. initialisation de la base de données ;
5. démarrage et vérification.

### 1.2. Documents de référence

Les principaux documents et fichiers de référence utilisés pour établir ce manuel sont :

- le fichier `README.md` du projet ;
- le fichier `.env.example` ;
- le fichier `composer.json` ;
- le fichier `package.json` ;
- le manuel d'installation simplifié `Manu_Inst.md`.

---

## 2. Guide de lecture

Le document peut être lu de manière linéaire.

- les sections 1 à 3 présentent le contexte général ;
- les sections 4 à 8 décrivent la procédure d'installation ;
- les sections 9 à 13 fournissent des informations complémentaires.

Pour une installation complète, il est recommandé de suivre l'ordre exact des sections.

---

## 3. Concepts de base

Avant l'installation, il convient de rappeler quelques notions utiles :

- **Laravel** : framework PHP utilisé pour le développement de l'application ;
- **Composer** : gestionnaire de dépendances PHP ;
- **npm** : gestionnaire de dépendances JavaScript ;
- **MySQL / MariaDB** : système de gestion de base de données ;
- **Vite** : outil de compilation des ressources frontend ;
- **Mailpit** : outil local de test pour la réception des emails ;
- **migration** : mécanisme de création et de mise à jour des tables de base de données ;
- **seeding** : insertion de données de démonstration en base.

---

## 4. Installation du matériel

Dans le cadre de ce projet, le terme "matériel" désigne principalement le poste de travail et l'environnement d'exécution utilisés pour faire fonctionner l'application.

Le poste doit disposer :

- d'un système d'exploitation compatible, de préférence Windows pour l'environnement local prévu ;
- d'un serveur local tel que Laragon ou XAMPP ;
- d'une version de PHP 8.2 ou supérieure ;
- d'un moteur de base de données MySQL 8.0+ ou MariaDB 10.6+ ;
- d'un accès à un terminal de commande.

Le matériel informatique n'appelle pas de configuration spécifique particulière, en dehors de la capacité à exécuter l'environnement logiciel indiqué.

---

## 5. Paramétrage du système

Le système doit être préparé avec les outils suivants :

- PHP ;
- Composer ;
- Node.js ;
- npm ;
- MySQL ou MariaDB ;
- un serveur local web.

Les extensions PHP suivantes doivent être activées :

```ini
extension=bcmath
extension=ctype
extension=fileinfo
extension=json
extension=mbstring
extension=openssl
extension=pdo_mysql
extension=tokenizer
extension=xml
```

L'utilisation de **Laragon** ou **XAMPP** est recommandée pour simplifier la mise à disposition de PHP, MySQL et phpMyAdmin.

Important :

- si l'application est lancée avec `php artisan serve`, le projet peut être placé dans n'importe quel dossier ;
- si l'application est servie via Apache ou Nginx de Laragon ou XAMPP, il est préférable de placer le projet dans leur répertoire web.

Exemples :

```text
C:\laragon\www\LibriGo
```

```text
C:\xampp\htdocs\LibriGo
```

---

## 6. Installation du logiciel

Après récupération du projet, ouvrir un terminal à la racine du dossier.

Si l'application est récupérée depuis un dépôt Git :

```bash
git clone <url-du-depot> LibriGo
cd LibriGo
```

Installer ensuite les dépendances nécessaires :

```bash
composer install
npm install
```

Créer ensuite le fichier d'environnement :

```bash
copy .env.example .env
```

Sous Linux ou macOS :

```bash
cp .env.example .env
```

Enfin, générer la clé de l'application :

```bash
php artisan key:generate
```

---

## 7. Paramétrage du logiciel

Le fichier `.env` doit être vérifié et adapté à la machine utilisée.

Les paramètres essentiels sont les suivants :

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

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="support@librigo.com"
MAIL_FROM_NAME="Support ${APP_NAME}"
```

Remarques :

- `APP_URL` doit correspondre à l'adresse réellement utilisée en local ;
- les identifiants de base de données doivent être adaptés au poste ;
- la configuration Mailpit permet le test des emails en environnement local.

Pour le traitement des tâches asynchrones, il est recommandé de lancer :

```bash
php artisan queue:work
```

Pour le test des emails en local, l'outil Mailpit peut être démarré avec :

```bash
mailpit\mailpit.exe
```

---

## 8. Installation des données

Créer au préalable une base de données nommée `librigo`.

Exemple de commande SQL :

```sql
CREATE DATABASE librigo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Exécuter ensuite les migrations :

```bash
php artisan migrate
```

Pour insérer les données de démonstration :

```bash
php artisan db:seed
```

Ou directement :

```bash
php artisan migrate --seed
```

Enfin, créer le lien de stockage public :

```bash
php artisan storage:link
```

Cette dernière étape est nécessaire pour l'affichage de certaines ressources de l'application.

---

## 9. Autres informations

Pour démarrer l'application en local, utiliser :

```bash
npm run dev
php artisan serve
```

L'application est alors généralement accessible à l'adresse :

```text
http://127.0.0.1:8000
```

Si l'application est servie directement par Laragon ou XAMPP, elle peut également être accessible via :

```text
http://localhost/LibriGo/public
```

ou :

```text
http://librigo.test
```

Le projet contient également une route de test pour l'envoi d'email :

```text
/mail-test
```

Les données de démonstration génèrent des comptes dont les adresses email varient selon l'exécution. Le mot de passe utilisé pour ces comptes est :

```text
12345678
```

---

## 10. Annexes

### Annexe A : commandes principales

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run dev
php artisan serve
php artisan queue:work
```

### Annexe B : services complémentaires

- serveur web local ;
- base de données MySQL ou MariaDB ;
- Mailpit pour les emails ;
- queue Laravel pour les traitements asynchrones.

---

## 11. Glossaire

- **Application locale** : application exécutée sur le poste de travail de l'utilisateur.  
- **Base de données** : espace de stockage structuré des informations de l'application.  
- **Migration** : procédure de création ou de modification de la structure de la base de données.  
- **Seeding** : insertion automatique de données de démonstration.  
- **Queue** : file d'attente utilisée pour certains traitements asynchrones.  
- **Serveur local** : environnement web installé sur la machine de développement ou de test.  
- **Variable d'environnement** : paramètre de configuration stocké dans le fichier `.env`.  

---

## 12. Références

- `README.md`
- `.env.example`
- `composer.json`
- `package.json`
- `Manu_Inst.md`

---

## 13. Index

- Apache  
- Base de données  
- Composer  
- Configuration  
- Installation  
- Laravel  
- Mailpit  
- Migration  
- MySQL  
- Node.js  
- Queue  
- Seeding  
- Vite  
- XAMPP
