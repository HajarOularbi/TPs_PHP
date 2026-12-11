<?php
require __DIR__ . '/db.php';

const MAX_SIZE = 2 * 1024 * 1024; // 2 Mo
const EXT_OK = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'txt'];
const MIME_OK = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf', 'text/plain'];
$dir = __DIR__ . '/uploads/';
$msg = '';
$err = '';

$erreursUpload = [
    UPLOAD_ERR_INI_SIZE => 'Fichier plus gros que upload_max_filesize (php.ini).',
    UPLOAD_ERR_FORM_SIZE => 'Fichier plus gros que MAX_FILE_SIZE du formulaire.',
    UPLOAD_ERR_PARTIAL => 'Fichier partiellement envoyé.',
    UPLOAD_ERR_NO_FILE => 'Aucun fichier sélectionné.',
    UPLOAD_ERR_NO_TMP_DIR => 'Dossier temporaire manquant.',
    UPLOAD_ERR_CANT_WRITE => "Échec d'écriture sur le disque.",
    UPLOAD_ERR_EXTENSION => 'Envoi bloqué par une extension PHP.',
];

// SUPPRESSION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {
    $stmt = $pdo->prepare('SELECT nom_stocke FROM fichiers WHERE id = ?');
    $stmt->execute([(int)$_POST['supprimer']]);
    if ($f = $stmt->fetch()) {
        @unlink($dir . $f['nom_stocke']);
        $pdo->prepare('DELETE FROM fichiers WHERE id = ?')->execute([(int)$_POST['supprimer']]);
        $msg = 'Fichier supprimé.';
    }
}

// UPLOAD
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fichier'])) {
    $f = $_FILES['fichier'];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        $err = $erreursUpload[$f['error']] ?? 'Erreur inconnue.';
    } elseif ($f['size'] > MAX_SIZE) {
        $err = 'Fichier trop volumineux (2 Mo maximum).';
    } else {
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']); // type réel, pas celui déclaré par le client
        if (!in_array($ext, EXT_OK, true) || !in_array($mime, MIME_OK, true)) {
            $err = 'Type de fichier non autorisé.';
        } else {
            $nomStocke = bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext; // nom unique
            if (move_uploaded_file($f['tmp_name'], $dir . $nomStocke)) {
                $pdo->prepare('INSERT INTO fichiers (nom_original, nom_stocke, mime, taille) VALUES (?, ?, ?, ?)')
                    ->execute([basename($f['name']), $nomStocke, $mime, $f['size']]);
                $msg = 'Fichier envoyé avec succès.';
            } else {
                $err = "Impossible d'enregistrer le fichier.";
            }
        }
    }
}

$fichiers = $pdo->query('SELECT * FROM fichiers ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>TP06 - Upload</title>
<link rel="stylesheet" href="style.css"></head>
<body><div class="container">
<h1>TP06 — Upload de fichiers</h1>
<?php if ($msg): ?><div class="alert alert-ok"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data">
  <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_SIZE ?>">
  <label>Fichier (jpg, png, gif, pdf, txt — 2 Mo max)</label>
  <input type="file" name="fichier" required>
  <p><button type="submit">Téléverser</button></p>
</form>

<h2>Fichiers importés</h2>
<div class="gallery">
<?php foreach ($fichiers as $f): ?>
  <div class="card">
    <?php if (str_starts_with($f['mime'], 'image/')): ?>
      <img src="uploads/<?= e($f['nom_stocke']) ?>" alt="<?= e($f['nom_original']) ?>">
    <?php else: ?>
      <div style="height:110px;display:flex;align-items:center;justify-content:center;font-size:32px">📄</div>
    <?php endif; ?>
    <div><?= e($f['nom_original']) ?></div>
    <small><?= round($f['taille'] / 1024, 1) ?> Ko</small><br>
    <a href="uploads/<?= e($f['nom_stocke']) ?>" download="<?= e($f['nom_original']) ?>">Télécharger</a>
    <form method="post" onsubmit="return confirm('Supprimer ce fichier ?');">
      <button class="btn-danger" name="supprimer" value="<?= (int)$f['id'] ?>">Supprimer</button>
    </form>
  </div>
<?php endforeach; ?>
<?php if (!$fichiers): ?><p>Aucun fichier.</p><?php endif; ?>
</div>
</div></body></html>
