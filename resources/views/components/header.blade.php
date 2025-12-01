<!--begin::Wrapper-->
<div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1">
    <!--begin::Navbar-->
    <div class="d-flex align-items-stretch" id="kt_header_nav">
        <!--begin::Menu wrapper-->
        <div class="header-menu align-items-stretch" data-kt-drawer="true" data-kt-drawer-name="header-menu"
            data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true"
            data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="end"
            data-kt-drawer-toggle="#kt_header_menu_mobile_toggle" data-kt-swapper="true" data-kt-swapper-mode="prepend"
            data-kt-swapper-parent="{default: '#kt_body', lg: '#kt_header_nav'}">
            <!--begin::Menu-->
            <style>
                @keyframes scrollText {
                    0% {
                        transform: translateX(100%);
                    }

                    2% {
                        transform: translateX(0);
                    }

                    98% {
                        transform: translateX(-100%);
                    }

                    100% {
                        transform: translateX(-100%);
                    }
                }

                .scrolling-text-container {
                    width: 100%;
                    overflow: hidden;
                    white-space: nowrap;
                }

                .scrolling-text {
                    display: inline-block;
                    padding-left: 100%;
                    animation: scrollText 40s linear infinite;
                    white-space: nowrap;
                    animation-delay: 1s;
                }

                .scrolling-text:hover {
                    animation-play-state: paused;
                }
            </style>
            <div class="menu menu-lg-rounded menu-column menu-lg-row menu-state-bg 
    menu-title-gray-700 menu-state-title-primary menu-state-icon-primary 
    menu-state-bullet-primary menu-arrow-gray-400 fw-bold my-5 my-lg-0 
    align-items-stretch" id="#kt_header_menu" data-kt-menu="true">

                <div class="menu-item me-lg-1 w-100">
                    @if(request()->is('acceuil'))
                    <div class="menu-link active py-3 scrolling-text-container">
                        <div class="scrolling-text">
                            <span class="menu-title text-uppercase fw-bold fs-3">
                                Bienvenu sur votre plateforme de gestion des bovins • Suivi des animaux • Gestion du cheptel • Suivi des soins • Gestion des pâturages • Administration
                            </span>
                        </div>
                    </div>
                    @else
                    <div class="menu-link active py-3">
                        <span class="menu-title text-uppercase fw-bold fs-3">
                            BOVIN
                        </span>
                    </div>
                    @endif
                </div>

            </div>

            <!--end::Menu-->
        </div>
        <!--end::Menu wrapper-->
    </div>
    <!--end::Navbar-->
    <!--begin::Topbar-->
    <div class="d-flex align-items-stretch flex-shrink-0">
        <!--begin::Toolbar wrapper-->
        <div class="topbar d-flex align-items-stretch flex-shrink-0">

            <!--begin::User-->
            <div class="d-flex align-items-stretch" id="kt_header_user_menu_toggle">
                <!--begin::Menu wrapper-->
                <div class="topbar-item cursor-pointer symbol px-3 px-lg-5 me-n3 me-lg-n5 symbol-30px symbol-md-35px"
                    data-kt-menu-trigger="click" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end"
                    data-kt-menu-flip="bottom">
                    <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="metronic" />
                </div>
                <!--begin::Menu-->
                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-primary fw-bold py-4 fs-6 w-275px"
                    data-kt-menu="true">
                    <!--begin::Menu item-->
                    <div class="menu-item px-3">
                        <div class="menu-content d-flex align-items-center px-3">
                            <!--begin::Avatar-->
                            <div class="symbol symbol-50px me-5">
                                <img alt="User Connecté" src="https://cdn-icons-png.flaticon.com/512/847/847969.png" />

                            </div>
                            <!--end::Avatar-->
                            <!--begin::Username-->
                            <div class="d-flex flex-column">
                                <div class="fw-bolder d-flex align-items-center fs-5">
                                    {{ Auth::user()->nom }} {{ Auth::user()->prenom }}
                                    <span class="badge badge-light-success fw-bolder fs-8 px-2 py-1 ms-2">En
                                        ligne</span>
                                </div>
                                <div class="text-muted fw-bold">
                                    @php
                                        $role = Auth::user()->getRoleNames()->first();
                                        $roleName = match ($role) {
                                            'admin' => 'Administrateur',
                                            'technicien' => 'Technicien',
                                            'fermier' => 'Fermier',
                                            'chercheur' => 'Chercheur',
                                            default => ucfirst($role)
                                        };
                                    @endphp
                                    <span class="badge badge-light-primary">{{ $roleName }}</span>
                                </div>
                            </div>

                            <!--end::Username-->
                        </div>
                    </div>
                    <!--end::Menu item-->

                    <div class="separator my-2"></div>

                    <div class="menu-item px-5" data-kt-menu-trigger="hover" data-kt-menu-placement="left-start">
                        <a href="#" class="menu-link px-5">
                            <span class="menu-title position-relative">Langue
                                <span
                                    class="fs-8 rounded bg-light px-3 py-2 position-absolute translate-middle-y top-50 end-0">Français
                                    <img class="w-15px h-15px rounded-1 ms-2" src="assets/media/flags/france.svg"
                                        alt="" /></span></span>
                        </a>

                    </div>
                    <!--end::Menu item-->

                    <!--begin::Menu item-->
                    <div class="menu-item px-5">
                        <a href="#" id="logoutBtn" class="menu-link px-5">Déconnexion</a>
                    </div>
                    <!--end::Menu item-->
                </div>

            </div>
            <!--end::User -->
            <!--begin::Heaeder menu toggle-->
            {{-- <div class="d-flex align-items-stretch d-lg-none px-3 me-n3" title="Show header menu">
                <div class="topbar-item" id="kt_header_menu_mobile_toggle">
                    <i class="bi bi-text-left fs-1"></i>
                </div>
            </div> --}}
            <!--end::Heaeder menu toggle-->
        </div>
        <!--end::Toolbar wrapper-->
    </div>
    <!--end::Topbar-->
</div>

@push('scripts')
    <script>
        $(document).ready(function () {
            $(document).on('click', '#logoutBtn', function (e) {
                e.preventDefault();
                $.ajax({
                    url: "{{ route('logout') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Succès',
                            text: response.message || 'Déconnexion réussie',
                            timer: 1500,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });

                        setTimeout(() => {
                            window.location.href = "{{ route('login') }}";
                        }, 1500);
                    },
                    error: function (xhr) {
                        let message = 'Erreur lors de la déconnexion';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: message,
                            timer: 3000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    }
                });
            });
        });
    </script>
@endpush
<!--end::Wrapper-->