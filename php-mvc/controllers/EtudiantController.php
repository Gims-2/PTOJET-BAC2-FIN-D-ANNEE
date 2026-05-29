<?php
/**
 * Contrôleur Étudiant
 * Affiche les ressources autorisées, gère l'affichage PDF indirect et sécurisé.
 */

class EtudiantController {

    // Affiche le tableau de bord avec les documents filtrés
    public function dashboard() {
        // Double sécurité : Vérifier si le rôle est étudiant
        if ($_SESSION['user_role'] !== 'etudiant') {
            header('Location: index.php?route=dashboard');
            exit();
        }

        $userId = $_SESSION['user_id'];
        $userModel = new Utilisateur();
        $student = $userModel->getById($userId);

        // Récupérer les documents autorisés (filtrés contextuellement)
        $fichierModel = new Fichier();
        $fichiers = [];

        if ($student['departement_id'] && $student['filiere_id'] && $student['promotion_id']) {
            $fichiers = $fichierModel->getForStudent(
                $student['departement_id'],
                $student['filiere_id'],
                $student['promotion_id']
            );
        }

        // Charger la vue du dashboard étudiant
        require_once __DIR__ . '/../views/etudiant_dashboard.php';
    }

    // Afficher un document PDF en ligne sécurisé (Visualiseur PDF.js)
    public function viewPdf() {
        if (!isset($_GET['id'])) {
            die("Document non spécifié.");
        }

        $id = intval($_GET['id']);
        $fichierModel = new Fichier();
        $fichier = $fichierModel->getById($id);

        if (!$fichier) {
            die("Document introuvable.");
        }

        // Vérifier les droits d'accès si l'utilisateur est un étudiant
        if ($_SESSION['user_role'] === 'etudiant') {
            $userModel = new Utilisateur();
            $student = $userModel->getById($_SESSION['user_id']);
            
            // Vérifier s'il appartient bien au même groupe ciblé par le PDF
            if ($fichier['departement_id'] != $student['departement_id'] ||
                $fichier['filiere_id'] != $student['filiere_id'] ||
                $fichier['promotion_id'] != $student['promotion_id']) {
                die("Accès refusé. Ce cours ne correspond pas à votre promotion.");
            }
        }

        // Rendre disponible le fichier pour PDF.js dans une vue dédiée
        $pdf_url = "index.php?route=download-pdf&id=" . $fichier['id'] . "&inline=true";
        require_once __DIR__ . '/../views/pdf_viewer.php';
    }

    // Télécharger ou diffuser en flux continu (stream/inline) le fichier PDF original
    public function downloadPdf() {
        if (!isset($_GET['id'])) {
            die("ID du document manquant.");
        }

        $id = intval($_GET['id']);
        $fichierModel = new Fichier();
        $fichier = $fichierModel->getById($id);

        if (!$fichier) {
            die("Fichier introuvable.");
        }

        // Sécurité complémentaire : vérifier les droits étudiant
        if ($_SESSION['user_role'] === 'etudiant') {
            $userModel = new Utilisateur();
            $student = $userModel->getById($_SESSION['user_id']);
            if ($fichier['departement_id'] != $student['departement_id'] ||
                $fichier['filiere_id'] != $student['filiere_id'] ||
                $fichier['promotion_id'] != $student['promotion_id']) {
                die("Accès non autorisé.");
            }
        }

        $filePath = __DIR__ . '/../uploads/' . $fichier['fichier_pdf'];

        if (!file_exists($filePath)) {
            die("Le fichier physique est absent du serveur.");
        }

        // Entêtes HTTP d'affichage/téléchargement sécurisé
        header('Content-Type: application/pdf');
        
        // Si l'option inline est activée, on affiche dans le navigateur, sinon on force l'enregistrement
        if (isset($_GET['inline']) && $_GET['inline'] == 'true') {
            header('Content-Disposition: inline; filename="' . basename($fichier['titre']) . '.pdf"');
        } else {
            header('Content-Disposition: attachment; filename="' . basename($fichier['titre']) . '.pdf"');
        }
        
        header('Content-Length: ' . filesize($filePath));
        header('Pragma: public');
        header('Cache-Control: private, max-age=0, must-revalidate');
        
        // Lire le fichier et l'écrire dans la sortie standard
        readfile($filePath);
        exit();
    }
}
?>
