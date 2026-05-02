<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bovins - {{ $ferme->nom }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
   <h3>Bovins de la ferme : {{ $ferme->nom }}</h3>
<table border="1" cellspacing="0" cellpadding="5" width="100%">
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
            <td>{{ optional($bovin->race)->nom ?? '-' }}</td>
            <td>{{ $bovin->age }}</td>
            <td>{{ $bovin->numero_identification ?? '-' }}</td>
            <td>{{ optional($bovin->created_at)->format('d/m/Y H:i') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
