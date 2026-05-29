<?php require_once __DIR__ . '/components/header.php'; ?>

<div class="row justify-content-center my-4">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-success text-white text-center py-4 rounded-top-4 border-bottom border-warning">
                <i class="fa-solid fa-chalkboard-user fs-1 mb-2"></i>
                <h3 class="card-title mb-0 fw-bold">Inscription Enseignant</h3>
                <span class="text-white-50">Espace Professeur UPL</span>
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

                <form action="index.php?route=register-professeur" method="POST">
                    
                    <h5 class="text-success mb-3 border-bottom pb-2"><i class="fa-solid fa-id-card me-1"></i> Identité Enseignante</h5>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="nom" class="form-label text-muted small fw-bold">Nom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nom" name="nom" placeholder="Ex: ILUNGA" required value="<?= isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="postnom" class="form-label text-muted small fw-bold">Postnom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="postnom" name="postnom" placeholder="Ex: MUTEBA" required value="<?= isset($_POST['postnom']) ? htmlspecialchars($_POST['postnom']) : '' ?>">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <label for="prenom" class="form-label text-muted small fw-bold">Prénom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="prenom" name="prenom" placeholder="Ex: Pierre" required value="<?= isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : '' ?>">
                        </div>
                    </div>

                    <h5 class="text-success mb-3 border-bottom pb-2"><i class="fa-solid fa-envelope me-1"></i> Coordonnées de contact</h5>
                    
                    <div class="mb-4">
                        <label for="email" class="form-label text-muted small fw-bold">Adresse Email Personnelle / Professionnelle <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="prof.ilunga@upl.edu" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                        <div class="form-text text-muted" style="font-size: 11px;">Cette adresse email constituera votre identifiant de connexion.</div>
                    </div>

                    <h5 class="text-success mb-3 border-bottom pb-2"><i class="fa-solid fa-key me-1"></i> Protection du Compte</h5>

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
                        <button type="submit" class="btn btn-success btn-lg rounded-pill shadow-sm">
                            <i class="fa-solid fa-clipboard-check me-2"></i> Valider mon inscription
                        </button>
                    </div>

                    <div class="text-center mt-3">
                        <span class="text-muted">Déjà inscrit ?</span> <a href="index.php?route=login" class="text-decoration-none fw-bold text-success">Page de Connexion</a>.
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/components/footer.php'; ?>
