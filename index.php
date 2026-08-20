<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Vite & Gourmand</title>
</head>
<body>
    <h1>Bienvenue sur Vite & Gourmand 🍔</h1>
    <p>Ceci est la page d'accueil publique. Tout le monde peut la voir !</p>

    <?php if(isset($_SESSION['utilisateur_id'])): ?>
        <p style="color: green;">Tu es actuellement connecté(e) en tant que : <strong><?= htmlspecialchars($_SESSION['prenom']) ?></strong>.</p>
        <a href="deconnexion.php">Se déconnecter</a>
    <?php else: ?>
        <a href="connexion.php">Se connecter</a>
    <?php endif; ?>
</body>
</html>