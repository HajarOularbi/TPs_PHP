<?php
session_start();
require __DIR__ . '/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SESSION['pseudo'])) {
    $contenu = trim($_POST['contenu'] ?? '');
    if ($contenu !== '' && mb_strlen($contenu) <= 500) {
        $pdo->prepare('INSERT INTO messages (pseudo, contenu) VALUES (?, ?)')
            ->execute([$_SESSION['pseudo'], $contenu]);
    }
}
