<?php
if (!isset($_GET['url'])) {
    http_response_code(400);
    exit('Image URL is required.');
}

$url = $_GET['url'];

// Validasi domain (ubah regex ini sesuai domain image kamu)
if (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('/^https:\/\/.+\.(png|jpe?g|webp)$/i', $url)) {
    http_response_code(403);
    exit('Invalid image URL.');
}

// Ambil isi gambar
$imageData = @file_get_contents($url);
if (!$imageData) {
    http_response_code(404);
    exit('Image not found.');
}

$image = @imagecreatefromstring($imageData);
if (!$image) {
    http_response_code(500);
    exit('Failed to process image.');
}

$width = imagesx($image);
$height = imagesy($image);
$newWidth = 200;
$newHeight = intval($height * $newWidth / $width);

$resized = imagecreatetruecolor($newWidth, $newHeight);
imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

header('Content-Type: image/jpeg');
imagejpeg($resized, null, 70); // kompresi kualitas 70%

imagedestroy($image);
imagedestroy($resized);
