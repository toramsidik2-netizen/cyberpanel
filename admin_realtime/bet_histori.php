<?php
include("../fungsi/koneksi.php");

$query_provider = "SELECT * FROM apigameprovider";
$result_provider = mysqli_query($koneksi, $query_provider);

while ($row_provider = mysqli_fetch_assoc($result_provider)) {
    // Lakukan sesuatu dengan data yang diambil, misalnya tampilkan
    $operator_code1 = $row_provider['operator_code'];
    $secret_key1 = $row_provider['secret_key'];
    $api_url1 = $row_provider['api_url'];
    $LOG_URL1 = $row_provider['LOG_URL'];
    // print_r($row_provider);
}

// Ambil semua kode dari tabel provider_code
$query_codes = "SELECT * FROM provider_code";
$result_codes = $koneksi->query($query_codes);

$valid_codes = [];
$valid_nama = [];
while ($row_code = $result_codes->fetch_assoc()) {
    $valid_codes[] = $row_code['code'];
    $valid_nama[] = $row_code['nama'];
}

$operator_code = $operator_code1;
$secret_key = $secret_key1;
$api_url = $api_url1;
$LOG_URL = $LOG_URL1;
$endpoint = "fetchbykey.aspx";
// $username = $userName;
// $password = $Password;
// $type = "SL";

// Parameter-parameter untuk URL
$parameters = array(
    "operatorcode" => $operator_code,
    "versionkey" => "0",
);

// Urutkan parameter berdasarkan kunci
ksort($parameters);

// Gabungkan parameter menjadi string query
$query_string = http_build_query($parameters);

// Hitung signature menggunakan MD5
$signature = strtoupper(md5($operator_code . $secret_key));

// Menginisialisasi cURL
$curl_Get_Bet_History = curl_init();

// Mengatur URL API
curl_setopt($curl_Get_Bet_History, CURLOPT_URL, $LOG_URL . '/' . $endpoint . '?' . $query_string . '&signature=' . $signature);

// Mengatur opsi lainnya
curl_setopt_array($curl_Get_Bet_History, array(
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

// Eksekusi permintaan cURL dan menyimpan respons
$response_Get_Bet_History = curl_exec($curl_Get_Bet_History);

// echo($response_Get_Bet_History);

// Menutup sambungan cURL
curl_close($curl_Get_Bet_History);

// Memeriksa jika ada kesalahan dalam permintaan cURL
if ($response_Get_Bet_History === false) {
    echo "Error: " . curl_error($curl_Get_Bet_History);
} else {
    // Menguraikan respons JSON
    $json_response_bet_history = json_decode($response_Get_Bet_History, true);

    // Memeriksa apakah ada kesalahan dalam parsing JSON
    if ($json_response_bet_history === null) {
        echo "Error: Unable to parse JSON response.";
    } else {
        // Mengambil nilai dari result
        $response_Get_Bet_History = json_decode($json_response_bet_history['result'], true);

        // Memeriksa apakah result tidak null dan merupakan array
        if (!empty($response_Get_Bet_History) && is_array($response_Get_Bet_History)) {
            foreach ($response_Get_Bet_History as $data) {

                // Memeriksa apakah "site" sama dengan "PG" atau "PR"
                // if ($data['site'] === 'PG' || $data['site'] === 'PR' || $data['site'] === 'HB' || $data['site'] === 'S3' || $data['site'] === 'MP' || $data['site'] === 'S6' || $data['site'] === 'SG' || $data['site'] === 'JK') {
                if (in_array($data['site'], $valid_codes)) {
                    // Mengambil nilai yang diinginkan
                    $id = $data['id'];
                    $ref_no = $data['ref_no'];
                    $site = $data['site'];
                    $product = $data['product'];
                    $member = $data['member'];
                    $game_id = $data['game_id'];
                    $turnover = $data['turnover'];
                    $bet = $data['bet'];
                    $payout = $data['payout'];
                    $p_win = $data['p_win'];
                    $status = $data['status'];
                    $start_time = $data['start_time'];
                    $match_time = $data['match_time'];
                    $end_time = $data['end_time'];
                    $commission = $data['commission'];
                    $p_share = $data['p_share'];

                    // Konversi waktu ke dalam waktu Indonesia (GMT+7)
                    $match_time = strtotime($match_time); // Ubah string menjadi UNIX timestamp
                    $match_time += 7 * 3600; // Tambahkan 7 jam untuk konversi ke waktu Indonesia
                    $match_time = date('Y-m-d H:i:s', $match_time); // Ubah kembali ke format tanggal dan waktu yang diinginkan

                    // Konversi end_time ke dalam waktu Indonesia (GMT+7)
                    $start_time = strtotime($start_time); // Ubah string menjadi UNIX timestamp
                    $start_time += 7 * 3600; // Tambahkan 7 jam untuk konversi ke waktu Indonesia
                    $start_time = date('Y-m-d H:i:s', $start_time); // Ubah kembali ke format tanggal dan waktu yang diinginkan

                    // Konversi end_time ke dalam waktu Indonesia (GMT+7)
                    $end_time = strtotime($end_time); // Ubah string menjadi UNIX timestamp
                    $end_time += 7 * 3600; // Tambahkan 7 jam untuk konversi ke waktu Indonesia
                    $end_time = date('Y-m-d H:i:s', $end_time); // Ubah kembali ke format tanggal dan waktu yang diinginkan

                    // Cek jika site adalah 'S3'
                    if ($data['site'] === 'S3' || $data['site'] === 'MP' || $data['site'] === 'HB' || $data['site'] === 'S6' || $data['site'] === 'SG' || $data['site'] === 'JK') {
                        // Jika 'site' adalah 'S3', langsung ambil isi dari 'bet_detail'
                        $bet_detail_string = $data['bet_detail'];
                        $parent_bet_id = $data['bet_detail'];
                        $row_version = $data['bet_detail'];
                    } else {
                        // Jika 'site' bukan 'S3', ambil 'ParentBetId' dan 'rowVersion' dari 'bet_detail'
                        $bet_detail_string = $data['bet_detail'];
                        $parent_bet_id = substr($bet_detail_string, strpos($bet_detail_string, "[ParentBetId]:") + strlen("[ParentBetId]:"), strpos($bet_detail_string, ",[platform]") - (strpos($bet_detail_string, "[ParentBetId]:") + strlen("[ParentBetId]:")));
                        $row_version = substr($bet_detail_string, strpos($bet_detail_string, "[rowVersion]:") + strlen("[rowVersion]:"), strpos($bet_detail_string, ",[TransactionType]") - (strpos($bet_detail_string, "[rowVersion]:") + strlen("[rowVersion]:")));
                    }
                    // echo "<br><br><br>ID: $id<br>Ref No: $ref_no<br>Site: $site<br>Product: $product<br>Member: $member<br>Game ID: $game_id<br>Turnover: $turnover<br>Bet: $bet<br>Payout: $payout<br>P Win: $p_win<br>Status: $status<br>Start Time: $start_time<br>Match Time: $match_time<br>End Time: $end_time<br>Parent Bet Id: $parent_bet_id<br>Row Version: $row_version<br>Commission: $commission<br>p_share: $p_share";

                    // Mengatur timezone ke Waktu Indonesia Barat (WIB)
                    date_default_timezone_set('Asia/Jakarta');
                    // Mengambil waktu sekarang sesuai dengan WIB
                    $current_time = date('Y-m-d H:i:s');

                    // // Tentukan nilai 'Provider' berdasarkan nilai 'site'
                    // if ($site === 'PR') {
                    //     $provider = 'Pragmatic Play';
                    // } elseif ($site === 'PG') {
                    //     $provider = 'PGSOFT';
                    // } elseif ($site === 'HB') {
                    //     $provider = 'HabaNero';
                    // } elseif ($site === 'S3') {
                    //     $provider = 'SBOSports';
                    // }  elseif ($site === 'MP') {
                    //     $provider = 'Microgaming';
                    // }  elseif ($site === 'S6') {
                    //     $provider = 'SV388';
                    // }  elseif ($site === 'SG') {
                    //     $provider = 'SpadeGaming';
                    // }  elseif ($site === 'JK') {
                    //     $provider = 'JokerGaming';
                    // }

                    // Ambil provider dari valid_nama berdasarkan valid_codes
                    $index = array_search($site, $valid_codes);
                    $provider = $index !== false ? $valid_nama[$index] : null;


                    // Mengecek apakah data dengan Id_bet dan Ref_No yang sama sudah ada di database
                    $check_query = "SELECT * FROM bet_history WHERE Id_bet = '$id' AND Ref_No = '$ref_no'";
                    $result_check = $koneksi->query($check_query);
                    if ($result_check->num_rows == 0) {
                        // Memeriksa apakah game_id sudah ada di dalam tabel gamelist
                        $game_name = "";
                        if ($site === 'S3') {
                            $game_name = 'SBOSports';
                        } else {
                            $game_query = "SELECT gamename FROM gamelist WHERE gameid = '$game_id'";
                            $result_game = $koneksi->query($game_query);
                            if ($result_game->num_rows > 0) {
                                // Jika game_id ditemukan, mengambil nama game
                                $game_data = $result_game->fetch_assoc();
                                $game_name = $game_data['gamename'];
                            } else {
                                // Jika game_id tidak ditemukan, gunakan nilai game_id sebagai game_name
                                $game_name = $game_id;
                            }
                        }

                        // Menyiapkan statement SQL untuk menyisipkan data ke dalam tabel
                        $sql = "INSERT INTO bet_history (Id_bet, Ref_No, Provider, Type, Username, Game_ID, Game_Name, Bet, Payout, Turnover, Status, Match_Time, Start_Time, End_Time, parent_bet_id, row_version, tanggal_masuk, p_share, p_win) 
                        VALUES ('$id', '$ref_no', '$provider', '$product', '$member', '$game_id', '$game_name', '$bet', '$payout', '$turnover', '$status', '$match_time', '$start_time', '$end_time', '$parent_bet_id', '$row_version', '$current_time', '$p_share', '$p_win')";

                        // Menjalankan statement SQL
                        if ($koneksi->query($sql) === TRUE) {
                            // echo "New record inserted successfully.";
                        }
                    }
                }
            }
        }
    }
}
