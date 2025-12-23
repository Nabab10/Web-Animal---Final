@extends('layouts.index')

@section('title', 'Suivi Sanitaire')

@section('toolbar')
<div data-kt-swapper="true"
     data-kt-swapper-mode="prepend"
     data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
     class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Espace - Suivi Sanitaire
    </h1>
</div>
@endsection

@section('content')
<div class="card">

    <!-- 🔍 HEADER : Recherche + Filtre -->
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            <form id="userSearchForm" class="d-flex align-items-center position-relative my-1">
                <input type="text"
                       id="userSearchInput"
                       class="form-control form-control-solid w-250px"
                       placeholder="Rechercher un utilisateur">
            </form>
        </div>

        <div class="card-toolbar">
            <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">

                <!-- Filter Button -->
                <button type="button" class="btn btn-light-primary me-3"
                        data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                    <i class="bi bi-funnel me-1"></i> Filtrer
                </button>

                <!-- Filter Dropdown -->
                <div class="menu menu-sub menu-sub-dropdown w-300px" data-kt-menu="true">
                    <form method="GET" action="" class="px-7 py-5">
                        <input type="hidden" name="search" value="">

                        <div class="mb-5">
                            <label class="form-label fw-semibold">Statut :</label>
                            <select name="role" class="form-select form-select-solid">
                                <option value="">Tous</option>
                                <option value="technicien">Malade</option>
                                <option value="chercheur">Santé</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end">
                            <!-- Annuler -->
                            <a href="" class="btn btn-light me-3" data-kt-menu-dismiss="true">
                                Annuler
                            </a>

                            <!-- Appliquer -->
                            <button type="submit" class="btn btn-primary">
                                Appliquer
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- 📋 TABLE -->
    <div class="card-body pt-0">
        <table class="table align-middle table-row-dashed fs-6 gy-5">
            <thead>
                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                    <th>Nom</th>
                    <th>Maladie</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody class="fw-semibold text-gray-600">

                @forelse($boeufs as $boeuf)
                <tr>
                    <td>{{ $boeuf->nom }}</td>
                    <td>
                        @if($boeuf->sanitaires->isNotEmpty())
    <span class="badge badge-danger">{{ $boeuf->sanitaires->first()->maladie }}</span>
@else
    <span class="badge badge-success">Santé</span>
@endif

                    </td>
                    <td class="text-end">
                        <!-- Actions Dropdown -->
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                Action
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
    <a class="dropdown-item" href="{{ route('pages.boeufs.details', $boeuf->id) }}">
        <i class="bi bi-eye me-2"></i> Détails
    </a>
</li>

    <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#addVaccinationModal-{{ $boeuf->id }}">
        <i class="bi bi-shield-check me-2"></i> Vaccination
    </button>
</li>
<li>
    <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#addTraitementModal-{{ $boeuf->id }}">
        <i class="bi bi-bandaid me-2"></i> Traitement
    </button>
</li>
                                <li>
                                    <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#addMaladieModal-{{ $boeuf->id }}">
                                        <i class="bi bi-bandaid me-2"></i> Maladie
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>

                <!-- Modal Maladie -->
                <div class="modal fade" id="addMaladieModal-{{ $boeuf->id }}" tabindex="-1" aria-labelledby="addMaladieModalLabel-{{ $boeuf->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" action="{{ route('sanitaires.store') }}">
                                @csrf
                                <input type="hidden" name="boeuf_id" value="{{ $boeuf->id }}">
                                <div class="modal-header">
                                    <h5 class="modal-title">Declarer une Maladie pour {{ $boeuf->nom }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="maladie" class="form-label">Maladie</label>
                                        <input type="text" class="form-control" name="maladie" required>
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

                <!-- Modal Vaccination -->
<div class="modal fade" id="addVaccinationModal-{{ $boeuf->id }}" tabindex="-1" aria-labelledby="addVaccinationModalLabel-{{ $boeuf->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('vaccinations.store') }}">
                @csrf
                <input type="hidden" name="boeuf_id" value="{{ $boeuf->id }}">
                <div class="modal-header">
                    <h5 class="modal-title">Déclarer une Vaccination pour {{ $boeuf->nom }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="date_vaccination" class="form-label">Date de Vaccination</label>
                        <input type="date" class="form-control" name="date_vaccination" required>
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

<!-- Modal Traitement -->
<div class="modal fade" id="addTraitementModal-{{ $boeuf->id }}" tabindex="-1" aria-labelledby="addTraitementModalLabel-{{ $boeuf->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('traitements.store') }}">
                @csrf
                <input type="hidden" name="boeuf_id" value="{{ $boeuf->id }}">
                <div class="modal-header">
                    <h5 class="modal-title">Déclarer un Traitement pour {{ $boeuf->nom }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="date_traitement" class="form-label">Date du Traitement</label>
                        <input type="date" class="form-control" name="date_traitement" required>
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


                @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Aucun bovin trouvé</td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

</div>

@endsection
@if(session('alert'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: "{{ session('alert.type') }}", // success, error, warning, etc.
            title: "{{ session('alert.type') === 'success' ? 'Succès' : 'Erreur' }}",
            text: "{{ session('alert.message') }}",
            confirmButtonText: 'OK'
        });
    });
</script>
@endif


