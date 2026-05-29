<?php require_once __DIR__ . '/components/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-white border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h2 class="mb-1 text-upl fw-bold">Espace Enseignant UPL</h2>
                    <p class="text-muted mb-0">Bienvenue, Professeur <strong><?= htmlspecialchars($_SESSION['user_prenom'] . ' ' . $_SESSION['user_nom']) ?></strong>. Dépôt et gestion de vos cours numérisés.</p>
                </div>
                <div class="bg-light border rounded-3 px-3 py-2 text-center">
                    <span class="text-muted small d-block">Documents partagés</span>
                    <strong class="fs-4 text-success"><?= count($mes_fichiers) ?> PDF</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alertes Flash -->
<?php if (isset($_SESSION['flash_success'])): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
        <i class="fa-solid fa-circle-check me-2 fs-5 align-middle"></i>
        <span><?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-2 fs-5 align-middle"></i>
        <span><?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row g-4 mb-5">
    
    <!-- Téléverser un nouveau Cours (Formulaire) -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-success text-white py-3 border-0 rounded-top-4 d-flex align-items-center">
                <i class="fa-solid fa-cloud-arrow-up fs-4 me-2"></i>
                <h5 class="mb-0 fw-bold">Partager un Document PDF</h5>
            </div>
            <div class="card-body p-4">
                
                <form action="index.php?route=upload-pdf" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label for="titre" class="form-label text-muted small fw-bold">Titre du document/cours <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="titre" name="titre" placeholder="Ex: Structure des ordinateurs" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label text-muted small fw-bold">Description abrégée</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Saisir les chapitres abordés ou objectifs pédagogiques..."></textarea>
                    </div>

                    <h6 class="text-secondary border-bottom pb-1 mt-4 mb-3 small fw-bold text-uppercase"><i class="fa-solid fa-bullseye me-1"></i> Ciblage de la Publication</h6>

                    <div class="mb-3">
                        <label for="departement_id" class="form-label text-muted small fw-bold">Département cible <span class="text-danger">*</span></label>
                        <select class="form-select" id="departement_id" name="departement_id" required>
                            <option value="">-- Choisir un département --</option>
                            <?php foreach ($departements as $dept): ?>
                                <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="filiere_id" class="form-label text-muted small fw-bold">Filière cible <span class="text-danger">*</span></label>
                        <select class="form-select" id="filiere_id" name="filiere_id" required disabled>
                            <option value="">-- Choisir d'abord un département --</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="promotion_id" class="form-label text-muted small fw-bold">Promotion ciblée <span class="text-danger">*</span></label>
                        <select class="form-select" id="promotion_id" name="promotion_id" required disabled>
                            <option value="">-- Choisir d'abord une filière --</option>
                        </select>
                    </div>

                    <h6 class="text-secondary border-bottom pb-1 mt-3 mb-3 small fw-bold text-uppercase"><i class="fa-solid fa-paperclip me-1"></i> Fichier à lier</h6>

                    <div class="mb-4">
                        <label for="pdf_file" class="form-label text-muted small fw-bold">Fichier d'apprentissage (Format PDF uniquement) <span class="text-danger">*</span></label>
                        <input class="form-control" type="file" id="pdf_file" name="pdf_file" accept=".pdf" required>
                        <div class="form-text text-muted" style="font-size: 11px;">Taille limite conseillée : 15 Mo.</div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success rounded-pill py-2 shadow-sm font-sans fw-bold">
                            <i class="fa-solid fa-cloud-arrow-up me-2"></i> Téléverser et partager
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- Liste des Fichiers Déposés par le Prof -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-upl text-white py-3 border-0 rounded-top-4 d-flex align-items-center">
                <i class="fa-solid fa-folder-tree fs-4 me-2"></i>
                <h5 class="mb-0 fw-bold">Mes Documents Publiés</h5>
            </div>
            <div class="card-body p-4">
                
                <?php if (empty($mes_fichiers)): ?>
                    <div class="text-center py-5">
                        <i class="fa-solid fa-file-invoice text-muted" style="font-size: 4rem;"></i>
                        <h5 class="text-muted mt-3">Vous n'avez pas encore téléversé de fichiers.</h5>
                        <p class="text-muted small">Utilisez le formulaire ci-contre pour publier votre tout premier cours au format PDF.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Cours</th>
                                    <th>Cible Académique</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($mes_fichiers as $f): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fa-solid fa-file-pdf text-danger fs-3 me-3"></i>
                                                <div class="overflow-hidden" style="max-width: 250px;">
                                                    <strong class="text-dark d-block text-truncate" title="<?= htmlspecialchars($f['titre']) ?>"><?= htmlspecialchars($f['titre']) ?></strong>
                                                    <small class="text-muted d-block small mt-1"><i class="fa-regular fa-calendar-days me-1"></i> <?= date('d/m/Y', strtotime($f['created_at'])) ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary d-inline-block text-truncate" style="max-width: 150px;" title="Promotion : <?= htmlspecialchars($f['promotion_nom']) ?>"><?= htmlspecialchars($f['promotion_nom']) ?></span>
                                            <small class="text-muted d-block" style="font-size: 11px;"><?= htmlspecialchars($f['departement_nom']) ?></small>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group">
                                                <a href="index.php?route=view-pdf&id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-secondary" target="_blank" title="Visualiser">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <a href="index.php?route=edit-pdf&id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-warning" title="Modifier">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <a href="index.php?route=delete-pdf&id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer définitivement ce document ?Cette opération est irréversible.');" title="Supprimer">
                                                    <i class="fa-solid fa-trash"></i>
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
