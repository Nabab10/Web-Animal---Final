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
                            <th>Date naissance</th>
                            <th>Début vie</th>
                            <th>Fin vie</th>
                            <th class="text-end">Créé le</th>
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
                                <td>{{ $boeuf->date_naissance }}</td>
                                <td>{{ $boeuf->date_debut_vie }}</td>
                                <td>{{ $boeuf->date_fin_vie }}</td>
                                <td class="text-end">{{ optional($boeuf->created_at)->format('d/m/Y H:i') }}</td>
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
                                            <a href="{{ route('boeufs.show', $boeuf) }}" class="menu-link px-3">
                                                Voir la fiche technique
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Aucun boeuf trouvé pour cette ferme.</td>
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

    <div class="card">
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <h3 class="m-0">Statistiques (courbe)</h3>
            </div>
        </div>
        <div class="card-body">
            <div id="kt_ferme_boeufs_chart" style="height: 320px;"></div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const el = document.querySelector('#kt_ferme_boeufs_chart');
            if (!el) return;

            const labels = @json($chartLabels);
            const data = @json($chartData);

            // Metronic embarque généralement ApexCharts. Si absent, on ne casse pas la page.
            if (typeof ApexCharts === 'undefined') return;

            const options = {
                series: [{ name: 'Boeufs', data }],
                chart: { type: 'line', height: 320, toolbar: { show: false } },
                stroke: { curve: 'smooth', width: 3 },
                xaxis: { categories: labels },
                markers: { size: 4 },
                colors: ['#3E97FF'],
                grid: { borderColor: '#EFF2F5', strokeDashArray: 4 },
                yaxis: { min: 0, forceNiceScale: true },
            };

            new ApexCharts(el, options).render();
        });
    </script>
@endsection


