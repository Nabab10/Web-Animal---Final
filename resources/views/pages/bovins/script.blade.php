<script>
    $(document).ready(function () {

    // OUVERTURE MODAL (compatible pagination)
    $(document).on('click', '[data-bs-target="#editBovinModal"]', function () {

        let button = $(this);

        let id = button.data('id');

        $('#bovin_id').val(id);
        $('#nom').val(button.data('nom') || '');
        $('#parent_id').val(button.data('parent_id') || '');
        $('#sexe')
    .val(button.data('sexe') || '')
    .trigger('change');
        $('#race_id').val(button.data('race-id')).trigger('change');
        
        $('#numero').val(button.data('numero') || '');
        $('#date_naissance').val(button.data('date_naissance') || '');

        // update action dynamique
        $('#kt_modal_new_card_form').attr('action', `/bovins/${id}`);

    });


    // SUBMIT AJAX
    $('#kt_modal_new_card_form').on('submit', function (e) {
        e.preventDefault();

        let form = $(this);
        let id = $('#bovin_id').val();

        let submitBtn = $('#kt_modal_new_card_submit');
        let originalText = submitBtn.html();

        submitBtn.prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm me-2"></span>
            Chargement...
        `);

        let formData = new FormData(this);
        formData.append('_method', 'PUT');

        $.ajax({
            url: `/bovins/${id}`,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function (data) {

                if (data.success) {

                    $('#editBovinModal').modal('hide');

                    Swal.fire({
                        icon: 'success',
                        title: 'Succès',
                        text: data.message || "Succès",
                        toast: true,
                        position: 'top-end',
                        timer: 2500,
                        showConfirmButton: false
                    });

                    setTimeout(() => location.reload(), 800);

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: data.message || "Erreur inconnue"
                    });
                }
            },
            error: function (xhr) {

                let message = "Erreur serveur";

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: message,
                    toast: true,
                    position: 'top-end',
                    timer: 4000,
                    showConfirmButton: false
                });
            },
            complete: function () {
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });

});

// //Chargement bouton Telecharger la fiche
$(document).ready(function () {

    $('#btn-download').on('click', function (e) {
        e.preventDefault();

        let $btn = $(this);
        let url = $btn.attr('href');

        // Loading ON
        $btn.addClass('disabled');
        $btn.find('.indicator-label').hide();
        $btn.find('.indicator-progress').show();

        // Télécharger via iframe
        let iframe = $('<iframe>', {
            src: url,
            style: 'display:none;'
        }).appendTo('body');

        // Reset après délai
        setTimeout(function () {
            $btn.removeClass('disabled');
            $btn.find('.indicator-label').show();
            $btn.find('.indicator-progress').hide();
        }, 3000);

    });

});
</script>