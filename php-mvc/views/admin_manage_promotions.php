<?php require_once __DIR__ . '/components/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php?route=dashboard">Tableau de bord</a></li>
                <li class="breadcrumb-item active" aria-current="page">Configuration Promotions</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-5 g-4">
    
    <!-- Formulaire d'Ajout d'une Promotion -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-warning text-dark py-3 border-0 rounded-top-4">
                <h5 class="mb-0 fw-bold"><i class="fa-solid fa-users-rectangle me-1"></i> Nouvelle Promotion</h5>
            </div>
            <div class="card-body p-4">
                
                <?php if (isset($error) && $error): ?>
                    <div class="alert alert-danger mb-3 font-sans small"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if (isset($success) && $success): ?>
                    <div class="alert alert-success mb-3 font-sans small"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <form action="index.php?route=admin-promotions" method="POST">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label for="filiere_id" class="form-label text-muted small fw-bold">Filière d'appartenance <span class="text-danger">*</span></label>
                        <select class="form-select" id="filiere_id" name="filiere_id" required>
                            <option value="">-- Sélectionner filière --</option>
                            <?php foreach ($filieres as $f): ?>
                                <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['nom']) ?> (<?= htmlspecialchars($f['departement_nom']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nom" class="form-label text-muted small fw-bold">Nom de la Promotion <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nom" name="nom" placeholder="Ex: L1 GL, L3 AI, etc." required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning text-dark rounded-pill fw-bold">
                            <i class="fa-solid fa-save me-1"></i> Créer la promotion
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Liste de toutes les Promotions -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-upl text-white py-3 border-0 rounded-top-4">
                <h5 class="mb-0 fw-bold"><i class="fa-solid fa-users-rectangle me-1"></i> Liste complète des Promotions</h5>
            </div>
            <div class="card-body p-4">
                
                <?php if (empty($promotions)): ?>
                    <div class="text-center py-5">
                        <h5 class="text-muted">Aucune promotion configurée pour l'instant.</h5>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Cible Promotionnelle</th>
                                    <th>Filière d'études</th>
                                    <th>Département</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($promotions as $p): ?>
                                    <tr>
                                        <td><strong class="text-dark bg-light px-3 py-1 border rounded-3 text-uppercase"><?= htmlspecialchars($p['nom']) ?></strong></td>
                                        <td><?= htmlspecialchars($p['filiere_nom']) ?></td>
                                        <td><span class="badge bg-secondary text-uppercase"><?= htmlspecialchars($p['departement_nom']) ?></span></td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $p['id'] ?>" title="Modifier">
                                                <i class="fa-solid fa-pencil"></i>
                                            </button>
                                            <a href="index.php?route=admin-promotions&delete_id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Attention !Supprimer cette promotion aura des répercussions sur les étudiants inscrits et fichiers liés. Confirmer ?');" title="Supprimer">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <!-- Modal d'édition de la Promotion -->
                                    <div class="modal fade" id="editModal<?= $p['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $p['id'] ?>" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editModalLabel<?= $p['id'] ?>">Modifier la Promotion</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="index.php?route=admin-promotions" method="POST">
                                                    <input type="hidden" name="action" value="edit">
                                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                                    <div class="modal-body">
                                                        
                                                        <div class="mb-3">
                                                            <label for="filiere<?= $p['id'] ?>" class="form-label">Filière d'affectation</label>
                                                            <select class="form-select" id="filiere<?= $p['id'] ?>" name="filiere_id" required>
                                                                <?php foreach ($filieres as $f): ?>
                                                                    <option value="<?= $f['id'] ?>" <?= $p['filiere_id'] == $f['id'] ? 'selected' : '' ?>><?= htmlspecialchars($f['nom']) ?> (<?= htmlspecialchars($f['departement_nom']) ?>)</option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="nom<?= $p['id'] ?>" class="form-label">Nom de la promotion</label>
                                                            <input type="text" class="form-control" id="nom<?= $p['id'] ?>" name="nom" value="<?= htmlspecialchars($p['nom']) ?>" required>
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
