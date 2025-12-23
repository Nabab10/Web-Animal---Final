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
