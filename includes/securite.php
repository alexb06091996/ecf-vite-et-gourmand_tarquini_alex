<?php
//On verifie si la session n'est pas déjà démarrée avant de la démarrer
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// On vérifie si l'utilisateur est connecté
function estConnecte() {
    return isset($_SESSION['utilisateur_id']);
}

function estAdmin() {
    return isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1;
}

function estEmploye() {
    return isset($_SESSION['role_id']) && $_SESSION['role_id'] == 2;
}

function estClient() {
    return isset($_SESSION['role_id']) && $_SESSION['role_id'] == 3;
}

function estAdminOuEmploye() {
    return estAdmin() || estEmploye();
}

//On force connection si l'utilisateur n'est pas connecté
function forcerConnexion() {
    if (!estConnecte()) {
        header("Location: connexion.php");
        exit();
    }
}

// On vérifie si l'utilisateur est un administrateur
function estAdmin() {
    return isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1;
}
// Forcer l'accès à une page uniquement pour les administrateurs
function forcerAdmin() {
    if (!estAdmin()) {
        header("Location: index.php");
        exit();
    }
}

?>