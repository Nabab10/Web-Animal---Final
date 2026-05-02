<!DOCTYPE html>
<html lang="fr">

<head>
    <title>Mot de passe oublié - Bovin</title>
    <meta name="description" content="NFC - Plateforme de suivi des bovins" />
    <meta name="keywords" content="NFC, Plateforme de suivi des bovins" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="utf-8">
    <link rel="shortcut icon" href="{{ asset('assets/bovin.png') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700">
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body id="kt_body" class="bg-body">
    <div class="d-flex flex-column flex-root">
        <div class="d-flex flex-column flex-lg-row flex-column-fluid">
            <!--begin::Body-->
            <div class="d-flex flex-column flex-lg-row-fluid w-100">
                <!--begin::Content-->
                <div class="d-flex flex-center flex-column flex-column-fluid min-vh-100">
                    <!--begin::Wrapper-->
                    <div class="w-lg-500px p-10 p-lg-15 mx-auto">
                        <!--begin::Logo-->
                        <div class="text-center mb-10">
                            <img alt="Logo Bovin" src="{{ asset('assets/bovin.png') }}" class="h-100px" />
                        </div>

                        <div class="d-flex flex-column flex-root">

                            <!--begin::Authentication - Password reset -->
                            <div class="d-flex flex-column flex-lg-row flex-column-fluid">
                                <!--begin::Body-->
                                <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-1">
                                    <!--begin::Form-->
                                    <div class="d-flex flex-center flex-column flex-lg-row-fluid">
                                        <!--begin::Wrapper-->
                                        <div class="w-lg-500px p-10">
                                            <!--begin::Form-->
                                            <form class="form w-100 fv-plugins-bootstrap5 fv-plugins-framework"
                                             id="kt_password_reset_form"
                                                action="{{ route('forgot.submit') }}" method="POST">
                                                @csrf
                                                <!--begin::Heading-->
                                                <div class="text-center mb-10">
                                                    {{-- <!--begin::Title-->
                                                    <h1 class="text-gray-900 fw-bolder mb-3">
                                                        Mot de passe oublié ?
                                                    </h1>
                                                    <!--end::Title--> --}}

                                                    <!--begin::Link-->
                                                    <div class="text-gray-500 fw-semibold fs-6">
                                                        Entrez votre email ou votre numéro de téléphone pour réinitialiser votre mot de passe.
                                                    </div>
                                                    <!--end::Link-->
                                                </div>
                                                <!--begin::Heading-->

                                                <!--begin::Input group--->
                                                <div class="fv-row mb-8 fv-plugins-icon-container">
                                                    <!--begin::Label-->
                                                    <div class="mb-5">
                                                        <div class="btn-group w-100" role="group">
                                                            <button type="button" class="btn btn-outline-primary active login-type-btn" data-type="email">
                                                                <i class="bi bi-envelope me-2"></i>Email
                                                            </button>
                                                            <button type="button" class="btn btn-outline-primary login-type-btn" data-type="phone">
                                                                <i class="bi bi-phone me-2"></i>Téléphone
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <!--end::Label-->

                                                    <!-- Email Field -->
                                                    <div id="emailField">
                                                        <label class="form-label fs-6 fw-bolder text-dark">Email</label>
                                                        <input class="form-control form-control-lg form-control-solid" type="email"
                                                            name="email" id="email" placeholder="Email" autocomplete="off" />
                                                        <div class="invalid-feedback"></div>
                                                    </div>

                                                    <!-- Phone Field (initially hidden) -->
                                                    <div id="phoneField" style="display: none;">
                                                        <label class="form-label fs-6 fw-bolder text-dark">Téléphone</label>
                                                        <input class="form-control form-control-lg form-control-solid" type="tel"
                                                            name="phone" id="phone" placeholder="Ex: 0100000000" autocomplete="off" />
                                                        <div class="invalid-feedback"></div>
                                                    </div>
                                                    <input type="hidden" name="login_type" id="loginType" value="email">

                                                    <!--begin::Actions-->
                                                    <div class="d-flex flex-wrap justify-content-center pb-lg-0">
                                                        <button type="submit" id="kt_password_reset_submit"
                                                            class="btn btn-primary me-4">

                                                            <!--begin::Indicator label-->
                                                            <span class="indicator-label">
                                                                Envoyer</span>
                                                            <!--end::Indicator label-->

                                                            <!--begin::Indicator progress-->
                                                            <span class="indicator-progress">
                                                                Patientez... <span
                                                                    class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                                            </span>
                                                            <!--end::Indicator progress-->
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                            <!--end::Wrapper-->
                                        </div>
                                        <!--end::Form-->
                                    </div>
                                    <!--end::Body-->
                                </div>
                                <!--end::Authentication - Password reset-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Main-->
    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>

    <script>
        console.log('Document ready');
        $(document).ready(function() {
            console.log('jQuery ready');
            console.log('Form element:', $('#kt_password_reset_form').length ? 'Found' : 'Not found');
            // Gestion du basculement entre email et téléphone
            $('.login-type-btn').click(function() {
                const type = $(this).data('type');
                $('.login-type-btn').removeClass('active');
                $(this).addClass('active');
                $('#loginType').val(type);
                
                if (type === 'email') {
                    $('#emailField').show();
                    $('#phoneField').hide();
                    $('#email');
                    $('#phone');
                } else {
                    $('#emailField').hide();
                    $('#phoneField').show();
                    $('#email');
                    $('#phone');
                }
            });

            // Validation du formulaire
            console.log('Attaching submit handler to form');
            $(document).on('submit', '#kt_password_reset_form', function(e) {
                console.log('Form submitted');
                e.preventDefault();
                
                const submitBtn = $('#kt_password_reset_submit');
                const submitBtnLabel = submitBtn.find('.indicator-label');
                const submitBtnProgress = submitBtn.find('.indicator-progress');
                
                // Activer l'état de chargement
                submitBtn.prop('disabled', true);
                submitBtnLabel.css('display', 'none');
                submitBtnProgress.css('display', 'inline-block');

                // Réinitialiser les messages d'erreur
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').text('').hide();

                const formData = $(this).serialize();

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        console.log('AJAX success:', response);
                        if (response.success) {
                            if (response.redirect) {
                                window.location.href = response.redirect;
                            } else {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Succès',
                                    text: response.message,
                                    confirmButtonText: 'OK'
                                });
                            }
                        } else {
                            const errorMessage = response.message || 'Une erreur est survenue. Veuillez réessayer.';
                            
                            // Afficher le message d'erreur dans un toast
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'error',
                                title: errorMessage,
                                showConfirmButton: false,
                                timer: 5000
                            });
                        }
                    },
                   error: function(xhr, status, error) {
    let errors = xhr.responseJSON?.errors;
    let message = "Une erreur est survenue !";

    if (errors) {
       
        let firstErrorKey = Object.keys(errors)[0];      
        message = errors[firstErrorKey][0];            
    }

    Swal.fire({
        icon: 'error',
        title: 'Erreur',
        text: message,
        confirmButtonText: 'OK'
    });
},
                    complete: function() {
                        submitBtn.prop('disabled', false);
                        submitBtnLabel.css('display', 'inline-block');
                        submitBtnProgress.css('display', 'none');
                    }
                });
            });
        });
    </script>

    <style>
        .login-type-btn {
            flex: 1;
        }
        .login-type-btn.active {
            background-color: #009ef7;
            color: white;
        }
        .indicator-progress {
            display: none;
        }
        .indicator-label {
            display: inline-block;
        }
        .is-invalid {
            border-color: #f1416c !important;
        }
        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #f1416c;
        }
    </style>
</body>

</html>