<script>
(function($){
    'use strict';

    $(document).ready(function(){
        let xhr = null;
        let searchTimeout = null;

        const $input = $('#searchInput');
        const $dataContainer = $('#datapart-container');
        const $paginationContainer = $('#pagination-container');
        const $form = $('#searchForm');

        if (!$input.length || !$dataContainer.length) return;

        // Fonction AJAX pour récupérer les données
        function fetchData(search = '', url = '{{ route("home") }}') {
            if (xhr) xhr.abort();

            xhr = $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                data: { search: search },
                beforeSend: function(){
                    $dataContainer.html('<div class="text-center p-5"><i class="spinner-border spinner-border-sm"></i> Chargement...</div>');
                },
                success: function(res){
                    $dataContainer.html(res.datapart || '<div class="text-center p-5 text-muted">Aucune ferme trouvée.</div>');
                    $paginationContainer.html(res.pagination || '');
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
            // 0 ou 1 caractère → afficher toutes les fermes
            else {
                searchTimeout = setTimeout(() => fetchData(''), 300);
            }
        });

        // Empêche le submit et Enter
        $form.on('submit', function(e){ e.preventDefault(); });
        $input.on('keydown', function(e){ if(e.key === 'Enter') e.preventDefault(); });

        // Pagination AJAX
        $(document).on('click', '#pagination-container .pagination a', function(e){
            e.preventDefault();
            const url = $(this).attr('href');
            if (!url) return;

            const searchVal = $input.val().trim();

            // Si la recherche a 0 ou 1 caractère → envoyer search vide
            if (searchVal.length < 2) {
                fetchData('', url);
            } else {
                fetchData(searchVal, url);
            }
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
