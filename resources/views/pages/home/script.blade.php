<script>
    $(document).ready(function () {
        let xhr = null;
        let timeout = null;
        const $input = $('#searchInput');
        const $container = $('#datapart-container');
        const $pagination = $('#pagination-container');
        const baseUrl = '{{ route("home") }}';

        if (!$input.length || !$container.length) return;
        function loadData(search = '', url = baseUrl) {
            if (xhr) xhr.abort();
            xhr = $.ajax({
                url: url,
                method: 'GET',
                data: { search },
                dataType: 'json',
                beforeSend: function () {
                    $container.html('<div class="text-center p-4">Chargement...</div>');
                },
                success: function (res) {
                    $container.html(res.datapart || 'Aucune donnée');
                    $pagination.html(res.pagination || '');
                },
                error: function () {
                    $container.html('<div class="text-danger p-4">Erreur de chargement</div>');
                }
            });
        }

        $input.on('input', function () {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                const value = $(this).val().trim();
                if (value.length >= 2) {
                    loadData(value);
                } else {
                    loadData('');
                }
            }, 300);
        });
        $(document).on('click', '#pagination-container a', function (e) {
            e.preventDefault();
            const url = $(this).attr('href');
            if (!url) return;
            const value = $input.val().trim();
            loadData(value.length >= 2 ? value : '', url);
        });
        $input.on('keydown', function (e) {
            if (e.key === 'Enter') e.preventDefault();
        });

    });


    // EXPORT FERME
    $(document).on('submit', '#exportFermesForm', function (e) {
        e.preventDefault();
        const form = $(this);
        const url = form.attr('action');
        const searchValue = $('#searchInput').val() ? $('#searchInput').val().trim() : '';
        $('#exportSearch').val(searchValue);
        const formData = new FormData(this);

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            xhrFields: {
                responseType: 'blob'
            },
            beforeSend: function () {
                const btn = $('#export_fermes .btn-primary');

                btn.text('Exportation...');
                btn.prop('disabled', true);
                btn.addClass('disabled');
            },
            success: function (response, status, xhr) {
                let filename = "export";
                const disposition = xhr.getResponseHeader('Content-Disposition');
                if (disposition && disposition.indexOf('filename') !== -1) {
                    filename = disposition
                        .split('filename=')[1]
                        .replace(/"/g, '');
                }

                const blob = new Blob([response], {
                    type: xhr.getResponseHeader('Content-Type')
                });

                const link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = filename;
                document.body.appendChild(link);
                link.click();
                link.remove();

                $('#export_fermes').modal('hide');
            },
            error: function () {
                alert('Erreur lors de l’export');
            },
            complete: function () {
                $('#export_fermes .btn-primary').text('Exporter');
                btn.text('Exporter');
                btn.prop('disabled', false);
                btn.removeClass('disabled');
            }
        });
    });

</script>