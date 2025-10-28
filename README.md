# 📚 LibriGo

**Librigo** est une application web de gestion et lecture de livres numériques développée avec **Laravel**.  
Prévue pour la L3, servant de projet tutoré il représente tant bien que mal la matéerialisation de nos compétences acquise tout au long de notre cursus scolaire.
Le projet est pensé pour offrir une expérience utilisateur fluide (style Netflix) avec :  
- Authentification (classique et via Google)  
- Consultation du catalogue  
- Lecture de fichiers **PDF** et **EPUB** directement dans le navigateur  
- Notifications **in-app** (cloche 🔔) et par e-mail  
- Tests d’envoi d’e-mails en local via **Mailpit**  

---

## 🚀 Fonctionnalités principales
- Authentification complète (login/register/reset e-mail)  
- Connexion avec Google (OAuth)  
- Lecteur PDF et EPUB intégré  
- Notifications : in-app (cloche) + e-mail  
- Navigation fluide sans reload (Netflix-like)  
- Gestion des e-mails et jobs via queues (MySQL driver)  

---

## 🛠️ Dépendances

### Composer (PHP / Laravel)
- **[laravel/breeze](https://laravel.com/docs/starter-kits#laravel-breeze)** → Auth avec Blade, Tailwind et Alpine  
- **[laravel/socialite](https://laravel.com/docs/socialite)** → Connexion Google  
- **[socialiteproviders/google](https://socialiteproviders.com/Google/)** → Provider Google pour Socialite  
- **[livewire/livewire](https://livewire.laravel.com/)** → Composants réactifs (notifs, favoris, etc.) et navigation fluide sans reload  

### npm (JavaScript / Frontend)
- **tailwindcss + postcss + autoprefixer** → Framework CSS utilitaire  
- **alpinejs** → Interactions front légères  
- **pdfjs-dist** → Lecteur PDF intégré  
- **epubjs** → Lecteur EPUB intégré  

### Outils externes
- **Mailpit** → Serveur SMTP local pour tester les e-mails  
- **MySQL/MariaDB (XAMPP)** → Base de données principale  
- **phpMyAdmin** → Gestion graphique de la base de données  

---

## 📜 Licence

Projet étudiant – usage personnel et pédagogique.