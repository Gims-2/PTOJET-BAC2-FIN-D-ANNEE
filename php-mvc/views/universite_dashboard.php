<?php require_once __DIR__ . '/components/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-dark text-white border-0 shadow-sm rounded-4 overflow-hidden mb-4" style="background: linear-gradient(135deg, #1b3d6c 0%, #112543 100%);">
            <div class="card-body p-4 p-md-5 d-flex align-items-center justify-content-between flex-wrap gap-4">
                <div>
                    <h1 class="mb-2 fw-bold text-warning"><i class="fa-solid fa-building-columns me-2"></i> Direction Universitaire (Admin)</h1>
                    <p class="text-white-50 mb-0">Espace de gestion structurelle, administrative et de contrôle des publications pour l'<strong>UPL</strong>.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="index.php?route=admin-departements" class="btn btn-warning rounded-pill px-4 py-2 font-sans fw-bold text-dark hover-shadow">
                        <i class="fa-solid fa-sliders me-1"></i> Configurer Structure
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistiques / Compteurs -->
<div class="row g-4 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-3 h-100">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary me-3">
                    <i class="fa-solid fa-user-graduate fs-3"></i>
                </div>
                <div>
                    <small class="text-muted d-block uppercase tracking-wider text-xs">Étudiants</small>
                    <strong class="fs-4 text-dark"><?= count($etudiants) ?></strong>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-3 h-100">
            <div class="d-flex align-items-center">
                <div class="bg-success bg-opacity-10 p-3 rounded-3 text-success me-3">
                    <i class="fa-solid fa-chalkboard-user fs-3"></i>
                </div>
                <div>
                    <small class="text-muted d-block uppercase tracking-wider text-xs">Professeurs</small>
                    <strong class="fs-4 text-dark"><?= count($professeurs) ?></strong>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-3 h-100">
            <div class="d-flex align-items-center">
                <div class="bg-danger bg-opacity-10 p-3 rounded-3 text-danger me-3">
                    <i class="fa-solid fa-file-pdf fs-3"></i>
                </div>
                <div>
                    <small class="text-muted d-block uppercase tracking-wider text-xs">Fichiers PDF</small>
                    <strong class="fs-4 text-dark"><?= count($tous_les_fichiers) ?></strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-3 h-100">
            <div class="d-flex align-items-center">
                <div class="bg-warning bg-opacity-20 p-3 rounded-3 text-warning-emphasis me-3">
                    <i class="fa-solid fa-user-shield fs-3"></i>
                </div>
                <div>
                    <small class="text-muted d-block uppercase tracking-wider text-xs">Rôle</small>
                    <strong class="fs-5 text-dark">Super Admin</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    
    <!-- Liste complète de tous les documents publiés par tous les profs -->
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-upl text-white py-3 border-0 rounded-top-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <i class="fa-solid fa-shield-halved fs-4 me-2"></i>
                    <h5 class="mb-0 fw-bold">Modération Universelle des Documents</h5>
                </div>
                <span class="badge bg-danger">Droits d'administration totaux</span>
            </div>
            <div class="card-body p-4">
                
                <?php if (empty($tous_les_fichiers)): ?>
                    <div class="text-center py-5">
                        <i class="fa-solid fa-file-invoice text-muted" style="font-size: 4rem;"></i>
                        <h5 class="text-muted mt-3">Aucun fichier à modérer.</h5>
                        <p class="text-muted small">Aucun professeur n'a encore publié de ressources sur la plateforme.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Document</th>
                                    <th>Enseignant</th>
                                    <th>Cible Académique</th>
                                    <th>Date de Dépôt</th>
                                    <th class="text-end">Actions de Modération</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tous_les_fichiers as $f): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fa-solid fa-file-pdf text-danger fs-3 me-3"></i>
                                                <div class="overflow-hidden" style="max-width: 250px;">
                                                    <strong class="text-dark d-block text-truncate" title="<?= htmlspecialchars($f['titre']) ?>"><?= htmlspecialchars($f['titre']) ?></strong>
                                                    <small class="text-muted text-xs d-block text-truncate" style="max-width: 240px;"><?= htmlspecialchars($f['description']) ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <strong class="text-secondary"><?= htmlspecialchars($f['prof_prenom'] . ' ' . $f['prof_nom']) ?></strong>
                                            <span class="badge bg-dark small d-block" style="font-size: 9px; width: fit-content;">Professeur</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary text-wrap mb-1"><?= htmlspecialchars($f['promotion_nom']) ?></span>
                                            <small class="text-muted d-block" style="font-size: 11px;"><?= htmlspecialchars($f['departement_nom'] . ' / ' . $f['filiere_nom']) ?></small>
                                        </td>
                                        <td>
                                            <small class="text-secondary"><i class="fa-regular fa-clock me-1"></i> <?= date('d/m/Y H:i', strtotime($f['created_at'])) ?></small>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group">
                                                <a href="index.php?route=view-pdf&id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-secondary" target="_blank" title="Lire">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <a href="index.php?route=edit-pdf&id=<?= $f['id'] ?>" class="btn btn-sm btn-warning" title="Modifier/Éditer">
                                                    <i class="fa-solid fa-pen-to-square"></i> Modif.
                                                </a>
                                                <a href="index.php?route=delete-pdf&id=<?= $f['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir SUPPRIMER ce cours ? En tant qu\'administrateur, cette suppression est instantanée et irréversible.');" title="Bannir/Supprimer">
                                                    <i class="fa-solid fa-trash-can"></i> Suppr.
                                                </a>
                                            </div>
                                        </td>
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

<?php require_once __DIR__ . '/components/footer.php'; ?>
