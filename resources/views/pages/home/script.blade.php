<script>
    // Vérifier que jQuery est chargé avant d'exécuter le script
    (function($) {
        'use strict';
        
        $(document).ready(function () {
            console.log('script loaded - jQuery version:', $.fn.jquery);
            let searchTimeout;
            const $searchInput = $('#searchInput');
            const $datapartContainer = $('#datapart-container');
            const $paginationContainer = $('#pagination-container');
            const $searchForm = $('#searchForm');
            
            // Vérifier que les éléments existent
            if (!$searchInput.length || !$datapartContainer.length) {
                console.error('Éléments DOM non trouvés. Vérifiez les IDs: #searchInput, #datapart-container');
                return;
            }

   
        const urlParams = new URLSearchParams(window.location.search);
        const initialSearch = urlParams.get('search');
        if (initialSearch) {
            $searchInput.val(initialSearch);
            performSearch(initialSearch);
        }
    
        $searchInput.on('input', function () {
            const searchValue = $(this).val().trim();

            // Annuler le timeout précédent
            clearTimeout(searchTimeout);

        
            searchTimeout = setTimeout(function () {
                performSearch(searchValue);
            }, searchValue === '' ? 100 : 500); 
        });
       
        function performSearch(search) {
            $.ajax({
                url: '{{ route("home") }}',
                method: 'GET',
                data: { search: search },
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                beforeSend: function () {
                    $datapartContainer.html('<div class="text-center p-5"><i class="spinner-border spinner-border-sm"></i> Recherche en cours...</div>');
                },
                success: function (response) {
                
                    if (typeof response === 'object' && response.datapart !== undefined) {
                        $datapartContainer.html(response.datapart);
                        if (response.pagination) {
                            $paginationContainer.find('.col-sm-12.col-md-7').html(response.pagination);
                        } else {
                            $paginationContainer.find('.col-sm-12.col-md-7').html('');
                        }
                    } else {
                        console.error('Réponse AJAX invalide:', response);
                        $datapartContainer.html('<div class="text-center text-danger p-5">Erreur: format de réponse invalide.</div>');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Erreur lors de la recherche:', error);
                    $datapartContainer.html('<div class="text-center text-danger p-5">Erreur lors de la recherche. Veuillez réessayer.</div>');
                }
            });
        }

     
        $searchForm.on('submit', function (e) {
            e.preventDefault();
            const searchValue = $searchInput.val().trim();
            performSearch(searchValue);
            return false;
        });

     
        $(document).on('click', '#pagination-container .pagination a', function (e) {
            e.preventDefault();
            const url = $(this).attr('href');
            if (url && url !== '#') {
                const urlObj = new URL(url, window.location.origin);
                const searchParam = urlObj.searchParams.get('search') || $searchInput.val().trim();
            
                $.ajax({
                    url: url,
                    method: 'GET',
                    data: { search: searchParam },
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    beforeSend: function () {
                        $datapartContainer.html('<div class="text-center p-5"><i class="spinner-border spinner-border-sm"></i> Chargement...</div>');
                    },
                    success: function (response) {
                        if (typeof response === 'object' && response.datapart !== undefined) {
                            $datapartContainer.html(response.datapart);
                            if (response.pagination) {
                                $paginationContainer.find('.col-sm-12.col-md-7').html(response.pagination);
                            }
                        }
                     
                        $('html, body').animate({ scrollTop: $datapartContainer.offset().top - 100 }, 300);
                    },
                    error: function (xhr, status, error) {
                        console.error('Erreur lors du chargement de la page:', error);
                        $datapartContainer.html('<div class="text-center text-danger p-5">Erreur lors du chargement. Veuillez réessayer.</div>');
                    }
                });
            }
            return false;
        });
        });
    })(jQuery);
</script>