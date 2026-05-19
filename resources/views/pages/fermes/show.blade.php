@extends('layouts.index')
@section('title', 'Détails ferme')

@section('toolbar')
    <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
        data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
        class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">

        <!-- Bouton Retour -->
        <a href="{{ route('home') }}" class="btn btn-light-primary me-3">
            <i class="bi bi-arrow-left me-2"></i> Retour
        </a>

        <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
            Détails - {{ $ferme->nom }}
        </h1>
    </div>
@endsection

@section('content')
    <div class="card mb-6">
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <div class="d-flex flex-column">
                    <span class="fw-bold fs-4">{{ $ferme->nom }}</span>
                    <span class="text-muted fs-7">
                        Propriétaire : {{ $ferme->user?->prenom }} {{ $ferme->user?->nom }}
                        · {{ $ferme->ville ?? '-' }}, {{ $ferme->commune ?? '-' }}, {{ $ferme->departement ?? '-' }}
                    </span>
                </div>
            </div>
            <div class="card-toolbar">
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!-- Barre de recherche -->
                    <form id="bovinsearchForm" class="d-flex align-items-center position-relative my-1 me-3">
                        <span class="position-absolute ms-3">
                            <i class="ki-outline ki-magnifier fs-3"></i>
                        </span>
                        <input type="text" id="bovinsearchInput" name="search"
                            class="form-control form-control-solid ps-5 w-250px" placeholder="Rechercher un bovin"
                            value="{{ request('search') }}">
                    </form>

                    <!-- Bouton Export -->
                    @can('bovins.export')
                        <button type="button" class="btn btn-light-primary me-3" data-bs-toggle="modal"
                            data-bs-target="#export_bovins">
                            <i class="bi bi-download me-2"></i> Exporter
                        </button>
                    @endcan
                </div>
            </div>
        </div>

        <div class="card-body py-4">
            <div id="bovins-datapart-container">
                @include('pages.fermes.datapart', [
                                    'bovins'        => $bovins,
                                ])
            </div>
        </div>
    </div>
   @include('pages.fermes.export')
@php
    $totalStats = max((int) ($totalbovins ?? 0), 1);
    $topSexeIndex = collect($pieSexeSeries ?? [])->search(max($pieSexeSeries ?? [0]));
    $topRaceIndex = collect($pieRaceSeries ?? [])->search(max($pieRaceSeries ?? [0]));
    $topProvenanceIndex = collect($pieProvenanceSeries ?? [])->search(max($pieProvenanceSeries ?? [0]));
    $topSexeIndex = $topSexeIndex === false ? 0 : $topSexeIndex;
    $topRaceIndex = $topRaceIndex === false ? 0 : $topRaceIndex;
    $topProvenanceIndex = $topProvenanceIndex === false ? 0 : $topProvenanceIndex;
    $topSexeValue = (int) (($pieSexeSeries ?? [])[$topSexeIndex] ?? 0);
    $topRaceValue = (int) (($pieRaceSeries ?? [])[$topRaceIndex] ?? 0);
    $topProvenanceValue = (int) (($pieProvenanceSeries ?? [])[$topProvenanceIndex] ?? 0);
    $topSexePercent = $totalbovins > 0 ? round(($topSexeValue / $totalbovins) * 100) : 0;
    $topRacePercent = $totalbovins > 0 ? round(($topRaceValue / $totalbovins) * 100) : 0;
    $topProvenancePercent = $totalbovins > 0 ? round(($topProvenanceValue / $totalbovins) * 100) : 0;
@endphp
<div class="row g-5 g-xl-8">
    <div class="col-xl-4">
<div class="card bg-light-success card-xl-stretch mb-xl-8">
    <div class="card-body my-3">
        <a href="#" class="card-title fw-bold text-success fs-5 mb-3 d-block">
            Répartition par sexe
        </a>
        
        <div class="py-1">
            <span class="text-gray-900 fs-1 fw-bold me-2">{{ $topSexePercent }}%</span>
            
            <span class="fw-semibold text-muted fs-7">
                {{ ($pieSexeLabels ?? [])[$topSexeIndex] ?? 'Aucune donnée' }} · {{ $topSexeValue }} bovin(s)
            </span>
        </div>

        <div class="progress h-7px bg-success bg-opacity-50 mt-7">
            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $topSexePercent }}%" aria-valuenow="{{ $topSexePercent }}" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
    </div>
</div>
    </div>

    <div class="col-xl-4">
<div class="card bg-light-warning card-xl-stretch mb-xl-8">
    <div class="card-body my-3">
        <a href="#" class="card-title fw-bold text-warning fs-5 mb-3 d-block">
            Répartition par race
        </a>
        
        <div class="py-1">
            <span class="text-gray-900 fs-1 fw-bold me-2">{{ $topRacePercent }}%</span>
            
            <span class="fw-semibold text-muted fs-7">
                {{ ($pieRaceLabels ?? [])[$topRaceIndex] ?? 'Aucune donnée' }} · {{ $topRaceValue }} bovin(s)
            </span>
        </div>

        <div class="progress h-7px bg-warning bg-opacity-50 mt-7">
            <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $topRacePercent }}%" aria-valuenow="{{ $topRacePercent }}" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
    </div>
</div>
    </div>

    <div class="col-xl-4">
<div class="card bg-light-primary card-xl-stretch mb-5 mb-xl-8">
    <div class="card-body my-3">
        <a href="#" class="card-title fw-bold text-primary fs-5 mb-3 d-block">
            Répartition par provenance
        </a>
        
        <div class="py-1">
            <span class="text-gray-900 fs-1 fw-bold me-2">{{ $topProvenancePercent }}%</span>
            
            <span class="fw-semibold text-muted fs-7">
                {{ ($pieProvenanceLabels ?? [])[$topProvenanceIndex] ?? 'Aucune donnée' }} · {{ $topProvenanceValue }} bovin(s)
            </span>
        </div>

        <div class="progress h-7px bg-primary bg-opacity-50 mt-7">
            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $topProvenancePercent }}%" aria-valuenow="{{ $topProvenancePercent }}" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
    </div>
</div>
    </div>
</div>
@endsection

<script>
    document.getElementById('kt_modal_export_bovins_form').addEventListener('submit', function (e) {
        e.preventDefault();
        this.submit();
    });
</script>
@section('scripts')
@include('pages.fermes.script')
@endsection
