<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            padding: 20px;
            color: #333;
        }

        /* HEADER */
        .header {
            background: #009ef7;
            color: white;
            padding: 12px;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            border-radius: 5px;
        }

        /* CARD */
        .card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
        }

        /* IMAGE */
        .image {
            width: 140px;
            border-radius: 6px;
            border: 1px solid #ccc;
            padding: 4px;
        }

        /* TITRE */
        .title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
        }

        /* SECTION */
        .section-title {
            margin-top: 25px;
            margin-bottom: 10px;
            font-size: 16px;
            font-weight: bold;
            color: #009ef7;
            border-bottom: 2px solid #009ef7;
            padding-bottom: 5px;
        }

        /* TABLE */
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table th {
            text-align: left;
            background: #f5f5f5;
            padding: 10px;
            width: 35%;
            font-weight: bold;
            border: 1px solid #ddd;
        }

        .info-table td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        /* BADGE */
        .badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            color: white;
        }

        .male {
            background: #1976d2;
        }

        .female {
            background: #009ef7;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        FICHE BOVIN
    </div>

    <!-- INFOS PRINCIPALES -->
    <div class="card">
        <table width="100%">
            <tr>
                <td width="30%" style="text-align: center; vertical-align: middle;">
    <img src="{{ public_path('assets/9131478.png') }}" style="width: 80px; height: 80px;">
</td>

                <td>
                    <div class="title">{{ $bovin->nom }}</div>
                    
                </td>
            </tr>
        </table>
    </div>

    <!-- TABLEAU INFORMATIONS -->
    <div class="section-title">Informations générales</div>

    <table class="info-table">
        <tr>
            <th>Race</th>
            <td>{{ $bovin->race ?? '-' }}</td>
        </tr>

        <tr>
            <th>Sexe</th>
            <td>
                @if($bovin->sexe == 'M')
                    <span class="badge male">Mâle</span>
                @else
                    <span class="badge female">Femelle</span>
                @endif
            </td>
        </tr>

        <tr>
            <th>Date de naissance</th>
            <td>{{ $bovin->date_naissance ?? '-' }}</td>
        </tr>

        <tr>
            <th>Ferme</th>
            <td>{{ $bovin->ferme->nom ?? '-' }}</td>
        </tr>
    </table>

</body>
</html>