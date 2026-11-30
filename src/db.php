<?php
/**
 * EXERCICE 1 : la connexion PDO
 *
 * Écrire la fonction db() qui renvoie un objet PDO connecté à la base revizz.
 *
 * 1. Charger les paramètres :  $config = require __DIR__ . '/../config.php';
 * 2. Construire le DSN MySQL avec l'hôte, le port, le nom de la base
 *    et le jeu de caractères utf8mb4.
 * 3. Créer l'objet PDO avec ces trois options :
 *      - les erreurs SQL lèvent une exception ;
 *      - fetch() renvoie des tableaux associatifs par défaut ;
 *      - les requêtes préparées sont de vraies requêtes préparées (pas émulées).
 * 4. Ne créer la connexion qu'UNE fois, même si db() est appelée dix fois
 *    dans la même page.  Indice : une variable « static ».
 */
function db(): PDO
{
    // TODO exercice 1 : à vous de jouer, puis supprimez la ligne ci-dessous.
    throw new RuntimeException('Exercice 1 : écrivez la connexion PDO dans src/db.php');
}
