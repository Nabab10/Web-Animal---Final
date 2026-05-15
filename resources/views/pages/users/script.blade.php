<script>
    let usersTimeout = null;
    let usersXhr = null;
    let currentUsersPage = {{ $users->currentPage() }};
    let userToastQueue = Promise.resolve();

    function showUserToast(options) {
        return Swal.fire(Object.assign({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2600,
            timerProgressBar: true,
        }, options));
    }

    function queueUserErrorToasts(messages) {
        if (!Array.isArray(messages) || messages.length === 0) {
            return;
        }

        userToastQueue = userToastQueue.then(async function () {
            for (const message of messages) {
                await showUserToast({
                    icon: 'error',
                    title: 'Erreur',
                    text: message
                });
            }
        });
    }

    function extractUserErrors(errors) {
        if (!errors || typeof errors !== 'object') {
            return [];
        }

        return Object.values(errors)
            .flat()
            .filter(function (message) {
                return typeof message === 'string' && message.trim() !== '';
            });
    }

    function initializeSingleUserSelect2($select) {
        if (!$select || !$select.length || typeof $.fn.select2 !== 'function') {
            return;
        }

        const $modal = $select.closest('.modal');
        const hideSearch = String($select.data('hide-search')) === 'true';

        if ($select.hasClass('select2-hidden-accessible')) {
            $select.select2('destroy');
        }

        $select.select2({
            placeholder: $select.data('placeholder') || '',
            dropdownParent: $modal.length ? $modal : $(document.body),
            minimumResultsForSearch: hideSearch ? Infinity : 0,
            width: '100%',
            allowClear: !$select.prop('multiple'),
        });
    }

    function initializeUserSelect2(context) {
        if (typeof $.fn.select2 !== 'function') {
            return;
        }

        $(context).find('select[data-control="select2"]').each(function () {
            const $select = $(this);
            if ($select.hasClass('select2-hidden-accessible')) {
                return;
            }
            initializeSingleUserSelect2($select);
        });
    }

    function clearTechnicienFermesSelection(fermeSelect) {
        if (!fermeSelect) {
            return;
        }
        if (window.jQuery) {
            const $fermeSelect = $(fermeSelect);
            if ($fermeSelect.length) {
                $fermeSelect.val(null).trigger('change');
                return;
            }
        }
        Array.from(fermeSelect.options || []).forEach(function (option) {
            option.selected = false;
        });
    }

    function syncTechnicienFermesVisibility(selectOrForm) {
        const form = selectOrForm instanceof HTMLFormElement
            ? selectOrForm
            : selectOrForm && typeof selectOrForm.closest === 'function'
                ? selectOrForm.closest('form')
                : null;

        if (!form) {
            return;
        }

        const roleSelect = form.querySelector('.js-user-role-select');
        const wrapper = form.querySelector('.js-technicien-fermes-wrapper');
        const fermeSelect = form.querySelector('.js-technicien-fermes-select');
        const selectedRole = roleSelect ? String(roleSelect.value || '').trim().toLowerCase() : '';
        const isTechnicien = selectedRole === 'technicien';

        if (wrapper) {
            wrapper.classList.toggle('d-none', !isTechnicien);
        }

        if (!fermeSelect) {
            return;
        }

        fermeSelect.required = isTechnicien;

        if (isTechnicien) {
            if (window.jQuery && typeof $.fn.select2 === 'function') {

                if ($(fermeSelect).hasClass('select2-hidden-accessible')) {
                    $(fermeSelect).select2('destroy');
                }

                setTimeout(function () {
                    initializeSingleUserSelect2($(fermeSelect));
                    $(fermeSelect).trigger('change');
                }, 0);
            }

            return;
        }

        clearTechnicienFermesSelection(fermeSelect);
    }

    window.syncTechnicienFermesVisibility = syncTechnicienFermesVisibility;

    function toggleTechnicienFermes($form) {
        if (!$form || !$form.length) {
            return;
        }

        syncTechnicienFermesVisibility($form.get(0));
    }

    function initializeUserForms(context) {
        initializeUserSelect2(context);

        $(context).find('.js-add-user-form, .js-edit-user-form').each(function () {
            toggleTechnicienFermes($(this));
        });
    }

    function getUsersRoleFilter() {
        return new URLSearchParams(window.location.search).get('role') || '';
    }

    function loadUsers(page) {
        const search = $('#userSearchInput').val().trim();

        if (search.length > 0 && search.length < 2) {
            return;
        }

        currentUsersPage = page || 1;

        if (usersXhr) {
            usersXhr.abort();
        }

        usersXhr = $.ajax({
            url: "{{ route('users.index') }}",
            method: "GET",
            dataType: "html",
            data: {
                search: search,
                role: getUsersRoleFilter(),
                page: currentUsersPage
            },
            beforeSend: function () {
                $('#users-datapart').html(
                    '<div class="text-center p-5">Chargement...</div>'
                );
            },
            success: function (response) {
                const html = $(response).find('#users-datapart').html();
                $('#users-datapart').html(html);
                initializeUserForms($('#users-datapart'));
            }
        });
    }

    function hideModalThen(modalId, callback) {
        const modalElement = document.getElementById(modalId);

        if (!modalElement || typeof bootstrap === 'undefined') {
            if (typeof callback === 'function') {
                callback();
            }
            return;
        }

        modalElement.addEventListener('hidden.bs.modal', function () {
            if (typeof callback === 'function') {
                callback();
            }
        }, { once: true });

        bootstrap.Modal.getOrCreateInstance(modalElement).hide();
    }

    function resetUserForm($form) {
        if (!$form || !$form.length) {
            return;
        }

        $form[0].reset();

        $form.find('select').each(function () {
            $(this).val(null).trigger('change');
        });

        toggleTechnicienFermes($form);
    }

    function setSubmitState($form, loading) {
        const $button = $form.find('button[type="submit"]').first();

        if (!$button.length) {
            return;
        }

        if (loading) {
            $button.data('original-text', $button.html());
            $button.prop('disabled', true).html('Traitement...');
            return;
        }

        $button.prop('disabled', false).html($button.data('original-text') || $button.html());
    }

    function handleUserFormAjaxError(xhr) {
        const response = xhr.responseJSON || {};
        const messages = extractUserErrors(response.errors);

        if (messages.length) {
            queueUserErrorToasts(messages);
            return;
        }

        queueUserErrorToasts([
            response.message || "Une erreur est survenue pendant la soumission."
        ]);
    }

    $(document).ready(function () {
        initializeUserForms(document);

        $('#userSearchInput').on('input', function () {
            clearTimeout(usersTimeout);
            usersTimeout = setTimeout(function () {
                loadUsers(1);
            }, 300);
        });

        $('#userSearchForm').on('submit', function (e) {
            e.preventDefault();
        });

        $('#userSearchInput').on('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
            }
        });
    });

    document.addEventListener('change', function (event) {
        const roleSelect = event.target.closest('.js-user-role-select');

        if (roleSelect) {
            syncTechnicienFermesVisibility(roleSelect);
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.js-user-role-select').forEach(function (roleSelect) {
            syncTechnicienFermesVisibility(roleSelect);
        });
    });

    $(document).on('change select2:select select2:clear', '.js-user-role-select', function () {
        toggleTechnicienFermes($(this).closest('form'));
    });

    $(document).on('shown.bs.modal', '#addUserModal, [id^="editUserModal"]', function () {
        initializeUserForms(this);
        toggleTechnicienFermes($(this).find('form').first());
    });

    $(document).on('click', '#users-datapart .pagination a[data-page]', function (e) {
        e.preventDefault();
        const page = $(this).data('page');

        if (page) {
            loadUsers(page);
        }
    });

    $(document).on('submit', '.js-add-user-form', function (e) {
        e.preventDefault();

        const $form = $(this);

        setSubmitState($form, true);

        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            headers: {
                'Accept': 'application/json'
            },
            success: function (response) {
                showUserToast({
                    icon: 'success',
                    title: 'Succes',
                    text: response.message || 'Utilisateur ajoute avec succes'
                });

                resetUserForm($form);

                hideModalThen('addUserModal', function () {
                    loadUsers(currentUsersPage);
                });
            },
            error: function (xhr) {
                handleUserFormAjaxError(xhr);
            },
            complete: function () {
                setSubmitState($form, false);
            }
        });
    });

    $(document).on('submit', '.js-edit-user-form', function (e) {
        e.preventDefault();

        const $form = $(this);
        const modalId = $form.data('modal-id');

        setSubmitState($form, true);

        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            headers: {
                'Accept': 'application/json'
            },
            success: function (response) {
                showUserToast({
                    icon: 'success',
                    title: 'Succes',
                    text: response.message || 'Utilisateur mis a jour avec succes'
                });

                hideModalThen(modalId, function () {
                    loadUsers(currentUsersPage);
                });
            },
            error: function (xhr) {
                handleUserFormAjaxError(xhr);
            },
            complete: function () {
                setSubmitState($form, false);
            }
        });
    });

    $(document).on('click', '.js-delete-user', function () {
        let userId = $(this).data('id');
        let userName = $(this).data('name');

        Swal.fire({
            title: 'Supprimer cet utilisateur ?',
            html: `Cette action est irreversible.<br><strong>${userName}</strong> sera supprime definitivement.`,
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

    function confirmResetPassword(userId, userName, userEmail) {
        Swal.fire({
            title: 'Generer un nouveau mot de passe ?',
            html: `Un nouveau mot de passe sera genere et envoye par mail a :<br><strong>${userName}</strong><br><span class="text-muted">${userEmail}</span>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f6c000',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="bi bi-key me-1"></i> Oui, generer',
            cancelButtonText: 'Annuler',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('resetPasswordForm' + userId).submit();
            }
        });
    }

    @if(session('alert'))
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: "{{ session('alert.type') }}",
                title: "{{ session('alert.type') === 'success' ? 'Succes' : 'Erreur' }}",
                text: "{{ session('alert.message') }}",
                confirmButtonText: 'OK'
            });
        });
    @endif
</script>
