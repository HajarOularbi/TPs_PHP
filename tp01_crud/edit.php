<?php
require __DIR__ . '/db.php';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM produits WHERE id = ?');
$stmt->execute([$id]);
$produit = $stmt->fetch();
if (!$produit) { die('Produit introuvable.'); }
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prix = $_POST['prix'] ?? '';
    $quantite = $_POST['quantite'] ?? '';
    if ($nom === '' || !is_numeric($prix) || $prix < 0 || !ctype_digit((string)$quantite)) {
        $err = 'Champs invalides.';
        $produit = ['id' => $id, 'nom' => $nom, 'prix' => $prix, 'quantite' => $quantite];
    } else {
        $pdo->prepare('UPDATE produits SET nom = ?, prix = ?, quantite = ? WHERE id = ?')
            ->execute([$nom, $prix, $quantite, $id]);
        header('Location: index.php?ok=edit');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Modifier un produit</title>
<link rel="stylesheet" href="style.css"></head>
<body><div class="container">
<h1>Modifier le produit #<?= (int)$produit['id'] ?></h1>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
<form method="post">
  <input type="hidden" name="id" value="<?= (int)$id ?>">
  <label>Nom</label><input type="text" name="nom" value="<?= e($produit['nom']) ?>" required>
  <label>Prix</label><input type="number" step="0.01" min="0" name="prix" value="<?= e($produit['prix']) ?>" required>
  <label>Quantité</label><input type="number" min="0" name="quantite" value="<?= e($produit['quantite']) ?>" required>
  <p><button type="submit">Enregistrer</button> <a class="btn btn-gray" href="index.php">Annuler</a></p>
</form>
</div></body></html>
