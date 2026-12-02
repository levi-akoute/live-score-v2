<?php
// Page d'administration : saisir le score d'un match (protegee par ADMIN_TOKEN).
require_once __DIR__ . '/../src/Classement.php';
require_once __DIR__ . '/../src/Stockage.php';
$message = '';
$jeton = config('ADMIN_TOKEN');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($jeton === '' || !hash_equals($jeton, (string) ($_POST['token'] ?? ''))) {
        http_response_code(401);
        $message = 'Jeton invalide.';
    } elseif ($erreurs = Classement::erreurs_match($_POST)) {
        http_response_code(422);
        $message = 'Erreur : ' . implode(', ', $erreurs);
    } else {
        Stockage::ajouter($_POST);
        $message = 'Match enregistre.';
    }
}
$h = fn($t) => htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Administration · <?= $h(config('APP_TITRE', 'Coupe des Filieres')) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header><h1>Saisir un match</h1><p><a href="index.html">Retour au classement</a></p></header>
  <main>
    <?php if ($message): ?><p id="message"><?= $h($message) ?></p><?php endif; ?>
    <form method="post" id="formulaire">
      <label>Domicile <input name="dom" required></label>
      <label>Exterieur <input name="ext" required></label>
      <label>Score domicile <input name="sd" type="number" min="0" required></label>
      <label>Score exterieur <input name="se" type="number" min="0" required></label>
      <label>Jeton <input name="token" type="password" required></label>
      <button type="submit">Enregistrer</button>
    </form>
  </main>
</body>
</html>
