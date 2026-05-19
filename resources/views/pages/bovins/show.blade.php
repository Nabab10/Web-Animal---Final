@extends('layouts.index')
@section('title', 'Fiche technique - Bovin')

@section('toolbar')
<div id="kt_toolbar_container" class="container-fluid d-flex align-items-center justify-content-between">

    <div class="d-flex align-items-center">
        <a href="{{ route('fermes.show', $bovin->ferme) }}" class="btn btn-light-primary me-3">
            <i class="bi bi-arrow-left me-2"></i> Retour
        </a>

        <h1 class="text-dark fw-bolder fs-3 my-1 mb-0">
            Fiche technique - {{ $bovin->nom }}
        </h1>
    </div>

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

@push('styles')
<style>
    .bovin-fiche-section-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #181c32;
        margin-bottom: 1rem;
    }

    .bovin-fiche-row {
        font-size: 1.075rem;
        color: #3f4254;
        margin-bottom: 0.9rem;
        line-height: 1.55;
    }

    .bovin-fiche-row:last-child {
        margin-bottom: 0;
    }

    .bovin-fiche-value {
        font-weight: 600;
        color: #181c32;
    }

    .bovin-fiche-block {
        padding: 1.5rem;
    }

    .bovin-photo-frame {
        aspect-ratio: 4 / 3;
        min-height: 320px;
        background: #f5f8fa;
    }

    .bovin-photo-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        background: #fff;
    }

    .bovin-carousel .carousel-control-prev,
    .bovin-carousel .carousel-control-next {
        width: 12%;
    }

    .bovin-carousel-indicators {
        margin-bottom: 0.5rem;
    }

    .bovin-carousel-thumb {
        width: 72px;
        height: 72px;
        opacity: 0.55;
        transition: opacity 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        background: #fff;
    }

    .bovin-carousel-thumb:hover,
    .bovin-carousel-thumb.active {
        opacity: 1;
        box-shadow: 0 0 0 2px var(--bs-primary);
        transform: translateY(-1px);
    }

    .bovin-carousel-thumb-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    @media (min-width: 992px) {
        .bovin-photo-frame {
            min-height: 400px;
        }
    }
</style>
@endpush

@section('content')
    <div class="card">
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <div class="d-flex flex-column">
                    <span class="fw-bold fs-4">{{ $bovin->nom }}</span>
                    <span class="text-muted fs-6">
                        Ferme : {{ $bovin->ferme?->nom }}
                        · Propriétaire : {{ $bovin->ferme?->user?->prenom }} {{ $bovin->ferme?->user?->nom }}
                    </span>
                </div>
            </div>
         
        </div>

        <div class="card-body">
            <div class="row g-6 align-items-start">
                {{-- Colonne gauche : informations + localisation --}}
                <div class="col-lg-5">
                    <div class="bg-light rounded bovin-fiche-block mb-4">
                        <div class="bovin-fiche-section-title">Informations</div>
                        <div class="bovin-fiche-row">
                            Numéro d'identification :
                            <span class="badge badge-light-info fw-bold fs-6">{{ $bovin->numero_identification ?? '-' }}</span>
                        </div>
                        <div class="bovin-fiche-row">
                            Sexe :
                            <span class="badge fs-6 {{ $bovin->sexe === 'M' ? 'badge-light-primary' : 'badge-light-danger' }}">
                                {{ $bovin->sexe }}
                            </span>
                        </div>
                        <div class="bovin-fiche-row">
                            Date de naissance : <span class="bovin-fiche-value">{{ $bovin->date_naissance }}</span>
                        </div>
                        <div class="bovin-fiche-row">
                            Âge : <span class="bovin-fiche-value">{{ $bovin->age_formated }} jours</span>
                        </div>
                        <div class="bovin-fiche-row">
                            Race : <span class="bovin-fiche-value">{{ optional($bovin->race)->nom ?? '-' }}</span>
                        </div>
                        <div class="bovin-fiche-row">
                            Provenance : <span class="bovin-fiche-value">{{ optional($bovin->provenance)->nom ?? '-' }}</span>
                        </div>
                        <div class="bovin-fiche-row">
                            Nom du parent : <span class="bovin-fiche-value">{{ $bovin->parent?->nom ?? '—' }}</span>
                        </div>
                    </div>

                    <div class="bg-light rounded bovin-fiche-block">
                        <div class="bovin-fiche-section-title">Localisation ferme</div>
                        <div class="bovin-fiche-row">
                            <span class="bovin-fiche-value">
                                {{ $bovin->ferme?->ville ?? '-' }}, {{ $bovin->ferme?->commune ?? '-' }}, {{ $bovin->ferme?->departement ?? '-' }}
                            </span>
                        </div>
                        <div class="bovin-fiche-row">
                            Coordonnées :
                            <span class="badge badge-light-info fw-semibold fs-6">
                                {{ number_format((float) ($bovin->ferme?->latitude ?? 0), 4) }},
                                {{ number_format((float) ($bovin->ferme?->longitude ?? 0), 4) }}
                            </span>
                        </div>
                    </div>

                    @if ($bovin->morphologie)
                        <div class="bg-light rounded bovin-fiche-block mt-4">
                            <div class="bovin-fiche-section-title">Morphologie physique</div>
                            <div class="bovin-fiche-row">
                                Couleur de robe : <span class="bovin-fiche-value">{{ $bovin->morphologie->couleur_robe ?? '-' }}</span>
                            </div>
                            <div class="bovin-fiche-row">
                                Motif de robe : <span class="bovin-fiche-value">{{ $bovin->morphologie->motif_robe ?? '-' }}</span>
                            </div>
                            <div class="bovin-fiche-row">
                                Couleur de peau : <span class="bovin-fiche-value">{{ $bovin->morphologie->couleur_peau ?? '-' }}</span>
                            </div>
                            <div class="bovin-fiche-row">
                                Taille : <span class="bovin-fiche-value">{{ $bovin->morphologie->taille_cm ? $bovin->morphologie->taille_cm . ' cm' : '-' }}</span>
                            </div>
                            <div class="bovin-fiche-row">
                                Longueur : <span class="bovin-fiche-value">{{ $bovin->morphologie->longueur_cm ? $bovin->morphologie->longueur_cm . ' cm' : '-' }}</span>
                            </div>
                            <div class="bovin-fiche-row">
                                Cornes : <span class="bovin-fiche-value">{{ $bovin->morphologie->presence_cornes ?? '-' }}</span>
                            </div>
                            <div class="bovin-fiche-row">
                                Taille des cornes : <span class="bovin-fiche-value">{{ $bovin->morphologie->taille_cornes_cm ? $bovin->morphologie->taille_cornes_cm . ' cm' : '-' }}</span>
                            </div>
                            <div class="bovin-fiche-row">
                                Forme des cornes : <span class="bovin-fiche-value">{{ $bovin->morphologie->forme_cornes ?? '-' }}</span>
                            </div>
                            <div class="bovin-fiche-row">
                                Bosse : <span class="bovin-fiche-value">{{ $bovin->morphologie->presence_bosse ?? '-' }}</span>
                            </div>
                            <div class="bovin-fiche-row">
                                Taille de la bosse : <span class="bovin-fiche-value">{{ $bovin->morphologie->taille_bosse ?? '-' }}</span>
                            </div>
                            <div class="bovin-fiche-row">
                                Forme des oreilles : <span class="bovin-fiche-value">{{ $bovin->morphologie->forme_oreilles ?? '-' }}</span>
                            </div>
                            <div class="bovin-fiche-row">
                                État général : <span class="bovin-fiche-value">{{ $bovin->morphologie->etat_general ?? '-' }}</span>
                            </div>
                            <div class="bovin-fiche-row">
                                Score corporel : <span class="bovin-fiche-value">{{ $bovin->morphologie->score_corporel ?? '-' }}</span>
                            </div>
                            <div class="bovin-fiche-row">
                                Particularités : <span class="bovin-fiche-value">{{ $bovin->morphologie->particularites ?? '-' }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Colonne droite : photos --}}
                @php($bovinImages = $bovin->images)
                <div class="col-lg-7">
                    <div class="bg-light rounded bovin-fiche-block h-100">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <span class="bovin-fiche-section-title mb-0">Photos du bovin</span>
                            @if ($bovinImages->count() > 0)
                                <span class="badge badge-light-primary fs-6">
                                    {{ $bovinImages->count() }} {{ $bovinImages->count() > 1 ? 'photos' : 'photo' }}
                                </span>
                            @endif
                        </div>

                        @if ($bovinImages->isEmpty())
                            <div class="text-muted text-center py-5 rounded border border-dashed bg-white fs-6">
                                <i class="bi bi-image fs-1 d-block mb-2 opacity-50"></i>
                                Aucune image disponible
                            </div>
                        @elseif ($bovinImages->count() === 1)
                            @php($img = $bovinImages->first())
                            <div class="bovin-photo-frame rounded overflow-hidden shadow-sm bg-white">
                                <img
                                    src="{{ asset('storage/' . $img->chemin) }}"
                                    alt="Photo de {{ $bovin->nom }}"
                                    class="bovin-photo-img"
                                >
                            </div>
                        @else
                            <div id="bovinCarousel{{ $bovin->id }}" class="carousel slide bovin-carousel" data-bs-ride="false">
                                <div class="carousel-indicators bovin-carousel-indicators">
                                    @foreach ($bovinImages as $index => $img)
                                        <button
                                            type="button"
                                            data-bs-target="#bovinCarousel{{ $bovin->id }}"
                                            data-bs-slide-to="{{ $index }}"
                                            class="{{ $index === 0 ? 'active' : '' }}"
                                            aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                            aria-label="Photo {{ $index + 1 }}"
                                        ></button>
                                    @endforeach
                                </div>

                                <div class="carousel-inner rounded overflow-hidden shadow-sm bovin-photo-frame bg-white">
                                    @foreach ($bovinImages as $index => $img)
                                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                            <img
                                                src="{{ asset('storage/' . $img->chemin) }}"
                                                class="bovin-photo-img"
                                                alt="Photo {{ $index + 1 }} de {{ $bovin->nom }}"
                                            >
                                        </div>
                                    @endforeach
                                </div>

                                <button class="carousel-control-prev" type="button"
                                    data-bs-target="#bovinCarousel{{ $bovin->id }}" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Précédent</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                    data-bs-target="#bovinCarousel{{ $bovin->id }}" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Suivant</span>
                                </button>
                            </div>

                            <div class="d-flex justify-content-center gap-2 mt-3 flex-wrap bovin-carousel-thumbs">
                                @foreach ($bovinImages as $index => $img)
                                    <button
                                        type="button"
                                        class="bovin-carousel-thumb {{ $index === 0 ? 'active' : '' }}"
                                        data-bs-target="#bovinCarousel{{ $bovin->id }}"
                                        data-bs-slide-to="{{ $index }}"
                                        aria-label="Voir la photo {{ $index + 1 }}"
                                    >
                                        <img
                                            src="{{ asset('storage/' . $img->chemin) }}"
                                            alt=""
                                            class="bovin-carousel-thumb-img"
                                        >
                                    </button>
                                @endforeach
                            </div>

                            <div class="text-center text-muted fs-6 mt-3">
                                <span id="bovinCarouselCounter{{ $bovin->id }}">1</span> / {{ $bovinImages->count() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@include('pages.bovins.script')
@if ($bovin->images->count() > 1)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const carouselEl = document.getElementById('bovinCarousel{{ $bovin->id }}');
        const counterEl = document.getElementById('bovinCarouselCounter{{ $bovin->id }}');
        const thumbButtons = document.querySelectorAll('.bovin-carousel-thumbs .bovin-carousel-thumb');

        if (!carouselEl || !counterEl || typeof bootstrap === 'undefined') {
            return;
        }

        carouselEl.addEventListener('slid.bs.carousel', function (event) {
            const index = event.to + 1;
            counterEl.textContent = index;

            thumbButtons.forEach(function (btn, i) {
                btn.classList.toggle('active', i === event.to);
            });
        });
    });
</script>
@endif
@endpush

