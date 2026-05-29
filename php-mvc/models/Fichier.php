<?php
/**
 * Modèle Fichier
 * Gère le téléversement, le stockage et le filtrage contextuel des documents PDF.
 */

class Fichier {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Récupérer un document par son id (avec jointures)
    public function getById($id) {
        $sql = "SELECT f.*, u.nom as prof_nom, u.prenom as prof_prenom, 
                       d.nom as departement_nom, fi.nom as filiere_nom, p.nom as promotion_nom 
                FROM fichiers f
                INNER JOIN utilisateurs u ON f.professeur_id = u.id
                INNER JOIN departements d ON f.departement_id = d.id
                INNER JOIN filieres fi ON f.filiere_id = fi.id
                INNER JOIN promotions p ON f.promotion_id = p.id
                WHERE f.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Récupérer tous les fichiers de la plateforme (pour l'admin)
    public function getAll() {
        $sql = "SELECT f.*, u.nom as prof_nom, u.prenom as prof_prenom, 
                       d.nom as departement_nom, fi.nom as filiere_nom, p.nom as promotion_nom 
                FROM fichiers f
                INNER JOIN utilisateurs u ON f.professeur_id = u.id
                INNER JOIN departements d ON f.departement_id = d.id
                INNER JOIN filieres fi ON f.filiere_id = fi.id
                INNER JOIN promotions p ON f.promotion_id = p.id
                ORDER BY f.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Récupérer les fichiers d'un professeur spécifique
    public function getByProfesseur($professeur_id) {
        $sql = "SELECT f.*, d.nom as departement_nom, fi.nom as filiere_nom, p.nom as promotion_nom 
                FROM fichiers f
                INNER JOIN departements d ON f.departement_id = d.id
                INNER JOIN filieres fi ON f.filiere_id = fi.id
                INNER JOIN promotions p ON f.promotion_id = p.id
                WHERE f.professeur_id = :prof_id
                ORDER BY f.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':prof_id' => $professeur_id]);
        return $stmt->fetchAll();
    }

    // FILTRAGE AUTOMATIQUE pour un ÉTUDIANT (par son département, filière et promotion)
    public function getForStudent($departement_id, $filiere_id, $promotion_id) {
        $sql = "SELECT f.*, u.nom as prof_nom, u.prenom as prof_prenom, 
                       d.nom as departement_nom, fi.nom as filiere_nom, p.nom as promotion_nom 
                FROM fichiers f
                INNER JOIN utilisateurs u ON f.professeur_id = u.id
                INNER JOIN departements d ON f.departement_id = d.id
                INNER JOIN filieres fi ON f.filiere_id = fi.id
                INNER JOIN promotions p ON f.promotion_id = p.id
                WHERE f.departement_id = :dept_id 
                  AND f.filiere_id = :filiere_id 
                  AND f.promotion_id = :prom_id
                ORDER BY f.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':dept_id' => $departement_id,
            ':filiere_id' => $filiere_id,
            ':prom_id' => $promotion_id
        ]);
        return $stmt->fetchAll();
    }

    // Créer un fichier de cours
    public function create($data) {
        $sql = "INSERT INTO fichiers (titre, description, fichier_pdf, professeur_id, departement_id, filiere_id, promotion_id) 
                VALUES (:titre, :description, :fichier_pdf, :prof_id, :dept_id, :filiere_id, :prom_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titre' => trim($data['titre']),
            ':description' => trim($data['description']),
            ':fichier_pdf' => $data['fichier_pdf'],
            ':prof_id' => $data['professeur_id'],
            ':dept_id' => $data['departement_id'],
            ':filiere_id' => $data['filiere_id'],
            ':prom_id' => $data['promotion_id']
        ]);
    }

    // Modifier un fichier
    public function update($id, $data) {
        // Pouvoir modifier avec ou sans mise à jour du PDF physique
        if (!empty($data['fichier_pdf'])) {
            $sql = "UPDATE fichiers 
                    SET titre = :titre, description = :description, fichier_pdf = :fichier_pdf, 
                        departement_id = :dept_id, filiere_id = :filiere_id, promotion_id = :prom_id 
                    WHERE id = :id";
            $params = [
                ':titre' => trim($data['titre']),
                ':description' => trim($data['description']),
                ':fichier_pdf' => $data['fichier_pdf'],
                ':dept_id' => $data['departement_id'],
                ':filiere_id' => $data['filiere_id'],
                ':prom_id' => $data['promotion_id'],
                ':id' => $id
            ];
        } else {
            $sql = "UPDATE fichiers 
                    SET titre = :titre, description = :description, 
                        departement_id = :dept_id, filiere_id = :filiere_id, promotion_id = :prom_id 
                    WHERE id = :id";
            $params = [
                ':titre' => trim($data['titre']),
                ':description' => trim($data['description']),
                ':dept_id' => $data['departement_id'],
                ':filiere_id' => $data['filiere_id'],
                ':prom_id' => $data['promotion_id'],
                ':id' => $id
            ];
        }
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    // Supprimer un fichier
    public function delete($id) {
        // Récupérer le fichier d'abord pour le supprimer du disque
        $fichier = $this->getById($id);
        if ($fichier) {
            $path = __DIR__ . '/../uploads/' . $fichier['fichier_pdf'];
            if (file_exists($path)) {
                @unlink($path); // Supprime physiquement
            }
        }

        $sql = "DELETE FROM fichiers WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>
