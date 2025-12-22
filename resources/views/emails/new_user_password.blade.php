<h3>Bonjour {{ $user->prenom }},</h3>

<p>Bienvenue sur <strong>BovinsGestion</strong> !</p>

<p>Votre compte a été créé avec succès. Vous pouvez désormais accéder à toutes les fonctionnalités de notre plateforme pour suivre et gérer efficacement votre cheptel</p>


<p>Voici vos identifiants de connexion :</p>
<ul>
    <li>Email : {{ $user->email }}</li>
    <li>Mot de passe : {{ $password }}</li>
    <li>Role : {{ $user->getRoleNames()->first() ?? '-' }}</li>
</ul>

<p>Nous vous souhaitons une excellente expérience sur notre plateforme et une gestion optimale de votre troupeau !</p>

