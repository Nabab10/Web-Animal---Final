@extends('layouts.index')
@section('title', 'Fiche technique - Bovin')

@section('toolbar')
<div id="kt_toolbar_container" class="container-fluid d-flex align-items-center justify-content-between">

    <!-- Gauche -->
    <div class="d-flex align-items-center">
        <a href="{{ route('fermes.show', $bovin->ferme) }}" class="btn btn-light-primary me-3">
            <i class="bi bi-arrow-left me-2"></i> Retour
        </a>

        <h1 class="text-dark fw-bolder fs-3 my-1 mb-0">
            Fiche technique - {{ $bovin->nom }}
        </h1>
    </div>

    <!-- Droite (collé au bord) -->
    <div>
        <a href="{{ route('bovins.download', $bovin->id) }}"
        id="btn-download"
        class="btn btn-primary">

            <span class="indicator-label">
                <i class="bi bi-download me-2"></i> Télécharger la fiche
            </span>

            <span class="indicator-progress" style="display:none;">
                Chargement...
                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
            </span>

        </a>
    </div>

</div>
@endsection


@section('content')
    <div class="card">
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <div class="d-flex flex-column">
                    <span class="fw-bold fs-4">{{ $bovin->nom }}</span>
                    <span class="text-muted fs-7">
                        Ferme : {{ $bovin->ferme?->nom }}
                        · Propriétaire : {{ $bovin->ferme?->user?->prenom }} {{ $bovin->ferme?->user?->nom }}
                    </span>
                </div>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('fermes.show', $bovin->ferme) }}" class="btn btn-light-primary">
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
                            <span class="badge badge-light-info fw-bold">{{ $bovin->numero_identification ?? '-' }}</span>
                        </div>
                        <div class="text-gray-700">Sexe :
                            <span class="badge {{ $bovin->sexe === 'M' ? 'badge-light-primary' : 'badge-light-danger' }}">
                                {{ $bovin->sexe }}
                            </span>
                        </div>
                        <div class="text-gray-700 mt-2">Date de naissance : <span class="fw-semibold">{{ $bovin->date_naissance }}</span></div>
                        <div class="text-gray-700 mt-2">Age : <span class="fw-semibold">{{ $bovin->age_formated }} jours</span></div>
                        <div class="text-gray-700 mt-2">Race : <span class="fw-semibold">{{ optional($bovin->race)->nom ?? '-' }}</span></div>
                        <div class="text-gray-700 mt-2">Nom du parent : <span class="fw-semibold">{{ $bovin->parent?->nom ?? '—' }}</span></div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-4 bg-light rounded">
                        <div class="fw-bold mb-2">Localisation ferme</div>
                        <div class="text-gray-700">
                            {{ $bovin->ferme?->ville ?? '-' }}, {{ $bovin->ferme?->commune ?? '-' }}, {{ $bovin->ferme?->departement ?? '-' }}
                        </div>
                        <div class="text-gray-700 mt-2">
                            Coordonnées :
                            <span class="badge badge-light-info fw-semibold">
                                {{ number_format((float) ($bovin->ferme?->latitude ?? 0), 4) }},
                                {{ number_format((float) ($bovin->ferme?->longitude ?? 0), 4) }}
                            </span>
                        </div>
                        <div class="text-gray-700 mt-2">
    @forelse($bovin->images as $img)
        <img
            src="{{ asset('storage/' . $img->chemin) }}"
            alt="Image du bovin"
            class="img-fluid rounded shadow-sm mb-2"
            style="max-height: 220px; object-fit: cover; width: 100%;"
        >
    @empty
        <div class="text-muted text-center py-3 ">
            Aucune image disponible
        </div>
    @endforelse
</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
@include('pages.bovins.script')
@endpush


