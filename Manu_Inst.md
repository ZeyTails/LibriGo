# Manuel d'installation

**Application :** LibriGo  
**Version du document :** 1.2  
**Date :** Mars 2026

---

## 1. Présentation du projet

LibriGo est une application web développée avec **Laravel 11**. Elle permet la gestion, la consultation et la lecture de livres dans un environnement numérique.

Le présent document a pour objectif de décrire la procédure d'installation locale de l'application afin de permettre sa mise en service sur un poste de travail.

---

## 2. Prérequis techniques

L'installation de LibriGo nécessite les éléments suivants :

| Élément | Version recommandée |
| --- | --- |
| PHP | 8.2 ou supérieur |
| Composer | 2.x |
| Node.js | 18 ou supérieur |
| npm | 9 ou supérieur |
| MySQL | 8.0+ |
| ou MariaDB | 10.6+ |
| Serveur local | Laragon, XAMPP ou équivalent |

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

Pour un environnement Windows, l'utilisation de **Laragon** ou **XAMPP** est recommandée, car ces outils regroupent déjà le serveur web, PHP, MySQL et phpMyAdmin.

---

## 3. Installation des dépendances

Après récupération du projet, ouvrir un terminal à la racine du dossier.

Si le projet est obtenu depuis un dépôt Git, utiliser :

```bash
git clone <url-du-depot> LibriGo
cd LibriGo
```

Installer ensuite les dépendances PHP et JavaScript :

```bash
composer install
npm install
```

Remarque importante :

- si l'application est lancée avec `php artisan serve`, le projet peut être placé dans n'importe quel dossier ;
- si l'application est servie directement par Apache ou Nginx via XAMPP ou Laragon, il est préférable de placer le projet dans leur répertoire web (`htdocs` ou `www`).

---

## 4. Configuration de l'environnement

Créer le fichier `.env` à partir du fichier modèle :

```bash
copy .env.example .env
```

Sous Linux ou macOS :

```bash
cp .env.example .env
```

Générer ensuite la clé d'application :

```bash
php artisan key:generate
```

Les paramètres essentiels du fichier `.env` doivent être vérifiés, notamment :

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

Ces paramètres peuvent être adaptés selon la configuration de la machine utilisée.

---

## 5. Initialisation de la base de données

Créer une base de données nommée `librigo` via phpMyAdmin ou via une commande SQL.

Exemple :

```sql
CREATE DATABASE librigo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Une fois la base créée, lancer les migrations :

```bash
php artisan migrate
```

Pour charger des données de démonstration utiles aux vérifications fonctionnelles :

```bash
php artisan db:seed
```

Il est également possible d'exécuter directement :

```bash
php artisan migrate --seed
```

Enfin, créer le lien de stockage public nécessaire à l'affichage de certaines ressources :

```bash
php artisan storage:link
```

---

## 6. Lancement de l'application

Compiler les ressources front-end avec :

```bash
npm run dev
```

Lancer ensuite l'application avec Laravel :

```bash
php artisan serve
```

Dans ce cas, l'application est généralement accessible à l'adresse suivante :

```text
http://127.0.0.1:8000
```

Si le projet est servi directement par XAMPP ou Laragon, l'accès peut également se faire via une URL locale telle que :

```text
http://localhost/LibriGo/public
```

ou

```text
http://librigo.test
```

Pour le traitement des tâches asynchrones, il est recommandé de lancer également :

```bash
php artisan queue:work
```

Si les emails doivent être testés en local, Mailpit peut être démarré avec l'exécutable fourni dans le projet :

```bash
mailpit\mailpit.exe
```

---

## 7. Vérification de l'installation

L'installation peut être considérée comme réussie lorsque les points suivants sont vérifiés :

- la page d'accueil de l'application s'affiche correctement ;
- le catalogue est accessible ;
- les images et ressources visuelles sont chargées ;
- les tables ont bien été créées dans la base de données ;
- les données de démonstration sont présentes après exécution du seeding ;
- les emails de test apparaissent dans Mailpit, si ce service est utilisé.

Le projet contient une route de test pour les emails :

```text
/mail-test
```

Exemple :

```text
http://127.0.0.1:8000/mail-test
```

Le seeding génère également des comptes de démonstration. Les adresses email varient selon l'exécution, mais le mot de passe utilisé est :

```text
12345678
```

---

## 8. Problèmes courants et conclusion

Les difficultés les plus fréquentes rencontrées lors de l'installation sont les suivantes :

- erreur de connexion à la base de données : vérifier les paramètres `DB_*` du fichier `.env` ainsi que le démarrage de MySQL ;
- images non affichées : exécuter `php artisan storage:link` ;
- emails absents : vérifier que Mailpit et `php artisan queue:work` sont bien lancés ;
- modifications non prises en compte : vider les caches avec `php artisan optimize:clear`.

En conclusion, l'installation de LibriGo repose sur une procédure standard Laravel :

1. installer les dépendances ;
2. configurer le fichier `.env` ;
3. créer la base de données ;
4. exécuter les migrations et les données de démonstration ;
5. démarrer l'application et les services utiles.

Une fois ces étapes terminées, l'application est prête à être utilisée en environnement local.
