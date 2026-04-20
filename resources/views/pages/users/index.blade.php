@extends('layouts.index')
@section('title', 'Gestion des utilisateurs')

@section('toolbar')
    <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
        data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
        class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
        <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Gestion des utilisateurs</h1>
    </div>
@endsection

@section('content')
    <!-- Messages de succès et d'erreur -->
    <!-- Toast pour message de succès -->

    <div class="card">
        <!-- Card Header: Search + Buttons -->
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <form id="userSearchForm" class="d-flex align-items-center position-relative my-1">
                    <input type="text" id="userSearchInput" class="form-control form-control-solid w-250px"
                        placeholder="Rechercher un utilisateur">
                </form>
            </div>
            <div class="card-toolbar">
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!-- Filter -->
                    <button type="button" class="btn btn-light-primary me-3" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="bi bi-funnel me-1"></i> Filtrer
                    </button>

                    <div class="menu menu-sub menu-sub-dropdown w-300px" data-kt-menu="true">
                        <form method="GET" action="{{ route('users.index') }}" class="px-7 py-5">

                            {{-- garder la recherche si elle existe --}}
                            <input type="hidden" name="search" value="{{ request('search') }}">

                                                            <div class="mb-6">
                                    <label class="required fw-semibold mb-2">Rôle</label>

                                    <select 
                                        name="role" 
                                        class="form-select form-select-solid"
                                        data-control="select2"
                                       
                                        data-hide-search="false"
                                    >
                                        <option value="">Tous</option>

                                        <option value="technicien" {{ request('role') == 'technicien' ? 'selected' : '' }}>
                                            Technicien
                                        </option>

                                        <option value="chercheur" {{ request('role') == 'chercheur' ? 'selected' : '' }}>
                                            Chercheur
                                        </option>

                                        <option value="fermier" {{ request('role') == 'fermier' ? 'selected' : '' }}>
                                            Fermier
                                        </option>

                                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>
                                            Administrateur
                                        </option>
                                    </select>
                                </div>

                            <div class="d-flex justify-content-end">
                                {{-- ANNULER : enlève les filtres --}}
                                <a href="{{ route('users.index') }}" class="btn btn-light me-3" data-kt-menu-dismiss="true">
                                    Annuler
                                </a>

                                {{-- APPLIQUER --}}
                                <button type="submit" class="btn btn-primary">
                                    Appliquer
                                </button>
                            </div>
                        </form>

                    </div>

                    <!-- Bouton Export -->
                    @can('users.export')
                        <button type="button" class="btn btn-light-primary me-3" data-bs-toggle="modal"
                            data-bs-target="#export_fermes">
                            <i class="bi bi-upload"></i> Exporter
                        </button>
                    @endcan

                    <!-- Bouton Add User -->
                    @can('users.create')
                        <button type="button" class="btn btn-primary ms-3" data-bs-toggle="modal"
                            data-bs-target="#addUserModal">
                            <i class="bi bi-plus"></i> Ajouter un utilisateur
                        </button>
                    @endcan

                    <!-- Modal Add User -->
                    @can('users.create')
                        <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel"
                            aria-hidden="true" data-bs-backdrop="static">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('users.store') }}">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addUserModalLabel">Ajouter un utilisateur</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="nom" class="form-label">Nom</label>
                                                <input type="text" class="form-control" name="nom" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="prenom" class="form-label">Prénom</label>
                                                <input type="text" class="form-control" name="prenom" required>
                                            </div>
                                           
                                            <div class="mb-6">
                                                <label class="required fw-semibold mb-2">Rôle</label>

                                                <select 
                                                    name="role" 
                                                    class="form-select"
                                                    data-control="select2"
                                                    data-placeholder="Choisir un rôle"
                                                    data-hide-search="false"
                                                    required
                                                >
                                                    <option></option>

                                                    <option value="admin">Administrateur</option>
                                                    <option value="technicien">Technicien</option>
                                                    <option value="chercheur">Chercheur</option>
                                                    <option value="fermier">Fermier</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="email" class="form-label">E-mail</label>
                                                <input type="email" class="form-control" name="email" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="telephone" class="form-label">Téléphone</label>
                                                <input type="text" class="form-control" name="telephone" required>
                                            </div>
                                            <!-- <div class="mb-3 position-relative">
                                                <label for="password" class="form-label">Mot de passe</label>
                                                <input type="password" class="form-control pe-5" name="password" id="password" required>
                                                <span
                                                    class="position-absolute top-50 end-0 translate-middle-y pe-3"
                                                    style="cursor: pointer; font-size: 1.2rem;"
                                                    onclick="togglePassword()"
                                                    title="Afficher / masquer le mot de passe"
                                                >
                                                    <i class="bi bi-eye" id="togglePasswordIcon"></i>
                                                </span>
                                            </div> -->
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-primary">Ajouter</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endcan
                    <!-- Modal Export -->
                    @can('users.export')
                        <div class="modal fade" id="export_fermes" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
                            data-bs-keyboard="false">
                            <div class="modal-dialog modal-dialog-centered mw-500px">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h2 class="fw-bold">Exporter les utilisateurs</h2>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Fermer"></button>
                                    </div>
                                    <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                                        <form id="kt_modal_export_users_form" action="{{ route('users.export') }}"
                                            method="POST">
                                            @csrf
                                            <div class="mb-6">
                                                <label class="required fw-semibold mb-2">Format d’export</label>
                                                
                                                <select 
                                                    name="format" 
                                                    class="form-select form-select-solid"
                                                    data-control="select2"
                                                    data-placeholder="Choisir"
                                                    data-hide-search="true"
                                                    required
                                                >
                                                    <option></option>
                                                    <option value="excel">Excel</option>
                                                    <option value="pdf">PDF</option>
                                                </select>
                                            </div>
                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary">
                                                    Exporter
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endcan

                </div>
            </div>
        </div>

        <!-- Card Body: Table -->
        <div class="card-body py-4">
            <div id="users-datapart">
                @include('pages.users.datapart', ['users' => $users])
            </div>

        </div>
    </div>
@endsection

@if(session('alert'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: "{{ session('alert.type') }}",
                title: "{{ session('alert.type') === 'success' ? 'Succès' : 'Erreur' }}",
                text: "{{ session('alert.message') }}",
                confirmButtonText: 'OK'
            });
        });
    </script>
@endif

<script>
    function toggleEditPassword(userId) {
        const input = document.getElementById('editPassword' + userId);
        const icon = document.getElementById('toggleEditPasswordIcon' + userId);

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

</script>

@section('scripts')
    @include('pages.users.script')
@endsection