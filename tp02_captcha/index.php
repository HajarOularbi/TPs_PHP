<?php
session_start();
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $saisie = trim($_POST['captcha'] ?? '');
    $attendu = $_SESSION['captcha'] ?? '';
    unset($_SESSION['captcha']); // un code ne sert qu'une fois

    // Comparaison stricte, sensible à la casse
    if ($attendu !== '' && hash_equals($attendu, $saisie)) {
        $msg = 'Vérification réussie : formulaire traité pour ' . e($_POST['nom'] ?? '') . '.';
    } else {
        $err = 'Code incorrect. Un nouveau code a été généré.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>TP02 - CAPTCHA</title>
<link rel="stylesheet" href="style.css"></head>
<body><div class="container">
<h1>TP02 — CAPTCHA</h1>
<?php if ($msg): ?><div class="alert alert-ok"><?= $msg ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
<form method="post">
  <label>Nom</label>
  <input type="text" name="nom" required value="<?= e($_POST['nom'] ?? '') ?>">
  <label>Recopiez le code (sensible à la casse)</label>
  <p>
    <img id="captcha-img" src="captcha.php?t=<?= time() ?>" alt="CAPTCHA">
    <button type="button" class="btn-gray" onclick="document.getElementById('captcha-img').src='captcha.php?t='+Date.now()">↻ Rafraîchir</button>
  </p>
  <input type="text" name="captcha" autocomplete="off" required>
  <p><button type="submit">Envoyer</button></p>
</form>
</div></body></html>
