<?php
/**
 * Révision : affiche une carte, puis enregistre la réponse.
 *
 * GET  reviser.php?matiere=2   affiche une carte non réussie de la matière 2
 * POST reviser.php             enregistre « Je savais » / « À revoir »,
 *                              puis redirige en GET (pattern Post/Redirect/Get :
 *                              un F5 ne renvoie pas le formulaire une 2e fois)
 */
require_once __DIR__ . '/../src/bootstrap.php';

$etudiant = etudiant_connecte();
$id       = (int) $etudiant['id'];

/* ----- 1. Traitement de la réponse ----- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();
    $carteId   = filter_input(INPUT_POST, 'carte_id', FILTER_VALIDATE_INT);
    $matiereId = filter_input(INPUT_POST, 'matiere_id', FILTER_VALIDATE_INT);
    $reussie   = filter_input(INPUT_POST, 'reussie', FILTER_VALIDATE_INT);

    if ($carteId && in_array($reussie, [0, 1], true) && carte_existe($carteId)) {
        enregistrer_revision($id, $carteId, $reussie === 1);
        flash($reussie === 1 ? 'Bien joué, carte maîtrisée !' : 'Noté, cette carte reviendra.');
    }

    rediriger('reviser.php?matiere=' . (int) $matiereId);
}

/* ----- 2. Choix de la matière (la première si aucune n'est demandée) ----- */
$matieres  = lister_matieres();
$matiereId = filter_input(INPUT_GET, 'matiere', FILTER_VALIDATE_INT);
$matiere   = $matiereId ? trouver_matiere($matiereId) : null;
$matiere ??= $matieres[0] ?? null;

/* ----- 3. Carte à afficher et progression ----- */
$carte       = $matiere ? prochaine_carte($id, (int) $matiere['id']) : null;
$echec       = $carte ? dernier_echec($id, (int) $carte['id']) : null;
$progression = null;
foreach (progression_par_matiere($id) as $p) {
    if ($matiere && $p['id'] === $matiere['id']) {
        $progression = $p;
    }
}

$titre = 'Réviser';
$page  = 'reviser';
require __DIR__ . '/../templates/header.php';
?>
<main class="band">
  <div class="wrap">
    <h1 style="margin-bottom:18px">Réviser</h1>
    <nav class="chips" aria-label="Choisir une matière">
      <?php foreach ($matieres as $m): ?>
        <a class="chip" href="reviser.php?matiere=<?= $m['id'] ?>"<?= $matiere && $m['id'] === $matiere['id'] ? ' aria-current="page"' : '' ?>><?= e($m['nom']) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="study">
      <div>
        <?php if ($carte): ?>
          <div class="scene">
            <input class="flip" type="checkbox" id="retourner">
            <label class="fc" for="retourner" aria-label="Retourner la carte">
              <span class="face front">
                <span class="meta"><span><?= e($matiere['nom']) ?> · <?= libelle_niveau((int) $carte['niveau']) ?></span><span>créée par <?= e($carte['auteur']) ?></span></span>
                <span class="q"><?= e($carte['question']) ?></span>
                <span class="hint">Clique sur la carte pour voir la réponse</span>
              </span>
              <span class="face back">
                <span class="meta"><span>Réponse</span><span><?= e($matiere['nom']) ?> · <?= libelle_niveau((int) $carte['niveau']) ?></span></span>
                <span class="q"><?= e($carte['reponse']) ?></span>
                <span class="hint">Alors, tu savais ?</span>
              </span>
            </label>
          </div>
          <!-- Deux boutons submit dans un même formulaire : seul le name/value du bouton cliqué est envoyé -->
          <form class="answer" method="post">
            <?= csrf_champ() ?>
            <input type="hidden" name="carte_id" value="<?= $carte['id'] ?>">
            <input type="hidden" name="matiere_id" value="<?= $matiere['id'] ?>">
            <button class="btn ok" type="submit" name="reussie" value="1">Je savais</button>
            <button class="btn ko" type="submit" name="reussie" value="0">À revoir</button>
          </form>
        <?php elseif ($matiere): ?>
          <div class="side">
            <h2>Tout est maîtrisé en <?= e($matiere['nom']) ?> !</h2>
            <p class="note">Tu as réussi toutes les cartes de cette matière. Choisis-en une autre, ou crée une nouvelle carte.</p>
            <p><a class="btn primary" href="nouvelle-carte.php">Créer une carte</a></p>
          </div>
        <?php else: ?>
          <p class="note">Aucune matière en base.</p>
        <?php endif; ?>
      </div>

      <?php if ($progression): ?>
        <aside class="side" aria-label="Ma progression">
          <h3>Ma progression en <?= e($progression['nom']) ?></h3>
          <p><b style="font:800 34px Outfit,sans-serif"><?= $progression['maitrisees'] ?></b> / <?= $progression['nb_cartes'] ?> cartes maîtrisées</p>
          <div class="bar" role="img" aria-label="<?= pourcentage((int) $progression['maitrisees'], (int) $progression['nb_cartes']) ?> %"><i style="width:<?= pourcentage((int) $progression['maitrisees'], (int) $progression['nb_cartes']) ?>%"></i></div>
          <?php if ($echec): ?>
            <p class="note">Cette carte a été ratée le <?= e(date('d/m/Y', strtotime($echec))) ?> : elle revient jusqu’à ce que tu la réussisses.</p>
          <?php endif; ?>
        </aside>
      <?php endif; ?>
    </div>
  </div>
</main>
<?php require __DIR__ . '/../templates/footer.php'; ?>
