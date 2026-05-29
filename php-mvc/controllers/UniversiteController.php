<?php
/**
 * Contrôleur Université (Administrateur)
 * Gère les structures académiques (Départements, Filières, Promotions),
 * la supervision de tous les utilisateurs (Étudiants, Professeurs),
 * et la modération universelle des fichiers PDF.
 */

class UniversiteController {

    public function __construct() {
        // Sécurité centralisée pour l'administration : Rôle 'universite' uniquement
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'universite') {
            header('Location: index.php?route=dashboard');
            exit();
        }
    }

    // Vue globale du tableau de bord d'administration
    public function dashboard() {
        // Statistiques globales
        $userModel = new Utilisateur();
        $etudiants = $userModel->getAllEtudiants();
        $professeurs = $userModel->getAllProfesseurs();

        $fichierModel = new Fichier();
        $tous_les_fichiers = $fichierModel->getAll();

        // Réutiliser la même vue avec des menus complémentaires
        require_once __DIR__ . '/../views/universite_dashboard.php';
    }

    // Gestion des départements
    public function manageDepartements() {
        $error = null;
        $success = null;
        $deptModel = new Departement();

        // Ajout ou Modification d'un département
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['action']) && $_POST['action'] === 'add') {
                $nom = trim($_POST['nom']);
                if (empty($nom)) {
                    $error = "Le nom du département ne peut pas être vide.";
                } else {
                    if ($deptModel->create($nom)) {
                        $success = "Le département a été créé avec succès.";
                    } else {
                        $error = "Ce département existe déjà ou une erreur est survenue.";
                    }
                }
            } elseif (isset($_POST['action']) && $_POST['action'] === 'edit') {
                $id = intval($_POST['id']);
                $nom = trim($_POST['nom']);
                if (empty($nom)) {
                    $error = "Le nom ne peut pas être vide.";
                } else {
                    if ($deptModel->update($id, $nom)) {
                        $success = "Le département a été renommé avec succès.";
                    } else {
                        $error = "Erreur lors de la modification.";
                    }
                }
            }
        }

        // Suppression d'un département
        if (isset($_GET['delete_id'])) {
            $id = intval($_GET['delete_id']);
            if ($deptModel->delete($id)) {
                $success = "Le département a été supprimé.";
            } else {
                $error = "Erreur de suppression (le département contient peut-être des filières actives).";
            }
        }

        $departements = $deptModel->getAll();
        require_once __DIR__ . '/../views/admin_manage_departements.php';
    }

    // Gestion des filières (liées aux départements)
    public function manageFilieres() {
        $error = null;
        $success = null;
        $filiereModel = new Filiere();
        $deptModel = new Departement();

        // Traitement du formulaire d'ajout / modification
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['action']) && $_POST['action'] === 'add') {
                $nom = trim($_POST['nom']);
                $dept_id = intval($_POST['departement_id']);
                if (empty($nom) || empty($dept_id)) {
                    $error = "Tous les champs sont requis.";
                } else {
                    if ($filiereModel->create($nom, $dept_id)) {
                        $success = "Filière créée avec succès.";
                    } else {
                        $error = "Erreur lors de la création.";
                    }
                }
            } elseif (isset($_POST['action']) && $_POST['action'] === 'edit') {
                $id = intval($_POST['id']);
                $nom = trim($_POST['nom']);
                $dept_id = intval($_POST['departement_id']);
                if (empty($nom) || empty($dept_id)) {
                    $error = "Tous les champs sont requis.";
                } else {
                    if ($filiereModel->update($id, $nom, $dept_id)) {
                        $success = "Filière modifiée avec succès.";
                    } else {
                        $error = "Erreur lors du traitement.";
                    }
                }
            }
        }

        // Suppression
        if (isset($_GET['delete_id'])) {
            $id = intval($_GET['delete_id']);
            if ($filiereModel->delete($id)) {
                $success = "Filière supprimée avec succès.";
            } else {
                $error = "Erreur lors de la suppression.";
            }
        }

        $filieres = $filiereModel->getAll();
        $departements = $deptModel->getAll();
        require_once __DIR__ . '/../views/admin_manage_filieres.php';
    }

    // Gestion des promotions (liées aux filières)
    public function managePromotions() {
        $error = null;
        $success = null;
        $promoModel = new Promotion();
        $filiereModel = new Filiere();

        // Traitement des formulaires postés
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['action']) && $_POST['action'] === 'add') {
                $nom = trim($_POST['nom']);
                $filiere_id = intval($_POST['filiere_id']);
                if (empty($nom) || empty($filiere_id)) {
                    $error = "Tous les champs sont requis.";
                } else {
                    if ($promoModel->create($nom, $filiere_id)) {
                        $success = "Promotion ajoutée avec succès.";
                    } else {
                        $error = "Erreur de création.";
                    }
                }
            } elseif (isset($_POST['action']) && $_POST['action'] === 'edit') {
                $id = intval($_POST['id']);
                $nom = trim($_POST['nom']);
                $filiere_id = intval($_POST['filiere_id']);
                if (empty($nom) || empty($filiere_id)) {
                    $error = "Champs requis.";
                } else {
                    if ($promoModel->update($id, $nom, $filiere_id)) {
                        $success = "Promotion mise à jour.";
                    } else {
                        $error = "Erreur d'édition.";
                    }
                }
            }
        }

        // Suppression
        if (isset($_GET['delete_id'])) {
            $id = intval($_GET['delete_id']);
            if ($promoModel->delete($id)) {
                $success = "Promotion supprimée.";
            } else {
                $error = "Erreur d'annulation.";
            }
        }

        $promotions = $promoModel->getAll();
        $filieres = $filiereModel->getAll();
        require_once __DIR__ . '/../views/admin_manage_promotions.php';
    }

    // Visualisation de l'ensemble des utilisateurs (Étudiants, Enseignants)
    public function viewUsers() {
        $userModel = new Utilisateur();
        $etudiants = $userModel->getAllEtudiants();
        $professeurs = $userModel->getAllProfesseurs();

        require_once __DIR__ . '/../views/admin_manage_users.php';
    }
}
?>
