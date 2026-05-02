<script>
   $(document).ready(function () {

    /* =========================
    || OUVERTURE MODAL
    ========================= */
    $(document).on('click', '[data-bs-target="#editBovinModal"]', function () {

        let button = $(this);
        let id = button.data('id');

        $('#bovin_id').val(id);
        $('#nom').val(button.data('nom') || '');
        $('#parent_id').val(button.data('parent_id') || '');
        $('#sexe').val(button.data('sexe') || '').trigger('change');
        $('#race_id').val(button.data('race-id')).trigger('change');
        $('#numero').val(button.data('numero') || '');
        $('#date_naissance').val(button.data('date_naissance') || '');

        /* RESET FLAG SUPPRESSION */
        $('#remove_image').val(0);

        /* IMAGE PREVIEW */
        let image = button.data('image');

        if (image) {
            $('#preview_image')
                .attr('src', '/storage/' + image)
                .show();

            $('#remove_image_btn').show();
        } else {
            $('#preview_image').hide();
            $('#remove_image_btn').hide();
        }

        /* ACTION FORM */
        $('#kt_modal_new_card_form').attr('action', `/bovins/${id}`);
    });


    /* =========================
    || PREVIEW IMAGE NOUVELLE
    ========================= */
    $(document).on('change', '#image_input', function (e) {

        let file = e.target.files[0];

        if (file) {
            let reader = new FileReader();

            reader.onload = function (e) {
                $('#preview_image')
                    .attr('src', e.target.result)
                    .show();

                $('#remove_image_btn').show();
                $('#remove_image').val(0);
            };

            reader.readAsDataURL(file);
        }
    });


    /* =========================
    || SUPPRESSION IMAGE (X)
    ========================= */
    $(document).on('click', '#remove_image_btn', function () {

        $('#preview_image').hide();
        $('#image_input').val('');
        $('#remove_image').val(1);
        $(this).hide();
    });


    /* =========================
    || SUBMIT AJAX
    ========================= */
    $('#kt_modal_new_card_form').on('submit', function (e) {
        e.preventDefault();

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
                        text: data.message,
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
                        text: data.message
                    });
                }
            },

            error: function (xhr) {

                let message = xhr.responseJSON?.message || "Erreur serveur";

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