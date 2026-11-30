<?php
/**
 * Connexion simplifiée : on choisit son pseudo dans la liste.
 * (La table etudiant n'a pas de mot de passe : voir le README pour l'ajouter.)
 */
require_once __DIR__ . '/../src/bootstrap.php';

$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();
    $id = filter_input(INPUT_POST, 'etudiant_id', FILTER_VALIDATE_INT);

    if ($id && trouver_etudiant($id)) {
        // Nouvel identifiant de session à chaque connexion (fixation de session)
        session_regenerate_id(true);
        $_SESSION['etudiant_id'] = $id;
        // Nouveau jeton CSRF pour la session connectée
        unset($_SESSION['csrf_token']);
        rediriger('index.php');
    }

    $erreur = 'Choisis un étudiant dans la liste.';
}

$etudiants = lister_etudiants();
$titre = 'Connexion';
$page = null;
$etudiant = null;
require __DIR__ . '/../templates/header.php';
?>
<main class="band">
  <div class="wrap">
    <h1 style="margin-bottom:8px">Qui révise aujourd’hui ?</h1>
    <p class="note" style="margin-bottom:24px">Choisis ton pseudo pour accéder à tes cartes.</p>

    <form class="form" method="post">
      <?= csrf_champ() ?>
      <?php if ($erreur): ?><p class="erreur"><?= e($erreur) ?></p><?php endif; ?>
      <div class="field">
        <label class="l" for="etudiant_id">Pseudo</label>
        <select id="etudiant_id" name="etudiant_id" required>
          <?php foreach ($etudiants as $et): ?>
            <option value="<?= $et['id'] ?>"><?= e($et['pseudo']) ?> (<?= e($et['promo']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="answer"><button class="btn primary" type="submit">Se connecter</button></div>
    </form>
  </div>
</main>
<?php require __DIR__ . '/../templates/footer.php'; ?>
