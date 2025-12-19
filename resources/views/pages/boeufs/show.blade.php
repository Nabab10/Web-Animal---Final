@extends('layouts.index')
@section('title', 'Fiche technique - Bovin')

@section('toolbar')
    <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
        data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
        class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
        <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
            Fiche technique - {{ $boeuf->nom }}
        </h1>
    </div>
@endsection

@section('content')
    <div class="card">
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <div class="d-flex flex-column">
                    <span class="fw-bold fs-4">{{ $boeuf->nom }}</span>
                    <span class="text-muted fs-7">
                        Ferme : {{ $boeuf->ferme?->nom }}
                        · Propriétaire : {{ $boeuf->ferme?->user?->prenom }} {{ $boeuf->ferme?->user?->nom }}
                    </span>
                </div>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('fermes.show', $boeuf->ferme) }}" class="btn btn-light-primary">
                    Retour à la ferme
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-6">
                <div class="col-md-6">
                    <div class="p-4 bg-light rounded">
                        <div class="fw-bold mb-2">Informations</div>
                        <div class="text-gray-700 mb-2">
                            Numéro d'identification :
                            <span class="badge badge-light-info fw-bold">{{ $boeuf->numero_identification ?? '-' }}</span>
                        </div>
                        <div class="text-gray-700">Sexe :
                            <span class="badge {{ $boeuf->sexe === 'M' ? 'badge-light-primary' : 'badge-light-danger' }}">
                                {{ $boeuf->sexe }}
                            </span>
                        </div>
                        <div class="text-gray-700 mt-2">Date de naissance : <span class="fw-semibold">{{ $boeuf->date_naissance }}</span></div>
                        <div class="text-gray-700 mt-2">Date début vie : <span class="fw-semibold">{{ $boeuf->date_debut_vie }}</span></div>
                        <div class="text-gray-700 mt-2">Date fin vie : <span class="fw-semibold">{{ $boeuf->date_fin_vie }}</span></div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-4 bg-light rounded">
                        <div class="fw-bold mb-2">Localisation ferme</div>
                        <div class="text-gray-700">
                            {{ $boeuf->ferme?->ville ?? '-' }}, {{ $boeuf->ferme?->commune ?? '-' }}, {{ $boeuf->ferme?->departement ?? '-' }}
                        </div>
                        <div class="text-gray-700 mt-2">
                            Coordonnées :
                            <span class="badge badge-light-info fw-semibold">
                                {{ number_format((float) ($boeuf->ferme?->latitude ?? 0), 4) }},
                                {{ number_format((float) ($boeuf->ferme?->longitude ?? 0), 4) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


