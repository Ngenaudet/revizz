<?php
/**
 * Déconnexion : uniquement en POST, avec jeton CSRF.
 * (Un simple lien GET pourrait être déclenché par une image <img src> sur un autre site.)
 */
require_once __DIR__ . '/../src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger('index.php');
}

verifier_csrf();

// On vide la session, puis on la détruit
$_SESSION = [];
session_destroy();

rediriger('connexion.php');
