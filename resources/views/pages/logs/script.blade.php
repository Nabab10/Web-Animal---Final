<script>
    
(function ($) {
    'use strict';

    let timeout = null;
    let xhr = null;

    function loadLogs(url = "{{ route('pages.logs.index') }}") {

        if (xhr) xhr.abort();

        xhr = $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json', // 🔴 OBLIGATOIRE
            cache: false,
            data: {
                search: $('#logSearchInput').val(),
                filter: $('#logFilter').val()
            },
            beforeSend: function () {
                $('#datapart-container').html(
                    '<div class="text-center p-5">Chargement...</div>'
                );
            },
            success: function (response) {
                $('#datapart-container').html(response.datapart);
                $('#pagination-container').html(response.pagination);
            },
            error: function (err) {
                if (err.status !== 0) {
                    $('#datapart-container').html(
                        '<div class="text-danger text-center p-5">Erreur</div>'
                    );
                }
            }
        });
    }

    $(document).ready(function () {

        // 🔍 Recherche instantanée
        $('#logSearchInput').on('input', function () {
    clearTimeout(timeout);

    const value = $(this).val().trim();

    // ❌ Moins de 2 caractères → on ne recherche pas
    if (value.length > 0 && value.length < 2) {
        return;
    }

    timeout = setTimeout(loadLogs, 30);
});


        // ⛔ Empêche tout submit
        $('#logSearchForm').on('submit', function (e) {
            e.preventDefault();
        });

        $('#logSearchInput').on('keydown', function (e) {
            if (e.key === 'Enter') e.preventDefault();
        });

        // 🎯 Filtre
        $('#logFilterForm').on('submit', function (e) {
            e.preventDefault();
            loadLogs();
        });

        // 📄 Pagination AJAX
        $(document).on('click', '#pagination-container a', function (e) {
            e.preventDefault();
            loadLogs($(this).attr('href'));
        });

    });

})(jQuery);
</script>
