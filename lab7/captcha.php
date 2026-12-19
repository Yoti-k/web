<?php
declare(strict_types=1);
session_start();

if (!function_exists('imagecreatetruecolor')) {
    http_response_code(503);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Для CAPTCHA требуется включённое расширение GD.');
}

$width = 180;
$height = 58;
$image = imagecreatetruecolor($width, $height);
$background = imagecolorallocate($image, 245, 247, 255);
$textColor = imagecolorallocate($image, 47, 61, 110);
$noiseColor = imagecolorallocate($image, 185, 194, 224);
imagefill($image, 0, 0, $background);

for ($i = 0; $i < 7; $i++) {
    imageline($image, random_int(0, $width), random_int(0, $height), random_int(0, $width), random_int(0, $height), $noiseColor);
}
for ($i = 0; $i < 140; $i++) {
    imagesetpixel($image, random_int(0, $width - 1), random_int(0, $height - 1), $noiseColor);
}

$alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$code = '';
for ($i = 0; $i < 5; $i++) {
    $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
}
$_SESSION['captcha_code'] = $code;

imagestring($image, 5, 48, 21, $code, $textColor);
header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate');
imagepng($image);
imagedestroy($image);
