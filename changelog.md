## [0.1.1] — 2025-10-10

### Ajouté

* **Modèles**

  * `User` (attributs personnalisés + rôles Student/Teacher)
  * `Student` (champ `major` basé sur `DepartmentEnum`, `level` via `LevelEnum`)
  * `Teacher` (champs `departments` et `specializations` en JSON)
* **Migrations**

  * `create_students_table`
  * `create_teachers_table` (`departments`/`specializations` JSON non nuls, FK `user_id` avec cascade)
* **Enums**

  * `DepartmentEnum` (réutilisé pour Student.major & Teacher.departments)
  * `LevelEnum` (Licence 1 → Master 2)
  * `SpecializationEnum` (liste fournie)
* **Auth**

  * `RegisteredUserController` (validation par enums, création profil selon rôle, login auto)
  * Vue simple `auth/register.blade.php` :

    * Libellés (Nom, Prénom, etc.)
    * Rôle Étudiant/Enseignant (affichage conditionnel)
    * Étudiant : selects `major` et `level`
    * Enseignant : multi-sélection **avec recherche** (`departments[]`, `specializations[]`) via Alpine.js