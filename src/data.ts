import { Departement, Filiere, Promotion, Utilisateur, Fichier } from './types';

export const DEPARTEMENTS_INITIAL: Departement[] = [
  { id: 1, nom: 'INFORMATIQUE' },
  { id: 2, nom: 'ECONOMIE' },
  { id: 3, nom: 'LETTRE' },
  { id: 4, nom: 'POLYTECHNIQUE' },
];

export const FILIERES_INITIAL: Filiere[] = [
  // INFORMATIQUE
  { id: 1, nom: 'Génie Logiciel (GL)', departementId: 1 },
  { id: 2, nom: 'Intelligence Artificielle (AI)', departementId: 1 },
  { id: 3, nom: 'Systèmes d\'Information (SI)', departementId: 1 },
  { id: 4, nom: 'Informatique de Gestion (IAGE)', departementId: 1 },
  // ECONOMIE
  { id: 5, nom: 'Sciences Économiques', departementId: 2 },
  { id: 6, nom: 'Gestion Financière', departementId: 2 },
  // LETTRE
  { id: 7, nom: 'Lettres Françaises', departementId: 3 },
  { id: 8, nom: 'Anglais et Affaires', departementId: 3 },
  // POLYTECHNIQUE
  { id: 9, nom: 'Électrotechnique', departementId: 4 },
  { id: 10, nom: 'Génie Civil', departementId: 4 },
];

export const PROMOTIONS_INITIAL: Promotion[] = [
  // Génie Logiciel
  { id: 1, nom: 'L1 GL', filiereId: 1 },
  { id: 2, nom: 'L2 GL', filiereId: 1 },
  { id: 3, nom: 'L3 GL', filiereId: 1 },
  // IA
  { id: 4, nom: 'L1 AI', filiereId: 2 },
  { id: 5, nom: 'L2 AI', filiereId: 2 },
  { id: 6, nom: 'L3 AI', filiereId: 2 },
  // SI
  { id: 7, nom: 'L1 SI', filiereId: 3 },
  { id: 8, nom: 'L2 SI', filiereId: 3 },
  { id: 9, nom: 'L3 SI', filiereId: 3 },
  // IAGE
  { id: 10, nom: 'L1 IAGE', filiereId: 4 },
  { id: 11, nom: 'L2 IAGE', filiereId: 4 },
  { id: 12, nom: 'L3 IAGE', filiereId: 4 },
];

export const UTILISATEURS_INITIAL: Utilisateur[] = [
  {
    id: 1,
    nom: 'KAMBALE',
    postnom: 'MUTAHU',
    prenom: 'Jean-Paul',
    email: 'admin@upl.edu',
    role: 'universite',
    createdAt: '2026-05-28T10:00:00Z',
  },
  {
    id: 2,
    nom: 'ILUNGA',
    postnom: 'MUTEBA',
    prenom: 'Pierre',
    email: 'prof.ilunga@upl.edu',
    role: 'professeur',
    createdAt: '2026-05-28T10:00:00Z',
  },
  {
    id: 3,
    nom: 'KASONGO',
    postnom: 'MWAMBA',
    prenom: 'Grâce',
    email: 'prof.kasongo@upl.edu',
    role: 'professeur',
    createdAt: '2026-05-28T10:00:00Z',
  },
  {
    id: 4,
    nom: 'MBUYI',
    postnom: 'TSHILOMBO',
    prenom: 'Félix',
    email: 'etudiant.gl@upl.edu',
    matricule: '22GL102',
    role: 'etudiant',
    departementId: 1,
    filiereId: 1,
    promotionId: 1,
    createdAt: '2026-05-28T10:00:00Z',
  },
  {
    id: 5,
    nom: 'KABUO',
    postnom: 'MASIKA',
    prenom: 'Aline',
    email: 'etudiant.ai@upl.edu',
    matricule: '22AI405',
    role: 'etudiant',
    departementId: 1,
    filiereId: 2,
    promotionId: 5,
    createdAt: '2026-05-28T10:00:00Z',
  },
];

export const FICHIERS_INITIAL: Fichier[] = [
  {
    id: 1,
    titre: 'Algorithmique et Structures de Données I',
    description: 'Introduction aux structures de données de base (Piles, Files, Tableaux) et analyse algorithmique simple.',
    fichierPdf: '1716982401_cours_algo.pdf',
    professeurId: 2,
    departementId: 1,
    filiereId: 1,
    promotionId: 1,
    createdAt: '2026-05-28T10:00:00Z',
  },
  {
    id: 2,
    titre: 'Patrons de Conception (Design Patterns)',
    description: 'Les principaux design patterns essentiels en génie logiciel moderne : Singleton, Factory, Observer, Decorator.',
    fichierPdf: '1716982402_cours_design_patterns.pdf',
    professeurId: 2,
    departementId: 1,
    filiereId: 1,
    promotionId: 3,
    createdAt: '2026-05-28T11:30:00Z',
  },
  {
    id: 3,
    titre: 'Introduction à l\'Apprentissage Automatique (Machine Learning)',
    description: 'Concepts fondamentaux : Régression linéaire, logistique, et introduction aux réseaux de neurones.',
    fichierPdf: '1716982403_ml_intro.pdf',
    professeurId: 3,
    departementId: 1,
    filiereId: 2,
    promotionId: 5,
    createdAt: '2026-05-28T14:15:00Z',
  },
];

// PHP Files structure representation to browser code explorer
export const PHP_EXPORTS = [
  {
    path: 'upl_ressources.sql',
    name: 'upl_ressources.sql',
    type: 'file',
    content: `-- SQL Script for Plateforme de Ressources Académiques UPL
-- Database: upl_ressources

CREATE DATABASE IF NOT EXISTS \`upl_ressources\` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE \`upl_ressources\`;

CREATE TABLE IF NOT EXISTS \`departements\` (
  \`id\` INT AUTO_INCREMENT PRIMARY KEY,
  \`nom\` VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS \`filieres\` (
  \`id\` INT AUTO_INCREMENT PRIMARY KEY,
  \`nom\` VARCHAR(100) NOT NULL,
  \`departement_id\` INT NOT NULL,
  FOREIGN KEY (\`departement_id\`) REFERENCES \`departements\` (\`id\`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS \`promotions\` (
  \`id\` INT AUTO_INCREMENT PRIMARY KEY,
  \`nom\` VARCHAR(100) NOT NULL,
  \`filiere_id\` INT NOT NULL,
  FOREIGN KEY (\`filiere_id\`) REFERENCES \`filieres\` (\`id\`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS \`utilisateurs\` (
  \`id\` INT AUTO_INCREMENT PRIMARY KEY,
  \`nom\` VARCHAR(100) NOT NULL,
  \`postnom\` VARCHAR(100) NOT NULL,
  \`prenom\` VARCHAR(100) NOT NULL,
  \`email\` VARCHAR(150) NOT NULL UNIQUE,
  \`matricule\` VARCHAR(50) DEFAULT NULL UNIQUE,
  \`mot_de_passe\` VARCHAR(255) NOT NULL,
  \`role\` ENUM('etudiant', 'professeur', 'universite') NOT NULL,
  \`departement_id\` INT DEFAULT NULL,
  \`filiere_id\` INT DEFAULT NULL,
  \`promotion_id\` INT DEFAULT NULL,
  FOREIGN KEY (\`departement_id\`) REFERENCES \`departements\` (\`id\`) ON DELETE SET NULL,
  FOREIGN KEY (\`filiere_id\`) REFERENCES \`filieres\` (\`id\`) ON DELETE SET NULL,
  FOREIGN KEY (\`promotion_id\`) REFERENCES \`promotions\` (\`id\`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS \`fichiers\` (
  \`id\` INT AUTO_INCREMENT PRIMARY KEY,
  \`titre\` VARCHAR(150) NOT NULL,
  \`description\` TEXT DEFAULT NULL,
  \`fichier_pdf\` VARCHAR(255) NOT NULL,
  \`professeur_id\` INT NOT NULL,
  \`departement_id\` INT NOT NULL,
  \`filiere_id\` INT NOT NULL,
  \`promotion_id\` INT NOT NULL,
  FOREIGN KEY (\`professeur_id\`) REFERENCES \`utilisateurs\` (\`id\`) ON DELETE CASCADE,
  FOREIGN KEY (\`departement_id\`) REFERENCES \`departements\` (\`id\`) ON DELETE CASCADE,
  FOREIGN KEY (\`filiere_id\`) REFERENCES \`filieres\` (\`id\`) ON DELETE CASCADE,
  FOREIGN KEY (\`promotion_id\`) REFERENCES \`promotions\` (\`id\`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;`
  },
  {
    path: 'config/database.php',
    name: 'database.php',
    type: 'file',
    content: `<?php
class Database {
    private static $host = 'localhost';
    private static $db_name = 'upl_ressources';
    private static $username = 'root';
    private static $password = ''; // Par défaut sous XAMPP
    private static $conn = null;

    public static function getConnection() {
        if (self::$conn === null) {
            try {
                self::$conn = new PDO(
                    "mysql:host=" . self::$host . ";dbname=" . self::$db_name . ";charset=utf8mb4",
                    self::$username,
                    self::$password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
            } catch (PDOException $exception) {
                die("Erreur de connexion : " . $exception->getMessage());
            }
        }
        return self::$conn;
    }
}
?>`
  },
  {
    path: 'index.php',
    name: 'index.php',
    type: 'file',
    content: `<?php
session_start();
require_once __DIR__ . '/config/database.php';

spl_autoload_register(function ($class_name) {
    if (file_exists(__DIR__ . '/models/' . $class_name . '.php')) {
        require_once __DIR__ . '/models/' . $class_name . '.php';
    } elseif (file_exists(__DIR__ . '/controllers/' . $class_name . '.php')) {
        require_once __DIR__ . '/controllers/' . $class_name . '.php';
    }
});

$route = isset($_GET['route']) ? $_GET['route'] : '';

switch ($route) {
    case 'login':
        $auth = new AuthController();
        $auth->login();
        break;
    case 'register-etudiant':
        $auth = new AuthController();
        $auth->registerEtudiant();
        break;
    case 'dashboard':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?route=login');
            exit();
        }
        $role = $_SESSION['user_role'];
        if ($role === 'etudiant') {
            (new EtudiantController())->dashboard();
        } else if ($role === 'professeur') {
            (new ProfesseurController())->dashboard();
        } else {
            (new UniversiteController())->dashboard();
        }
        break;
    // ... autres routes (api-filieres, api-promotions, view-pdf, upload-pdf)
    default:
        header('Location: index.php?route=dashboard');
        break;
}
?>`
  },
  {
    path: 'models/Utilisateur.php',
    name: 'Utilisateur.php',
    type: 'file',
    content: `<?php
class Utilisateur {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function create($data) {
        $sql = "INSERT INTO utilisateurs (nom, postnom, prenom, email, matricule, mot_de_passe, role, departement_id, filiere_id, promotion_id) 
                VALUES (:nom, :postnom, :prenom, :email, :matricule, :mot_de_passe, :role, :departement_id, :filiere_id, :promotion_id)";
        $stmt = $this->db->prepare($sql);
        $hashed_password = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT);
        return $stmt->execute([
            ':nom' => strtoupper($data['nom']),
            ':postnom' => strtoupper($data['postnom']),
            ':prenom' => ucfirst(strtolower($data['prenom'])),
            ':email' => strtolower($data['email']),
            ':matricule' => $data['matricule'],
            ':mot_de_passe' => $hashed_password,
            ':role' => $data['role'],
            ':departement_id' => $data['departement_id'],
            ':filiere_id' => $data['filiere_id'],
            ':promotion_id' => $data['promotion_id']
        ]);
    }

    public function authenticate($login, $password) {
        $sql = "SELECT * FROM utilisateurs WHERE email = :login OR matricule = :login LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':login' => $login]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['mot_de_passe'])) {
            return $user;
        }
        return false;
    }
}
?>`
  },
  {
    path: 'models/Fichier.php',
    name: 'Fichier.php',
    type: 'file',
    content: `<?php
class Fichier {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getForStudent($dept_id, $filiere_id, $prom_id) {
        $sql = "SELECT f.*, u.nom as prof_nom, u.prenom as prof_prenom 
                FROM fichiers f
                INNER JOIN utilisateurs u ON f.professeur_id = u.id
                WHERE f.departement_id = :dept_id AND f.filiere_id = :filiere_id AND f.promotion_id = :prom_id
                ORDER BY f.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':dept_id' => $dept_id, ':filiere_id' => $filiere_id, ':prom_id' => $prom_id]);
        return $stmt->fetchAll();
    }

    public function create($data) {
        $sql = "INSERT INTO fichiers (titre, description, fichier_pdf, professeur_id, departement_id, filiere_id, promotion_id) 
                VALUES (:titre, :description, :fichier_pdf, :prof_id, :dept_id, :filiere_id, :prom_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titre' => $data['titre'],
            ':description' => $data['description'],
            ':fichier_pdf' => $data['fichier_pdf'],
            ':prof_id' => $data['professeur_id'],
            ':dept_id' => $data['departement_id'],
            ':filiere_id' => $data['filiere_id'],
            ':prom_id' => $data['promotion_id']
        ]);
    }
}
?>`
  },
  {
    path: 'controllers/EtudiantController.php',
    name: 'EtudiantController.php',
    type: 'file',
    content: `<?php
class EtudiantController {
    public function dashboard() {
        if ($_SESSION['user_role'] !== 'etudiant') {
            header('Location: index.php?route=dashboard');
            exit();
        }
        $student = (new Utilisateur())->getById($_SESSION['user_id']);
        $fichiers = (new Fichier())->getForStudent(
            $student['departement_id'],
            $student['filiere_id'],
            $student['promotion_id']
        );
        require_once __DIR__ . '/../views/etudiant_dashboard.php';
    }

    public function downloadPdf() {
        $id = intval($_GET['id']);
        $fichier = (new Fichier())->getById($id);
        // Sécurité : Vérifier l'affectation de l'étudiant
        if ($_SESSION['user_role'] === 'etudiant') {
            $student = (new Utilisateur())->getById($_SESSION['user_id']);
            if ($fichier['departement_id'] != $student['departement_id'] ||
                $fichier['filiere_id'] != $student['filiere_id'] ||
                $fichier['promotion_id'] != $student['promotion_id']) {
                die("Non autorisé.");
            }
        }
        $filePath = __DIR__ . '/../uploads/' . $fichier['fichier_pdf'];
        header('Content-Type: application/pdf');
        if (isset($_GET['inline'])) {
            header('Content-Disposition: inline; filename="' . $fichier['titre'] . '.pdf"');
        } else {
            header('Content-Disposition: attachment; filename="' . $fichier['titre'] . '.pdf"');
        }
        readfile($filePath);
        exit();
    }
}
?>`
  },
  {
    path: 'views/pdf_viewer.php',
    name: 'pdf_viewer.php',
    type: 'file',
    content: `<!DOCTYPE html>
<html>
<head>
    <title>Visualiseur PDF - UPL</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>
    <style>
        #pdf-container { overflow-y: auto; height: 100vh; display: flex; flex-direction: column; align-items: center; }
        canvas { box-shadow: 0 4px 10px rgba(0,0,0,0.3); margin-bottom: 20px; }
    </style>
</head>
<body>
    <div id="pdf-container"></div>
    <script>
        const url = "index.php?route=download-pdf&id=<?= $fichier['id'] ?>&inline=true";
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.worker.min.js';
        
        pdfjsLib.getDocument(url).promise.then(pdf => {
            const container = document.getElementById('pdf-container');
            for(let i=1; i<=pdf.numPages; i++) {
                pdf.getPage(i).then(page => {
                    const canvas = document.createElement('canvas');
                    container.appendChild(canvas);
                    const viewport = page.getViewport({ scale: 1.2 });
                    const context = canvas.getContext('2d');
                    canvas.height = viewport.height;
                    canvas.width = viewport.width;
                    page.render({ canvasContext: context, viewport: viewport });
                });
            }
        });
    </script>
</body>
</html>`
  }
];
