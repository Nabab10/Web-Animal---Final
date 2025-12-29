<table class="table align-middle table-row-dashed fs-6 gy-5">
    <thead>
        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
            <th>Ferme</th>
            <th>Propriétaire</th>
            <th>Nombre de bovins</th>
            <th class="text-end">Actions</th>
        </tr>
    </thead>
    <tbody class="fw-bold text-gray-600">
        @forelse($fermes as $ferme)
            <tr>
                <td>{{ $ferme->nom }}</td>
                <td>{{ $ferme->user?->nom ?? '-' }} {{ $ferme->user?->prenom ?? '-' }}</td>
                <td>
                    <span class="badge badge-light-success">
                        {{ $ferme->bovins_count }}
                    </span>
                </td>
                <td class="text-end">
                    <button class="btn btn-sm btn-light btn-active-light-primary"
                        data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        Actions
                        <i class="bi bi-chevron-down ms-1"></i>
                    </button>

                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded
                                menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-150px py-4"
                         data-kt-menu="true">
                        <div class="menu-item px-3">
                            <a href="{{ route('pages.performances.bovin', $ferme) }}" class="menu-link px-3">
                                Details
                            </a>
                        </div>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center text-muted">
                    Aucune ferme trouvée
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

