<?php
session_start();

$messageErreur = "";

if (isset($_POST['submit'])) {
    require_once 'config/database.php'; 

    $email = trim($_POST['email']); 
    $password = $_POST['password'];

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
            $messageErreur = "<div style='color:red; padding:15px; border: 2px solid red; margin-bottom: 20px;'>Erreur : Mot de passe incorrect ! ❌</div>";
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
    <title>Connexion Test</title>
</head>
<body>
    <h2>Se connecter (Page Neuve)</h2>

    <?php echo $messageErreur; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Entrer votre email" required><br><br>
        <input type="password" name="password" id="password" placeholder="Mot de passe" required><br><br>
        
        <div>
            <input type="checkbox" onclick="togglePassword()"> Afficher le mot de passe
        </div><br>
        
        <button type="submit" name="submit">Se connecter</button>
    </form>

    <script>
    function togglePassword() {
        var pass = document.getElementById("password");
        if (pass.type === "password") {
            pass.type = "text";
        } else {
            pass.type = "password";
        }
    }
    </script>
</body>
</html>