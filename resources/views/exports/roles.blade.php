<!DOCTYPE html>
<html>
<head>
    <title>Export des rôles</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>

<h2>Liste des permissions</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Permissions</th>
            <th>Nombre d'utilisateurs</th>
            {{-- <th>Créé le</th> --}}
        </tr>
    </thead>
    <tbody>
        @foreach($roles as $role)
            <tr>
                <td>{{ $role->id }}</td>
                <td>{{ $role->name }}</td>
                <td>{{ $role->permissions->pluck('name')->implode(', ') }}</td>
                <td>{{ $role->users->count() }}</td>
                {{-- <td>{{ $role->created_at?->format('Y-m-d H:i:s') }}</td> --}}
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>