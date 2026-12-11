<?php
session_start();
require __DIR__ . '/db.php';
$err = '';

// Choix du pseudo
if (isset($_POST['pseudo'])) {
    $p = trim($_POST['pseudo']);
    if (preg_match('/^[\p{L}0-9_\- ]{2,30}$/u', $p)) {
        $_SESSION['pseudo'] = $p;
    } else {
        $err = 'Pseudo invalide (2 à 30 caractères : lettres, chiffres, _ ou -).';
    }
}
if (isset($_GET['changer'])) { unset($_SESSION['pseudo']); header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>TP03 - Chat</title>
<link rel="stylesheet" href="style.css"></head>
<body><div class="container">
<h1>TP03 — Chat</h1>
<?php if (empty($_SESSION['pseudo'])): ?>
  <?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
  <form method="post">
    <label>Choisissez un pseudonyme</label>
    <input type="text" name="pseudo" required maxlength="30">
    <p><button type="submit">Entrer dans le salon</button></p>
  </form>
<?php else: ?>
  <p>Connecté en tant que <strong><?= e($_SESSION['pseudo']) ?></strong> — <a href="?changer=1">changer de pseudo</a></p>
  <div id="chat-box"></div>
  <form id="chat-form" style="margin-top:10px">
    <input type="text" id="contenu" placeholder="Votre message..." maxlength="500" autocomplete="off" required>
    <p><button type="submit">Envoyer</button> <button type="button" class="btn-gray" onclick="charger()">Actualiser</button></p>
  </form>
  <script>
  const box = document.getElementById('chat-box');
  async function charger() {
    const r = await fetch('messages.php');
    box.innerHTML = await r.text();
    box.scrollTop = box.scrollHeight;
  }
  document.getElementById('chat-form').addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const champ = document.getElementById('contenu');
    const data = new URLSearchParams({contenu: champ.value});
    await fetch('send.php', {method: 'POST', body: data});
    champ.value = '';
    charger();
  });
  charger();
  setInterval(charger, 3000); // actualisation automatique toutes les 3 s
  </script>
<?php endif; ?>
</div></body></html>
