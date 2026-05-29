<?php require_once __DIR__ . '/components/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php?route=dashboard">Tableau de bord</a></li>
                <li class="breadcrumb-item active" aria-current="page">Modification du Document</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row justify-content-center mb-5">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-warning text-dark py-3 border-0 rounded-top-4 d-flex align-items-center">
                <i class="fa-solid fa-pen-to-square fs-4 me-2"></i>
                <h5 class="mb-0 fw-bold">Modifier les détails de la ressource</h5>
            </div>
            <div class="card-body p-4 p-md-5">

                <?php if (isset($_SESSION['flash_error'])): ?>
                    <div class="alert alert-danger rounded-3 mb-4" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2 fs-5 align-middle"></i>
                        <span><?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?></span>
                    </div>
                <?php endif; ?>

                <form action="index.php?route=edit-pdf&id=<?= $fichier['id'] ?>" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label for="titre" class="form-label text-muted small fw-bold">Titre du document/cours <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="titre" name="titre" value="<?= htmlspecialchars($fichier['titre']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label text-muted small fw-bold">Description abrégée</label>
                        <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($fichier['description']) ?></textarea>
                    </div>

                    <h6 class="text-secondary border-bottom pb-1 mt-4 mb-3 small fw-bold text-uppercase"><i class="fa-solid fa-bullseye me-1"></i> Ciblage de la Publication (Actuel : <?= htmlspecialchars($fichier['promotion_nom']) ?>)</h6>

                    <div class="row g-3">
                        <div class="col-md-12 mb-3">
                            <label for="departement_id" class="form-label text-muted small fw-bold">Département cible <span class="text-danger">*</span></label>
                            <select class="form-select" id="departement_id" name="departement_id" required>
                                <option value="">-- Choisir un département --</option>
                                <?php foreach ($departements as $dept): ?>
                                    <option value="<?= $dept['id'] ?>" <?= $fichier['departement_id'] == $dept['id'] ? 'selected' : '' ?>><?= htmlspecialchars($dept['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="filiere_id" class="form-label text-muted small fw-bold">Filière cible <span class="text-danger">*</span></label>
                            <!-- Note : en éditant, on autorise l'AJAX de se déclencher ou on initialise par défaut -->
                            <select class="form-select" id="filiere_id" name="filiere_id" required>
                                <option value="<?= $fichier['filiere_id'] ?>"><?= htmlspecialchars($fichier['filiere_nom']) ?></option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="promotion_id" class="form-label text-muted small fw-bold">Promotion ciblée <span class="text-danger">*</span></label>
                            <select class="form-select" id="promotion_id" name="promotion_id" required>
                                <option value="<?= $fichier['promotion_id'] ?>"><?= htmlspecialchars($fichier['promotion_nom']) ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-text text-muted mb-4 small">Pour modifier la filière ou la promotion, choisissez un nouveau Département ci-dessus pour recalculer les listes.</div>

                    <h6 class="text-secondary border-bottom pb-1 mt-3 mb-3 small fw-bold text-uppercase"><i class="fa-solid fa-paperclip me-1"></i> Remplacer le fichier PDF (Facultatif)</h6>

                    <div class="mb-4">
                        <p class="small text-secondary mb-2">Fichier actuellement lié : <strong class="text-dark"><i class="fa-solid fa-file-pdf text-danger me-1"></i> <?= htmlspecialchars($fichier['fichier_pdf']) ?></strong></p>
                        <label for="pdf_file" class="form-label text-muted small fw-bold">Nouveau fichier PDF (Remplace l'existant)</label>
                        <input class="form-control" type="file" id="pdf_file" name="pdf_file" accept=".pdf">
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-5">
                        <a href="index.php?route=dashboard" class="btn btn-outline-secondary rounded-pill px-4">Annuler</a>
                        <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold">
                            <i class="fa-solid fa-check me-1"></i> Enregistrer modifications
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/components/footer.php'; ?>
