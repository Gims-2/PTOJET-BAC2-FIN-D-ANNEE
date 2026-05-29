<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($fichier['titre']) ?> - Visualiseur UPL PDF</title>
    <!-- Core Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    
    <style>
        body, html {
            height: 100%;
            margin: 0;
            background-color: #525659;
            font-family: 'Segoe UI', system-ui, sans-serif;
            overflow: hidden;
        }
        .viewer-navbar {
            background-color: #1b3d6c;
            border-bottom: 3px solid #c5a059;
            color: white;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
            z-index: 1000;
        }
        #pdf-container {
            height: calc(100% - 60px);
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 10px;
        }
        .pdf-page-canvas {
            background-color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            margin-bottom: 25px;
            max-width: 100%;
            border-radius: 4px;
        }
        .loading-spinner {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: white;
        }
    </style>
</head>
<body>

    <!-- Barre de Contrôle du Visualiseur -->
    <div class="viewer-navbar shadow-sm">
        <div class="d-flex align-items-center overflow-hidden">
            <a href="index.php?route=dashboard" class="btn btn-sm btn-outline-light me-3 rounded-circle" title="Retour au tableau de bord">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div class="text-truncate" style="max-width: 350px;">
                <h6 class="mb-0 fw-bold"><?= htmlspecialchars($fichier['titre']) ?></h6>
                <small class="text-warning text-xs opacity-75 d-block" style="font-size: 11px;">Enseignant: PR. <?= htmlspecialchars($fichier['prof_prenom'] . ' ' . $fichier['prof_nom']) ?></small>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <!-- Zoom controls (facultatif) -->
            <button id="zoom-out" class="btn btn-xs btn-outline-light btn-sm rounded-circle" title="Zoomer arrière"><i class="fa-solid fa-magnifying-glass-minus"></i></button>
            <span id="scale-badge" class="badge bg-light text-dark px-2">100%</span>
            <button id="zoom-in" class="btn btn-xs btn-outline-light btn-sm rounded-circle" title="Zoomer avant"><i class="fa-solid fa-magnifying-glass-plus"></i></button>
            
            <span class="border-end border-light mx-2" style="height: 20px;"></span>

            <a href="<?= $pdf_url ?>" class="btn btn-warning btn-sm rounded-pill fw-bold px-3">
                <i class="fa-solid fa-download me-1"></i> Télécharger
            </a>
        </div>
    </div>

    <!-- Spinner de Chargement -->
    <div id="loader" class="loading-spinner">
        <div class="spinner-border text-warning mb-2" role="status" style="width: 3rem; height: 3rem;"></div>
        <h5 class="fw-bold text-white">Rendu du cours en cours...</h5>
        <p class="text-white-50 small">Préparation des pages PDF.js</p>
    </div>

    <!-- Container scollable pour les pages PDF rendu en Canvas -->
    <div id="pdf-container"></div>

    <!-- Charger PDF.js depuis CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>
    <script>
        // Configurer l'URL du document PDF servi sécurisé par PHP
        const pdfUrl = "<?= $pdf_url ?>";

        // Définir le Worker PDF.js indispensable
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.worker.min.js';

        let pdfDoc = null;
        let scale = 1.2; // Echelle d'affichage initiale
        const container = document.getElementById('pdf-container');
        const loader = document.getElementById('loader');

        // Charger le document PDF
        pdfjsLib.getDocument(pdfUrl).promise.then(function(pdfDoc_) {
            pdfDoc = pdfDoc_;
            loader.style.display = 'none'; // Masquer spinner
            
            // Rendre toutes les pages en cascade pour autoriser le scroll vertical naturel
            renderAllPages();
        }).catch(function(error) {
            console.error("Erreur lors du décodage du PDF par PDF.js: ", error);
            loader.innerHTML = `
                <i class="fa-solid fa-circle-exclamation text-danger fs-1 mb-3"></i>
                <h5 class="text-white fw-bold">Impossible de lire le document PDF</h5>
                <p class="text-white-50 small">${error.message}</p>
                <a href="index.php?route=dashboard" class="btn btn-warning btn-sm mt-3">Retour au Dashboard</a>
            `;
        });

        // Fonction pour rendre l'intégralité des pages du document
        function renderAllPages() {
            container.innerHTML = ''; // Clear container
            
            for (let num = 1; num <= pdfDoc.numPages; num++) {
                // Créer un wrapper et un élément Canvas pour la page
                const canvas = document.createElement('canvas');
                canvas.className = 'pdf-page-canvas';
                canvas.id = 'page-' + num;
                container.appendChild(canvas);

                renderPage(num, canvas);
            }
        }

        // Rendre une page spécifique sur son Canvas associé
        function renderPage(pageNum, canvas) {
            pdfDoc.getPage(pageNum).then(function(page) {
                const viewport = page.getViewport({ scale: scale });
                const context = canvas.getContext('2d');
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                const renderContext = {
                    canvasContext: context,
                    viewport: viewport
                };
                
                page.render(renderContext);
            });
        }

        // Gestion du zoom
        document.getElementById('zoom-in').addEventListener('click', () => {
            if (scale >= 3.0) return;
            scale += 0.2;
            document.getElementById('scale-badge').innerText = Math.round(scale * 100) + '%';
            renderAllPages();
        });

        document.getElementById('zoom-out').addEventListener('click', () => {
            if (scale <= 0.6) return;
            scale -= 0.2;
            document.getElementById('scale-badge').innerText = Math.round(scale * 100) + '%';
            renderAllPages();
        });
    </script>
</body>
</html>
