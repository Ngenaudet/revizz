<?php
/**
 * Inclus en haut de chaque page : charge les fonctions et les requêtes.
 */
/*
 * Pendant le développement : toute exception non attrapée (erreur SQL, TODO…)
 * s'affiche lisiblement au lieu d'une page blanche.
 * En production, on enregistrerait l'erreur dans un journal sans l'afficher.
 */
set_exception_handler(function (Throwable $e): void {
    http_response_code(500);
    echo '<pre style="font:15px/1.5 monospace;padding:24px;white-space:pre-wrap">';
    echo '<b>' . htmlspecialchars(get_class($e) . ' : ' . $e->getMessage()) . '</b>' . "\n\n";
    echo htmlspecialchars($e->getFile() . ', ligne ' . $e->getLine());
    echo '</pre>';
});

require_once __DIR__ . '/fonctions.php';
require_once __DIR__ . '/requetes.php';
