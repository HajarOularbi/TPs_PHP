<?php
// Génère une image CAPTCHA (nécessite l'extension GD) et stocke le code en session
session_start();
$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789'; // sans caractères ambigus (0/O, 1/l/I)
$code = '';
for ($i = 0; $i < 5; $i++) {
    $code .= $chars[random_int(0, strlen($chars) - 1)];
}
$_SESSION['captcha'] = $code;

$w = 160; $h = 50;
$img = imagecreatetruecolor($w, $h);
$bg = imagecolorallocate($img, 244, 246, 249);
imagefilledrectangle($img, 0, 0, $w, $h, $bg);

// Bruit : lignes et points
for ($i = 0; $i < 6; $i++) {
    $c = imagecolorallocate($img, random_int(120, 200), random_int(120, 200), random_int(120, 200));
    imageline($img, random_int(0, $w), random_int(0, $h), random_int(0, $w), random_int(0, $h), $c);
}
for ($i = 0; $i < 120; $i++) {
    $c = imagecolorallocate($img, random_int(100, 220), random_int(100, 220), random_int(100, 220));
    imagesetpixel($img, random_int(0, $w - 1), random_int(0, $h - 1), $c);
}
// Texte (police GD intégrée, avec décalage vertical aléatoire)
for ($i = 0; $i < strlen($code); $i++) {
    $c = imagecolorallocate($img, random_int(0, 90), random_int(0, 90), random_int(0, 90));
    imagestring($img, 5, 20 + $i * 24, random_int(10, 25), $code[$i], $c);
}

header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate');
imagepng($img);
imagedestroy($img);
