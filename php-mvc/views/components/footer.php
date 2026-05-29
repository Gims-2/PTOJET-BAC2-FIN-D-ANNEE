    </div>
</main>

<footer class="footer mt-auto py-3 bg-dark text-white shadow-lg border-top border-secondary">
    <div class="container text-center">
        <span class="text-white-50 small">&copy; <?= date('Y') ?> - Plateforme de Ressources Académiques UPL (Université Protestante de Lubumbashi - Uele). Tous droits réservés.</span>
    </div>
</footer>

<!-- JS CDN dependencies (jQuery, Bootstrap 5 Bundle) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script d'automatisation des dropdowns dépendants (AJAX) -->
<script>
$(document).ready(function() {
    
    // Détecter les changements sur le sélecteur département (pour Inscription & Upload)
    $('#departement_id').on('change', function() {
        var deptId = $(this).val();
        var $filiereSelect = $('#filiere_id');
        var $promoSelect = $('#promotion_id');

        // Reset
        $filiereSelect.html('<option value="">-- Sélectionner une filière --</option>').prop('disabled', true);
        $promoSelect.html('<option value="">-- Sélectionner une promotion --</option>').prop('disabled', true);

        if (deptId) {
            $.ajax({
                url: 'index.php?route=api-filieres&departement_id=' + deptId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data && data.length > 0) {
                        $filiereSelect.prop('disabled', false);
                        $.each(data, function(index, filiere) {
                            $filiereSelect.append('<option value="' + filiere.id + '">' + filiere.nom + '</option>');
                        });
                    }
                },
                error: function() {
                    console.error("Impossible de récupérer les filières pour le département " + deptId);
                }
            });
        }
    });

    // Détecter les changements de filière
    $('#filiere_id').on('change', function() {
        var filiereId = $(this).val();
        var $promoSelect = $('#promotion_id');

        // Reset
        $promoSelect.html('<option value="">-- Sélectionner une promotion --</option>').prop('disabled', true);

        if (filiereId) {
            $.ajax({
                url: 'index.php?route=api-promotions&filiere_id=' + filiereId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data && data.length > 0) {
                        $promoSelect.prop('disabled', false);
                        $.each(data, function(index, promo) {
                            $promoSelect.append('<option value="' + promo.id + '">' + promo.nom + '</option>');
                        });
                    }
                },
                error: function() {
                    console.error("Impossible de charger les promotions.");
                }
            });
        }
    });
});
</script>
</body>
</html>
