<?php
// 1. On récupère la session en cours
session_start();

// 2. On vide toutes les variables de session (on remplace le tableau par un tableau vide)
$_SESSION = array();

// 3. On détruit la session proprement
session_destroy();

// 4. On redirige l'utilisateur vers la page de connexion
header("Location: connexion.php");

// On n'oublie pas le exit() après une redirection pour stopper la lecture du script
exit();
?>