<?php
// À inclure en haut de chaque page privée
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
