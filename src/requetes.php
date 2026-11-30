<?php
/**
 * Toutes les requêtes SQL de l'application, regroupées ici.
 *
 * Règle d'or : aucune valeur venant de l'utilisateur n'est collée dans le SQL.
 * On passe toujours par prepare() + execute() avec des marqueurs :nom.
 *
 * Chaque fonction à écrire renvoie pour l'instant une valeur « vide »
 * (tableau vide, null, 0…) : les pages s'affichent sans planter, mais sans données.
 * Remplacez le « return » provisoire par votre code.
 *
 * Attention : avec de vraies requêtes préparées, un même marqueur
 * ne peut apparaître qu'UNE fois dans une requête.
 */

require_once __DIR__ . '/db.php';

/* =====================================================================
 * EXERCICE 2 : les étudiants (connexion)
 * =================================================================== */

/**
 * EXEMPLE FOURNI : tous les étudiants, triés par pseudo.
 * Aucune valeur extérieure dans la requête : query() suffit, pas besoin de préparer.
 */
function lister_etudiants(): array
{
    return db()->query('SELECT id, pseudo, promo FROM etudiant ORDER BY pseudo')->fetchAll();
}

/**
 * Un étudiant par son id : colonnes id, pseudo, email, promo.
 * Renvoie null si l'id n'existe pas.
 *
 * Indice : prepare(), execute() avec ['id' => $id], puis fetch().
 *          fetch() renvoie false quand il n'y a aucune ligne.
 */
function trouver_etudiant(int $id): ?array
{
    // TODO exercice 2
    return null;
}

/* =====================================================================
 * EXERCICE 3 : le tableau de bord (index.php)
 * =================================================================== */

/**
 * Nombre de révisions et nombre de révisions réussies de l'étudiant.
 * Clés attendues : nb_revisions, nb_reussies, taux.
 *
 * Indices : COUNT(*), SUM(reussie). Pour un étudiant sans révision,
 *           SUM renvoie NULL : utilisez COALESCE.
 *           Le taux se calcule en PHP avec la fonction pourcentage().
 */
function score_etudiant(int $etudiantId): array
{
    // TODO exercice 3
    return ['nb_revisions' => 0, 'nb_reussies' => 0, 'taux' => 0];
}

/**
 * Nombre de cartes différentes réussies au moins une fois par l'étudiant,
 * et nombre total de cartes en base.
 * Clés attendues : maitrisees, total.
 *
 * Indice : COUNT(DISTINCT …). Une requête ou deux, au choix.
 */
function cartes_maitrisees(int $etudiantId): array
{
    // TODO exercice 3
    return ['maitrisees' => 0, 'total' => 0];
}

/**
 * Une ligne par matière, TOUTES les matières même jamais révisées.
 * Colonnes attendues : id, nom, couleur, nb_cartes, maitrisees.
 *
 * Indices : matiere LEFT JOIN carte LEFT JOIN revision, puis GROUP BY.
 *           La condition « révisions de CET étudiant » se place dans le ON
 *           de la jointure, pas dans le WHERE : pourquoi ?
 *           Pour maitrisees : COUNT(DISTINCT CASE WHEN … THEN c.id END).
 */
function progression_par_matiere(int $etudiantId): array
{
    // TODO exercice 3
    return [];
}

/**
 * Les cartes créées par l'étudiant, des plus récentes aux plus anciennes.
 * Colonnes attendues : question, matiere (le nom de la matière), couleur.
 *
 * Indice : INNER JOIN avec matiere, alias AS matiere.
 */
function cartes_creees_par(int $etudiantId): array
{
    // TODO exercice 3
    return [];
}

/* =====================================================================
 * EXERCICE 4 : réviser (reviser.php)
 * =================================================================== */

/** Toutes les matières (id, nom, couleur), triées par nom. */
function lister_matieres(): array
{
    // TODO exercice 4
    return [];
}

/** Une matière par son id (id, nom, couleur), ou null. */
function trouver_matiere(int $id): ?array
{
    // TODO exercice 4
    return null;
}

/**
 * Une carte AU HASARD de la matière, que l'étudiant n'a PAS ENCORE RÉUSSIE.
 * Colonnes attendues : id, question, reponse, niveau, auteur (pseudo du créateur).
 * Renvoie null s'il n'en reste aucune.
 *
 * Indices : jointure avec etudiant pour le pseudo de l'auteur ;
 *           une sous-requête liste les cartes déjà réussies, NOT IN les écarte ;
 *           ORDER BY RAND() LIMIT 1.
 */
function prochaine_carte(int $etudiantId, int $matiereId): ?array
{
    // TODO exercice 4
    return null;
}

/**
 * Date de la DERNIÈRE révision ratée (reussie = 0) de l'étudiant sur cette carte,
 * ou null s'il ne l'a jamais ratée.
 *
 * Indice : MAX(date_revision) et fetchColumn().
 */
function dernier_echec(int $etudiantId, int $carteId): ?string
{
    // TODO exercice 4
    return null;
}

/** true si une carte avec cet id existe. */
function carte_existe(int $carteId): bool
{
    // TODO exercice 4
    return false;
}

/**
 * Enregistre une révision : clic sur « Je savais » ($reussie = true)
 * ou « À revoir » ($reussie = false).
 *
 * Indice : INSERT INTO revision. La date se remplit toute seule (DEFAULT).
 *          Un booléen PHP s'envoie à MySQL en entier : (int) $reussie.
 */
function enregistrer_revision(int $etudiantId, int $carteId, bool $reussie): void
{
    // TODO exercice 4
}

/* =====================================================================
 * EXERCICE 5 : créer une carte (nouvelle-carte.php)
 * =================================================================== */

/**
 * Insère une carte et renvoie son id, généré par AUTO_INCREMENT.
 *
 * Indice : après execute(), db()->lastInsertId().
 */
function creer_carte(string $question, string $reponse, int $niveau, int $matiereId, int $auteurId): int
{
    // TODO exercice 5
    return 0;
}

/* =====================================================================
 * EXERCICE 6 : le classement (classement.php)
 * =================================================================== */

/**
 * Tous les étudiants, même ceux qui n'ont jamais révisé.
 * Colonnes attendues : id, pseudo, promo, points, tentatives.
 *   points     = nombre de révisions réussies (0 si aucune)
 *   tentatives = nombre total de révisions
 * Tri : points décroissants, puis tentatives croissantes, puis pseudo.
 */
function classement(): array
{
    // TODO exercice 6
    return [];
}
