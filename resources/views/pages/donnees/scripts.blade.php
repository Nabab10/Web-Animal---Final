<script>
    (function ($) {
        $(document).ready(function () {
            let xhr = null;
            let searchTimeout = null;
            const $input = $('input[name="search"]');
            const $dataContainer = $('#performances_datapart');
            const $paginationContainer = $('#pagination-container');

            function fetchData(search = '', url = '{{ route("pages.performances.index") }}') {
                if (xhr) xhr.abort();
                xhr = $.ajax({
                    url: url,
                    method: 'GET',
                    dataType: 'json',
                    data: { search: search },
                    beforeSend: function () {
                        $dataContainer.html('<div class="text-center p-5"><i class="spinner-border spinner-border-sm"></i> Chargement...</div>');
                    },
                    success: function (res) {
                        $dataContainer.html(res.datapart);
                        $paginationContainer.html(res.pagination);
                    },
                    error: function () {
                        $dataContainer.html('<div class="text-center p-5 text-danger">Erreur lors de la recherche.</div>');
                    }
                });
            }

            $input.on('input', function () {
                const val = $(this).val().trim();
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => fetchData(val.length < 2 ? '' : val), 300);
            });

            $(document).on('click', '#pagination-container .pagination a', function (e) {
                e.preventDefault();
                const url = $(this).attr('href');
                if (!url) return;
                const searchVal = $input.val().trim();
                fetchData(searchVal.length < 2 ? '' : searchVal, url);
            });

        });
    })(jQuery);
</script>