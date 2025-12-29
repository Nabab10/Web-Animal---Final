@extends('layouts.index')
@section('title', 'Fermes')

@section('toolbar')
    <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
        data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
        class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
        <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Fermes</h1>
    </div>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <h3 class="m-0">Liste des fermes</h3>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                    <thead>
                        <tr class="fw-bolder text-muted">
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Ville</th>
                            <th>Commune</th>
                            <th>Département</th>
                            <th>Propriétaire</th>
                            <th class="text-end">bovins</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($fermes as $ferme)
                            <tr>
                                <td>{{ $ferme->id }}</td>
                                <td class="fw-bolder">{{ $ferme->nom }}</td>
                                <td>{{ $ferme->ville ?? '-' }}</td>
                                <td>{{ $ferme->commune ?? '-' }}</td>
                                <td>{{ $ferme->departement ?? '-' }}</td>
                                <td>
                                    {{ $ferme->user?->prenom }} {{ $ferme->user?->nom }}
                                </td>
                                <td class="text-end">{{ $ferme->bovins_count ?? 0 }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Aucune ferme trouvée.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end">
                {{ $fermes->links() }}
            </div>
        </div>
    </div>
@endsection


