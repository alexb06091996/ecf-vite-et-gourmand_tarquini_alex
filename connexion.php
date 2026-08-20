<?php
session_start();

$messageErreur = "";

if (isset($_POST['submit'])) {
    $email = trim($_POST['email']); 
    // 🥷 On récupère le nouveau nom "code_magique"
    $password = $_POST['code_magique'];

    require_once 'config/database.php'; 

    $sql = "SELECT * FROM utilisateur WHERE email = :email";
    $requete = $pdo->prepare($sql);
    $requete->execute([':email' => $email]);

    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

    if ($utilisateur) {
        if (password_verify($password, $utilisateur['password'])) {
            $_SESSION['utilisateur_id'] = $utilisateur['utilisateur_id'];
            $_SESSION['email'] = $utilisateur['email'];
            $_SESSION['role_id'] = $utilisateur['role_id'];
            $_SESSION['prenom'] = $utilisateur['prenom'];
            
            $messageErreur = "<div style='color:green; padding:15px; border: 2px solid green; margin-bottom: 20px;'>Succès : Bienvenue " . htmlspecialchars($_SESSION['prenom']) . " ! Tu es connecté. 🚀</div>";
        } else {
            $messageErreur = "<div style='color:red; padding:15px; border: 2px solid red; margin-bottom: 20px;'>
                Erreur : Mot de passe incorrect ! ❌<br>
                <small style='color:black;'><i>(Mouchard : PHP a reçu '" . htmlspecialchars($password) . "')</i></small>
            </div>";
        }
    } else {
        $messageErreur = "<div style='color:red; padding:15px; border: 2px solid red; margin-bottom: 20px;'>Erreur : Aucun compte trouvé avec cet email ! ❌</div>";
    }
} 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>
<body>
    <h2>Se connecter</h2>

    <?php echo $messageErreur; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br><br>
        
        <input type="text" name="code_magique" placeholder="Tape ton mot de passe ici" required><br><br>
        
        <button type="submit" name="submit">Entrer</button>
    </form>
</body>
</html>