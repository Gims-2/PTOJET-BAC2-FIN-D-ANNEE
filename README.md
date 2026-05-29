# Plateforme de Ressources Académiques UPL (Université Protestante de Lubumbashi)

Cette plateforme web est conçue pour le partage et l'organisation de ressources académiques (cours et documents PDF) pour les étudiants de l'Université Protestante de Lubumbashi (UPL). 

Elle est construite en **PHP 8+** orienté objet, suivant une architecture **MVC (Modèle-Vue-Contrôleur) simple sans framework**, et utilise une base de données **MySQL**. Le design est moderne, adaptatif (responsive) et est construit avec **Bootstrap 5**, **FontAwesome 6**, **jQuery** pour l'interactivité AJAX, ainsi que **PDF.js** pour la visualisation des documents PDF en ligne de façon sécurisée.

## 🌟 Fonctionnalités majeures par rôles

1. **Rôle Étudiant** :
   - Inscription avec sélection dynamique et dépendante (Sélecteur de Département &rarr; calcul automatique des Filières associées &rarr; calcul automatique des Promotions associées).
   - Connexion sécurisée avec email ou matricule unique.
   - Dashboard affichant la liste des cours PDF disponibles, **filtrés de manière rigoureuse et automatique** par sa promotion, sa filière et son département.
   - Lecture interactive en ligne intégrée avec scroll naturel et zoom via **PDF.js** ou téléchargement direct du PDF physique.
   - *Sécurité* : Pas d'autorisation de téléversement de documents.

2. **Rôle Enseignant (Professeur)** :
   - Inscription simple avec email.
   - Connexion avec adresse email.
   - Dépôt de fichier PDF ciblé (choix du Département, puis de la Filière dépendante, puis de la Promotion dépendante).
   - CRUD personnel : Visualiser, Modifier et Supprimer **uniquement ses propres documents** PDF déposés.

3. **Rôle Université (Administration)** :
   - Dashboard global regroupant des statistiques analytiques (comptes étudiants, enseignants, fichiers modérés).
   - Droits complets d'Enseignant (téléverser des PDF et gérer ses cours personnels).
   - Droits complémentaires d'Administration totale :
     - Gérer l'ossature de la structure universitaire : Ajouter, modifier et supprimer des **Départements**, des **Filières** (liées à un département), ou des **Promotions** (liées à une filière).
     - Visualiser la liste complète de tous les étudiants enregistrés (avec matricules, filières, promotions...).
     - Supervision et modération globale : Modifier et Supprimer **n'importe quel document PDF** de n'importe quel enseignant sur la plateforme.

## 🛠️ Containtes de Sécurité Appliquées

- **Accès Indirect Sécurisé** : L'accès direct aux fichiers stockés dans le dossier `/uploads/` par URL directe de navigateur est restreint pour empêcher le contournement des droits. Le téléchargement et le flux PDF.js transitent par un tunnel de script PHP (`index.php?route=download-pdf&id=X`) qui vérifie l'existence de la session de l'étudiant et son appartenance à la promotion ciblée par le cours avant de diffuser les octets du fichier.
- **Requêtes PDO Préparées** : L'entièreté des requêtes MySQL utilise PDO avec liaisons de paramètres pour proscrire toute injection SQL.
- **Vérifications de Rôle strictes** : Chaque contrôleur et vue effectue un contrôle rigoureux grâce aux variables de session (`$_SESSION['user_role']`) avant de traiter ou de rendre le contenu.

---

## 🚀 Guide d'Installation et Configuration sur XAMPP

Suivez les étapes ci-dessous pour déployer et exécuter instantanément le projet dans votre serveur local XAMPP :

### Étape 1 : Copie du projet
1. Démarrez votre serveur **XAMPP**.
2. Allez dans le répertoire racine de XAMPP (généralement `C:\xampp\htdocs\` sur Windows).
3. Créez un dossier nommé `upl-ressources` (ou copiez directement le contenu du dossier `/php-mvc/` de cette archive).
4. Assurez-vous d'avoir la structure suivante à l'intérieur du dossier :
   ```
   htdocs/upl-ressources/
   ├── config/
   │   └── database.php
   ├── models/
   │   ├── Utilisateur.php
   │   ├── Departement.php
   │   ├── Filiere.php
   │   ├── Promotion.php
   │   └── Fichier.php
   ├── controllers/
   │   ├── AuthController.php
   │   ├── EtudiantController.php
   │   ├── ProfesseurController.php
   │   └── UniversiteController.php
   ├── views/
   │   ├── components/
   │   │   ├── header.php
   │   │   └── footer.php
   │   ├── login.php
   │   ├── register_etudiant.php
   │   ├── register_professeur.php
   │   ├── etudiant_dashboard.php
   │   ├── professeur_dashboard.php
   │   ├── universite_dashboard.php
   │   ├── edit_fichier.php
   │   ├── pdf_viewer.php
   │   ├── admin_manage_departements.php
   │   ├── admin_manage_filieres.php
   │   ├── admin_manage_promotions.php
   │   ├── admin_manage_users.php
   │   └── 404.php
   ├── uploads/            <-- Répertoire de stockage des PDFs (créé automatiquement)
   ├── index.php           <-- Routeur frontal
   └── .htaccess           <-- Règles de réécriture d'URL Apache
   ```

### Étape 2 : Importation de la base de données MySQL
1. Ouvrez votre navigateur et accédez à **PHPMyAdmin** (`http://localhost/phpmyadmin/`).
2. Cliquez sur l'onglet **Importer** en haut.
3. Cliquez sur "Choisir un fichier" et sélectionnez le fichier SQL fourni à la racine du projet : `upl_ressources.sql`.
4. Cliquez sur **Importer** (ou Exécuter) en bas de la page.
5. PHPMyAdmin va automatiquement créer la base de données `upl_ressources` ainsi que l'ensemble des tables requises, leurs relations par clés étrangères et injecter d'abondantes données initiales de test académiques.

### Étape 3 : Ajustements de connexion (Si nécessaire)
- Si vous avez configuré un mot de passe personnalisé pour votre utilisateur MySQL "root" de XAMPP, ouvrez le fichier `/config/database.php` et renseignez-le dans l'attribut `$password` :
  ```php
  private static $password = 'VOTRE_MOT_DE_PASSE';
  ```
  *(Par défaut, après installation fraîche de XAMPP, le mot de passe est vide `""`)*.

### Étape 4 : Test de connexion (Comptes d'essai inclus)
Ouvrez votre navigateur web et accédez à `http://localhost/upl-ressources/`. 
Vous pouvez utiliser les comptes d'essai pré-enregistrés dans la base de données pour explorer les trois interfaces :

* **Université / Administrateur Principal** :
  - **Identifiant / Email** : `admin@upl.edu`
  - **Mot de passe** : `password`

* **Professeur Titulaire** :
  - **Identifiant / Email** : `prof.ilunga@upl.edu`
  - **Mot de passe** : `password`

* **Étudiant de test** (Inscrit en L1 Génie Logiciel) :
  - **Identifiant (par email)** : `etudiant.gl@upl.edu`
  - **Identifiant (par matricule)** : `22GL102`
  - **Mot de passe** : `password`

---

## 🏛️ Architecture logicielle (MVC OO)

- **index.php** : Fichier pivot. Il intercepte toutes les requêtes, configure la session, effectue l'auto-chargement des modèles et des contrôleurs requis puis redirige la requête vers la bonne action contrôleur en analysant le paramètre de route.
- **Modèles (`models/`)** : Classes PHP autonomes représentant les tables MySQL (Utilisateur, Fichier, Departement, Filiere, Promotion). Elles encapsulent l'entièreté de la logique d'interrogation de données en utilisant uniquement des requêtes PDO sécurisées.
- **Contrôleurs (`controllers/`)** : Orchestrateurs de requêtes. Ils capturent les saisies utilisateur (`$_POST`, `$_GET`), appellent les modèles correspondants pour lire ou écrire en base de données, valident la cohérence fonctionnelle (sécurité, doublon, validité de format de fichier) et s'occupent de charger la vue graphique adéquate pour rendre la réponse.
- **Vues (`views/`)** : Templates de restitution graphique html/PHP intégrant Bootstrap 5. Elles affichent dynamiquement les variables préparées par le contrôleur sans interroger directement la base de données pour préserver de sains principes de découplage MVC.
