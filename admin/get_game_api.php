<?php
include("../fungsi/koneksi.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game List</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

    <select id="providerFilter">
        <option value="">Pilih Provider</option>
        <?php
        // Ambil valid codes dari database
        $query_codes = "SELECT * FROM provider_code";
        $result_codes = $koneksi->query($query_codes);
        while ($row_code = $result_codes->fetch_assoc()) {
            echo '<option value="' . $row_code['code'] . '">' . $row_code['nama'] . '</option>';
        }
        ?>
    </select>

    <button id="loadGames">Load Games</button>

    <!-- Dropdown for filtering game types -->
    <select id="typeFilter" style="display: none;">
        <option value="">Pilih Tipe Game</option>
        <!-- Game types will be inserted here using JavaScript -->
    </select>

    <!-- Input for searching games by name -->
    <input type="text" id="searchInput" placeholder="Search game by name" style="margin: 10px 0; display: none;">

    <!-- Button to add all displayed games to the database -->
    <button id="addAllGames" style="display: none;">Add All Games to Database</button>

    <div id="gameList"></div>

    <script>
        $(document).ready(function() {
            $('#loadGames').click(function() {
                const providerCode = $('#providerFilter').val();
                $.ajax({
                    url: '../admin/get_games.php',
                    method: 'GET',
                    data: {
                        providerCode: providerCode
                    },
                    success: function(data) {
                        $('#gameList').html(data);
                        $('#searchInput').show();
                        $('#addAllGames').show(); // Show the button after loading games
                        populateTypeFilter();
                    },
                    error: function() {
                        $('#gameList').html('Failed to retrieve game list.');
                    }
                });
            });

            // Search functionality
            $('#searchInput').on('keyup', function() {
                const searchTerm = $(this).val().toLowerCase();
                $('#gameList .slot-game-item').each(function() {
                    const gameName = $(this).find('.slot-game-name').text().toLowerCase();
                    $(this).toggle(gameName.includes(searchTerm));
                });
            });

            // Function to populate the type filter dropdown
            function populateTypeFilter() {
                const gameTypes = new Set();
                $('#gameList .slot-game-item').each(function() {
                    const gameType = $(this).find('.slot-game-gtype').text();
                    gameTypes.add(gameType);
                });

                const typeFilter = $('#typeFilter');
                typeFilter.empty().append('<option value="">Pilih Tipe Game</option>');
                gameTypes.forEach(function(type) {
                    typeFilter.append('<option value="' + type + '">' + type + '</option>');
                });
                typeFilter.show();
            }

            $('#typeFilter').change(function() {
                const selectedType = $(this).val();
                $('#gameList .slot-game-item').each(function() {
                    const gameType = $(this).find('.slot-game-gtype').text();
                    $(this).toggle(selectedType === "" || gameType === selectedType);
                });
            });

            // Add functionality for the "Add All Games" button
            $('#addAllGames').click(function() {
                const gamesToAdd = [];

                $('#gameList .slot-game-item').each(function() {
                    const gCode = $(this).find('.slot-game-gcode').text();
                    const gName = $(this).find('.slot-game-name').text();
                    const provider = $(this).find('.slot-game-provider').text().replace(/\s+/g, ''); // Remove spaces
                    const pCode = $(this).find('.slot-game-pcode').text();
                    const Img = $(this).find('.slot-game-image-link').text();
                    const gtype = $(this).find('.slot-game-gtype').text();

                    gamesToAdd.push({
                        gameid: gCode,
                        gamename: gName,
                        provider: provider,
                        provider_code: pCode,
                        image: Img,
                        datatype: gtype,
                    });
                });

                // Send the data to the server
                $.ajax({
                    url: '../admin/add_all_games.php',
                    method: 'POST',
                    data: {
                        games: JSON.stringify(gamesToAdd)
                    },
                    success: function(response) {
                        alert(response);
                    },
                    error: function() {
                        alert('Failed to add games to the database.');
                    }
                });
            });
        });
    </script>

</body>

</html>

















<?php

// session_start();
// include("../fungsi/koneksi.php");

// // Array to hold main balances
// $main_balances = [];

// // Melakukan query ke database untuk mengambil semua data dari tabel member
// $sql = "SELECT * FROM member";
// $result = $koneksi->query($sql);

// if ($result->num_rows > 0) {
//     // Mendapatkan semua data member
//     while ($row = $result->fetch_assoc()) {
//         $usernameMember = $row["username"];
//         $coin = $row["coin"];
//         $password = $row["password"];

//         // Store all members, including those with a main balance of 0
//         $main_balances[$usernameMember] = $coin; // Store main balance regardless of value

//         // Tampilkan username dan main balance jika coin > 0
//         if ($coin > 0) {
//             // No additional action needed for members with balance > 0
//             continue; // Skip the rest of the loop
//         } else {
//             // Jika coin == 0, lakukan curl untuk mendapatkan saldo provider
//             $query_provider = "SELECT * FROM apigameprovider";
//             $result_provider = mysqli_query($koneksi, $query_provider);

//             $balances = array(); // Initialize balances array

//             while ($row_provider = mysqli_fetch_assoc($result_provider)) {
//                 $operator_code1 = $row_provider['operator_code'];
//                 $secret_key1 = $row_provider['secret_key'];
//                 $api_url1 = $row_provider['api_url'];

//                 // Mendapatkan saldo dari masing-masing provider
//                 $providers = array('PR', 'PG', 'HB', 'MP', 'S3', 'S6');

//                 foreach ($providers as $provider) {
//                     $parameters_getBalance = array(
//                         "operatorcode" => $operator_code1,
//                         "providercode" => $provider,
//                         "username" => $usernameMember,
//                         "password" => $password,
//                     );
//                     ksort($parameters_getBalance);
//                     $query_string_getBalance = http_build_query($parameters_getBalance);
//                     $signature_getBalance = strtoupper(md5($operator_code1 . $password . $provider . $usernameMember . $secret_key1));

//                     $curl_getBalance = curl_init();
//                     curl_setopt($curl_getBalance, CURLOPT_URL, $api_url1 . '/getBalance.aspx?' . $query_string_getBalance . '&signature=' . $signature_getBalance);
//                     curl_setopt_array($curl_getBalance, array(
//                         CURLOPT_RETURNTRANSFER => true,
//                         CURLOPT_FOLLOWLOCATION => true,
//                         CURLOPT_MAXREDIRS => 10,
//                         CURLOPT_TIMEOUT => 30,
//                         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//                         CURLOPT_CUSTOMREQUEST => "GET",
//                         CURLOPT_HTTPHEADER => array(
//                             "Content-Type: application/x-www-form-urlencoded",
//                             "Cache-Control: no-cache"
//                         ),
//                     ));

//                     $response_getBalance = curl_exec($curl_getBalance);
//                     curl_close($curl_getBalance);
//                     $response_data_getBalance = json_decode($response_getBalance, true);

//                     // Check if balance is present and greater than 0
//                     if (isset($response_data_getBalance['balance']) && $response_data_getBalance['balance'] > 0) {
//                         $balances[$provider] = $response_data_getBalance['balance'];
//                     }
//                 }
//             }

//             // Tampilkan saldo dari setiap provider yang lebih dari 0
//             if (!empty($balances)) {
//                 // Sort balances in descending order
//                 arsort($balances);
//                 echo "Members with Provider Balances:<br>";
//                 echo "Username: $usernameMember, Provider :";
//                 foreach ($balances as $provider => $balance) {
//                     echo "$provider, Balance: $balance<br>";
//                 }
//             }
//         }
//     }

//     // Tampilkan main balances, termasuk member dengan coin == 0
//     if (!empty($main_balances)) {
//         // Sort main balances in descending order
//         arsort($main_balances);
//         echo "<br>Members with Main Balances:<br>";
//         foreach ($main_balances as $username => $balance) {
//             echo "Username: $username, Main Balance: $balance<br>";
//         }
//     }
// } else {
//     // Jika tidak ada member ditemukan, tampilkan pesan error
//     echo "<script>toastr.error('Tidak ada data member ditemukan');</script>";
// }
?>






























<?php

// // Data yang diberikan
// $operator_code = 'W101';
// $secret_key = 'fEDei4y6wG4KHRiLiQh745';
// $operator_url = 'https://kapten777.site';
// $endpoint = '/v1/api/seamless/balance';

// $member_account = 'kapten777';
// $product_code = 1006;
// $currency = 'IDR';
// $game_code = 'vs20olympgate';
// $game_type = 'SLOT';
// $language_code = 0;
// $ip = '124.108.54.236';
// $platform = 'WEB';
// $operator_lobby_url = 'https://kapten777.site/';

// // Waktu permintaan dalam detik (timestamp)
// $request_time = time();

// // Membuat tanda tangan (sign)
// $sign = md5($operator_code . $request_time . "getbalance" . $secret_key);

// // Parameter yang dikirim dalam batch request
// $batch_requests = [
//     'member_account' => $member_account,
//     'product_code' => $product_code,
// ];

// // Data yang dikirimkan dalam request
// $data = [
//     'batch_requests' => json_encode($batch_requests),
//     'operator_code' => $operator_code,
//     'currency' => $currency,
//     'sign' => $sign,
//     'request_time' => $request_time,
// ];

// // Mengonversi data ke format query string
// $query = http_build_query($data);
// $url = $operator_url.$endpoint;

// // Menyiapkan cURL
// $ch = curl_init();
// curl_setopt($ch, CURLOPT_URL, $operator_url . $endpoint . '?' . $query);  // URL dengan query string
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);  // Mengambil respons dari server
// curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);  // Nonaktifkan verifikasi SSL (hanya untuk contoh)
// curl_setopt($ch, CURLOPT_HTTPGET, true);  // Metode GET

// // Eksekusi cURL dan ambil hasilnya
// $response = curl_exec($ch);

// // Menangani kesalahan cURL
// if (curl_errno($ch)) {
//     echo 'Error:' . curl_error($ch);
// } else {
//     // Menampilkan respons dari server
//     echo $response;
// }

// // Menutup sesi cURL
// curl_close($ch);
























// // Definisikan variabel
// $operator_code = 'W101';
// $secret_key = 'fEDei4y6wG4KHRiLiQh745';
// $operator_url = 'https://staging.gsimw.com';
// $endpoint = '/api/operators/launch-game';

// // Parameter baru yang diperlukan
// $member_account = 'kapten777';
// $password = 'kapten777';
// $currency = 'IDR';
// $game_code = 'vs20olympgate';
// $product_code = 1006;
// $game_type = 'SLOT';
// $language_code = 0;
// $ip = '124.108.54.236';
// $platform = 'WEB';
// $operator_lobby_url = 'https://kapten777.site/';

// // Mendapatkan timestamp saat ini dalam detik
// $request_time = time();

// // Menyusun parameter untuk sign
// $string_to_sign = $request_time . $secret_key . 'launchgame' . $operator_code;
// $sign = md5($string_to_sign);

// // Data yang akan dikirimkan menggunakan POST
// $post_data = [
//     'operator_code' => $operator_code,
//     'member_account' => $member_account,
//     'password' => $password,
//     'currency' => $currency,
//     'game_code' => $game_code,
//     'product_code' => $product_code,
//     'game_type' => $game_type,
//     'language_code' => $language_code,
//     'ip' => $ip,
//     'platform' => $platform,
//     'operator_lobby_url' => $operator_lobby_url,
//     'sign' => $sign,
//     'request_time' => $request_time
// ];

// // Inisialisasi cURL
// $ch = curl_init();

// // Menyeting opsi cURL untuk POST
// curl_setopt($ch, CURLOPT_URL, $operator_url . $endpoint);
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// curl_setopt($ch, CURLOPT_TIMEOUT, 30);
// curl_setopt($ch, CURLOPT_POST, true);
// curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));  // Kirimkan data POST

// // Menjalankan cURL dan mendapatkan respons
// $response = curl_exec($ch);

// // Mengecek apakah terjadi error dalam cURL
// if(curl_errno($ch)) {
//     echo 'Error: ' . curl_error($ch);
// } else {
//     // Mengdecode respons JSON menjadi array PHP
//     $decoded_response = json_decode($response, true);

//     // Mengecek apakah respons berhasil didecode
//     if (json_last_error() === JSON_ERROR_NONE) {
//         // Menampilkan hasil respons dalam format array PHP
//         echo "Response from API: \n";
//         echo '<pre>';
//         print_r($decoded_response);
//         echo '</pre>';
//     } else {
//         echo 'Gagal mendecode JSON.';
//     }
// }

// // Menutup sesi cURL
// curl_close($ch);



































// // Definisikan variabel
// $operator_code = 'W101';
// $secret_key = 'fEDei4y6wG4KHRiLiQh745';
// $product_code = 1009;
// $operator_url = 'https://staging.gsimw.com';
// $endpoint = '/api/operators/provider-games';

// // Mendapatkan timestamp saat ini dalam detik
// $request_time = time();

// // Menyusun parameter untuk sign
// $string_to_sign = $request_time . $secret_key . 'gamelist' . $operator_code;
// $sign = md5($string_to_sign);

// // Membuat URL lengkap dengan parameter
// $url = $operator_url . $endpoint . '?' . http_build_query([
//     'product_code' => $product_code,
//     'operator_code' => $operator_code,
//     'sign' => $sign,
//     'game_type' => "SLOT",
//     'request_time' => $request_time
// ]);

// // Inisialisasi cURL
// $ch = curl_init();

// // Menyeting opsi cURL
// curl_setopt($ch, CURLOPT_URL, $url);
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// curl_setopt($ch, CURLOPT_TIMEOUT, 30);

// // Menjalankan cURL dan mendapatkan respons
// $response = curl_exec($ch);

// // Mengecek apakah terjadi error dalam cURL
// if(curl_errno($ch)) {
//     echo 'Error:' . curl_error($ch);
// } else {
//     // Decode respons JSON
//     $decoded_response = json_decode($response, true);

//     // Mengecek apakah respons berhasil didecode
//     if (json_last_error() === JSON_ERROR_NONE) {
//         // Menampilkan hasil respons dalam format array PHP
//         echo '<pre>';
//         print_r($decoded_response);
//         echo '</pre>';
//     } else {
//         echo 'Gagal mendecode JSON.';
//     }
// }

// // Menutup sesi cURL
// curl_close($ch);

?>