<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Parent</th>
            <th>Sexe</th>
            <th>Race</th>
            <th>Age</th>
            <th>Numéro ID</th>
            <th>Enregistré le</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bovins as $bovin)
        <tr>
            <td>{{ $bovin->nom }}</td>
            <td>{{ $bovin->parent?->nom ?? '-' }}</td>
            <td>{{ $bovin->sexe }}</td>
            <td>{{ $bovin->race }}</td>
            <td>{{ $bovin->age }}</td>
            <td>{{ $bovin->numero_identification ?? '-' }}</td>
            <td>{{ optional($bovin->created_at)->format('d/m/Y H:i') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
