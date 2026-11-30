<?php
/**
 * Classement de la promo.
 */
require_once __DIR__ . '/../src/bootstrap.php';

$etudiant   = etudiant_connecte();
$classement = classement();

// Podium : 2e à gauche, 1er au centre, 3e à droite
$podium = [];
foreach ([1 => 'p2', 0 => 'p1', 2 => 'p3'] as $rang => $classe) {
    if (isset($classement[$rang])) {
        $podium[] = [$rang + 1, $classe, $classement[$rang]];
    }
}

$titre = 'Classement';
$page  = 'classement';
require __DIR__ . '/../templates/header.php';
?>
<main class="band">
  <div class="wrap">
    <div class="sec-head">
      <h1>Classement</h1>
      <p class="note">1 point par révision réussie. À égalité, le moins de tentatives passe devant.</p>
    </div>

    <div class="podium">
      <?php foreach ($podium as [$rang, $classe, $ligne]): ?>
        <div class="step <?= $classe ?>">
          <div class="avatar"><?= e(initiale($ligne['pseudo'])) ?></div>
          <span><?= e($ligne['pseudo']) ?></span>
          <b><?= $ligne['points'] ?> pts</b>
          <span class="note"><?= $rang === 1 ? '1re' : $rang . 'e' ?> · <?= e($ligne['promo']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>

    <table>
      <thead><tr><th class="n">Rang</th><th>Pseudo</th><th class="hide-sm">Promo</th><th class="n">Points</th><th class="n">Tentatives</th><th class="n">Réussite</th></tr></thead>
      <tbody>
        <?php foreach ($classement as $i => $ligne):
            $moi = $ligne['id'] === $etudiant['id']; ?>
          <tr<?= $moi ? ' class="you"' : '' ?>>
            <td class="n"><?= $i + 1 ?></td>
            <td><?= $moi ? '<b>' . e($ligne['pseudo']) . '</b> (toi)' : e($ligne['pseudo']) ?></td>
            <td class="hide-sm"><?= e($ligne['promo']) ?></td>
            <td class="n"><?= $ligne['points'] ?></td>
            <td class="n"><?= $ligne['tentatives'] ?></td>
            <td class="n"><?= pourcentage((int) $ligne['points'], (int) $ligne['tentatives']) ?> %</td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
<?php require __DIR__ . '/../templates/footer.php'; ?>
