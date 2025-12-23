<table class="table align-middle table-row-dashed fs-6 gy-5">
    <thead>
        <tr class="text-start text-muted fw-bold fs-7 text-uppercase">
            <th>Nom</th>
            <th>Numéro d'identification</th>
            <th>Sexe</th>
            <th>Date naissance</th>
            <th>Ferme</th>
            <th>Propriétaire</th>
            <th class="text-end">Actions</th>
        </tr>
    </thead>
    <tbody class="text-gray-600 fw-semibold">
        @forelse($boeufs as $boeuf)
        <tr>
            <td>{{ $boeuf->nom }}</td>
            <td>{{ $boeuf->numero_identification ?? '-' }}</td>
            <td>
                <span class="badge {{ $boeuf->sexe === 'M' ? 'badge-light-primary' : 'badge-light-danger' }}">
                    {{ $boeuf->sexe }}
                </span>
            </td>
            <td>{{ $boeuf->date_naissance }}</td>
            <td>{{ $boeuf->ferme?->nom ?? '-' }}</td>
            <td>{{ $boeuf->ferme?->user?->prenom }} {{ $boeuf->ferme?->user?->nom }}</td>
            <td class="text-end">
                <a href="{{ route('boeufs.show', $boeuf) }}" class="btn btn-light btn-sm">Détails</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center text-muted">Aucun bovin trouvé.</td>
        </tr>
        @endforelse
    </tbody>
</table>
