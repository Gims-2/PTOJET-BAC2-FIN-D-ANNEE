<?php require_once __DIR__ . '/components/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-white border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h2 class="mb-1 text-upl fw-bold">Espace Étudiant UPL</h2>
                    <p class="text-muted mb-0">Bienvenue, <strong><?= htmlspecialchars($student['prenom'] . ' ' . $student['nom']) ?></strong>. Vous consultez vos ressources académiques.</p>
                </div>
                <!-- Badge Affectation Étudiant -->
                <div class="bg-light border rounded-4 px-4 py-3 d-flex align-items-center">
                    <i class="fa-solid fa-graduation-cap text-primary fs-3 me-3"></i>
                    <div>
                        <div class="text-muted text-xs mb-0 small fw-bold text-uppercase">Classe Académique</div>
                        <span class="badge bg-primary fs-6"><?= htmlspecialchars($student['promotion_nom']) ?></span>
                        <div class="small text-muted mt-1"><?= htmlspecialchars($student['departement_nom'] . ' / ' . $student['filiere_nom']) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-5">
    <div class="col-12">
        <h4 class="mb-4 text-secondary d-flex align-items-center fw-bold">
            <i class="fa-solid fa-folder-open text-warning me-2 fs-4"></i> Cours et Documents disponibles pour vous
        </h4>

        <?php if (empty($fichiers)): ?>
            <div class="text-center py-5 bg-white shadow-sm rounded-4 border">
                <i class="fa-regular fa-folder-closed text-muted" style="font-size: 5rem;"></i>
                <h5 class="text-muted mt-3">Aucun document n'est pour l'instant partagé avec votre classe.</h5>
                <p class="text-muted-50 small mb-0">Dès qu'un de vos professeurs téléchargera un PDF pour <strong><?= htmlspecialchars($student['promotion_nom']) ?></strong>, il apparaîtra directement ici.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($fichiers as $f): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm rounded-4 hover-shadow" style="transition: transform 0.2s;">
                            <!-- Body -->
                            <div class="card-body p-4 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-danger bg-opacity-10 p-2 rounded-3 me-3">
                                            <i class="fa-solid fa-file-pdf text-danger fs-3"></i>
                                        </div>
                                        <div class="overflow-hidden">
                                            <h5 class="card-title text-truncate mb-0 font-sans fw-bold text-dark" title="<?= htmlspecialchars($f['titre']) ?>"><?= htmlspecialchars($f['titre']) ?></h5>
                                            <small class="text-muted d-block mt-1">
                                                Enseignant : <strong><?= htmlspecialchars($f['prof_prenom'] . ' ' . $f['nom']) ?></strong>
                                            </small>
                                        </div>
                                    </div>
                                    <p class="card-text text-secondary text-xs line-clamp-3 mb-4" style="font-size: 13px; min-height: 55px;">
                                        <?= !empty($f['description']) ? htmlspecialchars($f['description']) : 'Aucune description disponible pour ce cours.' ?>
                                    </p>
                                </div>

                                <div class="border-top pt-3 text-muted" style="font-size: 11px;">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span><i class="fa-regular fa-clock me-1"></i> <?= date('d/m/Y à H:i', strtotime($f['created_at'])) ?></span>
                                        <span class="badge bg-secondary opacity-75"><?= htmlspecialchars($f['promotion_nom']) ?></span>
                                    </div>
                                    
                                    <!-- Options interactives -->
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                                        <a href="index.php?route=view-pdf&id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-upl rounded-pill px-3" target="_blank">
                                            <i class="fa-solid fa-eye me-1"></i> Lire en ligne
                                        </a>
                                        <a href="index.php?route=download-pdf&id=<?= $f['id'] ?>" class="btn btn-sm btn-upl rounded-pill px-3">
                                            <i class="fa-solid fa-download me-1"></i> Télécharger
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/components/footer.php'; ?>
