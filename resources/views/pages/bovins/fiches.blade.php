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

        .photo-table td {
            text-align: center;
            vertical-align: top;
        }

        .photo {
            max-width: 220px;
            max-height: 160px;
            width: auto;
            height: auto;
            border: 1px solid #000000;
            margin: 4px;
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
<table class="table photo-table">
    <tr>
        <td>
            @forelse($bovin->images as $img)
                @php($imagePath = public_path('storage/' . $img->chemin))
                @if(file_exists($imagePath))
                    <img src="file://{{ $imagePath }}" class="photo">
                @endif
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
        <td class="label">Provenance</td>
        <td class="value">{{ $bovin->provenance?->nom ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Parent</td>
        <td class="value">{{ $bovin->parent?->nom ?? '-' }}</td>
    </tr>
</table>

@if($bovin->morphologie)
<div class="section-title">3. MORPHOLOGIE PHYSIQUE</div>

<table class="table">
    <tr>
        <td class="label">Couleur de robe</td>
        <td class="value">{{ $bovin->morphologie->couleur_robe ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Motif de robe</td>
        <td class="value">{{ $bovin->morphologie->motif_robe ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Couleur de peau</td>
        <td class="value">{{ $bovin->morphologie->couleur_peau ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Taille</td>
        <td class="value">{{ $bovin->morphologie->taille_cm ? $bovin->morphologie->taille_cm . ' cm' : '-' }}</td>
    </tr>
    <tr>
        <td class="label">Longueur</td>
        <td class="value">{{ $bovin->morphologie->longueur_cm ? $bovin->morphologie->longueur_cm . ' cm' : '-' }}</td>
    </tr>
    <tr>
        <td class="label">Cornes</td>
        <td class="value">{{ $bovin->morphologie->presence_cornes ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Taille des cornes</td>
        <td class="value">{{ $bovin->morphologie->taille_cornes_cm ? $bovin->morphologie->taille_cornes_cm . ' cm' : '-' }}</td>
    </tr>
    <tr>
        <td class="label">Forme des cornes</td>
        <td class="value">{{ $bovin->morphologie->forme_cornes ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Bosse</td>
        <td class="value">{{ $bovin->morphologie->presence_bosse ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Taille de la bosse</td>
        <td class="value">{{ $bovin->morphologie->taille_bosse ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Forme des oreilles</td>
        <td class="value">{{ $bovin->morphologie->forme_oreilles ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">État général</td>
        <td class="value">{{ $bovin->morphologie->etat_general ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Score corporel</td>
        <td class="value">{{ $bovin->morphologie->score_corporel ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Particularités</td>
        <td class="value">{{ $bovin->morphologie->particularites ?? '-' }}</td>
    </tr>
</table>
@endif

<!-- SECTION 2 -->
<div class="section-title">{{ $bovin->morphologie ? '4' : '3' }}. INFORMATIONS FERME</div>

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