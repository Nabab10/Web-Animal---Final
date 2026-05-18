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
                                    'pieSexeLabels' => $pieSexeLabels,
                                    'pieSexeSeries' => $pieSexeSeries,
                                    'pieRaceLabels' => $pieRaceLabels,
                                    'pieRaceSeries' => $pieRaceSeries,
                                    'totalbovins'   => $totalbovins,
                                ])
            </div>
        </div>
    </div>

    {{-- <div class="card mb-6">
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <h3 class="m-0">Statistiques de la ferme</h3>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-5 g-xl-8">
                <!-- Répartition par sexe -->
                <div class="col-xl-4">
                    <div class="card card-xl-stretch h-100">
                        <div class="card-header border-0 py-5">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bold fs-3 mb-1">Répartition par sexe</span>
                                <span class="text-muted fw-semibold fs-7">Total : {{ $totalbovins ?? 0 }} bovins</span>
                            </h3>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="grow d-flex align-items-center justify-content-center" style="min-height: 200px;">
                                <div class="mixed-widget-4-chart w-100" data-kt-chart-color="primary"
                                    style="height: 200px;">
                                    <div id="kt_ferme_radial_sexe" class="w-100 h-100"></div>
                                </div>
                            </div>
                            <div class="pt-5">
                                <p class="text-center fs-6 mb-0">
                                    <span class="badge badge-light-primary fs-8">Note:</span>&nbsp;
                                    Basé sur le champ <code>sexe</code> (M/F)
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- État de santé -->
                <div class="col-xl-4">
                    <div class="card card-xl-stretch h-100">
                        <div class="card-header border-0 py-5">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bold fs-3 mb-1">État de santé</span>
                                <span class="text-muted fw-semibold fs-7">Malades : {{ $malades ?? 0 }}</span>
                            </h3>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="grow d-flex align-items-center justify-content-center" style="min-height: 200px;">
                                <div class="mixed-widget-4-chart w-100" data-kt-chart-color="success"
                                    style="height: 200px;">
                                    <div id="kt_ferme_radial_sante" class="w-100 h-100"></div>
                                </div>
                            </div>
                            <div class="pt-5">
                                <p class="text-center fs-6 mb-0">
                                    <span class="badge badge-light-success fs-8">Note:</span>&nbsp;
                                    @if($malades > 0 || $sains > 0)
                                    Suivi de l'état de santé des bovins
                                    @else
                                    Colonne santé non disponible
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statut de vie -->
                <div class="col-xl-4">
                    <div class="card card-xl-stretch h-100">
                        <div class="card-header border-0 py-5">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bold fs-3 mb-1">Statut de vie</span>
                                <span class="text-muted fw-semibold fs-7">En vie : {{ ($pieVieSeries[0] ?? 0) }}</span>
                            </h3>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="grow d-flex align-items-center justify-content-center" style="min-height: 200px;">
                                <div class="mixed-widget-4-chart w-100" data-kt-chart-color="warning"
                                    style="height: 200px;">
                                    <div id="kt_ferme_radial_vie" class="w-100 h-100"></div>
                                </div>
                            </div>
                            <div class="pt-5">
                                <p class="text-center fs-6 mb-0">
                                    <span class="badge badge-light-warning fs-8">Note:</span>&nbsp;
                                    Calculé via <code>date_fin_vie</code> vs date du jour
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof ApexCharts === 'undefined') return;

            // --- Radial Charts ---
            const makeRadial = (selector, value, total, color, label) => {
                const target = document.querySelector(selector);
                if (!target) return;

                const percentage = total > 0 ? Math.round((value / total) * 100) : 0;

                new ApexCharts(target, {
                    series: [percentage],
                    chart: {
                        type: 'radialBar',
                        height: 200,
                        width: '100%',
                        sparkline: { enabled: false }
                    },
                    plotOptions: {
                        radialBar: {
                            hollow: {
                                margin: 0,
                                size: '65%'
                            },
                            dataLabels: {
                                show: true,
                                name: { show: false },
                                value: {
                                    show: true,
                                    fontSize: '30px',
                                    fontWeight: 700,
                                    offsetY: 12,
                                    formatter: function (val) {
                                        return val + '%';
                                    }
                                }
                            },
                            track: {
                                background: '#E4E6EF',
                                strokeWidth: '100%'
                            }
                        }
                    },
                    colors: [color],
                    stroke: {
                        lineCap: 'round'
                    },
                    labels: [label]
                }).render();
            };

            // Calculer les pourcentages pour chaque graphique
            const totalbovins = {{ $totalbovins ?? 0 }};
            const pieSexeSeries = @json($pieSexeSeries ?? []);
            const pieSanteSeries = @json($pieSanteSeries ?? []);
            const pieVieSeries = @json($pieVieSeries ?? []);

            // Répartition par sexe (pourcentage de mâles)
            if (pieSexeSeries.length > 0 && totalbovins > 0) {
                const males = pieSexeSeries[0] || 0;
                makeRadial('#kt_ferme_radial_sexe', males, totalbovins, '#3E97FF', 'Mâles');
            }

            // État de santé (pourcentage de sains)
            if (pieSanteSeries.length > 0 && totalbovins > 0) {
                const sains = pieSanteSeries[0] || 0;
                makeRadial('#kt_ferme_radial_sante', sains, totalbovins, '#50CD89', 'Sains');
            }

            // Statut de vie (pourcentage en vie)
            if (pieVieSeries.length > 0 && totalbovins > 0) {
                const enVie = pieVieSeries[0] || 0;
                makeRadial('#kt_ferme_radial_vie', enVie, totalbovins, '#FFC700', 'En vie');
            }
        });

        // Fonction globale réutilisable pour les donut charts de ferme
        window.fermeDonutCharts = {};

        window.renderFermeDonut = function (id, series, labels, colors) {
            var el = document.getElementById(id);
            if (!el) return;

            // Détruire l'instance existante si elle existe
            if (window.fermeDonutCharts[id]) {
                window.fermeDonutCharts[id].destroy();
                delete window.fermeDonutCharts[id];
            }

            // Si toutes les valeurs sont à 0, afficher un message
            var total = series.reduce(function (a, b) { return a + b; }, 0);
            if (!series.length || total === 0) {
                el.innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 text-muted fs-7">Aucune donnée</div>';
                return;
            }

            var chart = new ApexCharts(el, {
                chart: {
                    type: 'donut',
                    height: 260,
                    toolbar: { show: false },
                },
                series: series,
                labels: labels,
                colors: colors,
                legend: {
                    position: 'bottom',
                    fontSize: '12px',
                },
                dataLabels: {
                    enabled: true,
                    formatter: function (val) {
                        return Math.round(val) + '%';
                    },
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '60%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Total',
                                    fontSize: '14px',
                                    fontWeight: 600,
                                    formatter: function (w) {
                                        return w.globals.seriesTotals.reduce(function (a, b) { return a + b; }, 0);
                                    },
                                },
                            },
                        },
                    },
                },
                stroke: { width: 2 },
                tooltip: {
                    y: {
                        formatter: function (val) { return val + ' bovin(s)'; },
                    },
                },
            });

            chart.render();
            window.fermeDonutCharts[id] = chart;
        };
    </script>

    <!-- Modal Export Bovins -->
    @can('bovins.export')
        <div class="modal fade" id="export_bovins" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
            data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered mw-500px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="fw-bold">Exporter les bovins</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                        <form id="kt_modal_export_bovins_form" action="{{ route('bovins.export') }}" method="POST">
                            @csrf
                            <input type="hidden" name="ferme_id" value="{{ $ferme->id }}">
                            <div class="mb-6">
                        <label class="required fw-semibold mb-2">Format d’export</label>

                        <select
                            name="format"
                            class="form-select form-select-solid"
                            data-control="select2"
                            data-placeholder="Choisir"
                            data-hide-search="true"
                            required
                        >
                            <option></option>
                            <option value="excel">Excel</option>
                            <option value="pdf">PDF</option>
                        </select>
                    </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Exporter</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    @endcan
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
