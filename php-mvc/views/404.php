<?php require_once __DIR__ . '/components/header.php'; ?>

<div class="row justify-content-center my-5">
    <div class="col-md-6 text-center py-5">
        <i class="fa-solid fa-triangle-exclamation text-warning" style="font-size: 6rem;"></i>
        <h1 class="display-4 fw-bold text-dark mt-4">Erreur 404</h1>
        <h4 class="text-secondary mb-4">Page introuvable ou inexistante</h4>
        <p class="text-muted mb-4">La ressource ou l'action académique demandée n'existe pas ou a été déplacée par la direction.</p>
        <a href="index.php?route=dashboard" class="btn btn-primary rounded-pill btn-lg px-4 shadow-sm">
            <i class="fa-solid fa-house me-1"></i> Retour au Tableau de Bord
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/components/footer.php'; ?>
