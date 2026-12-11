<?php
require __DIR__ . '/auth.php';
require __DIR__ . '/db.php';
$stmt = $pdo->prepare('SELECT nom, email, created_at FROM utilisateurs WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$u = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Espace membre</title>
<link rel="stylesheet" href="style.css"></head>
<body><div class="container">
<h1>Bienvenue, <?= e($_SESSION['user_nom']) ?> 👋</h1>
<table>
  <tr><th>Nom</th><td><?= e($u['nom']) ?></td></tr>
  <tr><th>E-mail</th><td><?= e($u['email']) ?></td></tr>
  <tr><th>Membre depuis</th><td><?= e($u['created_at']) ?></td></tr>
</table>
<p><a class="btn btn-danger" href="logout.php">Se déconnecter</a></p>
</div></body></html>
