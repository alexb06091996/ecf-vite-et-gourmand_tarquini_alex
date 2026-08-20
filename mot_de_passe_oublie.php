<?php
session_start();
require_once 'config/database.php';

$message = "";

    if (isset($_POST['submit'])) {
        $email = trim($_POST['email']);

        $sql = "SELECT * FROM utilisateur WHERE email = :email";
        $requete = $pdo->prepare($sql);
        $requete->execute([':email' => $email]);
        $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

        if ($utilisateur) {

            $token = bin2hex(random_bytes(32));
            
            $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

            $sql_update = "UPDATE utilisateur SET reset_token = :token, reset_expires = :expires WHERE email = :email";
            $update_req = $pdo->prepare($sql_update);
            $update_req->execute([
                ':token' => $token,
                ':expires' => $expires,
                ':email' => $email
            ]);

            $lien = "http://localhost:8080/ecf-vite-et-gourmand_tarquini_alex/reinitialiser_mdp.php?token=" . $token;

         $message = "<div style='color:green; border: 2px solid green; padding: 15px;'>
                    <strong>Succès :</strong> Si cet email existe, un lien de réinitialisation a été envoyé.<br><br>
                    <em>📧 (Simulation locale) Voici l'email que le client recevrait :</em><br>
                    Cliquez sur ce lien pour réinitialiser votre mot de passe : <a href='$lien'>$lien</a>
                    </div>";
            }else {$message = "<div style='color:green; border: 2px solid green; padding: 15px;'>
                    <strong>Succès :</strong> Si cet email existe, un lien de réinitialisation a été envoyé.
                    </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié - Vite & Gourmand</title>
</head>
<body>
    <h2>Mot de passe oublié 🔑</h2>
    
    <?= $message ?>

    <form method="POST">
        <p>Veuillez entrer votre adresse e-mail pour recevoir un lien de réinitialisation :</p>
        <input type="email" name="email" placeholder="Entrez votre e-mail" required><br><br>
        
        <button type="submit" name="submit">Envoyer le lien</button>
    </form>
    
    <br>
    <a href="connexion.php">Retour à la page de connexion</a>
</body>
</html>