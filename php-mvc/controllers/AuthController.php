<?php
/**
 * Contrôleur d'Authentification / Inscription
 */

class AuthController {
    
    // Gérer la connexion
    public function login() {
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $identifier = trim($_POST['identifier']);
            $password = $_POST['password'];
            
            if (empty($identifier) || empty($password)) {
                $error = "Veuillez remplir tous les champs.";
            } else {
                $userModel = new Utilisateur();
                $user = $userModel->authenticate($identifier, $password);
                
                if ($user) {
                    // Enregistrer en session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_nom'] = $user['nom'];
                    $_SESSION['user_prenom'] = $user['prenom'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['user_matricule'] = $user['matricule'];
                    
                    // Rediriger vers le dashboard approprié
                    header('Location: index.php?route=dashboard');
                    exit();
                } else {
                    $error = "Identifiants incorrects.";
                }
            }
        }
        
        // Charger la vue de connexion
        require_once __DIR__ . '/../views/login.php';
    }

    // Déconnexion
    public function logout() {
        session_unset();
        session_destroy();
        header('Location: index.php?route=login');
        exit();
    }

    // Inscription d'un Étudiant
    public function registerEtudiant() {
        $error = null;
        $success = null;
        
        $deptModel = new Departement();
        $departements = $deptModel->getAll(); // Liste pour le dropdown de niveau 1
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nom' => trim($_POST['nom']),
                'postnom' => trim($_POST['postnom']),
                'prenom' => trim($_POST['prenom']),
                'matricule' => trim($_POST['matricule']),
                'email' => trim($_POST['email']),
                'departement_id' => $_POST['departement_id'],
                'filiere_id' => $_POST['filiere_id'],
                'promotion_id' => $_POST['promotion_id'],
                'mot_de_passe' => $_POST['mot_de_passe'],
                'role' => 'etudiant'
            ];
            
            $confirm_password = $_POST['confirm_password'];
            
            // Validation stricte
            if (empty($data['nom']) || empty($data['postnom']) || empty($data['prenom']) || empty($data['email']) || 
                empty($data['matricule']) || empty($data['departement_id']) || empty($data['filiere_id']) || 
                empty($data['promotion_id']) || empty($data['mot_de_passe'])) {
                $error = "Tous les champs sont obligatoires.";
            } elseif ($data['mot_de_passe'] !== $confirm_password) {
                $error = "Les mots de passe ne correspondent pas.";
            } elseif (strlen($data['mot_de_passe']) < 6) {
                $error = "Le mot de passe doit contenir au moins 6 caractères.";
            } else {
                $userModel = new Utilisateur();
                if ($userModel->exists($data['email'], $data['matricule'])) {
                    $error = "Un compte avec cet email ou ce matricule existe déjà.";
                } else {
                    if ($userModel->create($data)) {
                        $success = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                        // Optionnel : rediriger après 2 sec
                    } else {
                        $error = "Une erreur est survenue lors de l'enregistrement.";
                    }
                }
            }
        }
        
        require_once __DIR__ . '/../views/register_etudiant.php';
    }

    // Inscription d'un Professeur
    public function registerProfesseur() {
        $error = null;
        $success = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nom' => trim($_POST['nom']),
                'postnom' => trim($_POST['postnom']),
                'prenom' => trim($_POST['prenom']),
                'email' => trim($_POST['email']),
                'mot_de_passe' => $_POST['mot_de_passe'],
                'role' => 'professeur',
                'matricule' => null,
                'departement_id' => null,
                'filiere_id' => null,
                'promotion_id' => null
            ];
            
            $confirm_password = $_POST['confirm_password'];
            
            // Validation
            if (empty($data['nom']) || empty($data['postnom']) || empty($data['prenom']) || 
                empty($data['email']) || empty($data['mot_de_passe'])) {
                $error = "Tous les champs sont obligatoires.";
            } elseif ($data['mot_de_passe'] !== $confirm_password) {
                $error = "Les mots de passe ne correspondent pas.";
            } elseif (strlen($data['mot_de_passe']) < 6) {
                $error = "Le mot de passe doit contenir au moins 6 caractères.";
            } else {
                $userModel = new Utilisateur();
                if ($userModel->exists($data['email'])) {
                    $error = "Un compte avec cet email existe déjà.";
                } else {
                    if ($userModel->create($data)) {
                        $success = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                    } else {
                        $error = "Une erreur est survenue lors de l'enregistrement.";
                    }
                }
            }
        }
        
        require_once __DIR__ . '/../views/register_professeur.php';
    }

    // API AJAX: Récupérer les filières par département
    public function getFilieresByDepartement() {
        header('Content-Type: application/json');
        if (isset($_GET['departement_id'])) {
            $dept_id = intval($_GET['departement_id']);
            $filiereModel = new Filiere();
            $filieres = $filiereModel->getByDepartement($dept_id);
            echo json_encode($filieres);
        } else {
            echo json_encode([]);
        }
        exit();
    }

    // API AJAX: Récupérer les promotions par filière
    public function getPromotionsByFiliere() {
        header('Content-Type: application/json');
        if (isset($_GET['filiere_id'])) {
            $filiere_id = intval($_GET['filiere_id']);
            $promoModel = new Promotion();
            $promotions = $promoModel->getByFiliere($filiere_id);
            echo json_encode($promotions);
        } else {
            echo json_encode([]);
        }
        exit();
    }
}
?>
