@forelse($bovins as $bovin)
<tr>
    <td>{{ $bovin->nom }}</td>
    <td>{{ $bovin->numero_identification ?? '-' }}</td>
    <td>
        <span class="badge {{ $bovin->sexe === 'M' ? 'badge-light-primary' : 'badge-light-danger' }}">
            {{ $bovin->sexe }}
        </span>
    </td>
    <td>{{ $bovin->date_naissance }}</td>
    <td>{{ $ferme->user?->prenom ?? '-' }} {{ $ferme->user?->nom ?? '-' }}</td>
    <td class="text-end">
        <a href="{{ route('performances.show', $bovin) }}" class="btn btn-light btn-sm">Détails</a>
    </td>
</tr>
@empty
<tr>
    <td colspan="6" class="text-center text-muted">Aucun bovin trouvé pour cette ferme.</td>
</tr>
@endforelse
