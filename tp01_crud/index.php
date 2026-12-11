<?php
require __DIR__ . '/db.php';
$msg = '';
$err = '';

// CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prix = $_POST['prix'] ?? '';
    $quantite = $_POST['quantite'] ?? '';
    if ($nom === '' || !is_numeric($prix) || $prix < 0 || !ctype_digit((string)$quantite)) {
        $err = 'Veuillez remplir correctement tous les champs.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO produits (nom, prix, quantite) VALUES (?, ?, ?)');
        $stmt->execute([$nom, $prix, $quantite]);
        $msg = 'Produit ajouté avec succès.';
    }
}
if (($_GET['ok'] ?? '') === 'edit') $msg = 'Produit modifié.';
if (($_GET['ok'] ?? '') === 'del') $msg = 'Produit supprimé.';

// READ (recherche + tri)
$q = trim($_GET['q'] ?? '');
$colonnes = ['id', 'nom', 'prix', 'quantite'];
$tri = in_array($_GET['tri'] ?? '', $colonnes, true) ? $_GET['tri'] : 'id';
$ordre = (($_GET['ordre'] ?? '') === 'desc') ? 'DESC' : 'ASC';
$stmt = $pdo->prepare("SELECT * FROM produits WHERE nom LIKE ? ORDER BY $tri $ordre");
$stmt->execute(['%' . $q . '%']);
$produits = $stmt->fetchAll();

function lienTri($col, $q, $tri, $ordre) {
    $o = ($tri === $col && $ordre === 'ASC') ? 'desc' : 'asc';
    return '?q=' . urlencode($q) . '&tri=' . $col . '&ordre=' . $o;
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>TP01 - CRUD</title>
<link rel="stylesheet" href="style.css"></head>
<body><div class="container">
<h1>TP01 — CRUD Produits</h1>
<?php if ($msg): ?><div class="alert alert-ok"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>

<h2>Ajouter un produit</h2>
<form method="post">
  <label>Nom</label><input type="text" name="nom" required>
  <label>Prix</label><input type="number" step="0.01" min="0" name="prix" required>
  <label>Quantité</label><input type="number" min="0" name="quantite" required>
  <p><button type="submit">Ajouter</button></p>
</form>

<h2>Liste</h2>
<form method="get">
  <input type="text" name="q" placeholder="Rechercher un produit..." value="<?= e($q) ?>">
  <p><button type="submit">Rechercher</button> <a class="btn btn-gray" href="index.php">Réinitialiser</a></p>
</form>

<table>
<tr>
  <th><a href="<?= lienTri('id', $q, $tri, $ordre) ?>">ID</a></th>
  <th><a href="<?= lienTri('nom', $q, $tri, $ordre) ?>">Nom</a></th>
  <th><a href="<?= lienTri('prix', $q, $tri, $ordre) ?>">Prix</a></th>
  <th><a href="<?= lienTri('quantite', $q, $tri, $ordre) ?>">Quantité</a></th>
  <th>Actions</th>
</tr>
<?php foreach ($produits as $p): ?>
<tr>
  <td><?= (int)$p['id'] ?></td>
  <td><?= e($p['nom']) ?></td>
  <td><?= e(number_format($p['prix'], 2)) ?></td>
  <td><?= (int)$p['quantite'] ?></td>
  <td>
    <a class="btn" href="edit.php?id=<?= (int)$p['id'] ?>">Modifier</a>
    <form class="inline" method="post" action="delete.php" onsubmit="return confirm('Supprimer ce produit ?');">
      <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
      <button class="btn-danger" type="submit">Supprimer</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
<?php if (!$produits): ?><tr><td colspan="5">Aucun produit.</td></tr><?php endif; ?>
</table>
</div></body></html>
