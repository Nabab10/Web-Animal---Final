<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Vérification OTP - Bovin</title>
    <meta name="description" content="Vérification OTP - Plateforme de suivi des bovins" />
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
            <div class="d-flex flex-column flex-lg-row-fluid w-100">
                <div class="d-flex flex-center flex-column flex-column-fluid min-vh-100">
                    <div class="w-lg-500px p-10 p-lg-15 mx-auto">
                        <form class="form w-100" id="verifyOtpForm">
                            @csrf
                            
                            <div class="text-center mb-10">
                                <h1 class="text-dark mb-3">Vérification OTP</h1>
                                <div class="text-muted fw-bold fs-5">
                                    Un code de vérification a été envoyé à <span id="emailOrPhone" class="text-primary">{{ $maskedEmail ?? 'votre adresse' }}</span>
                                </div>
                            </div>

                            <div class="mb-10">
                                <div class="d-flex justify-content-center gap-2 mb-5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <input type="text" 
                                               class="form-control form-control-lg text-center otp-input" 
                                               maxlength="1" 
                                               data-index="{{ $i-1 }}"
                                               style="width: 50px; height: 50px; font-size: 1.25rem;">
                                    @endfor
                                    <input type="hidden" name="otp" id="otp">
                                </div>

                                <div class="text-muted fw-bold text-center mb-5">
                                    Vous n'avez pas reçu de code ?
                                    <a href="#" id="resendOtp" class="link-primary">Renvoyer le code</a>
                                    <span id="countdown" class="ms-2">(60)</span>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" id="verifyOtpBtn" class="btn btn-lg btn-primary">
                                        <span class="indicator-label">Vérifier</span>
                                        <span class="indicator-progress">Vérification...
                                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Gestion de la saisie de l'OTP
            $('.otp-input').on('input', function() {
                const index = parseInt($(this).data('index'));
                const value = $(this).val();
                
                // Aller à l'input suivant
                if (value !== '' && index < 4) {
                    $(`.otp-input[data-index="${index + 1}"]`).focus();
                }
                
                updateOtpValue();
            });
            
            // Gestion de la touche retour arrière
            $('.otp-input').on('keydown', function(e) {
                if (e.key === 'Backspace' && $(this).val() === '') {
                    const index = parseInt($(this).data('index'));
                    if (index > 0) {
                        $(`.otp-input[data-index="${index - 1}"]`).focus();
                    }
                }
            });
            
            // Mise à jour de la valeur OTP cachée
            function updateOtpValue() {
                let otp = '';
                $('.otp-input').each(function() {
                    otp += $(this).val();
                });
                $('#otp').val(otp);
            }
            
            // Compte à rebours pour le renvoi de code
            let countdown = 60;
            const countdownElement = $('#countdown');
            const resendOtpBtn = $('#resendOtp');
            
            function updateCountdown() {
                if (countdown > 0) {
                    countdown--;
                    countdownElement.text(`(${countdown})`);
                    resendOtpBtn.addClass('disabled').css('pointer-events', 'none');
                    setTimeout(updateCountdown, 1000);
                } else {
                    countdownElement.text('');
                    resendOtpBtn.removeClass('disabled').css('pointer-events', 'auto');
                }
            }
            
            updateCountdown();
            
            // Gestion du renvoi de code OTP
            $('#resendOtp').on('click', function(e) {
                e.preventDefault();
                
                if ($(this).hasClass('disabled')) {
                    return;
                }
                
                const resendBtn = $(this);
                resendBtn.addClass('disabled');
                
                $.ajax({
                    url: '{{ route("resend.otp") }}',
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Succès',
                                text: response.message,
                                confirmButtonText: 'OK'
                            });
                            
                            // Réinitialiser le compte à rebours
                            countdown = 60;
                            updateCountdown();
                            
                            // Mettre à jour le jeton de vérification si fourni
                            if (response.verification_token) {
                                $('input[name="verification_token"]').val(response.verification_token);
                            }
                        }
                    },
                    error: function(xhr) {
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
            
            // Soumission du formulaire de vérification
            $('#verifyOtpForm').on('submit', function(e) {
                e.preventDefault();
                
                const otp = $('#otp').val();
                if (otp.length !== 5) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: 'Veuillez entrer un code de 5 chiffres',
                        confirmButtonText: 'OK'
                    });
                    return;
                }
                
                const submitBtn = $('#verifyOtpBtn');
                submitBtn.prop('disabled', true);
                submitBtn.find('.indicator-label').hide();
                submitBtn.find('.indicator-progress').show();
                
                $.ajax({
                    url: '{{ route("verify.otp") }}',
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    data: {
                        code: otp
                    },
                    success: function(response) {
                        if (response.success) {
                            window.location.href = '{{ route("home") }}';
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur',
                                text: response.message || 'Code invalide',
                                confirmButtonText: 'OK'
                            });
                            
                            // Réinitialiser les champs OTP
                            $('.otp-input').val('').first().focus();
                        }
                    },
                    error: function(xhr) {
                        const response = xhr.responseJSON;
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: response?.message || 'Une erreur est survenue',
                            confirmButtonText: 'OK'
                        });
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false);
                        submitBtn.find('.indicator-label').show();
                        submitBtn.find('.indicator-progress').hide();
                    }
                });
            });
            
            // Focus sur le premier champ OTP au chargement
            $('.otp-input').first().focus();
        });
    </script>
    
    <style>
        .otp-input {
            text-align: center;
            font-size: 1.5rem;
            padding: 0.5rem;
        }
        #resendOtp.disabled {
            color: #b5b5c3 !important;
            cursor: not-allowed;
        }
        .indicator-progress {
            display: none;
        }
        .btn-primary:disabled .indicator-label {
            display: none;
        }
        .btn-primary:disabled .indicator-progress {
            display: inline-block;
        }
    </style>
</body>
</html>
