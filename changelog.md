## [0.1.3] - 22-10-2025

### Ajouté

* **Auth**

  * Composant Livewire `App\\Livewire\\Auth\\RegisterProfesseur` — parcours d’inscription professeur multi‑étapes (email → identité → départements/filières → mot de passe) avec validations en direct et création du compte + profil professeur.
  * Pages Livewire: `register-etudiant`, `register-professeur`, `login` (templates dans `resources/views/livewire/auth/*`).

* **Onboarding par rôle**

  * Routes dédiées: `onboarding.student` et `onboarding.teacher` (flux séparés pour Étudiant/Professeur).

* **Réinitialisation par code (AJAX)**

  * Endpoint `password.code.resend` — renvoi du code 6 chiffres (JSON) avec limitation de débit.
  * Endpoint `password.code.check` — vérification du code sans réinitialiser (JSON) pour validation côté client.
  * Route `password.reset.success` — page de succès après réinitialisation.

---

### Modifié

* **OAuth Google**

  * `GoogleController` — mémorisation du rôle souhaité (Étudiant/Professeur) et redirection vers l’onboarding correspondant.

* **Auth / Vues**

  * `resources/views/auth/login.blade.php`, `forgot-password.blade.php`, `reset-with-code.blade.php`, `verify-email.blade.php` — améliorations UI/UX et intégrations avec les nouveaux flux.
  * Renommage: composant `App\\Livewire\\Auth\\LoginEtudiant` → `App\\Livewire\\Auth\\Login` et vue `livewire/auth/login-etudiant.blade.php` → `livewire/auth/login.blade.php` (comportement identique, nommage plus clair).
  * `resources/views/layouts/app.blade.php`, `layouts/guest.blade.php` — ajustements de mise en page.

* **Réinitialisation**

  * `PasswordCodeController` — redirection vers la page de succès + ajout d’un point de vérification AJAX.
  * `PasswordResetLinkController` — ajout d’un point de renvoi du code (AJAX).

* **Routes**

  * `routes/auth.php` — la route `login` pointe désormais sur `\\App\\Livewire\\Auth\\Login::class`; redirection de l’ancien `/register` vers `register.etudiant`; ajout des endpoints AJAX et de la page de succès.
  * `routes/web.php` — remplacement de l’ancien onboarding unique par des routes dédiées Étudiant/Professeur.

* **Modèles / Enums**

  * `Teacher` — ajout du champ `matricule` dans les attributs remplissables.
  * `SpecializationEnum` — refonte majeure et enrichissement des spécialisations (ITER, SEG, GCV, modules transverses…).

* **UI / Build**

  * `resources/css/app.css`, `resources/js/app.js` — mises à jour UI et comportements.
  * `tailwind.config.js`, `vite.config.js` — ajustements de configuration front.
  * `public/favicon.ico` — mise à jour de l’icône.
  * `lang/fr/auth.php` — libellés/traductions ajustés.
  * `resources/views/mail/test.blade.php` et emails — raffinements de contenu.

---

### Supprimé

* **Legacy Auth/Onboarding**

  * `OnboardingController` — retiré au profit des parcours Livewire par rôle.
  * `RegisteredUserController` — retiré, inscription gérée côté Livewire.
  * Vue `resources/views/auth/register.blade.php` — remplacée par les parcours `register.etudiant` et `register.professeur`.
  * Ancienne vue `resources/views/livewire/auth/login-etudiant.blade.php` — remplacée par `resources/views/livewire/auth/login.blade.php`.
