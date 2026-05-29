<?php require_once __DIR__ . '/components/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php?route=dashboard">Tableau de bord</a></li>
                <li class="breadcrumb-item active" aria-current="page">Configuration Départements</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-5 g-4">
    
    <!-- Formulaire d'Ajout d'un Département -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-primary text-white py-3 border-0 rounded-top-4">
                <h5 class="mb-0 fw-bold"><i class="fa-solid fa-plus-circle me-1"></i> Nouveau Département</h5>
            </div>
            <div class="card-body p-4">
                
                <?php if (isset($error) && $error): ?>
                    <div class="alert alert-danger mb-3 font-sans small"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if (isset($success) && $success): ?>
                    <div class="alert alert-success mb-3 font-sans small"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <form action="index.php?route=admin-departements" method="POST">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label for="nom" class="form-label text-muted small fw-bold">Nom du Département <span class="text-danger">*</span></label>
                        <input type="text" class="form-control text-uppercase" id="nom" name="nom" placeholder="Ex: POLYTECHNIQUE" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary rounded-pill">
                            <i class="fa-solid fa-save me-1"></i> Créer le département
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Liste de tous les Départements -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-upl text-white py-3 border-0 rounded-top-4">
                <h5 class="mb-0 fw-bold"><i class="fa-solid fa-list-check me-1"></i> Liste des Départements d'Étude</h5>
            </div>
            <div class="card-body p-4">
                
                <?php if (empty($departements)): ?>
                    <div class="text-center py-5">
                        <h5 class="text-muted">Aucun département configuré pour l'instant.</h5>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nom du Département</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($departements as $d): ?>
                                    <tr>
                                        <td><strong><?= $d['id'] ?></strong></td>
                                        <td class="fw-bold text-dark text-uppercase"><?= htmlspecialchars($d['nom']) ?></td>
                                        <td class="text-end">
                                            <!-- Bouton Éditer (Inline Modal ou Form) -->
                                            <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $d['id'] ?>" title="Modifier Nom">
                                                <i class="fa-solid fa-pencil"></i>
                                            </button>
                                            <a href="index.php?route=admin-departements&delete_id=<?= $d['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Attention !Supprimer ce département supprimera toutes ses filières et promotions associées. Confirmer ?');" title="Supprimer">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <!-- Modal d'édition du Département -->
                                    <div class="modal fade" id="editModal<?= $d['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $d['id'] ?>" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editModalLabel<?= $d['id'] ?>">Modifier le nom du département</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="index.php?route=admin-departements" method="POST">
                                                    <input type="hidden" name="action" value="edit">
                                                    <input type="hidden" name="id" value="<?= $d['id'] ?>">
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="nom<?= $d['id'] ?>" class="form-label">Nom du Département</label>
                                                            <input type="text" class="form-control text-uppercase" id="nom<?= $d['id'] ?>" name="nom" value="<?= htmlspecialchars($d['nom']) ?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
                                                        <button type="submit" class="btn btn-primary btn-sm">Enregistrer modifications</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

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
