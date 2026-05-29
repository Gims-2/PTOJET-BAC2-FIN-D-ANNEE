<?php require_once __DIR__ . '/components/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php?route=dashboard">Tableau de bord</a></li>
                <li class="breadcrumb-item active" aria-current="page">Configuration Filières</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-5 g-4">
    
    <!-- Formulaire d'Ajout d'une Filière -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-success text-white py-3 border-0 rounded-top-4">
                <h5 class="mb-0 fw-bold"><i class="fa-solid fa-code-fork me-1"></i> Nouvelle Filière</h5>
            </div>
            <div class="card-body p-4">
                
                <?php if (isset($error) && $error): ?>
                    <div class="alert alert-danger mb-3 font-sans small"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if (isset($success) && $success): ?>
                    <div class="alert alert-success mb-3 font-sans small"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <form action="index.php?route=admin-filieres" method="POST">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label for="departement_id" class="form-label text-muted small fw-bold">Département parent <span class="text-danger">*</span></label>
                        <select class="form-select" id="departement_id" name="departement_id" required>
                            <option value="">-- Sélectionner --</option>
                            <?php foreach ($departements as $d): ?>
                                <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nom" class="form-label text-muted small fw-bold">Nom de la Filière <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nom" name="nom" placeholder="Ex: Génie Logiciel (GL)" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success rounded-pill">
                            <i class="fa-solid fa-save me-1"></i> Créer la filière
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Liste de toutes les Filières -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-upl text-white py-3 border-0 rounded-top-4">
                <h5 class="mb-0 fw-bold"><i class="fa-solid fa-code-fork me-1"></i> Liste des Filières configurées</h5>
            </div>
            <div class="card-body p-4">
                
                <?php if (empty($filieres)): ?>
                    <div class="text-center py-5">
                        <h5 class="text-muted">Aucune filière configurée pour l'instant.</h5>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Filière / Option</th>
                                    <th>Département</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($filieres as $f): ?>
                                    <tr>
                                        <td><strong class="text-dark"><?= htmlspecialchars($f['nom']) ?></strong></td>
                                        <td>
                                            <span class="badge bg-secondary text-uppercase"><?= htmlspecialchars($f['departement_nom']) ?></span>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $f['id'] ?>" title="Modifier Nom">
                                                <i class="fa-solid fa-pencil"></i>
                                            </button>
                                            <a href="index.php?route=admin-filieres&delete_id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Attention !Supprimer cette filière supprimera toutes ses promotions et fichiers liés. Confirmer ?');" title="Supprimer">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <!-- Modal d'édition de la Filière -->
                                    <div class="modal fade" id="editModal<?= $f['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $f['id'] ?>" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editModalLabel<?= $f['id'] ?>">Modifier la filière</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="index.php?route=admin-filieres" method="POST">
                                                    <input type="hidden" name="action" value="edit">
                                                    <input type="hidden" name="id" value="<?= $f['id'] ?>">
                                                    <div class="modal-body">
                                                        
                                                        <div class="mb-3">
                                                            <label for="dept<?= $f['id'] ?>" class="form-label">Département d'affectation</label>
                                                            <select class="form-select" id="dept<?= $f['id'] ?>" name="departement_id" required>
                                                                <?php foreach ($departements as $d): ?>
                                                                    <option value="<?= $d['id'] ?>" <?= $f['departement_id'] == $d['id'] ? 'selected' : '' ?>><?= htmlspecialchars($d['nom']) ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="nom<?= $f['id'] ?>" class="form-label">Nom de la Filière</label>
                                                            <input type="text" class="form-control" id="nom<?= $f['id'] ?>" name="nom" value="<?= htmlspecialchars($f['nom']) ?>" required>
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
