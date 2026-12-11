<?php
session_start();
require __DIR__ . '/db.php';
if (!empty($_SESSION['user_id'])) { header('Location: profil.php'); exit; }
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = ?');
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if ($u && password_verify($pass, $u['mot_de_passe'])) {
        session_regenerate_id(true); // protection contre la fixation de session
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['user_nom'] = $u['nom'];
        header('Location: profil.php');
        exit;
    }
    $err = 'Identifiants incorrects.';
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>TP05 - Connexion</title>
<link rel="stylesheet" href="style.css"></head>
<body><div class="container">
<h1>TP05 — Connexion</h1>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
<form method="post">
  <label>E-mail</label><input type="email" name="email" required>
  <label>Mot de passe</label><input type="password" name="password" required>
  <p><button type="submit">Se connecter</button> <a href="register.php">Créer un compte</a></p>
</form>
</div></body></html>
