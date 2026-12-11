<?php
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$errors = [];
$values = ['nom' => '', 'email' => '', 'telephone' => '', 'message' => ''];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Assainissement
    $values['nom'] = trim(filter_input(INPUT_POST, 'nom', FILTER_UNSAFE_RAW) ?? '');
    $values['email'] = trim(filter_input(INPUT_POST, 'email', FILTER_UNSAFE_RAW) ?? '');
    $values['telephone'] = trim(filter_input(INPUT_POST, 'telephone', FILTER_UNSAFE_RAW) ?? '');
    $values['message'] = trim(filter_input(INPUT_POST, 'message', FILTER_UNSAFE_RAW) ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    // Nom
    if ($values['nom'] === '') {
        $errors['nom'] = 'Le nom est obligatoire.';
    } elseif (!preg_match('/^[\p{L}\' \-]{2,50}$/u', $values['nom'])) {
        $errors['nom'] = 'Nom invalide (lettres, espaces, apostrophes ou tirets ; 2 à 50 caractères).';
    }
    // E-mail
    if ($values['email'] === '') {
        $errors['email'] = "L'e-mail est obligatoire.";
    } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format d'e-mail invalide.";
    }
    // Téléphone (facultatif) : format marocain ou international simple
    if ($values['telephone'] !== '' && !preg_match('/^(\+212|0)[5-7][0-9]{8}$/', $values['telephone'])) {
        $errors['telephone'] = 'Téléphone invalide (ex : 0612345678 ou +212612345678).';
    }
    // Mot de passe
    if ($password === '') {
        $errors['password'] = 'Le mot de passe est obligatoire.';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\w\s]).{8,}$/', $password)) {
        $errors['password'] = '8 caractères minimum avec majuscule, minuscule, chiffre et caractère spécial.';
    }
    if ($confirm !== $password) {
        $errors['confirm'] = 'Les mots de passe ne correspondent pas.';
    }
    // Message
    if ($values['message'] === '') {
        $errors['message'] = 'Le message est obligatoire.';
    } elseif (mb_strlen($values['message']) > 1000) {
        $errors['message'] = '1000 caractères maximum.';
    }

    $success = empty($errors);
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>TP04 - Formulaire</title>
<link rel="stylesheet" href="style.css"></head>
<body><div class="container">
<h1>TP04 — Formulaire d'inscription / contact</h1>

<?php if ($success): ?>
  <div class="alert alert-ok">Formulaire validé. Récapitulatif :</div>
  <table>
    <tr><th>Nom</th><td><?= e($values['nom']) ?></td></tr>
    <tr><th>E-mail</th><td><?= e($values['email']) ?></td></tr>
    <tr><th>Téléphone</th><td><?= e($values['telephone'] ?: '—') ?></td></tr>
    <tr><th>Mot de passe</th><td>•••••••• (haché : non affiché)</td></tr>
    <tr><th>Message</th><td><?= nl2br(e($values['message'])) ?></td></tr>
  </table>
  <p><a class="btn" href="index.php">Nouveau formulaire</a></p>
<?php else: ?>
<form method="post" novalidate>
  <label>Nom *</label>
  <input type="text" name="nom" value="<?= e($values['nom']) ?>">
  <?php if (isset($errors['nom'])): ?><div class="error"><?= e($errors['nom']) ?></div><?php endif; ?>

  <label>E-mail *</label>
  <input type="email" name="email" value="<?= e($values['email']) ?>">
  <?php if (isset($errors['email'])): ?><div class="error"><?= e($errors['email']) ?></div><?php endif; ?>

  <label>Téléphone</label>
  <input type="text" name="telephone" value="<?= e($values['telephone']) ?>">
  <?php if (isset($errors['telephone'])): ?><div class="error"><?= e($errors['telephone']) ?></div><?php endif; ?>

  <label>Mot de passe *</label>
  <input type="password" name="password">
  <?php if (isset($errors['password'])): ?><div class="error"><?= e($errors['password']) ?></div><?php endif; ?>

  <label>Confirmer le mot de passe *</label>
  <input type="password" name="confirm">
  <?php if (isset($errors['confirm'])): ?><div class="error"><?= e($errors['confirm']) ?></div><?php endif; ?>

  <label>Message *</label>
  <textarea name="message" rows="4"><?= e($values['message']) ?></textarea>
  <?php if (isset($errors['message'])): ?><div class="error"><?= e($errors['message']) ?></div><?php endif; ?>

  <p><button type="submit">Envoyer</button></p>
</form>
<?php endif; ?>
</div></body></html>
