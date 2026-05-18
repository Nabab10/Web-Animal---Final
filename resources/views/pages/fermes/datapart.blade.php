<div class="table-responsive">
    <table class="table align-middle table-row-dashed fs-6 gy-5">
        <thead>
            <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                <th>Image</th>
                <th>Nom</th>
                <th>Nom du parent</th>
                <th>Sexe</th>
                <th>Race</th>
                <th>Age (en jours)</th>
                <th>Numéro d'identification</th>
                <th class="text-end">Enregistré le</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody class="text-gray-600 fw-semibold">
            @forelse ($bovins as $bovin)
                <tr>
                    <td>
    <div class="symbol symbol-45px">
        @php $thumb = $bovin->images->first(); @endphp
        @if($thumb)
            <img src="{{ asset('storage/' . $thumb->chemin) }}"
                 class="rounded-circle"
                 style="object-fit: cover;">
        @else
            <div class="rounded-circle d-flex align-items-center justify-content-center bg-secondary text-dark fw-bold"
                 style="width:45px; height:45px;">
                {{ strtoupper(substr($bovin->nom, 0, 1)) }}
            </div>
        @endif
    </div>
</td>

<td class="fw-bold text-gray-800">
    {{ $bovin->nom }}
</td>
                    <td class="fw-bold text-gray-800">{{ $bovin->parent?->nom ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $bovin->sexe === 'M' ? 'badge-light-primary' : 'badge-light-danger' }}">
                            {{ $bovin->sexe }}
                        </span>
                    </td>
                    <td class="fw-bold text-gray-800">{{ optional($bovin->race)->nom ?? '-' }}</td>
                    <td class="fw-bold text-gray-800">{{ $bovin->age_formated }}</td>
                    <td class="align-middle">
                        @if($bovin->numero_identification)
                            <span class="badge badge-light-info fw-bold">{{ $bovin->numero_identification }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-end align-middle">{{ optional($bovin->created_at)->format('d/m/Y H:i') }}</td>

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
                                <a href="{{ route('bovins.show', $bovin->numero_identification) }}" class="menu-link px-3">
                                    <i class="fas fa-eye me-2"></i>
                                    Fiche signalétique
                                </a>
                            </div>
                            @can('bovins.update')
                            <div class="menu-item px-3">
                                <a href="#"
                                class="menu-link px-3"
                                data-bs-toggle="modal"
                                data-bs-target="#editBovinModal"
                                data-id="{{ $bovin->id }}"
                                data-images="{{ htmlspecialchars(json_encode($bovin->images->map(fn ($img) => ['id' => $img->id, 'url' => asset('storage/' . $img->chemin)])->values()->all()), ENT_QUOTES, 'UTF-8') }}"
                                data-nom="{{ $bovin->nom }}"
                                data-parent_id="{{ $bovin->parent_id }}"
                                data-sexe="{{ $bovin->sexe }}"
                                data-race-id="{{ $bovin->race_id }}"
                                data-age="{{ $bovin->age }}"
                                data-numero="{{ $bovin->numero_identification }}"
                                data-date_naissance="{{ $bovin->date_naissance }}"
                                >
                                    <i class="fas fa-edit me-2"></i>
                                    Modifier
                                </a>
                            </div>
                             @endcan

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
    {{ $bovins->links('pagination.custom') }}
</div>

{{-- ============================================================
     STATISTIQUES — Graphiques donut (sexe & race)
============================================================ --}}
@php
    $sexeSeries = $pieSexeSeries ?? [];
    $sexeLabels = $pieSexeLabels ?? [];
    $raceSeries = $pieRaceSeries ?? [];
    $raceLabels = $pieRaceLabels ?? [];
@endphp

<div class="row g-5 mt-4">

    {{-- Donut : Répartition par sexe --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bold fs-5 mb-1">Répartition par sexe</span>
                    <span class="text-muted fw-semibold fs-7">
                        Total : {{ $totalbovins ?? 0 }} bovin(s)
                    </span>
                </h3>
            </div>
            <div class="card-body pt-3">
                <div id="ferme-donut-sexe" style="height:260px;"></div>
            </div>
        </div>
    </div>

    {{-- Donut : Répartition par race --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bold fs-5 mb-1">Répartition par race</span>
                    <span class="text-muted fw-semibold fs-7">
                        {{ count($raceLabels) }} race(s) présente(s)
                    </span>
                </h3>
            </div>
            <div class="card-body pt-3">
                <div id="ferme-donut-race" style="height:260px;"></div>
            </div>
        </div>
    </div>

</div>

<script>
(function () {
    if (typeof ApexCharts === 'undefined' || typeof window.renderFermeDonut !== 'function') return;

    window.renderFermeDonut(
        'ferme-donut-sexe',
        @json($sexeSeries),
        @json($sexeLabels),
        ['#3E97FF', '#F1416C', '#A1A5B7']
    );

    window.renderFermeDonut(
        'ferme-donut-race',
        @json($raceSeries),
        @json($raceLabels),
        ['#50CD89', '#3E97FF', '#FFC700', '#F1416C', '#7239EA', '#009EF7', '#50CDCD', '#A1A5B7']
    );
})();
</script>

@include('pages.bovins.edit_bovin')
