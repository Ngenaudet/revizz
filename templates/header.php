<?php
/**
 * En-tête commun. Variables attendues :
 *   $titre     titre de l'onglet
 *   $page      page active : 'accueil', 'reviser', 'nouvelle', 'classement' ou null
 *   $etudiant  étudiant connecté (tableau) ou null sur la page de connexion
 */
$liens = [
    'accueil'    => ['index.php', 'Tableau de bord'],
    'reviser'    => ['reviser.php', 'Réviser'],
    'nouvelle'   => ['nouvelle-carte.php', 'Créer une carte'],
    'classement' => ['classement.php', 'Classement'],
];
$message = flash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Révizz · <?= e($titre) ?></title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Outfit:wght@600;700;800&display=swap">
<link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="nav" aria-label="Navigation principale">
  <a class="logo" href="index.php"><i aria-hidden="true"></i>Révizz</a>
  <?php if ($etudiant): ?>
    <ul>
      <?php foreach ($liens as $cle => [$url, $libelle]): ?>
        <li><a href="<?= $url ?>"<?= $cle === $page ? ' aria-current="page"' : '' ?>><?= $libelle ?></a></li>
      <?php endforeach; ?>
    </ul>
    <div class="me">
      <span><?= e($etudiant['pseudo']) ?></span>
      <div class="avatar" aria-hidden="true"><?= e(initiale($etudiant['pseudo'])) ?></div>
      <form method="post" action="deconnexion.php">
        <?= csrf_champ() ?>
        <button class="btn ghost" type="submit">Déconnexion</button>
      </form>
    </div>
  <?php endif; ?>
</nav>
<?php if ($message): ?>
  <p class="flash" role="status"><?= e($message) ?></p>
<?php endif; ?>
