<?php require_once __DIR__ . '/components/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php?route=dashboard">Tableau de bord</a></li>
                <li class="breadcrumb-item active" aria-current="page">Base de Données Utilisateurs</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-5">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-upl text-white border-0 py-3 rounded-top-4">
                <h5 class="mb-0 fw-bold"><i class="fa-solid fa-users me-2"></i> Supervision des Utilisateurs Inscrits</h5>
            </div>
            <div class="card-body p-4">
                
                <!-- Navigation par Onglets -->
                <ul class="nav nav-tabs mb-4 alert alert-light p-2 border rounded-4 d-flex gap-2" id="userTabs" role="tablist" style="list-style: none;">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-3 px-4 fw-bold" id="etudiants-tab" data-bs-toggle="tab" data-bs-target="#etudiants-pane" type="button" role="tab" aria-controls="etudiants-pane" aria-selected="true">
                            <i class="fa-solid fa-user-graduate me-2"></i> Étudiants Inscrits (<?= count($etudiants) ?>)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-3 px-4 fw-bold" id="professeurs-tab" data-bs-toggle="tab" data-bs-target="#professeurs-pane" type="button" role="tab" aria-controls="professeurs-pane" aria-selected="false">
                            <i class="fa-solid fa-chalkboard-user me-2"></i> Professeurs Enregistrés (<?= count($professeurs) ?>)
                        </button>
                    </li>
                </ul>

                <!-- Contenus des Onglets -->
                <div class="tab-content" id="userTabsContent">
                    
                    <!-- PANÉL ÉTUDIANTS -->
                    <div class="tab-pane fade show active" id="etudiants-pane" role="tabpanel" aria-labelledby="etudiants-tab" tabindex="0">
                        <?php if (empty($etudiants)): ?>
                            <div class="text-center py-5">
                                <p class="text-muted mb-0">Aucun étudiant inscrit pour le moment.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Matricule</th>
                                            <th>Nom complet</th>
                                            <th>Email</th>
                                            <th>Département & Filière</th>
                                            <th>Promotion</th>
                                            <th>Date d'Inscription</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($etudiants as $e): ?>
                                            <tr>
                                                <td><strong class="text-primary bg-primary bg-opacity-10 px-3 py-1 border border-primary border-opacity-25 rounded-3 text-uppercase"><?= htmlspecialchars($e['matricule']) ?></strong></td>
                                                <td>
                                                    <span class="fw-bold text-dark"><?= htmlspecialchars($e['nom'] . ' ' . $e['postnom']) ?></span>
                                                    <span class="d-block small text-muted"><?= htmlspecialchars($e['prenom']) ?></span>
                                                </td>
                                                <td><a href="mailto:<?= htmlspecialchars($e['email']) ?>" class="text-decoration-none"><?= htmlspecialchars($e['email']) ?></a></td>
                                                <td>
                                                    <strong class="text-secondary" style="font-size: 13px;"><?= htmlspecialchars($e['departement_nom']) ?></strong>
                                                    <span class="d-block small text-muted"><?= htmlspecialchars($e['filiere_nom']) ?></span>
                                                </td>
                                                <td><span class="badge bg-primary text-uppercase fs-7"><?= htmlspecialchars($e['promotion_nom']) ?></span></td>
                                                <td><small class="text-muted"><?= date('d/m/Y', strtotime($e['created_at'])) ?></small></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- PANÉL PROFESSEURS -->
                    <div class="tab-pane fade" id="professeurs-pane" role="tabpanel" aria-labelledby="professeurs-tab" tabindex="0">
                        <?php if (empty($professeurs)): ?>
                            <div class="text-center py-5">
                                <p class="text-muted mb-0">Aucun professeur inscrit pour le moment.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nom complet</th>
                                            <th>Adresse Email de Contact</th>
                                            <th>Statut de Rôle</th>
                                            <th>Membre Depuis</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($professeurs as $p): ?>
                                            <tr>
                                                <td>
                                                    <span class="fw-bold text-dark"><?= htmlspecialchars($p['nom'] . ' ' . $p['postnom']) ?></span>
                                                    <span class="d-block small text-muted"><?= htmlspecialchars($p['prenom']) ?></span>
                                                </td>
                                                <td><a href="mailto:<?= htmlspecialchars($p['email']) ?>" class="text-decoration-none"><?= htmlspecialchars($p['email']) ?></a></td>
                                                <td><span class="badge bg-success text-uppercase">Professeur Titulaire</span></td>
                                                <td><small class="text-muted"><?= date('d/m/Y', strtotime($p['created_at'])) ?></small></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/components/footer.php'; ?>
