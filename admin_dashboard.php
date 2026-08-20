<?php
require_once 'includes/securite.php';

forcerAdmin(); // Forcer l'accès à cette page uniquement pour les administrateurs
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Back-Office - Vite Et Gourmand</title>
</head>
<body>
    <h1>Tableau de bord Administrateur 👑</h1>
    
    <p>Bienvenue <?php echo htmlspecialchars($_SESSION['prenom'] ?? 'Admin'); ?> ! Tu as accès à la zone sécurisée.</p>
    
    <ul>
        <li><a href="index.php">Retour au site public</a></li>
        <li><a href="deconnexion.php">Se déconnecter</a></li>
    </ul>
</body>
</html>