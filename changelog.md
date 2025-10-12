## [0.1.2] — 2025-10-12

### Ajouté

* **Auth**

  * `OnboardingController` — gestion du **flux post-inscription**.
  * Vue `auth/onboarding.blade.php` pour la page d’onboarding.

* **Emails**

  * `TestMail` + template `resources/views/mail/test.blade.php` (test d’envoi).
  * Template de vérification `resources/views/emails/verify-account.blade.php`.
  * **Job** `SendWelcomeEmail` — envoi automatique de l’email de bienvenue après inscription.

* **Réinitialisation par code (préparation)**

  * `PasswordCodeController` — gestion du reset par code.
  * `PasswordResetCodeMail` — email de réinitialisation avec code unique.
  * Vues :

    * `auth/reset-with-code.blade.php`
    * `emails/password-reset-code.blade.php`

* **OAuth Google (préparation)**

  * `GoogleController` — mise en place du flux d’authentification Google.
  * Migration `2025_10_11_120000_add_oauth_columns_to_users_table` — ajout des colonnes OAuth au modèle `User`.

* **Outils**

  * Intégration de **Mailpit** pour tester les emails en local (fichiers `mailpit/` ignorés dans Git).

---

### Modifié

* **Inscription**

  * `RegisteredUserController` — intégration du flux d’onboarding et déclenchement de l’email de bienvenue.

* **Réinitialisation**

  * `PasswordResetLinkController` — préparation du flux de reset via code.

* **Modèle**

  * `User` — ajustements liés à l’authentification, à l’envoi d’emails et à OAuth.

* **Vues Auth**

  * `auth/login.blade.php`, `auth/register.blade.php`, `auth/forgot-password.blade.php` — améliorations **UI/UX** et contenus.

* **Emails**

  * `emails/verify-account.blade.php` — contenu enrichi et mise en forme améliorée.

* **Routes**

  * `routes/auth.php`, `routes/web.php` — ajout des routes pour onboarding, emails et reset par code.

* **Configuration**

  * `AppServiceProvider`, `config/services.php` — enregistrement des services Mail/OAuth et ajout des variables nécessaires.

* **Environnement**

  * `.env.example` — ajout et clarification des variables **Mail** et **OAuth**.