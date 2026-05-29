<?php
/**
 * Modèle Utilisateur classe
 * Gère l'authentification et l'inscription de tous les rôles (Etudiant, Professeur, Université).
 */

class Utilisateur {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Sauvegarder un nouvel utilisateur (etudiant ou professeur ou universite)
    public function create($data) {
        $sql = "INSERT INTO utilisateurs (nom, postnom, prenom, email, matricule, mot_de_passe, role, departement_id, filiere_id, promotion_id) 
                VALUES (:nom, :postnom, :prenom, :email, :matricule, :mot_de_passe, :role, :departement_id, :filiere_id, :promotion_id)";
        
        $stmt = $this->db->prepare($sql);
        
        $hashed_password = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT);
        
        // Gérer les valeurs facultatives
        $matricule = !empty($data['matricule']) ? $data['matricule'] : null;
        $departement_id = !empty($data['departement_id']) ? $data['departement_id'] : null;
        $filiere_id = !empty($data['filiere_id']) ? $data['filiere_id'] : null;
        $promotion_id = !empty($data['promotion_id']) ? $data['promotion_id'] : null;

        return $stmt->execute([
            ':nom' => strtoupper($data['nom']),
            ':postnom' => strtoupper($data['postnom']),
            ':prenom' => ucfirst(strtolower($data['prenom'])),
            ':email' => strtolower($data['email']),
            ':matricule' => $matricule,
            ':mot_de_passe' => $hashed_password,
            ':role' => $data['role'],
            ':departement_id' => $departement_id,
            ':filiere_id' => $filiere_id,
            ':promotion_id' => $promotion_id
        ]);
    }

    // Authentification de l'utilisateur (Connexion par email ou par matricule pour les étudiants)
    public function authenticate($login_identifier, $password) {
        // L'étudiant peut se connecter par email ou par matricule. Le prof/admin par email.
        $sql = "SELECT * FROM utilisateurs WHERE email = :identifier OR matricule = :identifier LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':identifier' => $login_identifier]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            return $user;
        }
        return false;
    }

    // Récupérer un utilisateur par son ID
    public function getById($id) {
        $sql = "SELECT u.*, d.nom as departement_nom, f.nom as filiere_nom, p.nom as promotion_nom 
                FROM utilisateurs u
                LEFT JOIN departements d ON u.departement_id = d.id
                LEFT JOIN filieres f ON u.filiere_id = f.id
                LEFT JOIN promotions p ON u.promotion_id = p.id
                WHERE u.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Récupérer tous les étudiants inscrits (Utile pour le dashboard administrateur)
    public function getAllEtudiants() {
        $sql = "SELECT u.*, d.nom as departement_nom, f.nom as filiere_nom, p.nom as promotion_nom 
                FROM utilisateurs u
                LEFT JOIN departements d ON u.departement_id = d.id
                LEFT JOIN filieres f ON u.filiere_id = f.id
                LEFT JOIN promotions p ON u.promotion_id = p.id
                WHERE u.role = 'etudiant'
                ORDER BY u.nom, u.prenom";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Récupérer tous les professeurs inscrits (Utile pour le dashboard administrateur)
    public function getAllProfesseurs() {
        $sql = "SELECT * FROM utilisateurs 
                WHERE role = 'professeur'
                ORDER BY nom, prenom";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Vérifier si un email ou matricule existe déjà
    public function exists($email, $matricule = null) {
        if ($matricule) {
            $sql = "SELECT COUNT(*) FROM utilisateurs WHERE email = :email OR matricule = :matricule";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':email' => $email, ':matricule' => $matricule]);
        } else {
            $sql = "SELECT COUNT(*) FROM utilisateurs WHERE email = :email";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':email' => $email]);
        }
        return $stmt->fetchColumn() > 0;
    }
}
?>
