<script>
   $(document).ready(function () {

    const MAX_IMAGES = 5;

    function parseImagesAttr(button) {
        let raw = button.attr('data-images');
        if (!raw) {
            return [];
        }
        try {
            let parsed = JSON.parse(raw);
            return parsed;
        } catch (e) {
            return [];
        }
    }

    function renderExistingImages(images) {
        let $c = $('#existing_images_container');
        $c.empty();
      
        images.forEach(function (item) {
            let id = item.id;
            let url = item.url;
            let block = $(
                '<div class="border rounded p-2 text-center" style="width:100px;">' +
                '<img src="' + url + '" class="rounded mb-2" style="width:72px;height:72px;object-fit:cover;">' +
                '<div class="form-check form-check-custom form-check-solid d-flex justify-content-center">' +
                '<input class="form-check-input" type="checkbox" name="remove_image_ids[]" value="' + id + '" id="rm_img_' + id + '">' +
                '<label class="form-check-label ms-1 fs-9" for="rm_img_' + id + '">Suppr.</label>' +
                '</div></div>'
            );
            $c.append(block);
        });
    }

    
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

        // Champs de morphologie
        $('#couleur_robe').val(button.data('couleur-robe') || '');
        $('#motif_robe').val(button.data('motif-robe') || '');
        $('#couleur_peau').val(button.data('couleur-peau') || '');
        $('#taille_cm').val(button.data('taille-cm') || '');
        $('#longueur_cm').val(button.data('longueur-cm') || '');
        $('#presence_cornes').val(button.data('presence-cornes') || '').trigger('change');
        $('#taille_cornes_cm').val(button.data('taille-cornes-cm') || '');
        $('#forme_cornes').val(button.data('forme-cornes') || '');
        $('#presence_bosse').val(button.data('presence-bosse') || '').trigger('change');
        $('#taille_bosse').val(button.data('taille-bosse') || '');
        $('#forme_oreilles').val(button.data('forme-oreilles') || '');
        $('#etat_general').val(button.data('etat-general') || '');
        $('#score_corporel').val(button.data('score-corporel') || '');
        $('#particularites').val(button.data('particularites') || '');

        $('#images_input').val('');
        $('#new_images_preview').empty();
        
        // Réinitialiser la liste des fichiers sélectionnés
        selectedFiles = [];
        let images = parseImagesAttr(button);
        renderExistingImages(images);

        /* ACTION FORM */
        $('#kt_modal_new_card_form').attr('action', `/bovins/${id}`);
    });

    // Variable pour stocker les fichiers sélectionnés
    let selectedFiles = [];

    // Gestion de la prévisualisation des nouvelles images
    $('#images_input').on('change', function(e) {
        const newFiles = Array.from(e.target.files);
        
        const previewContainer = $('#new_images_preview');
        const existingImagesCount = $('#existing_images_container img').length;
        const currentNewImagesCount = previewContainer.children().length;
        const maxImages = 5;
        
        // Calculer combien d'images on peut encore ajouter
        const remainingSlots = maxImages - (existingImagesCount + currentNewImagesCount);
        
        // Vérifier si on dépasse la limite
        if (newFiles.length > remainingSlots) {
            Swal.fire({
                icon: 'warning',
                title: 'Limite d images dépassée',
                text: `Vous pouvez ajouter encore ${remainingSlots} image(s) maximum. Vous avez sélectionné ${newFiles.length}.`,
                toast: true,
                position: 'top-end',
                timer: 4000,
                showConfirmButton: false
            });
            
            // Réinitialiser l'input sans toucher aux images déjà ajoutées
            $(this).val('');
            return;
        }
        newFiles.forEach((file, index) => {
            const fileIndex = selectedFiles.length;
            selectedFiles.push(file);
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewBlock = $(
                        '<div class="border rounded p-2 text-center new-image-item" style="width:100px;" data-file-index="' + fileIndex + '">' +
                        '<img src="' + e.target.result + '" class="rounded mb-2" style="width:72px;height:72px;object-fit:cover;">' +
                        '<div class="text-muted fs-9 mb-1">Nouveau</div>' +
                        '<button type="button" class="btn btn-sm btn-icon btn-light-danger remove-new-image" data-index="' + fileIndex + '">' +
                        '<i class="bi bi-x"></i>' +
                        '</button>' +
                        '</div>'
                    );
                    previewContainer.append(previewBlock);
                };
                reader.readAsDataURL(file);
            }
        });
        $(this).val('');
    });

    // Supprimer une nouvelle image de la prévisualisation
    $(document).on('click', '.remove-new-image', function() {
        const index = $(this).data('index');
        selectedFiles[index] = null;
        $(this).closest('.new-image-item').remove();
    });

  
    $('#kt_modal_new_card_form').on('submit', function (e) {
        e.preventDefault();
        
        let id = $('#bovin_id').val();
        let submitBtn = $('#kt_modal_new_card_submit');
        let originalText = submitBtn.html();

        let kept = $('#existing_images_container input[name="remove_image_ids[]"]:not(:checked)').length;
        let validFiles = selectedFiles.filter(f => f !== null);
        if (kept + validFiles.length > MAX_IMAGES) {
            Swal.fire({
                icon: 'warning',
                title: 'Limite d images',
                text: 'Un bovin ne peut avoir que ' + MAX_IMAGES + ' images au maximum. Cochez des images à supprimer ou choisissez moins de fichiers.',
                toast: true,
                position: 'top-end',
                timer: 4000,
                showConfirmButton: false
            });
            return;
        }

        submitBtn.prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm me-2"></span>
            Chargement...
        `);

        let formData = new FormData(this);
        formData.append('_method', 'PUT');
        formData.delete('images[]');
        validFiles.forEach((file, index) => {
            formData.append('images[]', file);
        });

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
