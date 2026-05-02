@extends('layouts.index')

@section('title', 'Détails du Bœuf')

@section('toolbar')
<div data-kt-swapper="true" data-kt-swapper-mode="prepend"
    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Détails pour : {{ $bovin->nom }}</h1>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                    <th>Intervention</th>
                    <th>Détail</th>
                    <th>Date & Heure</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $hasIntervention = false;
                @endphp

                @foreach($bovin->sanitaires as $s)
                    @php $hasIntervention = true; @endphp
                    <tr>
                        <td>Maladie</td>
                        <td>{{ $s->maladie }}</td>
                        <td>{{ $s->created_at->format('d/m/Y H:i:s') }}</td>
                    </tr>
                @endforeach

                @foreach($bovin->vaccinations as $v)
                    @php $hasIntervention = true; @endphp
                    <tr>
                        <td>Vaccination</td>
                        <td>Vaccination enregistrée</td>
                        <td>{{ \Carbon\Carbon::parse($v->date_vaccination)->format('d/m/Y H:i:s') }}</td>
                    </tr>
                @endforeach

                @foreach($bovin->traitements as $t)
                    @php $hasIntervention = true; @endphp
                    <tr>
                        <td>Traitement</td>
                        <td>Traitement enregistré</td>
                        <td>{{ \Carbon\Carbon::parse($t->date_traitement)->format('d/m/Y H:i:s') }}</td>
                    </tr>
                @endforeach

                @unless($hasIntervention)
                    <tr>
                        <td colspan="3" class="text-center text-muted">Aucune Intervention</td>
                    </tr>
                @endunless
            </tbody>
        </table>
    </div>
</div>
@endsection
