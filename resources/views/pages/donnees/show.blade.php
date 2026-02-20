@extends('layouts.index')

@section('title', 'Données Environnementales')

@section('toolbar')
<div data-kt-swapper="true"
     data-kt-swapper-mode="prepend"
     data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
     class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
     <a href="{{ route('donnees.index') }}" class="btn btn-light-primary me-3">
            <i class="bi bi-arrow-left me-2"></i> Retour
        </a>
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Accueil - Données Environnementales
    </h1>
</div>
@endsection

@section('content')
<div class="container-fluid">

    {{-- ================= ROW 1 : TEMPÉRATURE + HUMIDITÉ ================= --}}
    <div class="row g-5 g-xl-8">

        {{-- TEMPÉRATURE --}}
        <div class="col-xl-6">
            <div class="card card-xl-stretch d-flex flex-column">
                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        Température : {{ $weather['temperature'] ?? 'N/A' }} °C
                    </h3>
                </div>
                <div class="card-body">
                    <div id="performance_chart_1" style="height:300px;"></div>
                </div>
            </div>
        </div>

        {{-- HUMIDITÉ --}}
        <div class="col-xl-6">
            <div class="card card-xl-stretch d-flex flex-column">
                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        Humidité : {{ $weather['humidity'] ?? 'N/A' }} %
                    </h3>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div id="donut_chart_2" style="height:200px;width:200px;"></div>
                </div>
            </div>
        </div>

    </div>

    {{-- ================= ROW 2 : PLUIE + MÉTÉO ================= --}}
    <div class="row g-5 g-xl-8 mt-5">

        {{-- PLUVIOMÉTRIE --}}
        <div class="col-xl-6">
            <div class="card card-xl-stretch d-flex flex-column">
                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        Pluviométrie : {{ $weather['rain'] ?? 0 }} mm
                    </h3>
                </div>
                <div class="card-body">
                    <div id="performance_chart_3" style="height:300px;"></div>
                </div>
            </div>
        </div>

        {{-- MÉTÉO --}}
        <div class="col-xl-6">
    <div class="card card-xl-stretch d-flex flex-column">
        <div class="card-header text-center">
            <h3 class="card-title fw-bold">Météo : {{ ucfirst($weather['description'] ?? 'N/A') }}</h3>
        </div>
        <div class="card-body d-flex justify-content-center align-items-center flex-column">
            @if(!empty($weather['icon']))
                <img src="https://openweathermap.org/img/wn/{{ $weather['icon'] }}@4x.png" 
                     alt="Météo" 
                     style="max-width:150px; height:auto;">
            @else
                <p class="text-muted">Pas de donnée disponible</p>
            @endif

            {{-- 🔹 Nom du lieu à partir des coordonnées GPS --}}
            <div class="text-center mt-3 text-muted">
                <small >{{ $lieu }}</small>
            </div>
        </div>
    </div>
</div>



    </div>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // ===== TEMPÉRATURE =====
    new ApexCharts(document.querySelector("#performance_chart_1"), {
        chart: { type: 'area', height: 300, toolbar: { show: false }},
        series: [{
            name: 'Température (°C)',
            data: [{{ $weather['temperature'] ?? 0 }}]
        }],
        xaxis: { categories: ['Maintenant'] },
        colors: ['#FF6384']
    }).render();

    // ===== HUMIDITÉ =====
    new ApexCharts(document.querySelector("#donut_chart_2"), {
        chart: { type: 'donut', height: 200 },
        series: [
            {{ $weather['humidity'] ?? 0 }},
            {{ 100 - ($weather['humidity'] ?? 0) }}
        ],
        labels: ['Humidité (%)', 'Reste'],
        colors: ['#50CD89','#E4E6EF'],
        legend: { show: false }
    }).render();

    // ===== PLUVIOMÉTRIE =====
    new ApexCharts(document.querySelector("#performance_chart_3"), {
        chart: { type: 'area', height: 300, toolbar: { show: false }},
        series: [{
            name: 'Pluie (mm)',
            data: [{{ $weather['rain'] ?? 0 }}]
        }],
        xaxis: { categories: ['Dernière heure'] },
        colors: ['#3E97FF']
    }).render();

    // ===== MÉTÉO (INFO) =====
    new ApexCharts(document.querySelector("#donut_chart_4"), {
        chart: { type: 'donut', height: 200 },
        series: [100],
        labels: ['{{ ucfirst($weather['description'] ?? 'Météo') }}'],
        colors: ['#7239EA'],
        legend: { show: false }
    }).render();



});
</script>
@endsection
