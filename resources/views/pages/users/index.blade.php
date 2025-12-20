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
            <form method="GET" action="{{ route('users.index') }}">
    <div class="d-flex align-items-center position-relative my-1">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            class="form-control form-control-solid w-250px"
            placeholder="Rechercher un utilisateur"
        >
    </div>
</form>
        </div>
        <div class="card-toolbar">
            <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                <!-- Filter -->
                <button type="button" class="btn btn-light-primary me-3"
                        data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                    <i class="bi bi-funnel me-1"></i> Filtrer
                </button>

                <div class="menu menu-sub menu-sub-dropdown w-300px"
                     data-kt-menu="true">
                    <form method="GET" action="{{ route('users.index') }}" class="px-7 py-5">

    {{-- garder la recherche si elle existe --}}
    <input type="hidden" name="search" value="{{ request('search') }}">

    <div class="mb-5">
        <label class="form-label fw-semibold">Rôle :</label>
        <select name="role" class="form-select form-select-solid">
            <option value="">Tous</option>
            <option value="technicien" {{ request('role') == 'technicien' ? 'selected' : '' }}>Technicien</option>
            <option value="chercheur" {{ request('role') == 'chercheur' ? 'selected' : '' }}>Chercheur</option>
            <option value="fermier" {{ request('role') == 'fermier' ? 'selected' : '' }}>Fermier</option>
            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrateur</option>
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
                <button type="button" class="btn btn-light-primary me-3"
                        data-bs-toggle="modal" data-bs-target="#export_fermes">
                    <i class="bi bi-upload"></i> Export
                </button>

                <!-- Bouton Add User -->
                <button type="button" class="btn btn-primary ms-3" data-bs-toggle="modal" data-bs-target="#addUserModal" >
                    <i class="bi bi-plus"></i> Add User
                </button>

                <!-- Modal Add User -->
                <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" action="{{ route('users.store') }}">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addUserModalLabel">Ajouter un utilisateur</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                                    <div class="mb-3">
                                        <label for="role" class="form-label">Role</label>
                                        <select name="role" class="form-select" required>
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
                                    <div class="mb-3 position-relative">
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
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                                    <button type="submit" class="btn btn-primary">Ajouter</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal Export -->
                <div class="modal fade" id="export_fermes" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                    <div class="modal-dialog modal-dialog-centered mw-500px">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="fw-bold">Exporter les utilisateurs</h2>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                            </div>
                            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                                <form id="kt_modal_export_users_form" action=""action="{{ route('users.export') }}" method="POST">
                                    @csrf
                                    <div class="fv-row mb-10">
                                        <label class="required fs-6 fw-semibold form-label mb-2">Sélectionner le format d'exportation</label>
                                        <select name="format" class="form-select form-select-solid fw-bold" required>
                                            <option value="">Sélectionner un format</option>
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

            </div>
        </div>
    </div>

    <!-- Card Body: Table -->
    <div class="card-body py-4">
        <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_users">
            <thead>
                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                    <th class="min-w-125px">Nom et Prénoms</th>
                    <th class="min-w-125px">Role</th>
                    <th class="min-w-125px">E-mail</th>
                    <th class="min-w-125px">Telephone</th>
                    <th class="text-end min-w-70px">Actions</th>
                </tr>
            </thead>
            <tbody class="fw-semibold text-gray-600">
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->nom }} {{ $user->prenom }}</td>
                    <td>{{ $user->getRoleNames()->first() ?? '-' }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->telephone }}</td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-light btn-active-light-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                Actions
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <!-- Modifier l'utilisateur -->
                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editUserModal-{{ $user->id }}">
                                        <i class="bi bi-pencil-square me-2"></i> Modifier
                                    </a>
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('users.destroy', $user->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-trash me-2"></i> Désactiver
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                <!-- Modal pour modifier un utilisateur -->
                <div class="modal fade" id="editUserModal-{{ $user->id }}" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" action="{{ route('users.update', $user->id) }}">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editUserModalLabel">Modifier l'utilisateur</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="nom" class="form-label">Nom</label>
                                        <input type="text" class="form-control" name="nom" value="{{ $user->nom }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="prenom" class="form-label">Prénom</label>
                                        <input type="text" class="form-control" name="prenom" value="{{ $user->prenom }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="role" class="form-label">Role</label>
                                        <select name="role" class="form-select" required>
                                            <option value="admin" {{ $user->hasRole('admin') ? 'selected' : '' }}>Administrateur</option>
                                            <option value="technicien" {{ $user->hasRole('technicien') ? 'selected' : '' }}>Technicien</option>
                                            <option value="chercheur" {{ $user->hasRole('chercheur') ? 'selected' : '' }}>Chercheur</option>
                                            <option value="fermier" {{ $user->hasRole('fermier') ? 'selected' : '' }}>Fermier</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">E-mail</label>
                                        <input type="email" class="form-control" name="email" value="{{ $user->email }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="telephone" class="form-label">Téléphone</label>
                                        <input type="text" class="form-control" name="telephone" value="{{ $user->telephone }}" required>
                                    </div>
                                    <div class="mb-3 position-relative">
                                        <label for="password" class="form-label">Mot de passe</label>
                                        <input type="password" class="form-control pe-5" name="password" id="password">
                                        <span
                                            class="position-absolute top-50 end-0 translate-middle-y pe-3"
                                            style="cursor: pointer; font-size: 1.2rem;"
                                            onclick="togglePassword()"
                                            title="Afficher / masquer le mot de passe"
                                        >
                                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const icon = document.getElementById('togglePasswordIcon');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var toastElList = document.querySelectorAll('.toast');
        var toastList = [...toastElList].map(toastEl => new bootstrap.Toast(toastEl));
        toastList.forEach(toast => toast.show());
    });
</script>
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