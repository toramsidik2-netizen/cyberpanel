<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = "TOKEN_RAHASIA_ANDA"; // samakan dengan web B
    $uploadUrl = "https://situsnaga77.site/upload-handler.php";

    $file = $_FILES['file'];

    $curl = curl_init();

    $postFields = [
        "token" => $token,
        "file" => new CURLFile($file['tmp_name'], $file['type'], $file['name'])
    ];

    curl_setopt_array($curl, [
        CURLOPT_URL => $uploadUrl,
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => $postFields
    ]);

    $response = curl_exec($curl);
    curl_close($curl);

    echo "<pre>";
    print_r($response);
    echo "</pre>";
}
?>

<!DOCTYPE html>
<html>
<body>
<h2>Upload Gambar ke Web B</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file" required>
    <button type="submit">Upload</button>
</form>
</body>
</html>
