<table class="table align-middle table-row-dashed fs-6 gy-5 dataTable" id="kt_table_users"
style="width: 100%;">
<thead>
    <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
        <th class="min-w-125px dt-orderable-asc dt-orderable-desc" rowspan="1" colspan="1">
            <div class="dt-column-header"><span class="dt-column-title">Nom de la
                    ferme</span><span class="dt-column-order" role="button"
                    aria-label="User: Activate to sort" tabindex="0"></span></div>
        </th>
        <th class="min-w-125px dt-orderable-asc dt-orderable-desc" rowspan="1" colspan="1">
            <div class="dt-column-header"><span
                    class="dt-column-title">Propriétaire</span><span class="dt-column-order"
                    role="button" aria-label="Propriétaire: Activate to sort"
                    tabindex="0"></span></div>
        </th>
        <th class="min-w-125px dt-orderable-asc dt-orderable-desc" rowspan="1" colspan="1">
            <div class="dt-column-header"><span
                    class="dt-column-title">Localisation</span><span class="dt-column-order"
                    role="button" aria-label="Role: Activate to sort" tabindex="0"></span>
            </div>
        </th>
        <th class="min-w-125px dt-orderable-asc dt-orderable-desc" rowspan="1" colspan="1">
            <div class="dt-column-header"><span class="dt-column-title">Ville</span><span
                    class="dt-column-order" role="button"
                    aria-label="Last login: Activate to sort" tabindex="0"></span></div>
        </th>
        <th class="min-w-125px dt-orderable-asc dt-orderable-desc" rowspan="1" colspan="1">
            <div class="dt-column-header"><span class="dt-column-title">Commune
                </span><span class="dt-column-order" role="button"
                    aria-label="Two-step : Activate to sort" tabindex="0"></span></div>
        </th>
        <th class="min-w-125px dt-orderable-asc dt-orderable-desc" rowspan="1" colspan="1">
            <div class="dt-column-header"><span
                    class="dt-column-title">Département</span><span class="dt-column-order"
                    role="button" aria-label="Joined Date: Activate to sort"
                    tabindex="0"></span></div>
        </th>
        <th class="text-end min-w-100px dt-orderable-asc dt-orderable-desc" rowspan="1"
            colspan="1">
            <div class="dt-column-header">
                <span class="dt-column-title">Boeufs</span>
                <span class="dt-column-order" role="button"
                    aria-label="Boeufs: Activate to sort" tabindex="0"></span>
            </div>
        </th>
        <th class="text-end min-w-100px dt-orderable-none" data-dt-column="8" rowspan="1"
            colspan="1">
            <div class="dt-column-header"><span class="dt-column-title">Actions</span><span
                    class="dt-column-order"></span></div>
        </th>
    </tr>
</thead>
<tbody class="text-gray-600 fw-semibold">
    @forelse ($fermes as $ferme)
    <tr>
        <td class="d-flex align-items-center">
            <div class="d-flex flex-column">
                <a href="#" class="text-gray-800 text-hover-primary mb-1 fw-bold">
                    {{ $ferme->nom }}
                </a>
                <span class="text-muted fs-7">&nbsp;</span>
            </div>
        </td>
        <td>
            <span class="badge badge-light-primary fw-semibold">
                <i class="bi bi-person me-1"></i>
                {{ $ferme->user?->prenom }} {{ $ferme->user?->nom }}
            </span>
        </td>
        <td>
            <span class="badge badge-light-info fw-semibold">
                <i class="bi bi-geo-alt me-1"></i>
                {{ number_format((float) $ferme->latitude, 4) }},
                {{ number_format((float) $ferme->longitude, 4) }}
            </span>
        </td>
        <td>
            <span class="badge badge-light fw-semibold">{{ $ferme->ville ?? '-' }}</span>
        </td>
        <td>
            <span class="badge badge-light fw-semibold">{{ $ferme->commune ?? '-' }}</span>
        </td>
        <td>
            <span
                class="badge badge-light-warning fw-semibold">{{ $ferme->departement ?? '-' }}</span>
        </td>
        <td class="text-end">
            @php($c = (int) ($ferme->boeufs_count ?? 0))
            @php($boeufsBadge = $c < 25 ? 'badge-light-danger' : ($c < 40 ? 'badge-light-warning' : 'badge-light-success'))
            <span class="badge {{ $boeufsBadge }} fw-bold">{{ $c }}</span>
        </td>
        <td class="text-end">
            <a href="#"
                class="btn btn-light btn-active-light-primary btn-flex btn-center btn-sm"
                data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                Actions
                <i class="ki-outline ki-down fs-5 ms-1"></i>
            </a>
            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"
                data-kt-menu="true">
                <div class="menu-item px-3">
                    <a href="{{ route('fermes.show', $ferme) }}" class="menu-link px-3">
                        Détails
                    </a>
                </div>
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="8" class="text-center text-muted">
            Aucune ferme trouvée.
        </td>
    </tr>
    @endforelse
</tbody>
<tfoot></tfoot>
</table>