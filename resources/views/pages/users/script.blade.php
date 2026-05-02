<script>
(function ($) {
    'use strict';

    let timeout = null;
    let xhr = null;

    function loadUsers() {

        const search = $('#userSearchInput').val().trim();

        // ❌ Moins de 2 caractères → rien
        if (search.length > 0 && search.length < 2) {
            return;
        }

        if (xhr) xhr.abort();

        xhr = $.ajax({
            url: "{{ route('users.index') }}",
            method: "GET",
            dataType: "html",
            data: { search },
            beforeSend: function () {
                $('#users-datapart').html(
                    '<div class="text-center p-5">Chargement...</div>'
                );
            },
            success: function (response) {
                const html = $(response).find('#users-datapart').html();
                $('#users-datapart').html(html);
            }
        });
    }

    $(document).ready(function () {

        $('#userSearchInput').on('input', function () {
            clearTimeout(timeout);
            timeout = setTimeout(loadUsers, 300);
        });

        // ⛔ Bloque ENTER
        $('#userSearchForm').on('submit', function (e) {
            e.preventDefault();
        });

        $('#userSearchInput').on('keydown', function (e) {
            if (e.key === 'Enter') e.preventDefault();
        });

    });

})(jQuery);

//Supprimer un user

$(document).on('click', '.js-delete-user', function () {

    let userId = $(this).data('id');
    let userName = $(this).data('name');

    Swal.fire({
        title: 'Supprimer cet utilisateur ?',
        html: `Cette action est irréversible.<br><strong>${userName}</strong> sera supprimé définitivement.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-1"></i> Oui, supprimer',
        cancelButtonText: 'Annuler',
        reverseButtons: true
    }).then(function (result) {
        if (result.isConfirmed) {
            $('#deleteUserForm' + userId).submit();
        }
    });

});
</script>
