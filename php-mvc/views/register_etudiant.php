<?php require_once __DIR__ . '/components/header.php'; ?>

<div class="row justify-content-center my-4">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-primary text-white text-center py-4 rounded-top-4 border-bottom border-warning">
                <i class="fa-solid fa-user-graduate fs-1 mb-2"></i>
                <h3 class="card-title mb-0 fw-bold">Inscription Étudiant</h3>
                <span class="text-white-50">Créez votre compte académique UPL</span>
            </div>
            <div class="card-body p-4 p-md-5">

                <?php if (isset($error) && $error): ?>
                    <div class="alert alert-danger d-flex align-items-center mb-4 rounded-3" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2 fs-5"></i>
                        <div><?= htmlspecialchars($error) ?></div>
                    </div>
                <?php endif; ?>

                <?php if (isset($success) && $success): ?>
                    <div class="alert alert-success d-flex align-items-center mb-4 rounded-3" role="alert">
                        <i class="fa-solid fa-circle-check me-2 fs-5"></i>
                        <div>
                            <?= htmlspecialchars($success) ?>
                            <br><a href="index.php?route=login" class="alert-link fw-bold">Cliquez ici pour vous connecter</a>.
                        </div>
                    </div>
                <?php endif; ?>

                <form action="index.php?route=register-etudiant" method="POST">
                    
                    <h5 class="text-primary mb-3 border-bottom pb-2"><i class="fa-solid fa-user-tag me-1"></i> Identité Civile</h5>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="nom" class="form-label text-muted small fw-bold">Nom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nom" name="nom" placeholder="Ex: MBUYI" required value="<?= isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="postnom" class="form-label text-muted small fw-bold">Postnom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="postnom" name="postnom" placeholder="Ex: TSHILOMBO" required value="<?= isset($_POST['postnom']) ? htmlspecialchars($_POST['postnom']) : '' ?>">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="prenom" class="form-label text-muted small fw-bold">Prénom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="prenom" name="prenom" placeholder="Ex: Félix" required value="<?= isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="matricule" class="form-label text-muted small fw-bold">Matricule d'Étudiant <span class="text-danger">*</span></label>
                            <input type="text" class="form-control text-uppercase" id="matricule" name="matricule" placeholder="Ex: 22GL102" required value="<?= isset($_POST['matricule']) ? htmlspecialchars($_POST['matricule']) : '' ?>">
                        </div>
                    </div>

                    <h5 class="text-primary mb-3 border-bottom pb-2"><i class="fa-solid fa-school me-1"></i> Affectation Universitaire</h5>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label text-muted small fw-bold">Adresse Email Académique <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="etudiant@upl.edu" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                    </div>

                    <!-- Département (DROPDOWN PRINCIPAL) -->
                    <div class="mb-3">
                        <label for="departement_id" class="form-label text-muted small fw-bold">Département d'Études <span class="text-danger">*</span></label>
                        <select class="form-select" id="departement_id" name="departement_id" required>
                            <option value="">-- Sélectionner un département --</option>
                            <?php foreach ($departements as $dept): ?>
                                <option value="<?= $dept['id'] ?>" <?= (isset($_POST['departement_id']) && $_POST['departement_id'] == $dept['id']) ? 'selected' : '' ?>><?= htmlspecialchars($dept['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Filière (DROPDOWN DEPENDANT DU DEPARTEMENT) -->
                    <div class="mb-3">
                        <label for="filiere_id" class="form-label text-muted small fw-bold">Filière / Option <span class="text-danger">*</span></label>
                        <select class="form-select" id="filiere_id" name="filiere_id" required disabled>
                            <option value="">-- Sélectionner une filière --</option>
                        </select>
                    </div>

                    <!-- Promotion (DROPDOWN DEPENDANT DE LA FILIERE) -->
                    <div class="mb-4">
                        <label for="promotion_id" class="form-label text-muted small fw-bold">Promotion courante <span class="text-danger">*</span></label>
                        <select class="form-select" id="promotion_id" name="promotion_id" required disabled>
                            <option value="">-- Sélectionner une promotion --</option>
                        </select>
                    </div>

                    <h5 class="text-primary mb-3 border-bottom pb-2"><i class="fa-solid fa-lock me-1"></i> Sécurité du pourfendeur</h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="mot_de_passe" class="form-label text-muted small fw-bold">Mot de passe <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" placeholder="Au moins 6 caract." required>
                        </div>
                        <div class="col-md-6">
                            <label for="confirm_password" class="form-label text-muted small fw-bold">Confirmer mot de passe <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Saisir à nouveau" required>
                        </div>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-sm">
                            <i class="fa-solid fa-user-check me-2"></i> Valider mon inscription
                        </button>
                    </div>

                    <div class="text-center mt-3">
                        <span class="text-muted">Déjà détenteur d'un compte ?</span> <a href="index.php?route=login" class="text-decoration-none fw-bold">Se connecter d'ici</a>.
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/components/footer.php'; ?>
