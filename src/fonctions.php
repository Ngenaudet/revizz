<?php
/**
 * Fonctions utilitaires partagées par toutes les pages.
 */

session_start();

/** Échappe un texte avant de l'afficher dans du HTML (protection XSS). */
function e(string|int|float|null $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

/** Redirige vers une autre page et arrête le script. */
function rediriger(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/**
 * Renvoie l'étudiant connecté, ou redirige vers la page de connexion.
 * L'id est en session ; les infos sont relues en base à chaque page.
 */
function etudiant_connecte(): array
{
    if (empty($_SESSION['etudiant_id'])) {
        rediriger('connexion.php');
    }

    $etudiant = trouver_etudiant((int) $_SESSION['etudiant_id']);

    if ($etudiant === null) {
        // L'étudiant a été supprimé entre-temps : on vide la session
        session_destroy();
        rediriger('connexion.php');
    }

    return $etudiant;
}

/* ---------------------------------------------------------------------
 * Protection CSRF (Cross-Site Request Forgery)
 *
 * Un site pirate peut contenir un formulaire caché qui poste vers Révizz :
 * le navigateur de la victime l'envoie avec SON cookie de session.
 * Parade : chaque formulaire contient un jeton secret, rangé en session.
 * Le site pirate ne peut pas le lire, donc il ne peut pas le renvoyer.
 * ------------------------------------------------------------------- */

/** Jeton de la session, créé au premier appel (64 caractères hexadécimaux). */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Champ caché à placer dans chaque <form method="post">. */
function csrf_champ(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * À appeler au début du traitement de chaque POST.
 * hash_equals() compare en temps constant (pas d'indice via le temps de réponse).
 */
function verifier_csrf(): void
{
    $envoye = $_POST['csrf_token'] ?? '';

    if (!is_string($envoye) || !hash_equals(csrf_token(), $envoye)) {
        http_response_code(403);
        exit('Requête refusée : jeton de sécurité invalide. Recharge la page et réessaie.');
    }
}

/** Message affiché une seule fois, à la page suivante (pattern « flash »). */
function flash(?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'] = $message;
        return null;
    }

    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

/** Pourcentage arrondi, sans division par zéro. */
function pourcentage(int $part, int $total): int
{
    return $total > 0 ? (int) round(100 * $part / $total) : 0;
}

/** Libellé lisible d'un niveau de difficulté. */
function libelle_niveau(int $niveau): string
{
    return [1 => 'facile', 2 => 'moyen', 3 => 'difficile'][$niveau] ?? 'inconnu';
}

/** Initiale d'un pseudo, pour l'avatar. */
function initiale(string $pseudo): string
{
    return mb_strtoupper(mb_substr($pseudo, 0, 1));
}
