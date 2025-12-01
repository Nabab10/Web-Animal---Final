<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Code de vérification</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .container {
            background-color: #f9f9f9;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            max-width: 150px;
            margin-bottom: 20px;
        }
        .code-container {
            background-color: #fff;
            border: 2px dashed #009ef7;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 30px 0;
        }
        .verification-code {
            font-size: 36px;
            font-weight: bold;
            letter-spacing: 5px;
            color: #009ef7;
            margin: 10px 0;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #888;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #009ef7;
            color: #fff !important;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Votre code de vérification</h1>
        </div>

        @if(!empty($userName))
            <p>Bonjour {{ $userName }},</p>
        @else
            <p>Bonjour,</p>
        @endif

        <p>Utilisez le code suivant pour vérifier votre adresse email :</p>
        
        <div class="code-container">
            <div class="verification-code">{{ $verificationCode }}</div>
        </div>

        <p>Si vous n'avez pas demandé ce code, vous pouvez ignorer cet email en toute sécurité.</p>

        <p>Cordialement,<br>L'équipe Bovin</p>

        <div class="footer">
            <p>© {{ date('Y') }} Bovin. Tous droits réservés.</p>
            <p>Cet email a été envoyé automatiquement, merci de ne pas y répondre.</p>
        </div>
    </div>
</body>
</html>
