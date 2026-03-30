<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Erreur 404 - Page introuvable</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            height: 100vh;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }

        .container {
            max-width: 600px;
            animation: fadeIn 1.2s ease-in-out;
        }

        h1 {
            font-size: 120px;
            font-weight: bold;
            letter-spacing: 5px;
        }

        h2 {
            font-size: 28px;
            margin-bottom: 15px;
        }

        p {
            font-size: 16px;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .btn-home {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 30px;
            background-color: white;
            color: #2a5298;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s ease;
        }

        .btn-home:hover {
            background-color: #f1f1f1;
            transform: scale(1.05);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 600px) {
            h1 {
                font-size: 80px;
            }
            h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>404</h1>
        <h2>Oups ! Page introuvable</h2>
        <p>
            La page que vous recherchez n'existe pas ou a été déplacée.
        </p>

        <a href="{{ url('/') }}" class="btn-home">
            Retour à l'accueil
        </a>
    </div>

</body>
</html>