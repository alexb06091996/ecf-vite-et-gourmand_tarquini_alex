<?php

// Définition des paramètres de connexion 
$host = 'localhost';
$dbname = 'vite_et_gourmand';
$username = 'root';
$password = '';

try{
    //Création de l'instance PDO
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=$dbname;port=3307;charset=utf8mb4", $username, $password);

    //Affiche les erreurs SQL sous forme d'exeptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //Par défaut on retourne sous forme de tableau associatif
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    //On affiche si la connexion est réussite 
   // echo "Connexion a la base de donnée réussie !";

} catch (PDOException $e) {
    //En cas d'erreur
    die("ERREUR de connexion à la base de donnée : " . $e->getMessage());
}
?>