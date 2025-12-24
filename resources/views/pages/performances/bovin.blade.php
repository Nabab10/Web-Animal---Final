@extends('layouts.index')

@section('title', 'Bovins de la ferme')

@section('toolbar')
<div data-kt-swapper="true"
     data-kt-swapper-mode="prepend"
     data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
     class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Bovins de la ferme : {{ $ferme->nom ?? '-' }}
    </h1>
</div>
@endsection

@section('content')
<div class="card card-flush">
    <!-- Header -->
    <div class="card-header align-items-center py-5 gap-2 gap-md-5">
        <div class="card-title">
            <div class="d-flex align-items-center position-relative my-1">
                <span class="svg-icon svg-icon-1 position-absolute ms-4">
                    <i class="bi bi-search fs-3"></i>
                </span>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       class="form-control form-control-solid w-250px ps-14"
                       placeholder="Rechercher un bovin" />
            </div>
        </div>

        <div class="card-toolbar">
            <a href="#" class="btn btn-light-primary">
                <i class="bi bi-download"></i> Exporter
            </a>
        </div>
    </div>

    <!-- Body -->
    <div class="card-body pt-0">
        <table class="table align-middle table-row-dashed fs-6 gy-5">
            <thead>
                <tr class="text-start text-muted fw-bold fs-7 text-uppercase">
                    <th>Nom</th>
                    <th>Numéro d'identification</th>
                    <th>Sexe</th>
                    <th>Date naissance</th>
                    <th>Propriétaire</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 fw-semibold">
                @forelse($boeufs as $boeuf)
                    <tr>
                        <td>{{ $boeuf->nom }}</td>
                        <td>{{ $boeuf->numero_identification ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $boeuf->sexe === 'M' ? 'badge-light-primary' : 'badge-light-danger' }}">
                                {{ $boeuf->sexe }}
                            </span>
                        </td>
                        <td>{{ $boeuf->date_naissance }}</td>
                        <td>{{ $ferme->user?->prenom }} {{ $ferme->user?->nom }}</td>
                        <td class="text-end">
                            <a href="{{ route('performances.show', $boeuf) }}" class="btn btn-light btn-sm">Détails</a>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Aucun bovin trouvé pour cette ferme.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-5">
            {{ $boeufs->links('pagination.custom') }}
        </div>
    </div>
</div>
@endsection
