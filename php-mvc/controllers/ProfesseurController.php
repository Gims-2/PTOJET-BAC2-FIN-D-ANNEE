<?php
/**
 * Contrôleur Professeur
 * Gère le dépôt (Upload), l'édition et la suppression de ressources académiques PDF.
 */

class ProfesseurController {

    // Affiche le Dashboard Professeur avec la liste de ses PDF déposés
    public function dashboard() {
        $role = $_SESSION['user_role'];
        if ($role !== 'professeur' && $role !== 'universite') {
            header('Location: index.php?route=dashboard');
            exit();
        }

        $prof_id = $_SESSION['user_id'];
        $fichierModel = new Fichier();
        
        // Si admin, il peut voir ses propres PDF ici aussi
        $mes_fichiers = $fichierModel->getByProfesseur($prof_id);

        // Récupérer les départements pour alimenter le sélecteur d'injection de fichiers
        $deptModel = new Departement();
        $departements = $deptModel->getAll();

        require_once __DIR__ . '/../views/professeur_dashboard.php';
    }

    // Traite le téléversement de fichier PDF
    public function uploadPdf() {
        $role = $_SESSION['user_role'];
        if ($role !== 'professeur' && $role !== 'universite') {
            header('Location: index.php?route=dashboard');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = trim($_POST['titre']);
            $description = trim($_POST['description']);
            $dept_id = intval($_POST['departement_id']);
            $filiere_id = intval($_POST['filiere_id']);
            $prom_id = intval($_POST['promotion_id']);
            $prof_id = $_SESSION['user_id'];

            // Validation sommaire
            if (empty($titre) || empty($dept_id) || empty($filiere_id) || empty($prom_id) || empty($_FILES['pdf_file']['name'])) {
                $_SESSION['flash_error'] = "Veuillez remplir tous les champs obligatoires.";
                header('Location: index.php?route=dashboard');
                exit();
            }

            // Gestion de l'upload PDF
            $file = $_FILES['pdf_file'];
            $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if ($file_ext !== 'pdf') {
                $_SESSION['flash_error'] = "Seuls les fichiers PDF sont autorisés.";
                header('Location: index.php?route=dashboard');
                exit();
            }

            // Créer le dossier d'upload s'il n'existe pas
            $upload_dir = __DIR__ . '/../uploads/';
            if (!is_dir($upload_dir)) {
                @mkdir($upload_dir, 0777, true);
            }

            // Générer un nom unique : timestamp + nom original assaini
            $clean_filename = preg_replace('/[^a-zA-Z0-9_.-]/', '', basename($file['name']));
            $unique_name = time() . '_' . $clean_filename;
            $destination = $upload_dir . $unique_name;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $fichierModel = new Fichier();
                $data = [
                    'titre' => $titre,
                    'description' => $description,
                    'fichier_pdf' => $unique_name,
                    'professeur_id' => $prof_id,
                    'departement_id' => $dept_id,
                    'filiere_id' => $filiere_id,
                    'promotion_id' => $prom_id
                ];

                if ($fichierModel->create($data)) {
                    $_SESSION['flash_success'] = "Le document a été partagé avec succès !";
                } else {
                    @unlink($destination); // Supprimer en cas de fail
                    $_SESSION['flash_error'] = "Erreur lors de l'enregistrement dans la base de données.";
                }
            } else {
                $_SESSION['flash_error'] = "Une erreur est survenue lors du transfert du fichier.";
            }
        }

        header('Location: index.php?route=dashboard');
        exit();
    }

    // Traite la modification d'un fichier PDF
    public function editPdf() {
        if (!isset($_GET['id'])) {
            header('Location: index.php?route=dashboard');
            exit();
        }

        $id = intval($_GET['id']);
        $fichierModel = new Fichier();
        $fichier = $fichierModel->getById($id);

        if (!$fichier) {
            $_SESSION['flash_error'] = "Document introuvable.";
            header('Location: index.php?route=dashboard');
            exit();
        }

        // Vérification des droits : Seuls le prof auteur ou l'admin peuvent modifier
        if ($_SESSION['user_role'] !== 'universite' && $fichier['professeur_id'] != $_SESSION['user_id']) {
            $_SESSION['flash_error'] = "Vous n'avez pas l'autorisation de modifier ce document.";
            header('Location: index.php?route=dashboard');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = trim($_POST['titre']);
            $description = trim($_POST['description']);
            $dept_id = intval($_POST['departement_id']);
            $filiere_id = intval($_POST['filiere_id']);
            $prom_id = intval($_POST['promotion_id']);
            $unique_name = ""; // Pas de nouveau fichier par défaut

            if (!empty($_FILES['pdf_file']['name'])) {
                $file = $_FILES['pdf_file'];
                $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

                if ($file_ext !== 'pdf') {
                    $_SESSION['flash_error'] = "Seuls les fichiers PDF sont autorisés.";
                    header("Location: index.php?route=edit-pdf&id=" . $id);
                    exit();
                }

                $upload_dir = __DIR__ . '/../uploads/';
                $clean_filename = preg_replace('/[^a-zA-Z0-9_.-]/', '', basename($file['name']));
                $unique_name = time() . '_' . $clean_filename;
                
                if (move_uploaded_file($file['tmp_name'], $upload_dir . $unique_name)) {
                    // Supprimer l'ancien fichier physique
                    $old_path = $upload_dir . $fichier['fichier_pdf'];
                    if (file_exists($old_path)) {
                        @unlink($old_path);
                    }
                } else {
                    $_SESSION['flash_error'] = "Erreur lors du transfert du nouveau PDF.";
                    header("Location: index.php?route=edit-pdf&id=" . $id);
                    exit();
                }
            }

            $data = [
                'titre' => $titre,
                'description' => $description,
                'fichier_pdf' => $unique_name,
                'departement_id' => $dept_id,
                'filiere_id' => $filiere_id,
                'promotion_id' => $prom_id
            ];

            if ($fichierModel->update($id, $data)) {
                $_SESSION['flash_success'] = "Le document a été mis à jour avec succès.";
                header('Location: index.php?route=dashboard');
                exit();
            } else {
                $_SESSION['flash_error'] = "Une erreur est survenue lors de l'enregistrement de la mise à jour.";
            }
        }

        // Récupérer les départements et listes pour les selecteurs
        $deptModel = new Departement();
        $departements = $deptModel->getAll();

        require_once __DIR__ . '/../views/edit_fichier.php';
    }

    // Supprime un cours / fichier PDF
    public function deletePdf() {
        if (!isset($_GET['id'])) {
            header('Location: index.php?route=dashboard');
            exit();
        }

        $id = intval($_GET['id']);
        $fichierModel = new Fichier();
        $fichier = $fichierModel->getById($id);

        if (!$fichier) {
            $_SESSION['flash_error'] = "Document introuvable.";
            header('Location: index.php?route=dashboard');
            exit();
        }

        // Droits : Prof propriétaire ou admin (Université)
        if ($_SESSION['user_role'] !== 'universite' && $fichier['professeur_id'] != $_SESSION['user_id']) {
            $_SESSION['flash_error'] = "Vous n'avez pas l'autorisation de supprimer ce document.";
        } else {
            if ($fichierModel->delete($id)) {
                $_SESSION['flash_success'] = "Le document a été supprimé définitivement.";
            } else {
                $_SESSION['flash_error'] = "Erreur lors de la suppression de l'enregistrement.";
            }
        }

        header('Location: index.php?route=dashboard');
        exit();
    }
}
?>
