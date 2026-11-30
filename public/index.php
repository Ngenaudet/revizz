<?php
/**
 * Tableau de bord de l'étudiant connecté.
 */
require_once __DIR__ . '/../src/bootstrap.php';

$etudiant    = etudiant_connecte();
$id          = (int) $etudiant['id'];
$score       = score_etudiant($id);
$cartes      = cartes_maitrisees($id);
$matieres    = progression_par_matiere($id);
$mesCartes   = cartes_creees_par($id);
$restantes   = $cartes['total'] - $cartes['maitrisees'];

$titre = 'Tableau de bord';
$page  = 'accueil';
require __DIR__ . '/../templates/header.php';
?>
<header class="band hero">
  <div class="wrap">
    <div>
      <h1>Salut <?= e($etudiant['pseudo']) ?>, prêt·e pour une petite session ?</h1>
      <p>
        <?php if ($restantes > 0): ?>
          Encore <?= $restantes ?> carte<?= $restantes > 1 ? 's' : '' ?> à réussir au moins une fois.
        <?php else: ?>
          Tu as réussi toutes les cartes de la promo. Bravo !
        <?php endif; ?>
      </p>
      <p style="margin-top:22px"><a class="btn primary" href="reviser.php">Réviser maintenant</a></p>
    </div>
    <div>
      <p class="big"><?= $cartes['maitrisees'] ?><small> / <?= $cartes['total'] ?> cartes maîtrisées</small></p>
      <div class="stats">
        <div class="stat"><b><?= $score['nb_revisions'] ?></b><span>révisions</span></div>
        <div class="stat"><b><?= $score['nb_reussies'] ?></b><span>réussies</span></div>
        <div class="stat"><b><?= $score['taux'] ?> %</b><span>de réussite</span></div>
      </div>
    </div>
  </div>
</header>

<main>
  <section class="band">
    <div class="wrap">
      <div class="sec-head">
        <h2>Mes matières</h2>
        <p class="note">Une carte est maîtrisée dès qu’elle a été réussie une fois.</p>
      </div>
      <div class="grid">
        <?php foreach ($matieres as $m):
            $pct = pourcentage((int) $m['maitrisees'], (int) $m['nb_cartes']); ?>
          <article class="subject" style="--c:<?= e($m['couleur']) ?>">
            <div class="row"><h3><?= e($m['nom']) ?></h3><b><?= $m['maitrisees'] ?><small> / <?= $m['nb_cartes'] ?></small></b></div>
            <div class="bar" role="img" aria-label="<?= $pct ?> % maîtrisé"><i style="width:<?= $pct ?>%"></i></div>
            <a class="btn ghost" href="reviser.php?matiere=<?= $m['id'] ?>">Réviser <?= e($m['nom']) ?></a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="band" style="padding-top:0">
    <div class="wrap">
      <div class="sec-head">
        <h2>Les cartes que j’ai créées</h2>
        <a class="btn primary" href="nouvelle-carte.php">Nouvelle carte</a>
      </div>
      <?php if ($mesCartes): ?>
        <ul class="list">
          <?php foreach ($mesCartes as $c): ?>
            <li><span><?= e($c['question']) ?></span><span class="tag" style="--c:<?= e($c['couleur']) ?>"><?= e($c['matiere']) ?></span></li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="note">Tu n’as pas encore créé de carte.</p>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../templates/footer.php'; ?>
