<?php
require __DIR__ . '/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $pdo->prepare('DELETE FROM produits WHERE id = ?')->execute([$id]);
}
header('Location: index.php?ok=del');
exit;
