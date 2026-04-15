<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('editBovinModal');
        const form = document.getElementById('kt_modal_new_card_form');
        let modal = new bootstrap.Modal(modalEl);
        modalEl.addEventListener('show.bs.modal', function (event) {

            const button = event.relatedTarget;
            if (!button) return;

            const id = button.getAttribute('data-id');

            document.getElementById('bovin_id').value = id;
            document.getElementById('nom').value = button.getAttribute('data-nom') || '';
            document.getElementById('parent_id').value = button.getAttribute('data-parent_id') || '';
            document.getElementById('sexe').value = button.getAttribute('data-sexe') || '';
            document.getElementById('race').value = button.getAttribute('data-race') || '';
            document.getElementById('age').value = button.getAttribute('data-age') || '';
            document.getElementById('numero').value = button.getAttribute('data-numero') || '';
            document.getElementById('date_naissance').value = button.getAttribute('data-date_naissance') || '';

            form.setAttribute('data-id', id);
            form.action = `/bovins/${id}`;
        });

     
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const id = document.getElementById('bovin_id').value;

            const submitBtn = document.getElementById('kt_modal_new_card_submit');
            const originalText = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Chargement...
        `;

            const formData = new FormData(form);
            formData.append('_method', 'PUT');

            fetch(`/bovins/${id}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
                .then(async (response) => {

                    const data = await response.json().catch(() => {
                        throw new Error("Réponse serveur invalide (pas du JSON)");
                    });

                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;

                    if (!response.ok) {
                        throw new Error(data.message || 'Erreur serveur');
                    }
                    return data;
                })
                .then(data => {
                    if (data.success) {
                        bootstrap.Modal.getInstance(modalEl)?.hide();
                        let messageText = data.message || "Succès";
                        if (data.errors) {
                            const firstKey = Object.keys(data.errors)[0];
                            messageText = data.errors[firstKey][0];
                        }

                        Swal.fire({
                            icon: 'success',
                            title: 'Succès',
                            text: messageText,
                            toast: true,
                            position: 'top-end',
                            timer: 2500,
                            showConfirmButton: false
                        });

                        setTimeout(() => {
                            location.reload();
                        }, 800);

                    } else {

                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: data.message || "Erreur inconnue",
                            toast: true,
                            position: 'top-end',
                            timer: 4000,
                            showConfirmButton: false
                        });
                    }
                })

                .catch(error => {

                    console.error(error);

                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: error.message,
                        toast: true,
                        position: 'top-end',
                        timer: 4000,
                        showConfirmButton: false
                    });
                })

                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                });

        });

    });
</script>