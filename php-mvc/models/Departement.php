<?php
/**
 * Modèle Département
 * Actions AJAX et administration des départements.
 */

class Departement {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Lire tous les départements
    public function getAll() {
        $sql = "SELECT * FROM departements ORDER BY nom ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Lire un département par son ID
    public function getById($id) {
        $sql = "SELECT * FROM departements WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Créer un département
    public function create($nom) {
        try {
            $sql = "INSERT INTO departements (nom) VALUES (:nom)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':nom' => strtoupper(trim($nom))]);
        } catch (PDOException $e) {
            // Gérer la contrainte unique
            return false;
        }
    }

    // Modifier un département
    public function update($id, $nom) {
        try {
            $sql = "UPDATE departements SET nom = :nom WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':nom' => strtoupper(trim($nom)),
                ':id' => $id
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // Supprimer un département
    public function delete($id) {
        $sql = "DELETE FROM departements WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>
