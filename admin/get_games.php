<?php
// Koneksi database
include("../fungsi/koneksi.php");

if ($koneksi->connect_error) {
    die("Connection failed: " . $koneksi->connect_error);
}

// Fungsi untuk mengarahkan gambar ke versi kompresi
function getCompressedImageUrl($originalUrl)
{
    return 'get_compress_image.php?url=' . urlencode($originalUrl);
}

// Mengambil data dari tabel apigameprovider
$query_provider = "SELECT * FROM apigameprovider";
$result_provider = mysqli_query($koneksi, $query_provider);

while ($row_provider = mysqli_fetch_assoc($result_provider)) {
    $operator_code1 = $row_provider['operator_code'];
    $secret_key1 = $row_provider['secret_key'];
    $api_url1 = $row_provider['api_url'];
    $LOG_URL1 = $row_provider['LOG_URL'];
}

// Mengambil semua kode dan nama dari tabel provider_code
$query_codes = "SELECT * FROM provider_code";
$result_codes = $koneksi->query($query_codes);

$valid_codes = [];
$names = [];
while ($row_code = $result_codes->fetch_assoc()) {
    $valid_codes[] = $row_code['code'];
    $names[$row_code['code']] = $row_code['nama']; // Simpan nama berdasarkan code
}

$operator_code = $operator_code1;
$secret_key = $secret_key1;
$api_url = $LOG_URL1;
$endpoint = "getGameList.aspx";

// Ambil kode penyedia dari parameter GET
$filter_provider_code = isset($_GET['providerCode']) ? $_GET['providerCode'] : '';

// Parameter-parameter untuk URL
$parameters = array(
    "operatorcode" => $operator_code,
    "providercode" => $filter_provider_code ?: implode(',', $valid_codes),
    "lang" => "en",
    "html5" => "0",
    "reformatJson" => "yes",
);

// Urutkan parameter berdasarkan kunci
ksort($parameters);
$query_string = http_build_query($parameters);

// Hitung signature menggunakan MD5
$signature = strtoupper(md5($operator_code . ($filter_provider_code ?: implode(',', $valid_codes)) . $secret_key));

// Eksekusi cURL
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $api_url . '/' . $endpoint . '?' . $query_string . '&signature=' . $signature);
curl_setopt_array($curl, array(
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "GET",
    CURLOPT_HTTPHEADER => array(
        "Content-Type: application/x-www-form-urlencoded",
        "Cache-Control: no-cache"
    ),
));
$response = curl_exec($curl);
curl_close($curl);

// Dekode JSON
$data = json_decode($response, true);

if ($data && isset($data['errCode']) && $data['errCode'] === '0' && isset($data['gamelist'])) {
    $gamelist = json_decode($data['gamelist'], true);

    foreach ($gamelist as $game) {
        $g_code = $game['g_code'];
        $g_type = $game['g_type'];
        $p_code = $game['p_code'];
        $gameName_enus = $game['gameName']['gameName_enus'];
        $imgFileName = $game['imgFileName'];

        $provider_name = isset($names[$p_code]) ? $names[$p_code] : 'Unknown Provider';

        echo '<div class="slot-game-item slot-tg xslot show">';
        echo '    <div class="slot-game-img">';
        echo '        <img src="' . getCompressedImageUrl($imgFileName) . '" alt="' . $gameName_enus . '" style="width: 20%; height: auto; display: block;" loading="lazy">';
        echo '    </div>';
        echo '    <div class="slot-game-image-link">' . $imgFileName . '</div>';
        echo '    <div class="slot-game-gcode">' . $g_code . '</div>';
        echo '    <div class="slot-game-gtype">' . $g_type . '</div>';
        echo '    <div class="slot-game-pcode">' . $p_code . '</div>';
        echo '    <div class="slot-game-provider">' . $provider_name . '</div>';
        echo '    <div class="slot-game-name">' . $gameName_enus . '</div>';
        echo '</div>';
    }
} else {
    echo "Failed to retrieve game list.";
}





// // Koneksi database
// include("../fungsi/koneksi.php");

// if ($koneksi->connect_error) {
//     die("Connection failed: " . $koneksi->connect_error);
// }

// // Mengambil data dari tabel apigameprovider
// $query_provider = "SELECT * FROM apigameprovider";
// $result_provider = mysqli_query($koneksi, $query_provider);

// while ($row_provider = mysqli_fetch_assoc($result_provider)) {
//     $operator_code1 = $row_provider['operator_code'];
//     $secret_key1 = $row_provider['secret_key'];
//     $api_url1 = $row_provider['api_url'];
//     $LOG_URL1 = $row_provider['LOG_URL'];
// }

// // Mengambil semua kode dan nama dari tabel provider_code
// $query_codes = "SELECT * FROM provider_code";
// $result_codes = $koneksi->query($query_codes);

// $valid_codes = [];
// $names = [];
// while ($row_code = $result_codes->fetch_assoc()) {
//     $valid_codes[] = $row_code['code'];
//     $names[$row_code['code']] = $row_code['nama']; // Simpan nama berdasarkan code
// }

// $operator_code = $operator_code1;
// $secret_key = $secret_key1;
// $api_url = $LOG_URL1;
// $endpoint = "getGameList.aspx";

// // Ambil kode penyedia dari parameter GET
// $filter_provider_code = isset($_GET['providerCode']) ? $_GET['providerCode'] : '';

// // Parameter-parameter untuk URL
// $parameters = array(
//     "operatorcode" => $operator_code,
//     "providercode" => $filter_provider_code ?: implode(',', $valid_codes),
//     "lang" => "en",
//     "html5" => "0",
//     "reformatJson" => "yes",
// );

// // Urutkan parameter berdasarkan kunci
// ksort($parameters);

// // Gabungkan parameter menjadi string query
// $query_string = http_build_query($parameters);

// // Hitung signature menggunakan MD5
// $signature = strtoupper(md5($operator_code . ($filter_provider_code ?: implode(',', $valid_codes)) . $secret_key));

// // Menginisialisasi cURL
// $curl = curl_init();

// // Mengatur URL API
// curl_setopt($curl, CURLOPT_URL, $api_url.'/'.$endpoint.'?'.$query_string.'&signature='.$signature);

// // Mengatur opsi lainnya
// curl_setopt_array($curl, array(
//     CURLOPT_RETURNTRANSFER => true,
//     CURLOPT_FOLLOWLOCATION => true,
//     CURLOPT_MAXREDIRS => 10,
//     CURLOPT_TIMEOUT => 30,
//     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//     CURLOPT_CUSTOMREQUEST => "GET",
//     CURLOPT_HTTPHEADER => array(
//         "Content-Type: application/x-www-form-urlencoded",
//         "Cache-Control: no-cache"
//     ),
// ));

// // Eksekusi permintaan cURL dan menyimpan respons
// $response = curl_exec($curl);

// // Menutup sambungan cURL
// curl_close($curl);

// // Dekode respons JSON
// $data = json_decode($response, true);

// // Jika berhasil mendapatkan data gamelist
// if ($data && isset($data['errCode']) && $data['errCode'] === '0' && isset($data['gamelist'])) {
//     // Decode gamelist yang juga dalam format JSON
//     $gamelist = json_decode($data['gamelist'], true);

//     // Tampilkan data gamelist
//     foreach ($gamelist as $game) {
//         // Ambil data yang diinginkan
//         $g_code = $game['g_code'];
//         $g_type = $game['g_type'];
//         $p_code = $game['p_code'];
//         $gameName_enus = $game['gameName']['gameName_enus'];
//         $imgFileName = $game['imgFileName'];

//         // Tentukan nama provider berdasarkan p_code
//         $provider_name = isset($names[$p_code]) ? $names[$p_code] : 'Unknown Provider';

//         // Tampilkan informasi game
//         echo '<div class="slot-game-item slot-tg xslot show">';
//         echo '    <div class="slot-game-img">';
//         echo '        <img src="'.$imgFileName.'" alt="'.$gameName_enus.'" style="width: 20%; height: auto; display: block;">';
//         echo '    </div>';
//         echo '    <div class="slot-game-image-link">' . $imgFileName . '</div>';
//         echo '    <div class="slot-game-gcode">' . $g_code . '</div>';
//         echo '    <div class="slot-game-gtype">' . $g_type . '</div>';
//         echo '    <div class="slot-game-pcode">' . $p_code . '</div>';
//         echo '    <div class="slot-game-provider">' . $provider_name . '</div>'; // Ubah di sini
//         echo '    <div class="slot-game-name">' . $gameName_enus . '</div>';
//         echo '</div>';
//     }
// } else {
//     echo "Failed to retrieve game list.";
// }
