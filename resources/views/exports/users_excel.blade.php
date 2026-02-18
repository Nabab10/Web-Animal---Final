<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Rôle</th>
            <th>Email</th>
            <th>Téléphone</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->nom }}</td>
                <td>{{ $user->prenom }}</td>
                <td>{{ $user->getRoleNames()->first() }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->telephone }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
