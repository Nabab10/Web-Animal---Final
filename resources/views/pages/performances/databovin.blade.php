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
    <td>{{ $ferme->user?->prenom ?? '-' }} {{ $ferme->user?->nom ?? '-' }}</td>
    <td class="text-end">
        <a href="{{ route('performances.show', $boeuf) }}" class="btn btn-light btn-sm">Détails</a>
    </td>
</tr>
@empty
<tr>
    <td colspan="6" class="text-center text-muted">Aucun bovin trouvé pour cette ferme.</td>
</tr>
@endforelse
