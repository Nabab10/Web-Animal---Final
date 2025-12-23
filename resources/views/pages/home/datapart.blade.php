<table class="table align-middle table-row-dashed fs-6 gy-5 dataTable" id="kt_table_users" style="width: 100%;">
<thead>
<tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
    <th>Nom de la ferme</th>
    <th>Propriétaire</th>
    <th>Localisation</th>
    <th>Ville</th>
    <th>Commune</th>
    <th>Département</th>
    <th class="text-end">Bovins</th>
    <th class="text-end">Actions</th>
</tr>
</thead>
<tbody class="text-gray-600 fw-semibold">
@forelse ($fermes as $ferme)
<tr>
    <td>
        <a href="#" class="text-gray-800 text-hover-primary fw-bold">{{ $ferme->nom }}</a>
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
            {{ number_format((float) $ferme->latitude, 4) }}, {{ number_format((float) $ferme->longitude, 4) }}
        </span>
    </td>
    <td><span class="badge badge-light fw-semibold">{{ $ferme->ville ?? '-' }}</span></td>
    <td><span class="badge badge-light fw-semibold">{{ $ferme->commune ?? '-' }}</span></td>
    <td><span class="badge badge-light-warning fw-semibold">{{ $ferme->departement ?? '-' }}</span></td>
    <td class="text-end">
        @php($c = (int)($ferme->boeufs_count ?? 0))
        @php($boeufsBadge = $c < 25 ? 'badge-light-danger' : ($c < 40 ? 'badge-light-warning' : 'badge-light-success'))
        <span class="badge {{ $boeufsBadge }} fw-bold">{{ $c }}</span>
    </td>
    <td class="text-end">
    <div class="dropdown">
        <button class="btn btn-light btn-sm" type="button" id="actionMenu{{ $ferme->id }}" data-bs-toggle="dropdown" aria-expanded="false">
            Actions
        </button>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionMenu{{ $ferme->id }}">
            <li>
                <a href="{{ route('fermes.show', $ferme) }}" class="dropdown-item">
                    <i class="bi bi-eye me-2"></i> Détails
                </a>
            </li>
        </ul>
    </div>
</td>
</tr>
@empty
<tr>
    <td colspan="8" class="text-center text-muted">Aucune ferme trouvée.</td>
</tr>
@endforelse
</tbody>
</table>
