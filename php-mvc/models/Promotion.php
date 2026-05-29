<?php
/**
 * Modèle Promotion
 * Associations avec les filières.
 */

class Promotion {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Récupérer toutes les promotions avec informations filières et départements
    public function getAll() {
        $sql = "SELECT p.*, f.nom as filiere_nom, d.nom as departement_nom 
                FROM promotions p 
                INNER JOIN filieres f ON p.filiere_id = f.id 
                INNER JOIN departements d ON f.departement_id = d.id 
                ORDER BY d.nom ASC, f.nom ASC, p.nom ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Récupérer les promotions dépendantes d'une filière
    public function getByFiliere($filiere_id) {
        $sql = "SELECT * FROM promotions WHERE filiere_id = :filiere_id ORDER BY nom ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':filiere_id' => $filiere_id]);
        return $stmt->fetchAll();
    }

    // Récupérer par ID
    public function getById($id) {
        $sql = "SELECT p.*, f.nom as filiere_nom, f.departement_id 
                FROM promotions p 
                INNER JOIN filieres f ON p.filiere_id = f.id 
                WHERE p.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Créer une promotion
    public function create($nom, $filiere_id) {
        $sql = "INSERT INTO promotions (nom, filiere_id) VALUES (:nom, :filiere_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nom' => trim($nom),
            ':filiere_id' => $filiere_id
        ]);
    }

    // Modifier une promotion
    public function update($id, $nom, $filiere_id) {
        $sql = "UPDATE promotions SET nom = :nom, filiere_id = :filiere_id WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nom' => trim($nom),
            ':filiere_id' => $filiere_id,
            ':id' => $id
        ]);
    }

    // Supprimer une promotion
    public function delete($id) {
        $sql = "DELETE FROM promotions WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>
