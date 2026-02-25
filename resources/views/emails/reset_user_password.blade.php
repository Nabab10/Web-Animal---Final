<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 0; }
        .container { max-width: 560px; margin: 40px auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .header { background: #f6c000; padding: 28px 32px; text-align: center; }
        .header h1 { margin: 0; color: #1a1a2e; font-size: 20px; }
        .body { padding: 32px; color: #444; line-height: 1.7; }
        .body h3 { margin-top: 0; color: #1a1a2e; }
        .credentials { background: #f9f9f9; border-left: 4px solid #f6c000; border-radius: 4px; padding: 16px 20px; margin: 20px 0; }
        .credentials p { margin: 6px 0; font-size: 15px; }
        .credentials strong { color: #1a1a2e; }
        .warning { background: #fff8e1; border: 1px solid #ffe082; border-radius: 4px; padding: 12px 16px; font-size: 13px; color: #7a5c00; margin-top: 20px; }
        .footer { text-align: center; padding: 16px 32px; font-size: 12px; color: #aaa; border-top: 1px solid #eee; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔑 Réinitialisation de mot de passe</h1>
        </div>
        <div class="body">
            <h3>Bonjour {{ $user->prenom }},</h3>

            <p>
                Un administrateur a réinitialisé votre mot de passe sur la plateforme
                <strong>Bovin — Suivi du cheptel</strong>.
            </p>

            <p>Voici vos nouveaux identifiants de connexion :</p>

            <div class="credentials">
                <p>📧 <strong>Email :</strong> {{ $user->email }}</p>
                <p>🔒 <strong>Nouveau mot de passe :</strong> {{ $password }}</p>
            </div>

            <div class="warning">
                ⚠️ Pour votre sécurité, nous vous recommandons de changer ce mot de passe dès votre prochaine connexion.
            </div>

            <p style="margin-top: 24px;">
                Si vous n'êtes pas à l'origine de cette demande ou si vous pensez qu'il s'agit d'une erreur,
                contactez immédiatement votre administrateur.
            </p>
        </div>
        <div class="footer">
            © {{ date('Y') }} Bovin — Plateforme de suivi des bovins. Tous droits réservés.
        </div>
    </div>
</body>
</html>
