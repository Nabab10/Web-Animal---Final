<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Fiche Bovin</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .header-table td {
            border: 1px solid #000000;
            padding: 10px;
            text-align: center;
            font-weight: bold;
        }

        .title {
            font-size: 18px;
            color: #000000;
        }

        .section-title {
            background: #000000;
            color: white;
            text-align: center;
            padding: 8px;
            font-weight: bold;
            margin-top: 15px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table td {
            border: 1px solid #000000;
            padding: 8px;
        }

        .label {
            width: 60%;
            font-weight: bold;
        }

        .value {
            width: 40%;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<table class="header-table">
    <tr>
        <td colspan="3" class="title">FICHE TECHNIQUE DU BOVIN</td>
    </tr>
    <tr>
        <td colspan="3">
            Date : {{ date('d/m/Y') }}
        </td>
    </tr>
</table>

<div class="section-title">1. IMAGES DU BOVIN</div>
<table class="table">
    <tr>
       <td class="value" style="text-align:center;">
    @forelse($bovin->images as $img)
    <img src="{{ public_path('storage/' . $img->chemin) }}"
         style="max-width:350px; height:auto; border:1px solid #000; margin-bottom:8px; display:block; margin-left:auto; margin-right:auto;">
    @empty
    <span>Aucune image</span>
    @endforelse
</td>
    </tr>
    
</table>

<!-- SECTION 1 -->
<div class="section-title">2. IDENTIFICATION DU BOVIN</div>

<table class="table">
    <tr>
        <td class="label">Nom</td>
        <td class="value">{{ $bovin->nom }}</td>
    </tr>
    <tr>
        <td class="label">Numéro d'identification</td>
        <td class="value">{{ $bovin->numero_identification ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Sexe</td>
        <td class="value">{{ $bovin->sexe }}</td>
    </tr>
    <tr>
        <td class="label">Date de naissance</td>
        <td class="value">{{ $bovin->date_naissance }}</td>
    </tr>
    <tr>
        <td class="label">Age</td>
        <td class="value">{{ $bovin->age_formated }} jours</td>
    </tr>
    <tr>
        <td class="label">Race</td>
        <td class="value">{{ $bovin->race?->nom ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Parent</td>
        <td class="value">{{ $bovin->parent?->nom ?? '-' }}</td>
    </tr>
</table>

<!-- SECTION 2 -->
<div class="section-title">3. INFORMATIONS FERME</div>

<table class="table">
    <tr>
        <td class="label">Ferme</td>
        <td class="value">{{ $bovin->ferme?->nom }}</td>
    </tr>
    <tr>
        <td class="label">Propriétaire</td>
        <td class="value">
            {{ $bovin->ferme?->user?->prenom }}
            {{ $bovin->ferme?->user?->nom }}
        </td>
    </tr>
    <tr>
        <td class="label">Localisation</td>
        <td class="value">
            {{ $bovin->ferme?->ville }},
            {{ $bovin->ferme?->commune }},
            {{ $bovin->ferme?->departement }}
        </td>
    </tr>
    <tr>
        <td class="label">Coordonnées GPS</td>
        <td class="value">
            {{ $bovin->ferme?->latitude }},
            {{ $bovin->ferme?->longitude }}
        </td>
    </tr>
</table>

</body>
</html>