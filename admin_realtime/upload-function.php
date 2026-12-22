<?php

function getMimeType($filename)
{
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    $list = [
        "jpg"  => "image/jpeg",
        "jpeg" => "image/jpeg",
        "png"  => "image/png",
        "gif"  => "image/gif",
        "webp" => "image/webp",
        "bmp"  => "image/bmp"
    ];

    return $list[$ext] ?? "application/octet-stream";
}

function uploadToWebB($tmpFile, $realName, $targetFolder)
{
    $token = "TOKEN_RAHASIA_ANDA"; // samakan dengan Web B
    $url = "https://situsnaga77.site/upload-handler.php";

    // Gantikan mime_content_type dengan fungsi custom
    $mime = getMimeType($realName);

    $postFields = [
        "token"  => $token,
        "folder" => $targetFolder,
        "file"   => new CURLFile($tmpFile, $mime, $realName),
        "filename" => $realName
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}
?>
