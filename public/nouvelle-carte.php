<?php
/**
 * Création d'une carte : affichage du formulaire, validation, INSERT.
 */
require_once __DIR__ . '/../src/bootstrap.php';

$etudiant = etudiant_connecte();
$matieres = lister_matieres();

// Valeurs du formulaire, pour le réafficher rempli en cas d'erreur
$valeurs = ['matiere_id' => $matieres[0]['id'] ?? null, 'question' => '', 'reponse' => '', 'niveau' => 1];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();
    $valeurs = [
        'matiere_id' => filter_input(INPUT_POST, 'matiere_id', FILTER_VALIDATE_INT),
        'question'   => trim($_POST['question'] ?? ''),
        'reponse'    => trim($_POST['reponse'] ?? ''),
        'niveau'     => filter_input(INPUT_POST, 'niveau', FILTER_VALIDATE_INT),
    ];

    /*
     * TODO exercice 5 : valider les données, puis enregistrer la carte.
     *
     * On ne fait jamais confiance au navigateur : tout est revérifié ici.
     * Pour chaque règle non respectée, ajouter un message dans $erreurs,
     * avec pour clé le nom du champ (le template les affiche déjà) :
     *
     *   - matiere_id : obligatoire, et la matière doit exister en base
     *                  → $erreurs['matiere_id'] = 'Choisis une matière de la liste.';
     *   - question   : obligatoire, 255 caractères maximum (mb_strlen)
     *   - reponse    : obligatoire
     *   - niveau     : 1, 2 ou 3 uniquement
     *
     * S'il n'y a aucune erreur :
     *   1. appeler creer_carte() avec l'id de l'étudiant connecté comme auteur ;
     *   2. flash('Ta carte a été ajoutée. Merci pour la promo !');
     *   3. rediriger vers index.php (pattern Post/Redirect/Get).
     *
     * Sinon, on ne fait rien : la page se réaffiche plus bas, avec les erreurs
     * et le formulaire pré-rempli grâce à $valeurs.
     */
}

$titre = 'Créer une carte';
$page  = 'nouvelle';
require __DIR__ . '/../templates/header.php';
?>
<main class="band">
  <div class="wrap">
    <h1 style="margin-bottom:8px">Créer une carte</h1>
    <p class="note" style="margin-bottom:24px">Ta carte sera visible par toute la promo, avec ton pseudo comme auteur.</p>

    <form class="form" method="post" novalidate>
      <?= csrf_champ() ?>
      <div class="field">
        <label class="l" for="matiere">Matière</label>
        <select id="matiere" name="matiere_id">
          <?php foreach ($matieres as $m): ?>
            <option value="<?= $m['id'] ?>"<?= $m['id'] === $valeurs['matiere_id'] ? ' selected' : '' ?>><?= e($m['nom']) ?></option>
          <?php endforeach; ?>
        </select>
        <?php if (isset($erreurs['matiere_id'])): ?><p class="erreur"><?= e($erreurs['matiere_id']) ?></p><?php endif; ?>
      </div>
      <div class="field">
        <label class="l" for="question">Question</label>
        <input type="text" id="question" name="question" maxlength="255" value="<?= e($valeurs['question']) ?>" placeholder="Ex. : Que fait un INNER JOIN ?">
        <?php if (isset($erreurs['question'])): ?><p class="erreur"><?= e($erreurs['question']) ?></p><?php endif; ?>
      </div>
      <div class="field">
        <label class="l" for="reponse">Réponse</label>
        <textarea id="reponse" name="reponse" placeholder="La réponse attendue, en une ou deux phrases"><?= e($valeurs['reponse']) ?></textarea>
        <?php if (isset($erreurs['reponse'])): ?><p class="erreur"><?= e($erreurs['reponse']) ?></p><?php endif; ?>
      </div>
      <fieldset class="field" style="border:0;padding:0;margin:0">
        <legend class="l" style="margin-bottom:6px;font-weight:600">Difficulté</legend>
        <div class="levels">
          <?php foreach ([1 => 'Facile', 2 => 'Moyen', 3 => 'Difficile'] as $n => $libelle): ?>
            <label><input type="radio" name="niveau" value="<?= $n ?>"<?= $n === $valeurs['niveau'] ? ' checked' : '' ?>><span><?= $libelle ?></span></label>
          <?php endforeach; ?>
        </div>
        <?php if (isset($erreurs['niveau'])): ?><p class="erreur"><?= e($erreurs['niveau']) ?></p><?php endif; ?>
      </fieldset>
      <div class="answer" style="margin-top:4px">
        <button class="btn primary" type="submit">Enregistrer la carte</button>
        <a class="btn ghost" href="index.php">Annuler</a>
      </div>
    </form>
  </div>
</main>
<?php require __DIR__ . '/../templates/footer.php'; ?>
