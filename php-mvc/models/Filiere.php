<?php
/**
 * Modèle Filière
 * Associations avec les départements, API de filtrage.
 */

class Filiere {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Récupérer toutes les filières avec leurs départements
    public function getAll() {
        $sql = "SELECT f.*, d.nom as departement_nom 
                FROM filieres f 
                INNER JOIN departements d ON f.departement_id = d.id 
                ORDER BY d.nom ASC, f.nom ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Récupérer les filières dépendantes d'un département
    public function getByDepartement($departement_id) {
        $sql = "SELECT * FROM filieres WHERE departement_id = :dept_id ORDER BY nom ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':dept_id' => $departement_id]);
        return $stmt->fetchAll();
    }

    // Récupérer par ID
    public function getById($id) {
        $sql = "SELECT f.*, d.nom as departement_nom 
                FROM filieres f 
                INNER JOIN departements d ON f.departement_id = d.id 
                WHERE f.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Créer une filière
    public function create($nom, $departement_id) {
        $sql = "INSERT INTO filieres (nom, departement_id) VALUES (:nom, :dept_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nom' => trim($nom),
            ':dept_id' => $departement_id
        ]);
    }

    // Modifier une filière
    public function update($id, $nom, $departement_id) {
        $sql = "UPDATE filieres SET nom = :nom, departement_id = :dept_id WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nom' => trim($nom),
            ':dept_id' => $departement_id,
            ':id' => $id
        ]);
    }

    // Supprimer une filière
    public function delete($id) {
        $sql = "DELETE FROM filieres WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>
