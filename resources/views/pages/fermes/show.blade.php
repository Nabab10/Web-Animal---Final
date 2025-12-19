@extends('layouts.index')
@section('title', 'Détails ferme')

@section('toolbar')
    <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
        data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
        class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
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
        </div>

        <div class="card-body py-4">
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5">
                    <thead>
                        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                            <th>Nom</th>
                            <th>Sexe</th>
                            <th>Numéro d'identification</th>
                            <th class="text-end">Enregistré le</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 fw-semibold">
                        @forelse ($boeufs as $boeuf)
                            <tr>
                                <td class="fw-bold text-gray-800">{{ $boeuf->nom }}</td>
                                <td>
                                    <span class="badge {{ $boeuf->sexe === 'M' ? 'badge-light-primary' : 'badge-light-danger' }}">
                                        {{ $boeuf->sexe }}
                                    </span>
                                </td>
                                <td class="align-middle">
                                    @if($boeuf->numero_identification)
                                        <span class="badge badge-light-info fw-bold">{{ $boeuf->numero_identification }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end align-middle">{{ optional($boeuf->created_at)->format('d/m/Y H:i') }}</td>
                                <td class="text-end">
                                    <a href="#"
                                        class="btn btn-light btn-active-light-primary btn-flex btn-center btn-sm"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        Actions
                                        <i class="ki-outline ki-down fs-5 ms-1"></i>
                                    </a>
                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                        data-kt-menu="true">
                                        <div class="menu-item px-3">
                                            <a href="{{ route('boeufs.show', $boeuf->numero_identification) }}" class="menu-link px-3">
                                                Voir la fiche technique
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Aucun bovin trouvé pour cette ferme.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end">
                {{ $boeufs->links('pagination.custom') }}
            </div>
        </div>
    </div>

    <div class="card mb-6">
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <h3 class="m-0">Statistiques de la ferme</h3>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-5 g-xl-8">
                <div class="col-xl-4">
                    <div class="card card-xl-stretch bg-light-primary mb-xl-8">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="fw-bold text-primary fs-5">Répartition par sexe</div>
                                <span class="badge badge-light-primary">Total : {{ $totalBoeufs ?? 0 }}</span>
                            </div>
                            <div id="kt_ferme_pie_sexe" style="height: 230px;"></div>
                            <div class="text-muted fs-7 mt-2">Basé sur le champ <code>sexe</code> (M/F).</div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="card card-xl-stretch bg-light-success mb-xl-8">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="fw-bold text-success fs-5">État de santé</div>
                                <span class="badge badge-light-success">
                                    Malades : {{ $malades ?? 0 }}
                                </span>
                            </div>
                            <div id="kt_ferme_pie_sante" style="height: 230px;"></div>
                            <div class="text-muted fs-7 mt-2">
                                Si tu ajoutes plus tard une colonne <code>malade</code>/<code>est_malade</code>/<code>etat_sante</code>, ce graphique se mettra à jour.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="card card-xl-stretch bg-light-warning mb-5 mb-xl-8">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="fw-bold text-warning fs-5">Statut de vie</div>
                                <span class="badge badge-light-warning">En vie : {{ ($pieVieSeries[0] ?? 0) }}</span>
                            </div>
                            <div id="kt_ferme_pie_vie" style="height: 230px;"></div>
                            <div class="text-muted fs-7 mt-2">Calculé via <code>date_fin_vie</code> vs date du jour.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="separator my-6"></div>

            <div id="kt_ferme_boeufs_chart" style="height: 320px;"></div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const el = document.querySelector('#kt_ferme_boeufs_chart');
            if (!el) return;

            const labels = @json($chartLabels);
            const data = @json($chartData);
          
            if (typeof ApexCharts === 'undefined') return;

            const options = {
                series: [{ name: 'Bovins', data }],
                chart: { type: 'line', height: 320, toolbar: { show: false } },
                stroke: { curve: 'smooth', width: 3 },
                xaxis: { categories: labels },
                markers: { size: 4 },
                colors: ['#3E97FF'],
                grid: { borderColor: '#EFF2F5', strokeDashArray: 4 },
                yaxis: { min: 0, forceNiceScale: true },
            };

            new ApexCharts(el, options).render();

            // --- Pie charts ---
            const makeDonut = (selector, series, labels, colors) => {
                const target = document.querySelector(selector);
                if (!target) return;
                const total = (series || []).reduce((a, b) => a + (Number(b) || 0), 0);
                const safeSeries = total > 0 ? series : [1];
                const safeLabels = total > 0 ? labels : ['Aucune donnée'];
                new ApexCharts(target, {
                    series: safeSeries,
                    labels: safeLabels,
                    chart: { type: 'donut', height: 230 },
                    legend: { position: 'bottom' },
                    dataLabels: { enabled: true },
                    stroke: { width: 2 },
                    colors: colors || undefined,
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '70%',
                                labels: {
                                    show: true,
                                    total: { show: true, label: 'Total' },
                                },
                            },
                        },
                    },
                }).render();
            };

            makeDonut('#kt_ferme_pie_sexe', @json($pieSexeSeries ?? []), @json($pieSexeLabels ?? []), ['#3E97FF', '#F1416C', '#E4E6EF']);
            makeDonut('#kt_ferme_pie_sante', @json($pieSanteSeries ?? []), @json($pieSanteLabels ?? []), ['#50CD89', '#F1416C', '#E4E6EF']);
            makeDonut('#kt_ferme_pie_vie', @json($pieVieSeries ?? []), @json($pieVieLabels ?? []), ['#FFC700', '#E4E6EF']);
        });
    </script>
@endsection


