<?php
/**
 * Routeur Principal PHP - MVC
 * Gère l'accès aux différents contrôleurs en fonction de l'action.
 */

// Initialiser les sessions globales
session_start();

// Charger les classes de configuration et utilitaires
require_once __DIR__ . '/config/database.php';

// Auto-chargement simple des modèles et contrôleurs (évite de multiplier les require)
spl_autoload_register(function ($class_name) {
    if (file_exists(__DIR__ . '/models/' . $class_name . '.php')) {
        require_once __DIR__ . '/models/' . $class_name . '.php';
    } elseif (file_exists(__DIR__ . '/controllers/' . $class_name . '.php')) {
        require_once __DIR__ . '/controllers/' . $class_name . '.php';
    }
});

// Déterminer la route demandée (?route=NomDeLaRoute ou /nom-de-la-route via .htaccess)
$route = isset($_GET['route']) ? $_GET['route'] : '';

// Nettoyer la route si elle provient de l'URL réécrite
if (empty($route)) {
    $request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    // Extraire le chemin relatif de l'application (utile si installé dans un sous-dossier ex: /upl-ressources/)
    $script_name = dirname($_SERVER['SCRIPT_NAME']);
    $relative_path = str_replace($script_name, '', $request_uri);
    $route = trim($relative_path, '/');
}

// Si aucune route, rediriger vers le dashboard (ou la connexion s'il n'est pas connecté)
if (empty($route)) {
    $route = 'dashboard';
}

// Dispatcher (Redirection vers le bon contrôleur)
try {
    switch ($route) {
        // Authentification & Inscription
        case 'login':
            $auth = new AuthController();
            $auth->login();
            break;

        case 'logout':
            $auth = new AuthController();
            $auth->logout();
            break;

        case 'register-etudiant':
            $auth = new AuthController();
            $auth->registerEtudiant();
            break;

        case 'register-professeur':
            $auth = new AuthController();
            $auth->registerProfesseur();
            break;

        // AJAX / Listes dépendantes
        case 'api-filieres':
            $auth = new AuthController();
            $auth->getFilieresByDepartement();
            break;

        case 'api-promotions':
            $auth = new AuthController();
            $auth->getPromotionsByFiliere();
            break;

        // Tableaux de bord & visualisations
        case 'dashboard':
            // Vérifier la connexion
            if (!isset($_SESSION['user_id'])) {
                header('Location: index.php?route=login');
                exit();
            }

            $role = $_SESSION['user_role'];
            if ($role === 'etudiant') {
                $ctrl = new EtudiantController();
                $ctrl->dashboard();
            } elseif ($role === 'professeur') {
                $ctrl = new ProfesseurController();
                $ctrl->dashboard();
            } elseif ($role === 'universite') {
                $ctrl = new UniversiteController();
                $ctrl->dashboard();
            } else {
                session_destroy();
                header('Location: index.php?route=login');
                exit();
            }
            break;

        // Consultation de PDF sécurisé (via script PHP)
        case 'view-pdf':
            if (!isset($_SESSION['user_id'])) {
                header('Location: index.php?route=login');
                exit();
            }
            $ctrl = new EtudiantController(); // ou n'importe quel rôles autorisés
            $ctrl->viewPdf();
            break;

        case 'download-pdf':
            if (!isset($_SESSION['user_id'])) {
                header('Location: index.php?route=login');
                exit();
            }
            $ctrl = new EtudiantController();
            $ctrl->downloadPdf();
            break;

        // Actions Professeur / Admin : Gestion des PDFs
        case 'upload-pdf':
            if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] !== 'professeur' && $_SESSION['user_role'] !== 'universite')) {
                header('Location: index.php?route=dashboard');
                exit();
            }
            $ctrl = new ProfesseurController();
            $ctrl->uploadPdf();
            break;

        case 'edit-pdf':
            if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] !== 'professeur' && $_SESSION['user_role'] !== 'universite')) {
                header('Location: index.php?route=dashboard');
                exit();
            }
            $ctrl = new ProfesseurController();
            $ctrl->editPdf();
            break;

        case 'delete-pdf':
            if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] !== 'professeur' && $_SESSION['user_role'] !== 'universite')) {
                header('Location: index.php?route=dashboard');
                exit();
            }
            $ctrl = new ProfesseurController();
            $ctrl->deletePdf();
            break;

        // Actions Admin uniquement (Université)
        case 'admin-departements':
            if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'universite') {
                header('Location: index.php?route=dashboard');
                exit();
            }
            $ctrl = new UniversiteController();
            $ctrl->manageDepartements();
            break;

        case 'admin-filieres':
            if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'universite') {
                header('Location: index.php?route=dashboard');
                exit();
            }
            $ctrl = new UniversiteController();
            $ctrl->manageFilieres();
            break;

        case 'admin-promotions':
            if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'universite') {
                header('Location: index.php?route=dashboard');
                exit();
            }
            $ctrl = new UniversiteController();
            $ctrl->managePromotions();
            break;

        case 'admin-utilisateurs':
            if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'universite') {
                header('Location: index.php?route=dashboard');
                exit();
            }
            $ctrl = new UniversiteController();
            $ctrl->viewUsers();
            break;

        default:
            // Page introuvable (404)
            http_response_code(404);
            require_once __DIR__ . '/views/404.php';
            break;
    }
} catch (Exception $e) {
    // Erreur générique
    die("Une erreur critique est survenue dans l'application : " . $e->getMessage());
}
?>
