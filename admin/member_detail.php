<?php
session_start();

include("../fungsi/koneksi.php");

date_default_timezone_set('Asia/Jakarta');
$current_date = date("Y-m-d");

function formatRupiah($nominal) {
    $formattedNominal = "Rp " . number_format($nominal, 0, ',', '.');
    return $formattedNominal;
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

function addHyphens($str) {
    if (strlen($str) === 10) {
        $str = substr($str, 0, 3) . "-" . substr($str, 3, 3) . "-" . substr($str, 6);
    } else if (strlen($str) === 15) {
        $str = substr($str, 0, 3) . "-" . substr($str, 3, 4) . "-" . substr($str, 7, 4) . "-" . substr($str, 11);
    } else if (strlen($str) === 13) {
        $str = substr($str, 0, 3) . "-" . substr($str, 3, 3) . "-" . substr($str, 6, 3) . "-" . substr($str, 9);
    } else if (strlen($str) === 12) {
        $str = substr($str, 0, 4) . "-" . substr($str, 4, 4) . "-" . substr($str, 8, 4);
    } else if (strlen($str) > 15) {
        $str = substr($str, 0, 3) . "-" . substr($str, 3, 4) . "-" . substr($str, 7, 4) . "-" . substr($str, 11, 4) . "-" . substr($str, 15);
    } else if (strlen($str) > 13) {
        $str = substr($str, 0, 3) . "-" . substr($str, 3, 3) . "-" . substr($str, 6, 3) . "-" . substr($str, 9, 4) . "-" . substr($str, 13);
    } else if (strlen($str) > 12) {
        $str = substr($str, 0, 4) . "-" . substr($str, 4, 4) . "-" . substr($str, 8, 4) . "-" . substr($str, 12);
    } else if (strlen($str) > 10) {
        $str = substr($str, 0, 3) . "-" . substr($str, 3, 3) . "-" . substr($str, 6, 4) . "-" . substr($str, 10);
    }
    return $str;
}

// Query untuk mengambil data dari bet_history sesuai dengan username
if (isset($_GET['username'])) {
    $username = $_GET['username'];

    $query_bet_history = "SELECT * FROM bet_history WHERE Username = '$username' AND DATE(tanggal_masuk) = '$current_date'";
    $result_bet_history = $koneksi->query($query_bet_history);

    if ($result_bet_history) {
        // Array untuk menyimpan total turnover dan total bet-payout dari setiap provider
        $total_turnover_per_provider = array();
        $total_bet_payout_per_provider = array();

        // Iterasi melalui hasil query bet_history
        while ($row = $result_bet_history->fetch_assoc()) {
            // Ambil nilai Provider, Turnover, Bet, dan Payout dari setiap baris
            $provider = $row['Provider'];
            $turnover = $row['Turnover'];
            $bet = $row['Bet'];
            $payout = $row['Payout'];

            // Tambahkan turnover ke total per provider
            if (!isset($total_turnover_per_provider[$provider])) {
                $total_turnover_per_provider[$provider] = 0;
            }
            $total_turnover_per_provider[$provider] += $turnover;

            // Hitung total bet-payout dan tambahkan ke total per provider
            $total_bet_payout = $bet - $payout;
            if (!isset($total_bet_payout_per_provider[$provider])) {
                $total_bet_payout_per_provider[$provider] = 0;
            }
            $total_bet_payout_per_provider[$provider] -= $total_bet_payout;
        }
    }
}

// Mendapatkan nilai parameter username dari URL
if (isset($_GET['username'])) {
    $username = $_GET['username'];

    // Melakukan query ke database untuk mencari data berdasarkan username
    $sql = "SELECT * FROM member WHERE username = '$username'";
    $result = $koneksi->query($sql);

    if ($result->num_rows > 0) {
        // Menampilkan data jika ditemukan
        while ($row = $result->fetch_assoc()) {
            $status_akun = $row["status_akun"];
            $usernameMember = $row["username"];
            $bank = $row["bank"];
            $nama_bank = $row["nama_bank"];
            $norek = $row["norek"];
            $tanggal_daftar = $row["tanggal_daftar"];
            $referral_player = $row["referral_player"];
            $coin = $row["coin"];
            $password = $row["password"];
            $last_login = $row["last_login"];
            // Tampilkan data di sini
        }

        // Lakukan curl hanya jika username ditemukan
        $query_provider = "SELECT * FROM apigameprovider";
        $result_provider = mysqli_query($koneksi, $query_provider);
        while ($row_provider = mysqli_fetch_assoc($result_provider)) {
            // Lakukan sesuatu dengan data yang diambil, misalnya tampilkan
            $operator_code1 = $row_provider['operator_code'];
            $secret_key1 = $row_provider['secret_key'];
            $api_url1 = $row_provider['api_url'];
            $LOG_URL1 = $row_provider['LOG_URL'];
            $coin_kios = $row_provider['coin_kios'];
            // print_r($row_provider);
        }
        
// Query untuk mengambil data dari member_history
$sql_member_history2 = "SELECT info, keterangan, processed_by, created_at, info_status FROM member_history WHERE username = '$username' ORDER BY id DESC LIMIT 1";
$result_member_history2 = mysqli_query($koneksi, $sql_member_history2);

// Periksa apakah query berhasil dan ada data yang ditemukan
if (mysqli_num_rows($result_member_history2) > 0) {
    // Ambil data dari query
    $row_memberHistory = mysqli_fetch_assoc($result_member_history2);
}

        // Query untuk mengambil data dari tabel member_ip untuk pengguna yang sedang login, diurutkan berdasarkan id secara descending (terbaru ke yang lama), maksimal 10 baris
        $sql_member_ip = "SELECT tanggal_masuk, member_ip, platform FROM member_ip WHERE username = '$username' ORDER BY id DESC LIMIT 10";
        $result_member_ip = mysqli_query($koneksi, $sql_member_ip);
        
        $sql_member_history = "SELECT info, keterangan, processed_by, created_at, info_status FROM member_history WHERE username = '$username' ORDER BY id DESC LIMIT 10";
        $result_member_history = mysqli_query($koneksi, $sql_member_history);
        
        $sql_member_history1 = "SELECT info, keterangan, processed_by, created_at, info_status FROM member_history WHERE username = '$username' ORDER BY id DESC LIMIT 10";
        $result_member_history1 = mysqli_query($koneksi, $sql_member_history1);

        // Query untuk mengambil data dari tabel member_ip, diurutkan berdasarkan id secara descending (terbaru ke yang lama), maksimal 1 baris
        $sql_ip_member = "SELECT * FROM member_ip WHERE username = '$username' ORDER BY id DESC LIMIT 1";
        $result_ip_member = mysqli_query($koneksi, $sql_ip_member);
        // Periksa apakah ada hasil dari query
        if (mysqli_num_rows($result_ip_member) > 0) {
            // Mengambil baris pertama (baris dengan IP terbaru)
            $row_ip_member = mysqli_fetch_assoc($result_ip_member);
            // Menyimpan data IP terbaru
            $member_ip = $row_ip_member['member_ip'];
            // Lakukan sesuatu dengan $member_ip (misalnya tampilkan atau simpan ke dalam variabel)
        }

        $endpoint_makeTransfer = "makeTransfer.aspx";
    //     $endpoint_getBalance = "getBalance.aspx";

    // // Mendapatkan saldo dari masing-masing provider dengan fungsi yang dapat digunakan ulang
    // $balances = array();
    // // $providers = array('PR', 'PG', 'HB', 'MP', 'S3', 'S6', 'JK', 'SG');
    // $providers = $valid_codes;
    // foreach ($providers as $provider) {
    //     $parameters_getBalance = array(
    //         "operatorcode" => $operator_code1,
    //         "providercode" => $provider,
    //         "username" => $usernameMember,
    //         "password" => $password,
    //     );
    //     ksort($parameters_getBalance);
    //     $query_string_getBalance = http_build_query($parameters_getBalance);
    //     $signature_getBalance = strtoupper(md5($operator_code1 . $password . $provider . $usernameMember . $secret_key1));
    //     $curl_getBalance = curl_init();
    //     curl_setopt($curl_getBalance, CURLOPT_URL, $api_url1.'/'.$endpoint_getBalance.'?'.$query_string_getBalance.'&signature='.$signature_getBalance);
    //     curl_setopt_array($curl_getBalance, array(
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_FOLLOWLOCATION => true,
    //         CURLOPT_MAXREDIRS => 10,
    //         CURLOPT_TIMEOUT => 30,
    //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //         CURLOPT_CUSTOMREQUEST => "GET",
    //         CURLOPT_HTTPHEADER => array(
    //             "Content-Type: application/x-www-form-urlencoded",
    //             "Cache-Control: no-cache"
    //         ),
    //     ));
    //     $response_getBalance = curl_exec($curl_getBalance);
    //     curl_close($curl_getBalance);
    //     $response_data_getBalance = json_decode($response_getBalance, true);
    //     $balances[$provider] = $response_data_getBalance['balance'];
    // }

    // // Menghitung total saldo dari semua provider
    // $total = array_sum($balances);
    
    
    
$providers = $valid_codes;
$endpoint_getBalance = "getBalance.aspx";
$balances = array();
$multiCurl = [];
$curlHandles = [];
$mh = curl_multi_init();

// Bangun dan jalankan semua cURL secara paralel
foreach ($providers as $provider) {
    $params = array(
        "operatorcode" => $operator_code1,
        "providercode" => $provider,
        "username" => $usernameMember,
        "password" => $password,
    );
    ksort($params);
    $query_string = http_build_query($params);
    $signature = strtoupper(md5($operator_code1 . $password . $provider . $usernameMember . $secret_key1));
    $url = $api_url1 . '/' . $endpoint_getBalance . '?' . $query_string . '&signature=' . $signature;

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/x-www-form-urlencoded",
            "Cache-Control: no-cache"
        ],
    ]);

    curl_multi_add_handle($mh, $ch);
    $curlHandles[$provider] = $ch;
}

// Jalankan semua cURL secara paralel
$running = null;
do {
    curl_multi_exec($mh, $running);
    curl_multi_select($mh);
} while ($running > 0);

// Ambil hasil dari setiap cURL
foreach ($curlHandles as $provider => $ch) {
    $response = curl_multi_getcontent($ch);
    $data = json_decode($response, true);
    $balances[$provider] = isset($data['balance']) ? (float)$data['balance'] : 0;
    curl_multi_remove_handle($mh, $ch);
}
curl_multi_close($mh);

// Hitung total semua saldo
$total = array_sum($balances);

} else {
        // Jika username tidak ditemukan, tampilkan pesan error menggunakan toastr
        echo "<script>toastr.error('Username tidak ditemukan');</script>";
    }
} else {
}
?>

<style>
  /* Enhanced Member Detail UI Styling for cleaner, modern, and readable interface */

  ion-icon {
    font-size: 36px;
  }

  body, html {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f9fafb;
    color: #2c3e50;
  }

  .table-responsive.test,
  .table-responsive {
    margin-bottom: 20px;
  }

  .table-bordered {
    border: none;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(44, 62, 80, 0.07);
    background: white;
  }

  table.table-bordered th,
  table.table-bordered td {
    border: none;
    padding: 12px 15px;
    vertical-align: middle;
  }

  table.table-bordered thead th {
    background-color: #34495e;
    color: #ffffff;
    font-weight: 700;
    font-size: 1rem;
    text-align: center;
    border-radius: 12px 12px 0 0;
    padding: 14px 15px;
    letter-spacing: 0.03em;
  }

  table.table-bordered tbody tr {
    border-bottom: 1px solid #e9ecef;
  }

  table.table-bordered tbody tr:last-child {
    border-bottom: none;
  }

  .form-caption {
    font-weight: 600;
    color: #34495e;
  }

  .align-center {
    text-align: center !important;
  }

  .align-right {
    text-align: right !important;
  }

  .max-width-900px {
    max-width: 900px;
    margin: 0 auto;
  }

  .btn {
    font-weight: 700;
    border-radius: 30px;
    padding: 10px 22px;
    font-size: 1rem;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
    border: none;
    background-color: #4267b2;
    color: white;
  }

  .btn-primary {
    background-color: #4267b2;
  }

  .btn-primary:hover {
    background-color: #365899;
  }

  .btn i {
    margin-right: 6px;
  }

  /* Card style containers for sections */
  #information > .row > div {
    background: white;
    padding: 20px 24px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(44, 62, 80, 0.07);
    margin-bottom: 25px;
  }

  /* Table headings for section cards */
  table thead.form-caption tr th {
    background-color: #34495e;
    color: white;
    font-weight: 700;
    padding: 14px 12px;
    letter-spacing: 0.04em;
  }

  /* Table body general font and color */
  table tbody tr td {
    font-size: 14px;
    color: #2c3e50;
  }

  /* Buttons for toggling sections */
  button.btn-primary {
    margin-top: 10px;
  }

  /* Responsive improvements */
  @media (max-width: 991px) {
    .max-width-900px {
      padding: 0 15px;
      max-width: 100%;
    }
  }

  @media (max-width: 576px) {
    .table-responsive {
      overflow-x: auto;
    }

    table.table-bordered thead th {
      font-size: 0.9rem;
      padding: 12px 10px;
    }

    table.table-bordered tbody tr td {
      font-size: 0.85rem;
      padding: 10px 8px;
    }
  }

/* Status Badge */ .status-akun { padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 12px; display: inline-block; } .text-success { background-color: #d1fae5; color: #065f46; } .text-primary { background-color: #dbeafe; color: #1e3a8a; } .text-danger { background-color: #fee2e2; color: #991b1b; }
</style>
<?php $pageTitle = 'Cyber Panel | Member Detail'; ?>
<?php include("header.php") ?>

<div class="col-sm-8" style="padding-top: 60px;">
    <h4 class="page-title"> Member Profil </h4>
  </div>

                <div class="table-responsive test">
					<table class="table table-bordered max-width-900px">
						<tbody>
							<tr>
								<td id="byusnm">
                                <div class="input-group">
                                    <div class="input-group-append">
                                        <span class="input-group-text" style="height: 40px;"><i class="fas fa-users fa-lg"></i></span>
                                    </div>
                                        <input type="text" class="form-control min-width-150px" id="search" placeholder="Username">
                                    </div>
								</td>
                                <td>
                                    <a type="button" id="searchButton" class="btn btn-primary"><i class="fas fa-search"></i> Search</a>
                                </td>
							</tr>
						</tbody>
					</table>
				</div>

                <?php include("footer.php"); ?>
<script>
    
    function toggleBalanceTable() {
        var table = document.getElementById("balanceOnProvider-table");
        if (table.style.display === "none") {
            table.style.display = "table";
        } else {
            table.style.display = "none";
        }
    }

    function transaksiTrakhir() {
        var tbody = document.querySelector('#dataListTransaksi tbody');
        if (tbody.style.display === "none") {
            tbody.style.display = "table-row-group";
        } else {
            tbody.style.display = "none";
        }
    }
    
    function transaksiTrakhirWd() {
        var tbody = document.querySelector('#dataListTransaksiWd tbody');
        if (tbody.style.display === "none") {
            tbody.style.display = "table-row-group";
        } else {
            tbody.style.display = "none";
        }
    }

    function checkLastLogin() {
        var tbody = document.querySelector('#dataListSess tbody');
        if (tbody.style.display === "none") {
            tbody.style.display = "table-row-group";
        } else {
            tbody.style.display = "none";
        }
    }
    
    function checkLastChPwd() {
        var tbody = document.querySelector('#dataLast10pass tbody');
        if (tbody.style.display === "none") {
            tbody.style.display = "table-row-group";
        } else {
            tbody.style.display = "none";
        }
    }
    
    function checkLastChSt() {
        var tbody = document.querySelector('#dataLast10st tbody');
        if (tbody.style.display === "none") {
            tbody.style.display = "table-row-group";
        } else {
            tbody.style.display = "none";
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
    var informationDiv = document.querySelector("#information");

    // Fungsi untuk memeriksa apakah parameter username ada dalam URL
    function checkURL() {
        var urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('username')) {
            informationDiv.style.display = "block";
        }
    }

    // Jalankan fungsi checkURL saat halaman dimuat
    checkURL();

    var searchButton = document.getElementById("searchButton");
    var searchInput = document.getElementById("search");

    searchButton.addEventListener("click", function() {
        var username = searchInput.value.trim();
        if (username !== "") {
            // Navigasi ke URL dengan parameter username
            window.location.href = "?username=" + encodeURIComponent(username);
        }
    });
});

function toggleWinLossTable() {
        var winLossTable = document.getElementById("winLoss-table");
        if (winLossTable.style.display === "none") {
            winLossTable.style.display = "table";
        } else {
            winLossTable.style.display = "none";
        }
    }
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var searchButton = document.getElementById("searchButton");
    var searchInput = document.getElementById("search");

    searchButton.addEventListener("click", function() {
        var username = searchInput.value.trim();
        if (username !== "") {
            window.location.href = "?username=" + encodeURIComponent(username);
        } else {
            // Jika input kosong, tampilkan pesan peringatan menggunakan SweetAlert
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Silakan masukkan username!',
            });
        }
    });
});
</script>
            <div id="information" style="display: none;">
                <div class="row information">
					<div class="margin-top-10 col-lg-6 col-sm-12">
                    <div id="info" class="table-responsive">
						
                        <table id="personalInfoTable" class="table table-hover table-bordered">
                            <thead class="form-caption">
                                <tr>
                                    <th scope="col" colspan="3" class="align-center table-dark" style="text-align: center;">Profil Information User
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Current Status</td>
                                    <td colspan="2">
                                        <?php
                                        // Tentukan status akun, misal $status_akun
                                        $status = isset($status_akun) ? $status_akun : '-';

                                        // Tentukan class badge berdasarkan status
                                        $badgeClass = '';
                                        if (strtolower($status) === 'aktif') {
                                            $badgeClass = 'status-akun text-success'; // hijau
                                        } elseif (strtolower($status) === 'lock') {
                                            $badgeClass = 'status-akun text-primary'; // biru
                                        } elseif (strtolower($status) === 'tidak aktif') {
                                            $badgeClass = 'status-akun text-danger'; // merah
                                        }

                                        // Tampilkan status dengan badge
                                        echo "<span class='" . $badgeClass . "'>" . htmlspecialchars($status) . "</span>";
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Username</td>
                                    <td id="Username"><?php echo isset($usernameMember) ? $usernameMember: '-' ?></td>
                                    
                                </tr>
                                <tr>
                                    <td>Referral</td>
                                    <td id="Referral" colspan="2"><?php echo isset($referral_player) ? $referral_player : '-'  ?></td>
                                </tr>
                                <tr>
                                    <td>Bank</td>
                                    <td id="bank" colspan="2"><?php echo isset($bank) ? $bank : '-' ?></td>
                                </tr>
                                <tr>
                                    <td>
                                        Bank No Rekening 
                                    </td>
                                    <td id="bankNoRek"><?php echo isset($norek) ? addHyphens($norek) : '-' ?></td>
                                </tr>
                                <tr>
                                    <td>Bank Nama Bank</td>
                                    <td id="bankName" colspan="2"><?php echo isset($nama_bank) ? $nama_bank : '-' ?></td>
                                </tr>
                                <tr>
                                    <td>Last Update Date</td>
                                    <td id="lasuUpdate" colspan="2"><?php echo htmlspecialchars($row_memberHistory['created_at'] ?? '-'); ?></td>
                                </tr>
                                <tr>
                                    <td>Last Update By</td>
                                    <td id="lasuUpdateBy" colspan="2"><?php echo htmlspecialchars($row_memberHistory['processed_by'] ?? '-'); ?></td>
                                </tr>
                                <tr>
                                    <td>Register Date</td>
                                    <td id="regisDate" colspan="2"><?php echo isset($tanggal_daftar) ? $tanggal_daftar : '-'  ?></td>
                                </tr>
                                <tr>
                                    <td>Last Login IP</td>
                                    <td id="lastLogin" colspan="2"><?= htmlspecialchars($member_ip ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <td>Last Login Date</td>
                                    <td id="lastLoginDate" colspan="2"><?php echo isset($last_login) ? $last_login : '-'  ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
					</div>

                    

					<div class="margin-top-10 col-lg-6 col-sm-12">
						<div id="info" class="table-responsive">
							<table id="balanceTable" class="table table-hover table-bordered">
								<thead class="form-caption">
									<tr>
										<th scope="col" colspan="2" class="align-center table-dark" style="text-align: center;">Balance
										</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td class="width-50px">Main Balance</td>
										<td class="width-50px align-right" id="mainBalance"><?php echo isset($coin) ? formatRupiah($coin) : '-'; ?></td>
									</tr>
									<tr>
										<td>Pindahkan Ke Main Balance</td>
										<td id="transferMainBalance" class="align-right">
                                            <i class="fas fa-share-square" onclick="checkBalance(true)" style="cursor: pointer; margin-left: 10px; font-size: 18px; position: relative; top: 2px;"></i>
                                        </td>
									</tr>
									<tr>
										<td>Balance On Provider </td>
										<td id="balanceOnProvider" class="align-right">
                                            <span id="countDownArea"></span>&nbsp;&nbsp;
                                                <i class="fa fa-tasks" onclick="toggleBalanceTable()" style="cursor: pointer; margin-left: 10px; font-size: 18px; position: relative; top: 2px;"></i>
                                        </td>
									</tr>
								</tbody>
							</table>
							<table id="balanceOnProvider-table" class="table modal-table table-sm table-hover table-bordered" style="display: none;">
								<thead class="form-caption">
									<tr>
										<th scope="col" colspan="3" class="align-center table-dark" style="text-align: center;">Balance On Provider
										</th>
									</tr>
								</thead>
								<tbody>
<?php
// // Mengambil semua kode dan nama dari tabel provider_code
// $query_codes = "SELECT * FROM provider_code";
// $result_codes = $koneksi->query($query_codes);

// $valid_codes = [];
// $valid_nama = [];
// while ($row_code = $result_codes->fetch_assoc()) {
//     // Menambahkan kode dan nama ke array
//     $valid_codes[] = $row_code['code'];
//     $valid_nama[] = $row_code['nama'];
// }

// // Menginisialisasi array asosiatif yang memetakan kode provider ke nama lengkapnya
// $provider_names = array_combine($valid_codes, $valid_nama);


// foreach ($providers as $provider) {
//     // Menampilkan data saldo untuk setiap provider
//     $balance = isset($balances[$provider]) ? $balances[$provider] : 0; // Menentukan saldo, jika tidak ada, gunakan 0
    
//     // Jika saldo lebih dari atau sama dengan 0, maka tampilkan
//     if ($balance > 0) {
//         echo '<tr>';
//         echo '<td scope="row" class="form-caption">' . $provider_names[$provider] . '</td>';
//         echo '<td class="align-right balancePR">' . formatRupiah($balance) . '</td>';
//         echo '<td id="" class="align-right balancePR"></td>'; // Anda bisa mengisi ini dengan data tertentu, seperti perubahan saldo
//         echo '</tr>';
//     }
// }




// Ambil data provider dari DB
$query_codes = "SELECT * FROM provider_code";
$result_codes = $koneksi->query($query_codes);

$valid_codes = [];
$valid_nama = [];
while ($row_code = $result_codes->fetch_assoc()) {
    $valid_codes[] = $row_code['code'];
    $valid_nama[] = $row_code['nama'];
}

$provider_names = array_combine($valid_codes, $valid_nama);

// Misal $balances sudah ada dan merupakan array dengan key kode provider

foreach ($valid_codes as $provider) {
    $balance = isset($balances[$provider]) ? $balances[$provider] : 0;
    
    if ($balance > 0 && isset($provider_names[$provider])) {
        echo '<tr>';
        echo '<td scope="row" class="form-caption">' . htmlspecialchars($provider_names[$provider]) . '</td>';
        echo '<td class="align-right balancePR">' . formatRupiah($balance) . '</td>';
        echo '<td class="align-right balancePR"></td>';
        echo '</tr>';
    }
}
?>
                                    <tr>
                                        <td scope="row" class="form-caption align-right">Total</td>
                                        <td id="" class="align-right"></td>
                                        <td class="align-right"><?php echo isset($total) ? formatRupiah($total) : '-' ?></td>
                                    </tr>
                                </tbody>
							</table>
                            
							<table id="transaksiHistoryTable" class="table table-hover table-bordered">
								<thead class="form-caption">
									<tr>
										<th scope="col" colspan="3" class="align-center table-dark" style="text-align: center;">Transaksi History
										</th>
									</tr>
								</thead>
								<tbody>
<?php
// Lakukan query ke database untuk mengambil total deposit hari ini berdasarkan username
if(isset($usernameMember)) {
    // Query untuk mengambil total deposit hari ini dari dp_history
    $query_total_deposit_hari_ini = "SELECT SUM(nominal) AS total_deposit FROM dp_history WHERE username = '$usernameMember' AND DATE(tanggal_masuk) = '$current_date' AND status = 'proses'";
    $result_total_deposit_hari_ini = $koneksi->query($query_total_deposit_hari_ini);

    if ($result_total_deposit_hari_ini->num_rows > 0) {
        // Jika ditemukan data total deposit hari ini, ambil nilainya
        $row_total_deposit_hari_ini = $result_total_deposit_hari_ini->fetch_assoc();
        $total_deposit_hari_ini = $row_total_deposit_hari_ini["total_deposit"];
    } else {
        // Jika tidak ditemukan data total deposit hari ini, set nilai total deposit menjadi 0
        $total_deposit_hari_ini = 0;
    }

    // Query untuk mengambil total penarikan hari ini dari wd_history
    $query_total_penarikan_hari_ini = "SELECT SUM(nominal) AS total_penarikan FROM wd_history WHERE username = '$usernameMember' AND DATE(tanggal_masuk) = '$current_date' AND status = 'proses'";
    $result_total_penarikan_hari_ini = $koneksi->query($query_total_penarikan_hari_ini);

    if ($result_total_penarikan_hari_ini->num_rows > 0) {
        // Jika ditemukan data total penarikan hari ini, ambil nilainya
        $row_total_penarikan_hari_ini = $result_total_penarikan_hari_ini->fetch_assoc();
        $total_penarikan_hari_ini = $row_total_penarikan_hari_ini["total_penarikan"];
    } else {
        // Jika tidak ditemukan data total penarikan hari ini, set nilai total penarikan menjadi 0
        $total_penarikan_hari_ini = 0;
    }

        // Query untuk mengambil total nominal dari dp_history
        $query_total_nominal_dp = "SELECT SUM(nominal) AS total_nominal FROM dp_history WHERE username = '$usernameMember' AND status = 'proses'";
        $result_total_nominal_dp = $koneksi->query($query_total_nominal_dp);
    
        if ($result_total_nominal_dp->num_rows > 0) {
            // Jika ditemukan data total nominal dari dp_history, ambil nilainya
            $row_total_nominal_dp = $result_total_nominal_dp->fetch_assoc();
            $total_nominal_dp = $row_total_nominal_dp["total_nominal"];
        } else {
            // Jika tidak ditemukan data total nominal dari dp_history, set nilai total nominal menjadi 0
            $total_nominal_dp = 0;
        }

            // Query untuk mengambil total nominal dari wd_history
    $query_total_nominal_wd = "SELECT SUM(nominal) AS total_nominal FROM wd_history WHERE username = '$usernameMember' AND status = 'proses'";
    $result_total_nominal_wd = $koneksi->query($query_total_nominal_wd);

    if ($result_total_nominal_wd->num_rows > 0) {
        // Jika ditemukan data total nominal dari wd_history, ambil nilainya
        $row_total_nominal_wd = $result_total_nominal_wd->fetch_assoc();
        $total_nominal_wd = $row_total_nominal_wd["total_nominal"];
    } else {
        // Jika tidak ditemukan data total nominal dari wd_history, set nilai total nominal menjadi 0
        $total_nominal_wd = 0;
    }

    // Menghitung total winlose
$total_winlose = $total_nominal_dp - $total_nominal_wd;
    // Menghitung today total winlose
$today_total_winlose = $total_deposit_hari_ini - $total_penarikan_hari_ini;


$query_total_win_lose = "SELECT SUM(Bet) AS total_bet, SUM(Payout) AS total_payout FROM bet_history WHERE Username = '$usernameMember' AND DATE(tanggal_masuk) = '$current_date'";
$result_total_win_lose  = $koneksi->query($query_total_win_lose);

// Inisialisasi total_bet dan total_payout
$total_bet = 0;
$total_payout = 0;

if ($result_total_win_lose->num_rows > 0) {
    // Jika ditemukan data total bet dan total payout, ambil nilainya
    $row_total_win_lose = $result_total_win_lose->fetch_assoc();
    $total_bet = $row_total_win_lose["total_bet"];
    $total_payout = $row_total_win_lose["total_payout"];
}

// Menghitung total winlose
$total_WL = $total_payout - $total_bet;

// Menentukan warna teks berdasarkan nilai total_bet dan total_payout
$text_color = $total_payout > $total_bet ? 'black' : 'red';
}
?>
									<tr>
										<td class="width-50px">Today WinLose</td>
										<td id="" class="align-right"></td>
										<td class="width-50px align-right" id="tdwl"><?php echo isset($total_WL) ? '<span style="color: ' . $text_color . '">' . formatRupiah($total_WL) . '</span>' : '-'; ?>
                                            <i class="fa fa-tasks" onclick="toggleWinLossTable()" style="cursor: pointer; margin-left: 5px; font-size: 18px; position: relative; top: 2px;"></i>
                                        </td>
									</tr>

									<tr>
										<td>Today Deposit</td>
										<td id="" class="align-right"></td>
										<td id="todayDeposit" class="align-right"><?php echo isset($total_deposit_hari_ini) ? formatRupiah($total_deposit_hari_ini) : '-'; ?></td>
									</tr>
									<tr>
										<td>Today Withdraw</td>
										<td id="" class="align-right"></td>
										<td id="todayWithdraw" class="align-right" style="color: red;"><?php echo isset($total_penarikan_hari_ini) ? formatRupiah($total_penarikan_hari_ini) : '-'; ?></td>
									</tr>
									<tr>
										<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total Deposit</td>
										<td id="totalDeposit" class="align-right"><?php echo isset($total_nominal_dp) ? formatRupiah($total_nominal_dp) : '-'; ?></td>
										<td id="" class="align-right"></td>
									</tr>
									<tr>
										<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total Withdraw</td>
										<td id="ototalWithdrawvwd" class="align-right" style="color: red;"><?php echo isset($total_nominal_wd) ? formatRupiah($total_nominal_wd) : '-'; ?></td>
										<td id="" class="align-right"></td>
									</tr>
									<tr>
										<td>Total Winlose</td>
										<td id="" class="align-right"></td>
										<td id="totalWinlose" class="align-right">
<?php 
// Inisialisasi variabel total_winlose_formatted
$total_winlose_formatted = isset($total_winlose_formatted) ? $total_winlose_formatted : '-';

// Inisialisasi variabel total_winlose
$total_winlose = isset($total_winlose) ? $total_winlose : 0;

// Menentukan warna dan tanda minus jika total_winlose negatif
if (isset($total_winlose) && $total_winlose < 0) {
    $total_winlose_formatted = '<span style="color: red;">' . formatRupiah(abs($total_winlose)) . '</span>';
} else {
    $total_winlose_formatted = formatRupiah($total_winlose);
} 

// Menampilkan total_winlose_formatted
echo $total_winlose_formatted;
?>

                                        </td>
									</tr>
									<tr>
										<td>Total Bonus</td>
										<td id="" class="align-right"></td>
										<td id="totalBonus" class="align-right"></td>
									</tr>
									
								</tbody>
							</table>

							<table id="winLoss-table" class="table table-hover" style="display: none;">
								<thead class="form-caption">
									<tr>
										<th scope="col" colspan="6" class="align-center table-dark" style="text-align: center;">Today WinLose
										</th>
									</tr>
									<tr class="table-info">
										<th scope="col" class="align-center">Provider
										</th>
										<th scope="col" class="align-center">
										</th>
										<th scope="col" class="align-center">Winlose
										</th>
										<th scope="col" class="align-center">
										</th>
										<th scope="col" class="align-center">Bonus
										</th>
										<th scope="col" class="align-center">
										</th>
									</tr>
								</thead>
								<tbody>
<?php
// Tampilkan baris untuk setiap provider
if (!empty($total_turnover_per_provider) && !empty($total_bet_payout_per_provider)) {
    foreach ($total_turnover_per_provider as $provider => $total_turnover) {
        // Tentukan warna teks berdasarkan nilai Bet-Payout
        $text_color = ($total_bet_payout_per_provider[$provider] < 0) ? 'red' : 'black';

        echo '<tr>';
        echo '<td class="form-caption">' . $provider . '</td>';
        echo '<td class="align-right">' . number_format($total_turnover) . ' <i></i></td>';
        echo '<td class="align-right"><span style="color:' . $text_color . '">' . formatRupiah($total_bet_payout_per_provider[$provider]) . '</span> <i></i></td>';
        echo '<td class="align-right">0.00 <i></i></td>';
        echo '<td class="align-right">0.00 <i></i></td>';
        echo '<td class="align-center">';
        echo '</td>';
        echo '</tr>';
    }
} else {
    // Jika tidak ada data, tampilkan baris kosong
    echo '<tr>';
    echo '<td colspan="6" class="text-center">Tidak ada data</td>';
    echo '</tr>';
}
?>

                                </tbody>
							</table>
						</div>
					</div>

						<div id="infoTransaksi" class="table-responsive" style="margin-left: 5px;">
							<table id="dataListTransaksi" class="table table-hover">
								<thead class="form-caption">
									<tr>
										<th scope="col" colspan="7" class="align-center table-dark" style="text-align: center;">Transaksi Trakhir Deposit
										</th>
									</tr>
									<tr class="table-info">
										<th scope="col">Time</th>
										<th scope="col" class="align-center">No Tiket
										</th>
										<th scope="col" class="align-center">Jenis Form
										</th>
										<th scope="col" class="align-center">Nominal
										</th>
										<th scope="col" class="align-center">Potongan
										</th>
										<th scope="col" class="align-center">Proses Oleh
										</th>
										<th scope="col" class="align-center">Status
										</th>
										
									</tr>
								</thead>
								<tbody style="display: none;">
<?php
// Lakukan query ke database untuk mengambil 10 data terbaru dari dp_history berdasarkan username
if(isset($usernameMember)) {
    $query_dp_history = "SELECT * FROM dp_history WHERE username = '$usernameMember' ORDER BY tanggal_masuk DESC LIMIT 5";
    $result_dp_history = $koneksi->query($query_dp_history);

    if ($result_dp_history->num_rows > 0) {
        // Jika ditemukan data dp_history, tampilkan dalam bentuk tabel
        while ($row_dp_history = $result_dp_history->fetch_assoc()) {
            $tanggal_masuk = $row_dp_history["tanggal_masuk"];
            $jenis_form = $row_dp_history["jenis_form"];
            $nominal = $row_dp_history["nominal"];
            $potongan = $row_dp_history["potongan"];
            $proses_oleh = $row_dp_history["proses_oleh"];
            $status = $row_dp_history["status"];
            $tujuan_admin_bank = $row_dp_history["tujuan_admin_bank"];
            $tujuan_admin_namabank = $row_dp_history["tujuan_admin_namabank"];
            $no_tiket = $row_dp_history["no_tiket"];
            
            // Tentukan kelas warna berdasarkan nilai status
            $statusClass = '';
            if (strtolower($status) == 'proses') {
                $statusClass = 'text-success'; // Hijau untuk 'proses'
            } elseif (strtolower($status) == 'tolak') {
                $statusClass = 'text-danger'; // Merah untuk 'tolak'
            }
?>
            <tr style="word-wrap: break-word; white-space: nowrap; text-align: center; vertical-align: middle;">
                <td><?php echo $tanggal_masuk; ?></td>
                <td class="align-right"><?php echo $no_tiket; ?></td>
                <td class="align-center">
<?php
    if ($jenis_form === 'qris') {
        echo 'QR';
    } elseif ($jenis_form === 'deposit') {
        echo 'DP';
    } elseif ($jenis_form === 'manual_deposit') { // Tanpa spasi ekstra
        echo 'MANUAL';
    } else {
        echo $jenis_form; // Menampilkan jenis_form lainnya jika tidak ada kondisi di atas
    }
?>
                        [ <?php echo $tujuan_admin_bank; ?> - <?php echo $tujuan_admin_namabank; ?> ]
                </td>
                <td class="align-right"><?php echo formatRupiah($nominal); ?></td>
                <td class="align-right"><?php echo $potongan; ?></td>
                <td class="align-center"><?php echo $proses_oleh; ?></td>
                <td class="align-center <?php echo $statusClass; ?>"><?php echo $status; ?></td>
            </tr>
            </tr>
<?php
        }
    } else {
        // Jika tidak ditemukan data dp_history untuk username tersebut
        echo "<tr><td colspan='6' class='align-center'>Tidak ada data</td></tr>";
    }
}
?>
                                </tbody>
							</table>
                            <div class="row pt-2 pb-2">
                                <div class="col-sm-9">
                                    <button type="button" id="transaksiTrakhir" onclick="transaksiTrakhir()" class="btn btn-primary waves-effect waves-light" style="margin-left: 10px;">Check Last Deposit</button>
                                </div>
                                <div class="col-sm-3 align-right ">
                                </div>
                            </div>
						</div>
						
						
						<div id="infoTransaksi" class="table-responsive" style="margin-left: 5px;">
							<table id="dataListTransaksiWd" class="table table-hover">
								<thead class="form-caption">
									<tr>
										<th scope="col" colspan="6" class="align-center table-dark" style="text-align: center;">Transaksi Trakhir Withdraw
										</th>
									</tr>
									<tr class="table-info">
										<th scope="col">Time</th>
										<th scope="col" class="align-center">No Tiket
										</th>
										<th scope="col" class="align-center">Jenis Form
										</th>
										<th scope="col" class="align-center">Nominal
										</th>
										<th scope="col" class="align-center">Proses Oleh
										</th>
										<th scope="col" class="align-center">Status
										</th>
										
									</tr>
								</thead>
								<tbody style="display: none;">
<?php
// Lakukan query ke database untuk mengambil 10 data terbaru dari dp_history berdasarkan username
if(isset($usernameMember)) {
    $query_wd_history = "SELECT * FROM wd_history WHERE username = '$usernameMember' ORDER BY tanggal_masuk DESC LIMIT 5";
    $result_wd_history = $koneksi->query($query_wd_history);

    if ($result_wd_history->num_rows > 0) {
        // Jika ditemukan data dp_history, tampilkan dalam bentuk tabel
        while ($row_wd_history = $result_wd_history->fetch_assoc()) {
            $tanggal_masuk = $row_wd_history["tanggal_masuk"];
            $jenis_form = $row_wd_history["jenis_form"];
            $nominal = $row_wd_history["nominal"];
            $proses_oleh = $row_wd_history["proses_oleh"];
            $status = $row_wd_history["status"];
            $tujuan_admin_bank = $row_wd_history["bank"];
            $tujuan_admin_namabank = $row_wd_history["nama_bank"];
            $tujuan_admin_rekbank = $row_wd_history["norek"];
            $no_tiket = $row_wd_history["no_tiket"];
            
            // Tentukan kelas warna berdasarkan nilai status
            $statusClass = '';
            if (strtolower($status) == 'proses') {
                $statusClass = 'text-success'; // Hijau untuk 'proses'
            } elseif (strtolower($status) == 'tolak') {
                $statusClass = 'text-danger'; // Merah untuk 'tolak'
            }
?>
            <tr style="word-wrap: break-word; white-space: nowrap; text-align: center; vertical-align: middle;">
                <td><?php echo $tanggal_masuk; ?></td>
                <td class="align-right"><?php echo $no_tiket; ?></td>
                <td class="align-center">
                    <?php
                        if ($jenis_form === 'qris') {
                            echo 'QR';
                        } elseif ($jenis_form === 'withdraw') {
                            echo 'WD';
                        } else {
                            echo $jenis_form; // Menampilkan jenis_form lainnya jika tidak ada kondisi di atas
                        }
                    ?>
                        [ <?php echo strtoupper($tujuan_admin_bank); ?> | <?php echo $tujuan_admin_namabank; ?> ] <br> [ <?php echo $tujuan_admin_rekbank; ?> ]
                </td>
                <td class="align-right"><?php echo formatRupiah($nominal); ?></td>
                <td class="align-center"><?php echo $proses_oleh; ?></td>
                <td class="align-center <?php echo $statusClass; ?>"><?php echo $status; ?></td>
            </tr>
            </tr>
<?php
        }
    } else {
        // Jika tidak ditemukan data dp_history untuk username tersebut
        echo "<tr><td colspan='6' class='align-center'>Tidak ada data</td></tr>";
    }
}
?>
                                </tbody>
							</table>
                            <div class="row pt-2 pb-2">
                                <div class="col-sm-9">
                                    <button type="button" id="transaksiTrakhirWd" onclick="transaksiTrakhirWd()" class="btn btn-primary waves-effect waves-light" style="margin-left: 10px;">Check Last Withdraw</button>
                                </div>
                                <div class="col-sm-3 align-right ">
                                </div>
                            </div>
						</div>
						
                    
					<div class="margin-top-10 col-lg-6 col-sm-12">
						<div id="info" class="table-responsive">
							<table id="dataListSess" class="table table-hover">
								<thead class="form-caption">
									<tr>
										<th scope="col" colspan="3" class="align-center table-dark" style="text-align: center;">Last Login</th>
									</tr>
									<tr class="table-info">
										<th scope="col" class="align-center">Time</th>
										<th scope="col" class="align-center">IP</th>
										<th scope="col" class="align-center">Platform Info</th>
									</tr>
								</thead>
								<tbody style="display: none;">
<?php
// Tampilkan hasil member_ip hanya jika $result_member_ip tersedia dan valid
if (isset($result_member_ip) && $result_member_ip && mysqli_num_rows($result_member_ip) > 0) {
    while ($row_member_ip = mysqli_fetch_assoc($result_member_ip)) {
        echo "<tr>";
        echo "<td class='width-25P'>" . htmlspecialchars($row_member_ip['tanggal_masuk']) . "</td>";
        echo "<td class='width-25P align-center'>" . htmlspecialchars($row_member_ip['member_ip']) . "</td>";
        echo "<td>" . htmlspecialchars($row_member_ip['platform']) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='6' class='align-center'>Tidak ada data</td></tr>";
}
?>
                                </tbody>
							</table>
						</div>
						<div class="row pt-2 pb-2">
							<div class="col-sm-9">
								<button type="button" id="checkLastLogin" onclick="checkLastLogin()" class="btn btn-primary waves-effect waves-light" style="margin-left: 10px;">Check Last Login</button>
							</div>
							<div class="col-sm-3 align-right ">
							</div>
						</div>
					</div>
					 <div class="margin-top-10 col-lg-6 col-sm-12">
						<div id="info" class="table-responsive">
							<table id="dataLast10pass" class="table table-hover-list table-list">
								<thead class="form-caption">
									<tr>
										<th scope="col" colspan="2" class="align-center table-dark" style="text-align: center;">Last 10 Change Password</th>
									</tr>
									<tr class="table-info">
										<th scope="col" class="align-center">Time</th>
										<th scope="col" class="align-center">Update By</th>
									</tr>
								</thead>
								<tbody style="display: none;">
<?php
// Tampilkan hanya jika $result_member_history tersedia dan valid
if (isset($result_member_history) && $result_member_history && mysqli_num_rows($result_member_history) > 0) {
    while ($row_member_history = mysqli_fetch_assoc($result_member_history)) {
        if (strpos($row_member_history['info'], 'Password') !== false) {
            echo "<tr style='word-wrap: break-word; white-space: nowrap; text-align: center; vertical-align: middle;'>";
            echo "<td class='width-25P'>" . htmlspecialchars($row_member_history['created_at']) . "</td>";
            echo "<td class='width-25P align-center'>" . htmlspecialchars($row_member_history['processed_by']) . "</td>";
            echo "</tr>";
        }
    }
} else {
    echo "<tr><td colspan='6' class='align-center'>Tidak ada data</td></tr>";
}
?>
								</tbody>
							</table>
						</div>
						<div class="row pt-2 pb-2">
							<div class="col-sm-9">
								<button type="button" id="checkLastChPass" onclick="checkLastChPwd()" class="btn btn-primary waves-effect waves-light" style="margin-left: 10px;">Check Password Change</button>
							</div>
							<div class="col-sm-3 align-right ">
							</div>
						</div>
					</div>
					<div class="margin-top-10 col-lg-6 col-sm-12">
						<div id="info" class="table-responsive">
							<table id="dataLast10st" class="table table-hover-list table-list">
								<thead class="form-caption">
									<tr>
										<th scope="col" colspan="3" class="align-center table-dark" style="text-align: center;">Last 10 Change Status</th>
									</tr>
									<tr class="table-info">
										<th scope="col">Time</th>
										<th scope="col" class="align-center">Update By</th>
										<th scope="col" class="align-center">Status</th>
									</tr>
								</thead>
								<tbody style="display: none;">
<?php
if (isset($result_member_history1) && $result_member_history1 && mysqli_num_rows($result_member_history1) > 0) {
    while ($row_member_history1 = mysqli_fetch_assoc($result_member_history1)) {
        if (strpos($row_member_history1['info'], 'Status') !== false) {
            $status = htmlspecialchars($row_member_history1['info_status']);
            
            // Tentukan class badge berdasarkan status
            $badgeClass = '';
            if (strtolower($status) === 'aktif') {
                $badgeClass = 'status-akun text-success'; // hijau
            } elseif (strtolower($status) === 'lock') {
                $badgeClass = 'status-akun text-primary'; // biru
            } elseif (strtolower($status) === 'tidak aktif') {
                $badgeClass = 'status-akun text-danger'; // merah
            }

            echo "<tr style='word-wrap: break-word; white-space: nowrap; text-align: center; vertical-align: middle;'>";
            echo "<td class='width-25P'>" . htmlspecialchars($row_member_history1['created_at']) . "</td>";
            echo "<td class='width-25P align-center'>" . htmlspecialchars($row_member_history1['processed_by']) . "</td>";
            echo "<td class='width-25P align-center'><span class='" . $badgeClass . "'>" . $status . "</span></td>";
            echo "</tr>";
        }
    }
} else {
    echo "<tr><td colspan='6' class='align-center'>Tidak ada data</td></tr>";
}
?>
								</tbody>
							</table>
						</div>
						<div class="row pt-2 pb-2">
							<div class="col-sm-9">
								<button type="button" id="checkLastChSt" onclick="checkLastChSt()" class="btn btn-primary waves-effect waves-light" style="margin-left: 10px;">Check Status Change</button>
							</div>
							<div class="col-sm-3 align-right ">
							</div>
						</div>
					</div>
				</div>
			</div>