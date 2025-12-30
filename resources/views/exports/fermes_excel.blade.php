<table>
    <thead>
        <tr>
            <th>Ferme</th>
            <th>Propriétaire</th>
            <th>Ville</th>
            <th>Commune</th>
            <th>Département</th>
            <th>Bovins</th>
        </tr>
    </thead>
    <tbody>
        @foreach($fermes as $ferme)
        <tr>
            <td>{{ $ferme->nom }}</td>
            <td>{{ $ferme->user?->prenom }} {{ $ferme->user?->nom }}</td>
            <td>{{ $ferme->ville }}</td>
            <td>{{ $ferme->commune }}</td>
            <td>{{ $ferme->departement }}</td>
            <td>{{ $ferme->bovins_count }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
