<?php require_once __DIR__ . '/components/header.php'; ?>

<div class="row justify-content-center my-5">
    <div class="col-md-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header card-header-upl text-center py-4 rounded-top-4">
                <i class="fa-solid fa-graduation-cap text-warning fs-1 mb-2"></i>
                <h3 class="card-title mb-0 fw-bold">Espace de Connexion</h3>
                <span class="text-white-50">Portail Académique UPL</span>
            </div>
            <div class="card-body p-4 p-md-5">
                
                <?php if (isset($error) && $error): ?>
                    <div class="alert alert-danger d-flex align-items-center mb-4 rounded-3" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2 fs-5"></i>
                        <div><?= htmlspecialchars($error) ?></div>
                    </div>
                <?php endif; ?>

                <form action="index.php?route=login" method="POST">
                    <div class="mb-4">
                        <label for="identifier" class="form-label text-muted small fw-bold text-uppercase">Email ou Matricule d'Étudiant</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-user text-muted"></i></span>
                            <input type="text" class="form-control border-start-0 ps-0" id="identifier" name="identifier" placeholder="etudiant@upl.edu ou 22GL102" required autofocus>
                        </div>
                        <div class="form-text text-muted" style="font-size: 11px;">Les étudiants peuvent se connecter par matricule. Les professeurs et administrateurs utilisent leur adresse email.</div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label text-muted small fw-bold text-uppercase">Mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
                            <input type="password" class="form-control border-start-0 ps-0" id="password" name="password" placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mb-4">
                        <button type="submit" class="btn btn-upl btn-lg rounded-pill shadow-sm">
                            <i class="fa-solid fa-right-to-bracket me-2"></i> Se connecter
                        </button>
                    </div>
                </form>

                <hr class="text-muted">

                <div class="text-center mt-3">
                    <p class="text-muted mb-2">Nouveau sur la plateforme ? S'enregistrer :</p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="index.php?route=register-etudiant" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            <i class="fa-solid fa-user-graduate me-1"></i> Étudiant
                        </a>
                        <a href="index.php?route=register-professeur" class="btn btn-sm btn-outline-success rounded-pill px-3">
                            <i class="fa-solid fa-chalkboard-user me-1"></i> Professeur
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/components/footer.php'; ?>
