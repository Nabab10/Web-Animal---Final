<script>
    (function ($) {
        'use strict';
        $(document).ready(function () {
            let xhr = null;
            let searchTimeout = null;

            const $input = $('#bovinsearchInput');
            const $dataContainer = $('#bovins-datapart-container');
            const $form = $('#bovinsearchForm');

            if (!$input.length || !$dataContainer.length) return;
            function fetchData(search = '') {
                if (xhr) xhr.abort();
                const url = '{{ route("fermes.show", $ferme->numero_identification) }}';

                xhr = $.ajax({
                    url: url,
                    method: 'GET',
                    dataType: 'json',
                    data: { search: search },
                    beforeSend: function () {
                        $dataContainer.html('<div class="text-center p-5"><i class="spinner-border spinner-border-sm"></i> Chargement...</div>');
                    },
                    success: function (res) {
                        $dataContainer.html(res.datapart || '<div class="text-center p-5 text-muted">Aucun bovin trouvé.</div>');
                        if (typeof KTMenu !== 'undefined') {
                            KTMenu.createInstances();
                        }
                    },
                    error: function () {
                        $dataContainer.html('<div class="text-center p-5 text-danger">Erreur lors de la recherche. Veuillez réessayer.</div>');
                    }
                });
            }
            $input.on('input', function () {
                const val = $(this).val().trim();
                clearTimeout(searchTimeout);
                if (val.length >= 2) {
                    searchTimeout = setTimeout(() => fetchData(val), 300);
                }
                else {
                    searchTimeout = setTimeout(() => fetchData(''), 300);
                }
            });

            $form.on('submit', function (e) { e.preventDefault(); });
            $input.on('keydown', function (e) { if (e.key === 'Enter') e.preventDefault(); });


            $(document).on('click', '#bovins-datapart-container .pagination a', function (e) {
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
                    beforeSend: function () {
                        $dataContainer.html('<div class="text-center p-5"><i class="spinner-border spinner-border-sm"></i> Chargement...</div>');
                    },
                    success: function (res) {
                        $dataContainer.html(res.datapart || '<div class="text-center p-5 text-muted">Aucun bovin trouvé.</div>');
                        // Réinitialiser les menus Keenthemes après le chargement AJAX
                        if (typeof KTMenu !== 'undefined') {
                            KTMenu.createInstances();
                        }
                    },
                    error: function () {
                        $dataContainer.html('<div class="text-center p-5 text-danger">Erreur lors de la recherche. Veuillez réessayer.</div>');
                    }
                });
            });
            const urlParams = new URLSearchParams(window.location.search);
            const initialSearch = urlParams.get('search');
            if (initialSearch) {
                $input.val(initialSearch);
                if (initialSearch.length >= 2) fetchData(initialSearch);
                else fetchData('');
            }
        });
    })(jQuery);

   //Suppression
   $(document).on('submit', 'form[action*="fermes.destroy"]', function (e) {
    e.preventDefault();

    const form = $(this);
    const url = form.attr('action');
    const modal = form.closest('.modal');
    const $btn = form.find('button[type="submit"]');

    $.ajax({
        url: url,
        method: 'POST',
        data: form.serialize(),

        beforeSend: function () {
            $btn.attr('data-kt-indicator', 'on');
            $btn.prop('disabled', true);
        },

        success: function () {
            modal.modal('hide');

            const searchVal = $('#bovinsearchInput').val().trim();
            if (typeof fetchData === 'function') {
                fetchData(searchVal.length >= 2 ? searchVal : '');
            }
        },

        error: function () {
            alert("Erreur lors de la suppression");
        },

        complete: function () {
            $btn.removeAttr('data-kt-indicator');
            $btn.prop('disabled', false);
        }
    });
});


</script>
