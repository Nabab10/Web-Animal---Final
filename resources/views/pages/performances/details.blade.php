@extends('layouts.index')

@section('title', 'Détails du Bœuf')

@section('toolbar')
<div data-kt-swapper="true" data-kt-swapper-mode="prepend"
    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
    <a href="{{ route('pages.performances.bovin', $bovin->ferme) }}" class="btn btn-light-primary me-3">
            <i class="bi bi-arrow-left me-2"></i> Retour
        </a>
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Détails pour : {{ $bovin->nom ?? '-' }}
    </h1>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-body">

        {{-- Poids de l'animal --}}
        <h3>Poids de l'animal</h3>
        <table class="table table-striped">
            <thead>
                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                    <th>Intervention</th>
                    <th>Catégorie Age</th>
                    <th>Valeur du poids (Kg)</th>
                    <th>Date de mesure</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bovin->poids_animals as $poids)
                    <tr>
                        <td>{{ $poids->id }}</td>
                        <td>{{ $poids->categorie_age }}</td>
                        <td>{{ $poids->valeur_poids }}</td>
                        <td>{{ $poids->date_mesure }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Aucune donnée trouvée</td>
                    </tr>
                @endforelse
            </tbody>
        </table>


    </div>
</div>

<div class="card">
    <div class="card-body">

       {{-- Etat corporel --}}
        <h3>État corporel</h3>
        <table class="table table-striped">
            <thead>
                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                    <th>Intervention</th>
                    <th>Score</th>
                    <th>Date d'observation</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bovin->etat_corporels as $etat)
                    <tr>
                        <td>{{ $etat->id }}</td>
                        <td>{{ $etat->score }}</td>
                        <td>{{ $etat->date_observation }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Aucune donnée trouvée</td>
                    </tr>
                @endforelse
            </tbody>
        </table>


    </div>
</div>

<div class="card">
    <div class="card-body">

       {{-- Production de lait --}}
        <h3>Production de lait</h3>
        <table class="table table-striped">
            <thead>
                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                    <th>Intervention</th>
                    <th>Quantité (L)</th>
                    <th>Date de collecte</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bovin->production_laits as $lait)
                    <tr>
                        <td>{{ $lait->id }}</td>
                        <td>{{ $lait->quantite_lait }}</td>
                        <td>{{ $lait->date_collecte }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Aucune donnée trouvée</td>
                    </tr>
                @endforelse
            </tbody>
        </table>


    </div>
</div>

<div class="card">
    <div class="card-body">

       {{-- Reproduction --}}
        <h3>Reproduction</h3>
        <table class="table table-striped">
            <thead>
                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                    <th>Intervention</th>
                    <th>Type de reproduction</th>
                    <th>Date de reproduction</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bovin->reproductions as $repro)
                    <tr>
                        <td>{{ $repro->id }}</td>
                        <td>{{ $repro->type }}</td>
                        <td>{{ $repro->date_reproduction }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Aucune donnée trouvée</td>
                    </tr>
                @endforelse
            </tbody>
        </table>


    </div>
</div>

<div class="card">
    <div class="card-body">

       {{-- Gestation --}}
        <h3>Gestation</h3>
        <table class="table table-striped">
            <thead>
                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                    <th>Intervention</th>
                    <th>État de gestation</th>
                    <th>Date de diagnostic</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bovin->gestations as $gestation)
                    <tr>
                        <td>{{ $gestation->id }}</td>
                        <td>{{ $gestation->etat_gestation }}</td>
                        <td>{{ $gestation->date_diagnostic }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Aucune donnée trouvée</td>
                    </tr>
                @endforelse
            </tbody>
        </table>


    </div>
</div>

<div class="card">
    <div class="card-body">

       {{-- Vêlage / Accouchement --}}
        <h3>Vêlage / Accouchement</h3>
        <table class="table table-striped">
            <thead>
                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                    <th>Intervention</th>
                    <th>Date de vêlage</th>
                    <th>Type de vêlage</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bovin->velages as $velage)
                    <tr>
                        <td>{{ $velage->id }}</td>
                        <td>{{ $velage->date_velage }}</td>
                        <td>{{ $velage->type_velage }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Aucune donnée trouvée</td>
                    </tr>
                @endforelse
            </tbody>
        </table>


    </div>
</div>

<div class="card">
    <div class="card-body">
        <h3>Fertilité (Intervalle entre les vêlages)</h3>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Intervention</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Intervalle (jours)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fertilites as $fertilite)
                    <tr>
                        <td>{{ $fertilite['intervention'] }}</td>
                        <td>{{ $fertilite['date_debut'] }}</td>
                        <td>{{ $fertilite['date_fin'] }}</td>
                        <td>{{ $fertilite['intervalle'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Aucune donnée trouvée</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection



        