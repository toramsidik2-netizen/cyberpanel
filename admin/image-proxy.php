<?php
$filename = basename($_GET['img'] ?? '');
$folder = basename($_GET['folder'] ?? 'promosi');

// Validasi nama file & folder
if (!preg_match('/\.(jpe?g|png|gif|webp)$/i', $filename)) {
    header("HTTP/1.1 400 Bad Request");
    exit("Invalid image file requested.");
}
if (!in_array($folder, ['promosi', 'popup', 'slideshow'])) {
    header("HTTP/1.1 400 Bad Request");
    exit("Invalid folder.");
}

$url = "https://situsnaga77.site/assets/image/$folder/" . $filename;

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_REFERER, 'https://situsnaga77.site/');
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Mozilla/5.0 (compatible; ImageProxy/1.0)';
curl_setopt($ch, CURLOPT_USERAGENT, $userAgent);

$data = curl_exec($ch);
if ($data === false) {
    header("HTTP/1.1 500 Internal Server Error");
    exit("Failed to fetch image.");
}

$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
curl_close($ch);

if ($httpcode === 200) {
    header("Content-Type: $contentType");
    header("Cache-Control: max-age=3600, public");
    echo $data;
} else {
    header("HTTP/1.1 404 Not Found");
    echo "Image not found or blocked.";
}
