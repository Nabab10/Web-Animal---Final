<!DOCTYPE html>
<html lang="fr">

<head>
    <title>Connexion - Bovin</title>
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
                        <!--end::Logo-->

                        <!--begin::Form-->
                        <form class="form w-100" id="loginForm" action="{{ route('login.submit') }}" method="POST">
                            @csrf
                            <input type="hidden" name="login_type" id="loginType" value="email">
                            <!--begin::Heading-->
                            <div class="text-center mb-10">
                                <!--begin::Title-->
                                <h1 class="text-dark mb-3">Se connecter</h1>
                                <!--end::Title-->
                            </div>
                            <!--begin::Heading-->
                            <!--begin::Input group-->
                            <div class="fv-row mb-10">
                                <!--begin::Label-->
                                <div class="mb-5">
                                    <div class="btn-group w-100" role="group">
                                        <button type="button" class="btn btn-outline-primary active login-type-btn"
                                            data-type="email">
                                            <i class="bi bi-envelope me-2"></i>Email
                                        </button>
                                        <button type="button" class="btn btn-outline-primary login-type-btn"
                                            data-type="phone">
                                            <i class="bi bi-phone me-2"></i>Téléphone
                                        </button>
                                    </div>
                                </div>
                                <div id="emailField">
                                <label class="form-label fs-6 fw-bolder text-dark">Email</label>
                                    <input class="form-control form-control-lg form-control-solid" type="email"
                                        name="email" id="email" placeholder="Email" />
                                </div>
                                <div id="phoneField" style="display: none;">
                                    <label class="form-label fs-6 fw-bolder text-dark">Téléphone</label>
                                    <input class="form-control form-control-lg form-control-solid" type="tel"
                                        name="phone" id="phone" placeholder="Ex: 0100000000" />
                                </div>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <!--end::Input-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="fv-row mb-10">
                                <!--begin::Wrapper-->
                                <div class="d-flex flex-stack mb-2">
                                    <!--begin::Label-->
                                    <label class="form-label fw-bolder text-dark fs-6 mb-0">Mot de passe</label>
                                    <!--end::Label-->
                                    {{-- <a href="{{ route('forgot.password') }}"
                                        class="link-primary fs-6 fw-bolder">Mot de passe oublié ?</a> --}}
                                </div>
                                <!--end::Wrapper-->
                                <!--begin::Input wrapper-->
                                <div class="position-relative">
                                    <!--begin::Input-->
                                    <input class="form-control form-control-lg form-control-solid" type="password"
                                        name="password" id="password" autocomplete="off" placeholder="Mot de passe" />
                                    <!--end::Input-->
                                    <!--begin::Toggle password-->
                                    <button type="button" id="togglePassword" 
                                        class="btn btn-sm btn-icon position-absolute translate-middle-y top-50 end-0 me-3"
                                        style="border: none; background: transparent; cursor: pointer; z-index: 10;">
                                        <i class="bi bi-eye fs-2 text-gray-500" id="eyeIcon"></i>
                                    </button>
                                    <!--end::Toggle password-->
                                </div>
                                <!--end::Input wrapper-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Actions-->
                            <div class="text-center">
                                <!--begin::Submit button-->
                                <button type="submit" id="connexion" class="btn btn-lg btn-primary w-100 mb-5">
                                    <span class="indicator-label">Se connecter</span>
                                    <span class="indicator-progress">Veuillez patienter...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                            </div>
                        </form>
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
        $(document).ready(function () {
            // Gestion du basculement de la visibilité du mot de passe
            $('#togglePassword').click(function () {
                const passwordInput = $('#password');
                const icon = $('#eyeIcon');

                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    icon.removeClass('bi-eye').addClass('bi-eye-slash');
                } else {
                    passwordInput.attr('type', 'password');
                    icon.removeClass('bi-eye-slash').addClass('bi-eye');
                }
            });

            // Gestion du basculement entre email et téléphone
            $('.login-type-btn').click(function () {
                const type = $(this).data('type');
                $('.login-type-btn').removeClass('active');
                $(this).addClass('active');
                $('#loginType').val(type);

                if (type === 'email') {
                    $('#emailField').show();
                    $('#phoneField').hide();
                } else {
                    $('#emailField').hide();
                    $('#phoneField').show();
                }
            });

            // Gestion de la soumission du formulaire
            $('#loginForm').on('submit', function (e) {
                e.preventDefault();

                const submitBtn = $('#connexion');
                const submitBtnLabel = submitBtn.find('.indicator-label');
                const submitBtnProgress = submitBtn.find('.indicator-progress');

                // Activer l'état de chargement
                submitBtn.prop('disabled', true);
                submitBtnLabel.css('display', 'none');
                submitBtnProgress.css('display', 'inline-block');

                const type = $('#loginType').val();
                let isValid = true;

                // Validation côté client
                if (type === 'email') {
                    const email = $('input[name="email"]').val().trim();
                    if (!email) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Veuillez saisir votre adresse email',
                            confirmButtonText: 'OK'
                        });
                        isValid = false;
                    } else if (!isValidEmail(email)) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Veuillez saisir une adresse email valide',
                            confirmButtonText: 'OK'
                        });
                        isValid = false;
                    }
                } else {
                    const phone = $('input[name="phone"]').val().replace(/\D/g, '');
                    if (!phone) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Veuillez saisir votre numéro de téléphone',
                            confirmButtonText: 'OK'
                        });
                        isValid = false;
                    } else if (!/^01\d{8}$/.test(phone)) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Le numéro de téléphone doit commencer par 01 et contenir 10 chiffres',
                            confirmButtonText: 'OK'
                        });
                        isValid = false;
                    }
                }

                const password = $('input[name="password"]').val();
                if (!password) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: 'Veuillez saisir votre mot de passe',
                        confirmButtonText: 'OK'
                    });
                    isValid = false;
                }

                if (!isValid) {
                    // Réactiver le bouton si la validation échoue
                    submitBtn.prop('disabled', false);
                    submitBtnLabel.css('display', 'inline-block');
                    submitBtnProgress.css('display', 'none');
                    return false;
                }

                const formData = new FormData(this);
                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        // Réactiver le bouton avant la redirection
                        submitBtn.prop('disabled', false);
                        submitBtnLabel.css('display', 'inline-block');
                        submitBtnProgress.css('display', 'none');

                        if (response.requires_verification) {
                            window.location.href = '{{ route("verify.otp.form") }}?email=' + encodeURIComponent(response.email);
                        } else {
                            window.location.href = '{{ route("home") }}';
                        }
                    },
                    error: function (xhr) {
                        // Réactiver le bouton en cas d'erreur
                        submitBtn.prop('disabled', false);
                        submitBtnLabel.css('display', 'inline-block');
                        submitBtnProgress.css('display', 'none');

                        const response = xhr.responseJSON;
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: response?.message || 'Une erreur est survenue',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });

            // Fonction de validation d'email
            function isValidEmail(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            }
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
            width: 100%;
            text-align: center;
        }

        .indicator-label {
            display: inline-block;
        }

        .d-none {
            display: none !important;
        }
    </style>
</body>

</html>