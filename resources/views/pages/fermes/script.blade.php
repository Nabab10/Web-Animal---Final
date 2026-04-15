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

    //Modifier
document.addEventListener('DOMContentLoaded', function () {

    const modalEl = document.getElementById('editBovinModal');
    const form = document.getElementById('kt_modal_new_card_form');

    let modal = new bootstrap.Modal(modalEl);

    /**
     * =========================
     * OUVERTURE + REMPLISSAGE
     * =========================
     */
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

        // URL dynamique Laravel
        form.setAttribute('data-id', id);
        form.action = `/bovins/${id}`;
    });


    /**
     * =========================
     * SUBMIT AJAX UPDATE
     * =========================
     */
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
        showToast('success', data.message);
        location.reload();
    } else {
        showToast('error', data.message);
    }
})
.catch(error => {
    console.error(error);
    showToast('error', error.message);
})
.finally(() => {
    submitBtn.disabled = false;
    submitBtn.innerHTML = originalText;
});

    });


    /**
     * =========================
     * TOAST SIMPLE
     * =========================
     */
    function showToast(type, message) {

    const bg = type === 'success' ? '#28a745' : '#dc3545';

    const toast = document.createElement('div');

    toast.style.position = 'fixed';
    toast.style.top = '20px';
    toast.style.right = '20px';
    toast.style.zIndex = '99999';
    toast.style.background = bg;
    toast.style.color = '#fff';
    toast.style.padding = '12px 18px';
    toast.style.borderRadius = '8px';
    toast.style.fontSize = '14px';
    toast.style.minWidth = '260px';
    toast.style.boxShadow = '0 8px 20px rgba(0,0,0,0.15)';
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(-10px)';
    toast.style.transition = 'all 0.3s ease';
    toast.style.fontWeight = '500';
    toast.style.display = 'flex';
    toast.style.alignItems = 'center';
    toast.style.justifyContent = 'space-between';
    toast.style.gap = '10px';

    toast.innerHTML = `
        <span style="
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            margin-left: 10px;
            opacity: 0.8;
        ">&times;</span><span style="flex:1;">${message}</span>
        
    `;

    document.body.appendChild(toast);

    const closeBtn = toast.querySelector('span:last-child');

    // fermeture manuelle
    closeBtn.addEventListener('click', () => {
        clearTimeout(autoRemove);

        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-10px)';

        setTimeout(() => toast.remove(), 300);
    });

    // animation entrée
    setTimeout(() => {
        toast.style.opacity = '1';
        toast.style.transform = 'translateY(0)';
    }, 10);

    // auto suppression
    const autoRemove = setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-10px)';

        setTimeout(() => {
            toast.remove();
        }, 300);
    }, 3000);
}

});
</script>