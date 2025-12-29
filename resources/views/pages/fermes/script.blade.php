<script>
(function($){
    'use strict';

    $(document).ready(function(){
        let xhr = null;
        let searchTimeout = null;

        const $input = $('#bovinsearchInput');
        const $dataContainer = $('#bovins-datapart-container');
        const $form = $('#bovinsearchForm');

        if (!$input.length || !$dataContainer.length) return;

        // Fonction AJAX pour récupérer les données
        function fetchData(search = '') {
            if (xhr) xhr.abort();

            const url = '{{ route("fermes.show", $ferme->numero_identification) }}';

            xhr = $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                data: { search: search },
                beforeSend: function(){
                    $dataContainer.html('<div class="text-center p-5"><i class="spinner-border spinner-border-sm"></i> Chargement...</div>');
                },
                success: function(res){
                    $dataContainer.html(res.datapart || '<div class="text-center p-5 text-muted">Aucun bovin trouvé.</div>');
                    // Réinitialiser les menus Keenthemes après le chargement AJAX
                    if (typeof KTMenu !== 'undefined') {
                        KTMenu.createInstances();
                    }
                },
                error: function(){
                    $dataContainer.html('<div class="text-center p-5 text-danger">Erreur lors de la recherche. Veuillez réessayer.</div>');
                }
            });
        }

        // Recherche en temps réel
        $input.on('input', function(){
            const val = $(this).val().trim();
            clearTimeout(searchTimeout);

            // Minimum 2 caractères → recherche filtrée
            if (val.length >= 2) {
                searchTimeout = setTimeout(() => fetchData(val), 300);
            }
            // 0 ou 1 caractère → afficher tous les bovins
            else {
                searchTimeout = setTimeout(() => fetchData(''), 300);
            }
        });

        // Empêche le submit et Enter
        $form.on('submit', function(e){ e.preventDefault(); });
        $input.on('keydown', function(e){ if(e.key === 'Enter') e.preventDefault(); });

        // Pagination AJAX
        $(document).on('click', '#bovins-datapart-container .pagination a', function(e){
            e.preventDefault();
            const url = $(this).attr('href');
            if (!url) return;

            const searchVal = $input.val().trim();

            // Construire l'URL avec le paramètre de recherche
            const urlObj = new URL(url, window.location.origin);
            if (searchVal.length >= 2) {
                urlObj.searchParams.set('search', searchVal);
            } else {
                urlObj.searchParams.delete('search');
            }

            if (xhr) xhr.abort();

            xhr = $.ajax({
                url: urlObj.toString(),
                method: 'GET',
                dataType: 'json',
                beforeSend: function(){
                    $dataContainer.html('<div class="text-center p-5"><i class="spinner-border spinner-border-sm"></i> Chargement...</div>');
                },
                success: function(res){
                    $dataContainer.html(res.datapart || '<div class="text-center p-5 text-muted">Aucun bovin trouvé.</div>');
                    // Réinitialiser les menus Keenthemes après le chargement AJAX
                    if (typeof KTMenu !== 'undefined') {
                        KTMenu.createInstances();
                    }
                },
                error: function(){
                    $dataContainer.html('<div class="text-center p-5 text-danger">Erreur lors de la recherche. Veuillez réessayer.</div>');
                }
            });
        });

        // Recherche initiale si présente dans l'URL
        const urlParams = new URLSearchParams(window.location.search);
        const initialSearch = urlParams.get('search');
        if (initialSearch) {
            $input.val(initialSearch);
            if (initialSearch.length >= 2) fetchData(initialSearch);
            else fetchData('');
        }
    });
})(jQuery);
</script>

