<script>
(function ($) {
    'use strict';

    $(document).ready(function () {

        let searchTimeout;

        function loadLogs(url = "{{ route('pages.logs.index') }}") {
            $.ajax({
                url: url,
                method: 'GET',
                data: {
                    search: $('#logSearchInput').val(),
                    filter: $('#logFilter').val()
                },
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                beforeSend: function () {
                    $('#datapart-container').html(
                        '<div class="text-center p-5"><i class="spinner-border spinner-border-sm"></i> Chargement...</div>'
                    );
                },
                success: function (response) {
                    $('#datapart-container').html(response.datapart);
                    $('#pagination-container').html(response.pagination);
                },
                error: function () {
                    $('#datapart-container').html(
                        '<div class="text-center text-danger p-5">Erreur de chargement</div>'
                    );
                }
            });
        }

        // Recherche
        $('#logSearchInput').on('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(loadLogs, 500);
        });

        // Filtre
        $('#logFilterForm').on('submit', function (e) {
            e.preventDefault();
            loadLogs();
        });

        // Pagination AJAX
        $(document).on('click', '#pagination-container a', function (e) {
            e.preventDefault();
            loadLogs($(this).attr('href'));
        });

    });

})(jQuery);
</script>
