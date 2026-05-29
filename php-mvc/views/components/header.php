<!DOCTYPE html>
<html lang="fr" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPL - Partage de Ressources Académiques</title>
    <!-- Bootstrap 5 CSS via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icones -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --upl-blue: #1b3d6c; /* Couleur institutionnelle de l'UPL (Bleu profond royal) */
            --upl-gold: #c5a059; /* Or institutionnel secondaire */
            --upl-gray: #f8f9fa;
        }
        body {
            background-color: #f3f4f6;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .bg-upl {
            background-color: var(--upl-blue) !important;
        }
        .text-upl-gold {
            color: var(--upl-gold) !important;
        }
        .btn-upl {
            background-color: var(--upl-blue);
            color: white;
            transition: all 0.3s ease;
        }
        .btn-upl:hover {
            background-color: #122c50;
            color: #f8f9fa;
            transform: translateY(-1px);
        }
        .btn-outline-upl {
            color: var(--upl-blue);
            border-color: var(--upl-blue);
        }
        .btn-outline-upl:hover {
            background-color: var(--upl-blue);
            color: white;
        }
        .card-header-upl {
            background-color: var(--upl-blue);
            color: white;
            border-bottom: 3px solid var(--upl-gold);
        }
        .navbar-brand-img {
            max-height: 40px;
            margin-right: 10px;
        }
    </style>
</head>
<body class="d-flex flex-column h-100">

<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-upl shadow-sm py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php?route=dashboard">
                <i class="fa-solid fa-graduation-cap text-upl-gold me-2 fs-3"></i>
                <div>
                    <strong class="d-block mb-0 text-uppercase tracking-wider">UPL Ressources</strong>
                    <small class="text-upl-gold text-xs d-block" style="font-size: 10px; letter-spacing: 1px;">Université de l'Uele</small>
                </div>
            </a>
            <button class="navbar-dark navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsMenu" aria-controls="navbarsMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarsMenu">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link active" href="index.php?route=dashboard">
                                <i class="fa-solid fa-house me-1"></i> Tableau de bord
                            </a>
                        </li>

                        <!-- Onglets Spécifiques Administrateur (Université) -->
                        <?php if ($_SESSION['user_role'] === 'universite'): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle text-upl-gold" href="#" id="adminDropdown01" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-solid fa-gears me-1"></i> Structure Académique
                                </a>
                                <ul class="dropdown-menu shadow" aria-labelledby="adminDropdown01">
                                    <li><a class="dropdown-item" href="index.php?route=admin-departements"><i class="fa-solid fa-list-check me-2 text-primary"></i> Départements</a></li>
                                    <li><a class="dropdown-item" href="index.php?route=admin-filieres"><i class="fa-solid fa-code-fork me-2 text-success"></i> Filières</a></li>
                                    <li><a class="dropdown-item" href="index.php?route=admin-promotions"><i class="fa-solid fa-users-rectangle me-2 text-warning"></i> Promotions</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="index.php?route=admin-utilisateurs"><i class="fa-solid fa-users me-2 text-danger"></i> Base Utilisateurs</a></li>
                                </ul>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>

                <div class="d-flex align-items-center">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="text-white me-3 d-none d-md-block">
                            <span class="text-muted text-xs">Connecté :</span> 
                            <strong><?= htmlspecialchars($_SESSION['user_prenom'] . ' ' . $_SESSION['user_nom']) ?></strong> 
                            <span class="badge bg-warning text-dark text-uppercase ms-1"><?= htmlspecialchars($_SESSION['user_role'] === 'universite' ? 'Université (Admin)' : $_SESSION['user_role']) ?></span>
                        </div>
                        <a href="index.php?route=logout" class="btn btn-outline-light btn-sm rounded-pill px-3">
                            <i class="fa-solid fa-right-from-bracket me-1"></i> Déconnexion
                        </a>
                    <?php else: ?>
                        <a href="index.php?route=login" class="btn btn-outline-light btn-sm me-2 rounded-pill px-3">
                            <i class="fa-solid fa-key me-1"></i> Connexion
                        </a>
                        <div class="dropdown">
                            <button class="btn btn-outline-warning btn-sm dropdown-toggle rounded-pill px-3" type="button" id="registerDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-user-plus me-1"></i> S'enregistrer
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="registerDropdown">
                                <li><a class="dropdown-item" href="index.php?route=register-etudiant"><i class="fa-solid fa-user-graduate text-primary me-2"></i> En tant qu'Étudiant</a></li>
                                <li><a class="dropdown-item" href="index.php?route=register-professeur"><i class="fa-solid fa-chalkboard-user text-success me-2"></i> En tant que Professeur</a></li>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>

<main class="flex-shrink-0 py-4">
    <div class="container">
