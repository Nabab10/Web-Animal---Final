<script>
(function($) {
    'use strict';

    $(document).ready(function () {
        let searchTimeout;
        const $searchInput = $('#searchInput');
        const $datapartContainer = $('#datapart-container');
        const $paginationContainer = $('#pagination-container');
        const $searchForm = $('#searchForm');

        if (!$searchInput.length || !$datapartContainer.length) return;

        // Recherche initiale si paramètre dans l'URL
        const urlParams = new URLSearchParams(window.location.search);
        const initialSearch = urlParams.get('search');
        if (initialSearch) {
            $searchInput.val(initialSearch);
            performSearch(initialSearch);
        }

        $searchInput.on('input', function () {
            const searchValue = $(this).val().trim();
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
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                beforeSend: function () {
                    $datapartContainer.html('<div class="text-center p-5"><i class="spinner-border spinner-border-sm"></i> Recherche en cours...</div>');
                },
                success: function (response) {
                    if (response.datapart !== undefined) {
                        $datapartContainer.html(response.datapart);
                        $paginationContainer.find('.col-sm-12.col-md-7').html(response.pagination || '');
                    } else {
                        $datapartContainer.html('<div class="text-center text-danger p-5">Erreur: format de réponse invalide.</div>');
                    }
                },
                error: function () {
                    $datapartContainer.html('<div class="text-center text-danger p-5">Erreur lors de la recherche. Veuillez réessayer.</div>');
                }
            });
        }

        $searchForm.on('submit', function (e) {
            e.preventDefault();
            performSearch($searchInput.val().trim());
            return false;
        });

        $(document).on('click', '#pagination-container .pagination a', function (e) {
            e.preventDefault();
            const url = $(this).attr('href');
            if (!url || url === '#') return false;

            const urlObj = new URL(url, window.location.origin);
            const searchParam = urlObj.searchParams.get('search') || $searchInput.val().trim();

            $.ajax({
                url: url,
                method: 'GET',
                data: { search: searchParam },
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                beforeSend: function () {
                    $datapartContainer.html('<div class="text-center p-5"><i class="spinner-border spinner-border-sm"></i> Chargement...</div>');
                },
                success: function (response) {
                    if (response.datapart !== undefined) {
                        $datapartContainer.html(response.datapart);
                        $paginationContainer.find('.col-sm-12.col-md-7').html(response.pagination || '');
                    }
                    $('html, body').animate({ scrollTop: $datapartContainer.offset().top - 100 }, 300);
                },
                error: function () {
                    $datapartContainer.html('<div class="text-center text-danger p-5">Erreur lors du chargement. Veuillez réessayer.</div>');
                }
            });
            return false;
        });
    });
})(jQuery);
</script>
