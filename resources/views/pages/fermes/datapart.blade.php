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
                <td>
                    @if($boeuf->numero_identification)
                        <span class="badge badge-light-info fw-bold">{{ $boeuf->numero_identification }}</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td class="text-end">{{ optional($boeuf->created_at)->format('d/m/Y H:i') }}</td>
                <td class="text-end">
                    <a href="{{ route('boeufs.show', $boeuf->numero_identification) }}" class="btn btn-light btn-sm">Voir la fiche technique</a>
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
