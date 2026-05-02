<script>
    $(document).ready(function () {
    
        function fetchLogs(page = 1) {
            let search = $('#logSearchInput').val();
            let filter = $('#logFilter').val();
            $.ajax({
                url: "{{ route('pages.logs.index') }}",
                type: "GET",
                data: {
                    search: search,
                    filter: filter,
                    page: page
                },
                beforeSend: function () {
                    $("#datapart-container").html(
                        '<div class="col-12 text-center py-10">' +
                            '<i class="fa fa-spinner fa-spin" style="color: lightgrey; font-size: 4em;"></i>' +
                        '</div>'
                    );
                },
                success: function (data) {
                    $('#datapart-container').html(data);
                },
                error: function () {
                    $('#datapart-container').html(
                        '<div class="text-center text-danger py-5">Erreur de chargement</div>'
                    );
                }
            });
        }
        let timeout = null;
        $('#logSearchInput').on('keyup', function () {
            clearTimeout(timeout);
            timeout = setTimeout(() => fetchLogs(), 500);
        });
      
        $('#logFilterForm').on('submit', function (e) {
            e.preventDefault();
            fetchLogs();
        });
        $(document).on('click', '.pagination a', function (e) {
            e.preventDefault();
            let page = $(this).attr('href').split('page=')[1];
            fetchLogs(page);
        });
    
    });
    </script>