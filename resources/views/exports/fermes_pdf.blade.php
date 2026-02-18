<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des fermes</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 4px; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>

<h3>Liste des fermes</h3>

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

</body>
</html>
