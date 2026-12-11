<?php
session_start();
require __DIR__ . '/db.php';
$err = '';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
        $err = 'Champs invalides (mot de passe : 6 caractères minimum).';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $err = 'Cet e-mail est déjà utilisé.';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $pdo->prepare('INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)')
                ->execute([$nom, $email, $hash]);
            $msg = 'Compte créé. Vous pouvez vous connecter.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Inscription</title>
<link rel="stylesheet" href="style.css"></head>
<body><div class="container">
<h1>Créer un compte</h1>
<?php if ($msg): ?><div class="alert alert-ok"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
<form method="post">
  <label>Nom</label><input type="text" name="nom" required>
  <label>E-mail</label><input type="email" name="email" required>
  <label>Mot de passe</label><input type="password" name="password" required>
  <p><button type="submit">S'inscrire</button> <a href="login.php">Déjà inscrit ?</a></p>
</form>
</div></body></html>
