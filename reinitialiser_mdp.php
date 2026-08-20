<?php
session_start();
require_once 'config/database.php';

$message = "";
$token_valide = false;

// 1. On vérifie si un token est bien présent dans l'URL
if (isset($_GET['token']) && !empty($_GET['token'])) {
    $token = $_GET['token'];

    // 2. On cherche un utilisateur avec ce token ET dont la date d'expiration n'est pas dépassée
    $sql = "SELECT * FROM utilisateur WHERE reset_token = :token AND reset_expires > NOW()";
    $requete = $pdo->prepare($sql);
    $requete->execute([':token' => $token]);
    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

    if ($utilisateur) {
        $token_valide = true; // Le jeton est bon, on pourra afficher le formulaire

        // 3. Traitement du formulaire quand l'utilisateur valide son nouveau mot de passe
        if (isset($_POST['submit'])) {
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];

            // Vérification que les deux mots de passe correspondent
            if ($new_password === $confirm_password) {
                
                // Vérification de la robustesse (Règle ECF : 10 car, maj, min, chiffre, spécial)
                $regex = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_])[A-Za-z\d\W_]{10,}$/';
                
                if (preg_match($regex, $new_password)) {
                    // On hache le nouveau mot de passe
                    $password_hash = password_hash($new_password, PASSWORD_DEFAULT);

                    // On met à jour la base de données et on supprime le jeton
                    $sql_update = "UPDATE utilisateur SET password = :password, reset_token = NULL, reset_expires = NULL WHERE utilisateur_id = :id";
                    $update_req = $pdo->prepare($sql_update);
                    $update_req->execute([
                        ':password' => $password_hash,
                        ':id' => $utilisateur['utilisateur_id']
                    ]);

                    $message = "<div style='color:green; border: 2px solid green; padding: 15px;'>
                                <strong>Succès :</strong> Votre mot de passe a été modifié avec succès. <br>
                                <a href='connexion.php'>Cliquez ici pour vous connecter</a>
                                </div>";
                    $token_valide = false; // On cache le formulaire
                } else {
                    $message = "<p style='color:red;'>Le mot de passe doit contenir au moins 10 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.</p>";
                }
            } else {
                $message = "<p style='color:red;'>Les mots de passe ne correspondent pas.</p>";
            }
        }
    } else {
        $message = "<p style='color:red;'>Ce lien de réinitialisation est invalide ou a expiré.</p>";
    }
} else {
    $message = "<p style='color:red;'>Aucun jeton fourni.</p>";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réinitialiser le mot de passe - Vite & Gourmand</title>
</head>
<body>
    <h2>Créer un nouveau mot de passe 🔒</h2>
    
    <?= $message ?>

    <?php if ($token_valide): ?>
        <form method="POST">
            <p>Veuillez entrer votre nouveau mot de passe :</p>
            
            <label for="new_password">Nouveau mot de passe :</label><br>
            <input type="password" name="new_password" required><br><br>
            
            <label for="confirm_password">Confirmez le mot de passe :</label><br>
            <input type="password" name="confirm_password" required><br><br>
            
            <button type="submit" name="submit">Enregistrer le nouveau mot de passe</button>
        </form>
    <?php endif; ?>
    
    <br>
    <a href="connexion.php">Retour à la page de connexion</a>
</body>
</html>