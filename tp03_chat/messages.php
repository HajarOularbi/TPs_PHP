<?php
require __DIR__ . '/db.php';
$N = 30; // nombre de messages affichés
// On prend les N plus récents, puis on les remet dans l'ordre chronologique
$sql = "SELECT * FROM (SELECT * FROM messages ORDER BY id DESC LIMIT $N) t ORDER BY id ASC";
foreach ($pdo->query($sql) as $m) {
    echo '<div class="msg"><strong>' . e($m['pseudo']) . '</strong> <small>'
       . e(date('d/m/Y H:i:s', strtotime($m['created_at']))) . '</small><br>'
       . nl2br(e($m['contenu'])) . '</div>';
}
