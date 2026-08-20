<?php
if(isset($_POST['submit'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email']; 
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $telephone = $_POST['telephone'];
    $ville = $_POST['ville'];
    $code_postal = $_POST['code_postal']; 
    $adresse_postale = $_POST['adresse_postale'];

    $regexPassword = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&.])[A-Za-z\d@$!%*?&.]{10,}$/';

    // 1. On vérifie la complexité du mot de passe
    if (!preg_match($regexPassword, $password)) {
        echo "<div style='color:red;'>Erreur : Le mot de passe doit contenir au moins 10 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.</div>";
    } 
    // 2. On vérifie si les deux mots de passe concordent
    else if ($password !== $password_confirm) {
        echo "<div style='color:red;'>Erreur : Les mots de passe ne correspondent pas !</div>";
    } 
    // 3. Si tout est bon, on hache et on insère !
    else {
        $password_hashe = password_hash($password, PASSWORD_DEFAULT);
        require_once 'config/database.php'; 
        
        try {
            // Ajout des backticks autour de `password` pour la sécurité SQL
            $sql = "INSERT INTO utilisateur (nom, prenom, email, `password`, telephone, ville, code_postal, adresse_postale, role_id) 
                    VALUES (:nom, :prenom, :email, :password, :telephone, :ville, :code_postal, :adresse_postale, 2)";
            
            $requete = $pdo->prepare($sql);
            $requete->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':email' => $email,
                ':password' => $password_hashe,
                ':telephone' => $telephone,
                ':ville' => $ville,
                ':code_postal' => $code_postal,
                ':adresse_postale' => $adresse_postale
            ]);
            
            echo "<div style='color:green;'>Succès : L'utilisateur est bien enregistré ! 🚀</div>";
        } catch (PDOException $e) {
            // S'il y a une erreur SQL (email en double, colonne manquante...), elle s'affichera ici !
            echo "<div style='color:red;'>Erreur Base de données : " . $e->getMessage() . "</div>";
        }
    }
} 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - Vite & Gourmand</title>
</head>
<body>
    <h2>Inscription</h2>
    <form method="POST">
        <input type="text" name="nom" placeholder="Entrer votre Nom" required><br><br>
        <input type="text" name="prenom" placeholder="Entrer votre Prénom" required><br><br>
        <input type="email" name="email" placeholder="Entrer votre email" required><br><br>
        
        <input type="password" name="password" id="password" required><br><br>
        <input type="password" name="password_confirm" id="password_confirm" placeholder="Confirmez votre mot de passe" required><br><br>
        
        <div>
            <input type="checkbox" onclick="togglePassword()"> Afficher les mots de passe
        </div><br>

        <input type="tel" name="telephone" placeholder="Entrer votre numéro de téléphone" required><br><br>
        <input type="text" name="ville" placeholder="Entrer votre ville" required><br><br>
        <input type="text" name="code_postal" placeholder="Entrer votre code postal" required><br><br>
        <input type="text" name="adresse_postale" placeholder="Entrer votre adresse postale" required><br><br>
        
        <button type="submit" name="submit">S'inscrire</button>
    </form>

    <script>
    function togglePassword() {
        var pass = document.getElementById("password");
        var passConfirm = document.getElementById("password_confirm");
        if (pass.type === "password") {
            pass.type = "text";
            passConfirm.type = "text";
        } else {
            pass.type = "password";
            passConfirm.type = "password";
        }
    }
    </script>
</body>
</html>