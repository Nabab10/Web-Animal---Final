<script>
    $(document).ready(function () {
        // Toggle mot de passe
        const togglePassword = $('#togglePassword');
        const password = $('#password');
        const eyeIcon = $('#eyeIcon');

        togglePassword.on('click', function() {
            const type = password.attr('type') === 'password' ? 'text' : 'password';
            password.attr('type', type);
            
            // Change l'icône
            if (type === 'password') {
                eyeIcon.removeClass('bi-eye-slash').addClass('bi-eye');
            } else {
                eyeIcon.removeClass('bi-eye').addClass('bi-eye-slash');
            }
        });
        $('#loginForm').on('submit', function (e) {
            e.preventDefault();

            let email = $('#email').val().trim();
            let passwordVal = $('#password').val().trim();
            let btn = $('#kt_sign_in_submit');
            let label = btn.find('.indicator-label');
            let indicator = btn.find('.indicator-progress');

            // Vérifications frontend
            if (email === "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: "L'email est obligatoire",
                    timer: 4000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
                return;
            }
            if (passwordVal === "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: "Le mot de passe est obligatoire",
                    timer: 4000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
                return;
            }

            // Affiche loading
            btn.prop('disabled', true);
            label.hide();
            indicator.show();

            // AJAX POST
            $.ajax({
                url: "{{ route('login') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    email: email,
                    password: passwordVal
                },
                success: function (response) {
                    btn.prop('disabled', false);
                    label.show();
                    indicator.hide();

                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Succès',
                            text: response.message || "Connexion réussie",
                            timer: 3000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });

                        setTimeout(() => {
                            window.location.href = "{{ route('home') }}";
                        }, 1000);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: response.message || "Identifiants incorrects",
                            timer: 4000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    }
                },
                error: function (xhr) {
                    btn.prop('disabled', false);
                    label.show();
                    indicator.hide();

                    let errorMsg = 'Une erreur est survenue lors de la connexion.';

                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const firstKey = Object.keys(xhr.responseJSON.errors)[0];
                        errorMsg = xhr.responseJSON.errors[firstKey][0];

                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: errorMsg,
                            timer: 4000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;

                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: errorMsg,
                            timer: 4000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: errorMsg,
                            timer: 4000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    }
                }
            });
        });
    });
</script>