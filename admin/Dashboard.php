<?php
// session_start();

// include("../fungsi/koneksi.php");

// date_default_timezone_set('Asia/Jakarta');
// $current_date = date("Y-m-d");

// // Periksa apakah ada permintaan POST dari formulir
// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     // Ambil data yang dikirim dari formulir
//     $whatsapp = $_POST['whatsapp'];
//     $youtube = $_POST['youtube'];
//     $twitter = $_POST['twitter'];
//     $telegram = $_POST['telegram'];
//     $facebook  = $_POST['facebook'];
//     // tambahkan kolom lainnya di sini sesuai dengan formulir Anda

//     // Siapkan query SQL untuk memperbarui data
//     $sql = "UPDATE kontakkami SET Whatsapp=?, Telegram=?, Facebook=?, Twitter=?, Youtube=?";

//     // Persiapkan statement SQL
//     $stmt = $koneksi->prepare($sql);

//     // Bind parameter ke statement
//     $stmt->bind_param("sssss", $whatsapp, $telegram, $facebook, $twitter, $youtube);

//     // Eksekusi statement
//     if ($stmt->execute()) {
//         // Data berhasil diperbarui di database
//         // Set pesan notifikasi
//         $pesan = 'Data Berhasil Di Perbaharui.';
//     } else {
//         // Gagal memperbarui data di database
//         $pesan = 'Gagal memperbarui data di database: ' . $koneksi->error;
//     }

//     // Tutup statement
//     $stmt->close();

// }

// function formatRupiah($nominal) {
//   $formattedNominal = "Rp " . number_format($nominal, 0, ',', '.');
//   return $formattedNominal;
// }

//   // Query untuk mengambil data dari bet_history sesuai dengan strDate dan endDate
//   $query_bet_provider = "SELECT * FROM bet_history WHERE DATE(tanggal_masuk) = '$current_date'";
//   $result_bet_provider = $koneksi->query($query_bet_provider);

//   if ($result_bet_provider) {
//       // Array untuk menyimpan total turnover dan total bet-payout dari setiap provider
//       $total_turnover_per_provider = array();
//       $total_bet_payout_per_provider = array();
//       $total_bet_payout_per_provider_win = array();
//       $total_bet_payout_per_provider_Company = array();


//       // Iterasi melalui hasil query bet_history
//       while ($row = $result_bet_provider->fetch_assoc()) {
//           // Ambil nilai Provider, Turnover, Bet, dan Payout dari setiap baris
//           $provider = $row['Provider'];
//           $turnover = $row['Turnover'];
//           $bet = $row['Bet'];
//           $payout = $row['Payout'];

//           // Tambahkan turnover ke total per provider
//           if (!isset($total_turnover_per_provider[$provider])) {
//               $total_turnover_per_provider[$provider] = 0;
//           }
//           $total_turnover_per_provider[$provider] += $turnover;

//           // Hitung total bet-payout dan tambahkan ke total per provider
//           $total_bet_payout = $bet - $payout;
//           if (!isset($total_bet_payout_per_provider[$provider])) {
//               $total_bet_payout_per_provider[$provider] = 0;
//           }
//           $total_bet_payout_per_provider[$provider] -= $total_bet_payout;



// // Hitung total bet-payout win dan tambahkan ke total per provider
// if (!isset($total_bet_payout_per_provider_win[$provider])) {
//   $total_bet_payout_per_provider_win[$provider] = 0;
// }
// // Tentukan persentase penyesuaian berdasarkan provider
// $adjustment_percentage = ($provider === "Pragmatic Play" || $provider === "PGSOFT") ? 0.07 : ($provider === "Microgaming" ? 0.10 : ($provider === "JokerGaming" ? 0.07 : ($provider === "SpadeGaming" || $provider === "HabaNero" ? 0.10 : ($provider === "SBOSports" ? 0.14 : ($provider === "SV388" ? 0.14 : 0)))));
// // Hitung nilai total_bet_payout_per_provider_Company berdasarkan persentase penyesuaian
// if (!isset($total_bet_payout_per_provider_Company[$provider])) {
//   $total_bet_payout_per_provider_Company[$provider] = 0;
// }
// // Tentukan persentase penyesuaian untuk Company berdasarkan provider
// $company_adjustment_percentage = ($provider === "Pragmatic Play" || $provider === "PGSOFT") ? 0.07 : ($provider === "Microgaming" ? 0.10 : ($provider === "JokerGaming" ? 0.07 : ($provider === "SpadeGaming" || $provider === "HabaNero" ? 0.10 : ($provider === "SBOSports" ? 0.14 : ($provider === "SV388" ? 0.14 : 0)))));
// // Jika total bet-payout positif, kurangi persentase penyesuaian, jika negatif, kurangi juga
// if ($total_bet_payout >= 0) {
//   $total_bet_payout_per_provider_win[$provider] += $total_bet_payout * (1 - $adjustment_percentage);
//   $company_adjusted_value = $total_bet_payout * $company_adjustment_percentage;
// } else {
//   // Jika hasilnya negatif atau lebih kecil dari 0, kurangi persentase penyesuaian
//   $total_bet_payout_per_provider_win[$provider] += $total_bet_payout * (1 - $adjustment_percentage);
//   $company_adjusted_value = $total_bet_payout * $company_adjustment_percentage; // Kurangi 10% dari nilai total
// }
// // Tambahkan persentase penyesuaian untuk Company jika total bet-payout kurang dari 0
// $total_bet_payout_per_provider_Company[$provider] += $company_adjusted_value;

//       }
//     }

session_start();

include("../fungsi/koneksi.php");

date_default_timezone_set('Asia/Jakarta');
$current_date = date("Y-m-d");

// Periksa apakah ada permintaan POST dari formulir
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Ambil data yang dikirim dari formulir
  $whatsapp = $_POST['whatsapp'];
  $youtube = $_POST['youtube'];
  $twitter = $_POST['twitter'];
  $telegram = $_POST['telegram'];
  $facebook  = $_POST['facebook'];

  // Siapkan query SQL untuk memperbarui data
  $sql = "UPDATE kontakkami SET Whatsapp=?, Telegram=?, Facebook=?, Twitter=?, Youtube=?";

  // Persiapkan statement SQL
  $stmt = $koneksi->prepare($sql);

  // Bind parameter ke statement
  $stmt->bind_param("sssss", $whatsapp, $telegram, $facebook, $twitter, $youtube);

  // Eksekusi statement
  if ($stmt->execute()) {
    // Data berhasil diperbarui di database
    $pesan = 'Data Berhasil Di Perbaharui.';
  } else {
    // Gagal memperbarui data di database
    $pesan = 'Gagal memperbarui data di database: ' . $koneksi->error;
  }

  // Tutup statement
  $stmt->close();
}

function formatRupiah($nominal)
{
  return "Rp " . number_format($nominal, 0, ',', '.');
}

// Fetch provider adjustment percentages from the database
$query_providers = "SELECT nama, persentase FROM provider_code";
$result_providers = $koneksi->query($query_providers);

// $adjustment_percentages = [];
// if ($result_providers) {
//     while ($row = $result_providers->fetch_assoc()) {
//         $adjustment_percentages[$row['nama']] = $row['persentase'] / 100; // Convert to decimal
//     }
// }

$adjustment_percentages = [];

if ($result_providers) {
  while ($row = $result_providers->fetch_assoc()) {
    // Ambil hanya angka dari persentase
    $raw = $row['persentase'];
    $numeric = floatval(preg_replace('/[^0-9.]/', '', $raw)); // ambil hanya angka dan titik desimal

    if ($numeric !== 0) {
      $adjustment_percentages[$row['nama']] = $numeric / 100;
    } else {
      $adjustment_percentages[$row['nama']] = 0; // Atau bisa di-skip, tergantung kebutuhan
    }
  }
}


// Query untuk mengambil data dari bet_history sesuai dengan tanggal hari ini
$query_bet_provider = "SELECT * FROM bet_history WHERE DATE(tanggal_masuk) = '$current_date'";
$result_bet_provider = $koneksi->query($query_bet_provider);

if ($result_bet_provider) {
  // Array untuk menyimpan total turnover dan total bet-payout dari setiap provider
  $total_turnover_per_provider = array();
  $total_bet_payout_per_provider = array();
  $total_bet_payout_per_provider_win = array();
  $total_bet_payout_per_provider_Company = array();

  // Iterasi melalui hasil query bet_history
  while ($row = $result_bet_provider->fetch_assoc()) {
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

    // Hitung total bet-payout win dan tambahkan ke total per provider
    if (!isset($total_bet_payout_per_provider_win[$provider])) {
      $total_bet_payout_per_provider_win[$provider] = 0;
    }

    // Tentukan persentase penyesuaian berdasarkan provider
    $adjustment_percentage = isset($adjustment_percentages[$provider]) ? $adjustment_percentages[$provider] : 0;

    // Hitung nilai total_bet_payout_per_provider_Company berdasarkan persentase penyesuaian
    if (!isset($total_bet_payout_per_provider_Company[$provider])) {
      $total_bet_payout_per_provider_Company[$provider] = 0;
    }

    // Jika total bet-payout positif, kurangi persentase penyesuaian
    if ($total_bet_payout >= 0) {
      $total_bet_payout_per_provider_win[$provider] += $total_bet_payout * (1 - $adjustment_percentage);
      $company_adjusted_value = $total_bet_payout * $adjustment_percentage;
    } else {
      // Jika hasilnya negatif, kurangi juga persentase penyesuaian
      $total_bet_payout_per_provider_win[$provider] += $total_bet_payout * (1 - $adjustment_percentage);
      $company_adjusted_value = $total_bet_payout * $adjustment_percentage;
    }

    // Tambahkan persentase penyesuaian untuk Company
    $total_bet_payout_per_provider_Company[$provider] += $company_adjusted_value;
  }


  // // Query to fetch all transactions (both BET and SETTLED)
  // $query_transactions = "SELECT * FROM transactions WHERE DATE(tanggal_masuk) = '$current_date'";
  // $result_transactions = $koneksi->query($query_transactions);

  // if ($result_transactions) {
  //     $total_turnover_per_provider = array();
  //     $total_bet_payout_per_provider = array();
  //     $total_bet_payout_per_provider_win = array();
  //     $total_bet_payout_per_provider_Company = array();

  //     $bet_amounts = []; // Store valid bet amounts temporarily
  //     $settled_amounts = []; // Store prize amounts temporarily

  //     // First pass: accumulate valid bet amounts and prize amounts for each transaction
  //     while ($row = $result_transactions->fetch_assoc()) {
  //         $product_code = $row['product_code'];
  //         $valid_bet_amount = $row['valid_bet_amount'];
  //         $prize_amount = $row['prize_amount'];
  //         $currency = $row['currency'];
  //         $wager_status = $row['wager_status'];

  //         // Adjust currency if needed (IDR2 -> multiply by 1000)
  //         if ($currency == 'IDR2') {
  //             $valid_bet_amount *= 1000;
  //             $prize_amount *= 1000;
  //         }

  //         // Fetch provider name based on product_code
  //         $query_provider = "SELECT nama FROM provider_code WHERE product_code = '$product_code' LIMIT 1";
  //         $result_provider = $koneksi->query($query_provider);
  //         $provider = null;

  //         if ($result_provider && $result_provider->num_rows > 0) {
  //             $provider_row = $result_provider->fetch_assoc();
  //             $provider = $provider_row['nama'];
  //         }

  //         if ($provider === null) {
  //             continue; // Skip if no provider found for product_code
  //         }

  //         // Store valid bet amounts for BET wagers
  //         if ($wager_status === 'BET') {
  //             if (!isset($bet_amounts[$provider])) {
  //                 $bet_amounts[$provider] = 0;
  //             }
  //             $bet_amounts[$provider] += $valid_bet_amount;
  //         }

  //         // Store prize amounts for SETTLED wagers
  //         if ($wager_status === 'SETTLED') {
  //             if (!isset($settled_amounts[$provider])) {
  //                 $settled_amounts[$provider] = 0;
  //             }
  //             $settled_amounts[$provider] += $prize_amount;
  //         }
  //     }

  //     // Second pass: calculate turnover and bet payout
  //     foreach ($bet_amounts as $provider => $valid_bet_total) {
  //         $total_turnover_per_provider[$provider] = $valid_bet_total;

  //         // Calculate bet payout: valid_bet_amount - prize_amount
  //         if (isset($settled_amounts[$provider])) {
  //             $prize_total = $settled_amounts[$provider];
  //             $bet_payout = $prize_total - $valid_bet_total; // Correct calculation
  //             $bet_payout_win = $valid_bet_total - $prize_total; // Correct calculation

  //             if (!isset($total_bet_payout_per_provider[$provider])) {
  //                 $total_bet_payout_per_provider[$provider] = 0;
  //             }
  //             $total_bet_payout_per_provider[$provider] += $bet_payout;

  //             // Adjustment for company profit
  //             $adjustment_percentage = isset($adjustment_percentages[$provider]) ? ((float) $adjustment_percentages[$provider]) / 100 : 0;
  //             $adjusted_bet_payout = $bet_payout_win * (1 - $adjustment_percentage);
  //             $company_adjusted_value = $bet_payout_win * $adjustment_percentage;

  //             if (!isset($total_bet_payout_per_provider_win[$provider])) {
  //                 $total_bet_payout_per_provider_win[$provider] = 0;
  //             }
  //             $total_bet_payout_per_provider_win[$provider] += $adjusted_bet_payout;

  //             if (!isset($total_bet_payout_per_provider_Company[$provider])) {
  //                 $total_bet_payout_per_provider_Company[$provider] = 0;
  //             }
  //             $total_bet_payout_per_provider_Company[$provider] += $company_adjusted_value;
  //         }
  //     }

  //     // Output the results for debugging
  //     // print_r($total_turnover_per_provider);
  //     // print_r($total_bet_payout_per_provider);
  //     // print_r($total_bet_payout_per_provider_win);
  //     // print_r($total_bet_payout_per_provider_Company);
}
?>

<style>
  /* Global Reset */
  body,
  html {
    font-family: 'Inter', sans-serif;
    background-color: #f4f6f8;
    color: #333;
    margin: 0;
    padding: 0;
  }

  /* Header */
  .page-title {
    font-weight: 700;
    font-size: 1.6rem;
    color: #1c1c1c;
  }

  /* Breadcrumb */
  .breadcrumb {
    background: transparent;
    padding: 0;
    font-size: 0.9rem;
    color: #888;
  }

  /* Cards */
  .card {
    background-color: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    margin-bottom: 20px;
    border: none;
    transition: transform 0.2s, box-shadow 0.2s;
  }

  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
  }

  .card-header {
    background-color: transparent;
    border-bottom: none;
    font-weight: 600;
    font-size: 1.1rem;
    color: #555;
  }

  /* Card info layout */
  .card-info {
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .card-info h5 {
    font-weight: 700;
    font-size: 1.2rem;
    margin: 0;
  }

  .card-info small {
    color: #777;
  }

  /* Badges / icons */
  .badge {
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    padding: 10px;
  }

  .badge i {
    font-size: 1.8rem;
  }

  /* Buttons */
  .btn {
    border-radius: 20px;
    font-weight: 600;
    padding: 8px 20px;
    transition: 0.3s;
    cursor: pointer;
    font-size: 0.95rem;
  }

  .btn:hover {
    opacity: 0.85;
  }

  .btn-success {
    background: #28a745;
    color: #fff;
    border: none;
  }

  .btn-danger {
    background: #dc3545;
    color: #fff;
    border: none;
  }

  .btn-secondary {
    background: #6c757d;
    color: #fff;
    border: none;
  }

  /* Responsive Table */
  .table-responsive {
    overflow-x: auto;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  }

  .table {
    width: 100%;
    border-collapse: collapse;
    background-color: #fff;
  }

  .table th,
  .table td {
    padding: 12px 15px;
    text-align: center;
    vertical-align: middle;
  }

  .table th {
    background-color: #4e73df;
    color: #fff;
    font-weight: 600;
  }

  .table tbody tr:nth-child(even) {
    background-color: #f9f9f9;
  }

  .table tbody tr:hover {
    background-color: #e8f0fe;
  }

  /* Footer Total */
  tfoot tr {
    background-color: #f1f3f6;
    font-weight: 600;
  }

  /* Chart */
  canvas#myChart {
    max-width: 100%;
    height: auto;
  }

  /* Responsive Grid */
  @media (max-width: 1200px) {

    .col-md-3,
    .col-6 {
      flex: 0 0 50%;
      max-width: 50%;
    }
  }

  @media (max-width: 768px) {

    .col-md-3,
    .col-6 {
      flex: 0 0 100%;
      max-width: 100%;
      margin-bottom: 10px;
    }
  }

  /* Utility */
  .text-danger {
    color: #e74c3c !important;
  }

  .align-right {
    text-align: right;
  }

  .align-center {
    text-align: center;
  }

  /* Ion icons */
  ion-icon {
    font-size: 28px;
    color: #555;
  }
</style>
<?php $pageTitle = 'Cyber Panel | Dasboard'; ?>
<?php include("header.php") ?>

<div class="">
  <div class="row">
    <!-- Statistics -->
    <div class="col-sm-8" style="padding-top: 60px;">
      <h4 class="page-title"> CYBERPANEL Management List </h4>
      <ol class="breadcrumb">
        <li class="breadcrumb-item">Dashboard</li>
      </ol>
    </div>
    <div class="col-xl-12 mb-4 col-lg-12 col-12">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title">Total Report</h5>
        </div>
        <div class="card-body border 1px">
          <div class="row gy-3">
            <div class="col-md-3 col-6 mt-3">
              <div class="d-flex align-items-center">
                <div class="badge rounded-pill bg-label-success me-3 p-2">
                  <i class="fas fa-dollar-sign fa-3x" style="color: #63E6BE;"></i>
                </div>
                <div class="card-info d-flex justify-content-between">
                  <div style="padding-right: 10px;">
                    <h5 class="mb-0">Rp: <?php echo number_format($coin_admin); ?></h5>
                    <small>Coin Website</small>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-6">
              <div class="d-flex align-items-center">
                <div class="badge rounded-pill bg-label-danger me-3 p-2">
                  <i class="fas fa-dollar-sign fa-3x" style="color: #63E6BE;"></i>
                </div>
                <div class="card-info">
                  <h5 class="mb-0">Rp: <?php echo number_format($coin_kios); ?></h5>
                  <small>Coin Provider</small>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="card-body">
          <div class="row gy-3">
            <div class="col-md-3 col-6">
              <div class="d-flex align-items-center">
                <div class="badge rounded-pill bg-label-info me-3 p-2">
                  <i class="fas fa-users fa-2x" style="color: #74C0FC;"></i>
                </div>
                <div class="card-info">
                  <h5 class="mb-0"> <?php echo number_format($total_member); ?></h5>
                  <small>Total Member</small>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-6">
              <div class="d-flex align-items-center">
                <div class="badge rounded-pill bg-label-danger me-3 p-2">
                  <i class="fas fa-shopping-cart fa-2x" style="color: #ff0000;"></i>
                </div>
                <div class="card-info">
                  <h5 class="mb-0"> <?php echo number_format($total_nominal_deposit); ?></h5>
                  <small>Total Deposit</small>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-6">
              <div class="d-flex align-items-center">
                <div class="badge rounded-pill bg-label-primary me-3 p-2">
                  <i class="fas fa-chart-pie fa-2x" style="color: #B197FC;"></i>
                </div>
                <div class="card-info">
                  <h5 class="mb-0 text-danger">Rp. <?php echo number_format($total_nominal_wd); ?></h5>
                  <small>Total Withdraw</small>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-6">
              <div class="d-flex align-items-center">
                <div class="badge bg-label-success me-3 p-2">
                  <i class="fas fa-wallet fa-2x" style="color: #212121;;"></i>
                </div>
                <div class="card-info">
                  <?php
                  $difference = $total_nominal_deposit - $total_nominal_wd;
                  $formatted_difference = number_format($difference);
                  if ($difference > 0) {
                    echo '<h5 class="mb-0">Rp. ' . $formatted_difference . '</h5>';
                  } elseif ($difference < 0) {
                    echo '<h5 class="mb-0 text-danger">Rp. ' . $formatted_difference . '</h5>';
                  } else {
                    echo '<h5 class="mb-0">Rp. ' . $formatted_difference . '</h5>';
                  }
                  ?>
                  <small>Total Income</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Statistics -->
    <div class="col-xl-12 mb-4 col-lg-12 col-12">
      <div class="card h-100">
        <div class="card-header">
          <div class="d-flex justify-content-between">
            <h5 class="card-title mb-0">Daily Report</h5>
            <!--<small class="text-muted">Daily Report</small>-->
          </div>
        </div>
        <div class="card-body">
          <div class="row gy-3">
            <div class="col-md-3 col-6">
              <div class="d-flex align-items-center">
                <div class="badge rounded-pill bg-label-info me-3 p-2">
                  <i class="fas fa-users fa-2x" style="color: #74C0FC;"></i>
                </div>
                <div class="card-info">
                  <h5 class="mb-0"> <?php echo number_format($daily_member); ?></h5>
                  <small>New Member</small>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-6">
              <div class="d-flex align-items-center">
                <div class="badge rounded-pill bg-label-danger me-3 p-2">
                  <i class="fas fa-shopping-cart fa-2x" style="color: #ff0000;"></i>
                </div>
                <div class="card-info">
                  <h5 class="mb-0">Rp. <?php echo number_format($daily_nominal_deposit); ?></h5>
                  <small>Today Deposit</small>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-6">
              <div class="d-flex align-items-center">
                <div class="badge rounded-pill bg-label-primary me-3 p-2">
                  <i class="fas fa-chart-pie fa-2x" style="color: #B197FC;"></i>
                </div>
                <div class="card-info">
                  <h5 class="mb-0 text-danger">Rp. <?php echo number_format($daily_nominal_wd); ?></h5>
                  <small>Today Withdraw</small>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-6">
              <div class="d-flex align-items-center">
                <div class="badge bg-label-success me-3 p-2">
                  <i class="fas fa-wallet fa-2x" style="color: #212121;;"></i>
                </div>
                <div class="card-info">
                  <?php
                  $difference_daily = $daily_nominal_deposit - $daily_nominal_wd;
                  $formatted_difference_daily = number_format($difference_daily);
                  if ($difference_daily > 0) {
                    echo '<h5 class="mb-0">Rp. ' . $formatted_difference_daily . '</h5>';
                  } elseif ($difference_daily < 0) {
                    echo '<h5 class="mb-0 text-danger">Rp. ' . $formatted_difference_daily . '</h5>';
                  } else {
                    echo '<h5 class="mb-0">Rp. ' . $formatted_difference_daily . '</h5>';
                  }
                  ?>
                  <small>Today Income</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!--/ Statistics -->

    <!-- Revenue Report -->
    <div class="">
      <div class="card h-100">
        <div class="card-header pb-0 d-flex justify-content-between mb-lg-n4">
          <div class="card-title mb-0">
            <h5 class="mb-3">Weekly Earning Reports</h5>
          </div>
        </div>

        <div class="border rounded p-3">
          <div class="row gap-4 gap-sm-0">

          </div>
          <div class="datacontainer">
            <!-- <h5 class="mb-3">Weekly Earning Reports</h5> -->
            <div id="weeklyEarningReports"></div>
            <canvas id="myChart" width="100" height="50"></canvas>
          </div>
        </div>
      </div>
    </div>


    <div class="col-xl-12 mb-4 col-lg-12 col-12">
      <div class="card h-100">
        <div class="card-header">
          <div class="d-flex justify-content-between">
            <h5 class="card-title mb-0">Daily Report Provider</h5>
            <!--<small class="text-muted">Daily Report</small>-->
          </div>
        </div>
        <div class="card-body">
          <div class="row gy-3">
            <div class="table-responsive">
              <table id="dataList" user-lvl="5" data-report="pl" class="table table-hover table-bordered" data-tier="2" style="border: 1px;">
                <thead id="ag-head" class="table-dark" style="border-color: white;">
                  <tr class="header-sub ">
                    <th scope="col" rowspan="2" style="text-align: center;"> No </th>
                    <th scope="col" rowspan="2" id="ag-title" style="text-align: center;"> Provider</th>
                    <th scope="col" rowspan="2" style="text-align: center;"> Turnover </th>
                    <th scope="col" class="trth_pl" colspan="2" style="text-align: center;">Member </th>
                    <th th scope="col" class="trth_ag" colspan="2" style="text-align: center;">Agen </th>
                    <th scope="col" class="trth_co_main" colspan="3" rowspan="2" style="text-align: center;"> Company </th>
                  </tr>
                  <tr class="header-sub ">
                    <th class="trth_ag align-center border-1px width-100px" style="text-align: center;"> Win Lose </th>
                    <th class="trth_ag align-center border-1px width-100px" style="text-align: center;"> Total </th>
                    <th class="trth_ag align-center border-1px width-100px" style="text-align: center;"> Win Lose </th>
                    <th class="trth_ag align-center border-1px width-100px" style="text-align: center;"> Total </th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  // $count = 1;
                  // $total_turnover_all = 0;
                  // $total_bet_payout_all = 0;
                  // $total_bet_payout_win_all = 0;
                  // $total_bet_payout_company_all = 0;

                  // // Tampilkan baris untuk setiap provider
                  // if (!empty($total_turnover_per_provider) && !empty($total_bet_payout_per_provider)) {
                  //     foreach ($total_turnover_per_provider as $provider => $total_turnover) {
                  //         // Tentukan warna teks berdasarkan nilai Bet-Payout
                  //         $text_color = ($total_bet_payout_per_provider[$provider] < 0) ? 'red' : 'black';
                  //         $text_color_win = ($total_bet_payout_per_provider[$provider] < 0) ? 'black' : 'red';
                  //         $text_color_style = isset($text_color) ? 'color:' . $text_color : '';
                  //         $text_color_style_win = isset($text_color_win) ? 'color:' . $text_color_win : '';

                  //         echo '<tr>';
                  //         echo '<td class="align-center border-1px" style="text-align: center;">' . $count++ . '</td>';
                  //         echo isset($provider) ? '<td class="form-caption" style="text-align: center;">' . $provider . '</td>' : '<td class="form-caption" style="text-align: center;">-</td>';
                  //         echo '<td class="align-right" style="text-align: center;">' . number_format($total_turnover) . ' <i></i></td>';
                  //         echo '<td class="align-right" style="text-align: center;"><span style="' . $text_color_style . '">' . formatRupiah($total_bet_payout_per_provider[$provider]) . '</span> <i></i></td>';
                  //         echo '<td class="align-right" style="text-align: center;"><span style="' . $text_color_style . '">' . formatRupiah($total_bet_payout_per_provider[$provider]) . '</span> <i></i></td>';
                  //         echo '<td class="align-right" style="text-align: center;"><span style="' . $text_color_style_win . '">' . formatRupiah($total_bet_payout_per_provider_win[$provider]) . '</span> <i></i></td>';
                  //         echo '<td class="align-right" style="text-align: center;"><span style="' . $text_color_style_win . '">' . formatRupiah($total_bet_payout_per_provider_win[$provider]) . '</span> <i></i></td>';
                  //         echo '<td class="align-right" style="text-align: center;"><span style="' . $text_color_style_win . '">' . formatRupiah($total_bet_payout_per_provider_Company[$provider]) . '</span> <i></i></td>';
                  //         echo '</tr>';

                  //         // Tambahkan nilai ke total keseluruhan
                  //         $total_turnover_all += $total_turnover;
                  //         $total_bet_payout_all += $total_bet_payout_per_provider[$provider];
                  //         $total_bet_payout_win_all += $total_bet_payout_per_provider_win[$provider];
                  //         $total_bet_payout_company_all += $total_bet_payout_per_provider_Company[$provider];
                  //     }
                  //       } else {
                  //       // Jika tidak ada data, tampilkan baris kosong
                  //       echo '<tr>';
                  //       echo '<td colspan="8" class="text-center">Tidak Ada Data Untuk Hari Ini</td>';
                  //       echo '</tr>';
                  //     }

                  //     $text_color_all = ($total_bet_payout_all < 0) ? 'red' : 'black';
                  //     $text_color_win_all = ($total_bet_payout_win_all < 0) ? 'red' : 'black';
                  //     $text_color_win_company = ($total_bet_payout_win_all < 0) ? 'red' : 'black';
                  //     $text_color_style_all = isset($text_color_all) ? 'color:' . $text_color_all : '';
                  //     $text_color_style_win_all = isset($text_color_win_all) ? 'color:' . $text_color_win_all : '';
                  //     $text_color_style_company = isset($text_color_win_company) ? 'color:' . $text_color_win_company : '';

                  //         // Tampilkan total keseluruhan di bagian footer
                  //         echo '<tfoot>';
                  //         echo '<tr>';
                  //         echo '<td colspan="2" class="align-center" style="text-align: center;"><strong>Total</strong></td>';
                  //         echo '<td class="align-right" style="text-align: center;"><strong>' . number_format($total_turnover_all) . '</strong></td>';
                  //         echo '<td class="align-right" style="text-align: center;"><strong style="' . $text_color_style_all . '">' . formatRupiah($total_bet_payout_all) . '</strong></td>';
                  //         echo '<td class="align-right" style="text-align: center;"><strong style="' . $text_color_style_all . '">' . formatRupiah($total_bet_payout_all) . '</strong></td>';
                  //         echo '<td class="align-right" style="text-align: center;"><strong style="' . $text_color_style_win_all . '">' . formatRupiah($total_bet_payout_win_all) . '</strong></td>';
                  //         echo '<td class="align-right" style="text-align: center;"><strong style="' . $text_color_style_win_all . '">' . formatRupiah($total_bet_payout_win_all) . '</strong></td>';
                  //         echo '<td class="align-right" style="text-align: center;"><strong style="' . $text_color_style_company . '">' . formatRupiah($total_bet_payout_company_all) . '</strong></td>';
                  //         echo '</tr>';
                  //         echo '</tfoot>';



                  $count = 1;
                  $total_turnover_all = 0;
                  $total_bet_payout_all = 0;
                  $total_bet_payout_win_all = 0;
                  $total_bet_payout_company_all = 0;

                  // Tampilkan baris untuk setiap provider
                  if (!empty($total_turnover_per_provider) && !empty($total_bet_payout_per_provider)) {
                    arsort($total_turnover_per_provider);

                    foreach ($total_turnover_per_provider as $provider => $total_turnover) {
                      // Tentukan warna teks berdasarkan nilai Bet-Payout
                      $text_color = ($total_bet_payout_per_provider[$provider] < 0) ? 'red' : 'black';
                      $text_color_win = ($total_bet_payout_per_provider[$provider] < 0) ? 'black' : 'red';
                      $text_color_style = isset($text_color) ? 'color:' . $text_color : '';
                      $text_color_style_win = isset($text_color_win) ? 'color:' . $text_color_win : '';

                      echo '<tr style="word-wrap: break-word; white-space: nowrap;">';
                      echo '<td class="align-center border-1px" style="text-align: center;">' . $count++ . '</td>';
                      echo isset($provider) ? '<td class="form-caption" style="text-align: center;">' . $provider . '</td>' : '<td class="form-caption" style="text-align: center;">-</td>';
                      echo '<td class="align-right" style="text-align: center;">' . number_format($total_turnover, 2) . ' <i></i></td>';
                      echo '<td class="align-right" style="text-align: center;"><span style="' . $text_color_style . '">' . formatRupiah($total_bet_payout_per_provider[$provider], 2) . '</span> <i></i></td>';
                      echo '<td class="align-right" style="text-align: center;"><span style="' . $text_color_style . '">' . formatRupiah($total_bet_payout_per_provider[$provider], 2) . '</span> <i></i></td>';
                      echo '<td class="align-right" style="text-align: center;"><span style="' . $text_color_style_win . '">' . formatRupiah($total_bet_payout_per_provider_win[$provider], 2) . '</span> <i></i></td>';
                      echo '<td class="align-right" style="text-align: center;"><span style="' . $text_color_style_win . '">' . formatRupiah($total_bet_payout_per_provider_win[$provider], 2) . '</span> <i></i></td>';
                      echo '<td class="align-right" style="text-align: center;"><span style="' . $text_color_style_win . '">' . formatRupiah($total_bet_payout_per_provider_Company[$provider], 2) . '</span> <i></i></td>';
                      echo '</tr>';

                      // Tambahkan nilai ke total keseluruhan
                      $total_turnover_all += $total_turnover;
                      $total_bet_payout_all += $total_bet_payout_per_provider[$provider];
                      $total_bet_payout_win_all += $total_bet_payout_per_provider_win[$provider];
                      $total_bet_payout_company_all += $total_bet_payout_per_provider_Company[$provider];
                    }
                  } else {
                    // Jika tidak ada data, tampilkan baris kosong
                    echo '<tr>';
                    echo '<td colspan="8" class="text-center">Tidak ada data</td>';
                    echo '</tr>';
                  }

                  $text_color_all = ($total_bet_payout_all < 0) ? 'red' : 'black';
                  $text_color_win_all = ($total_bet_payout_win_all < 0) ? 'red' : 'black';
                  $text_color_win_company = ($total_bet_payout_win_all < 0) ? 'red' : 'black';
                  $text_color_style_all = isset($text_color_all) ? 'color:' . $text_color_all : '';
                  $text_color_style_win_all = isset($text_color_win_all) ? 'color:' . $text_color_win_all : '';
                  $text_color_style_company = isset($text_color_win_company) ? 'color:' . $text_color_win_company : '';

                  // Tampilkan total keseluruhan di bagian footer
                  echo '<tfoot>';
                  echo '<tr>';
                  echo '<td colspan="2" class="align-center" style="text-align: center;"><strong>Total</strong></td>';
                  echo '<td class="align-right" style="text-align: center;"><strong>' . number_format($total_turnover_all, 2, '.', ',') . '</strong></td>';
                  echo '<td class="align-right" style="text-align: center;"><strong style="' . $text_color_style_all . '">' . formatRupiah($total_bet_payout_all, 2) . '</strong></td>';
                  echo '<td class="align-right" style="text-align: center;"><strong style="' . $text_color_style_all . '">' . formatRupiah($total_bet_payout_all, 2) . '</strong></td>';
                  echo '<td class="align-right" style="text-align: center;"><strong style="' . $text_color_style_win_all . '">' . formatRupiah($total_bet_payout_win_all, 2) . '</strong></td>';
                  echo '<td class="align-right" style="text-align: center;"><strong style="' . $text_color_style_win_all . '">' . formatRupiah($total_bet_payout_win_all, 2) . '</strong></td>';
                  echo '<td class="align-right" style="text-align: center;"><strong style="' . $text_color_style_company . '">' . formatRupiah($total_bet_payout_company_all, 2) . '</strong></td>';
                  echo '</tr>';
                  echo '</tfoot>';
                  ?>
                </tbody>
              </table>

            </div>
          </div>
        </div>
      </div>

      <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

      <script>
        async function fetchDailyData() {
          try {
            const response = await fetch('../admin_realtime/get-daily-data.php'); // sesuaikan path-nya
            if (!response.ok) throw new Error(response.statusText);
            return await response.json();
          } catch (error) {
            console.error('Gagal mengambil data:', error);
            alert('Gagal mengambil data grafik. Silakan coba beberapa saat lagi.');
            return null;
          }
        }

        async function createChart() {
          const data = await fetchDailyData();
          if (!data) return;

          const labels = Object.keys(data.deposit).sort();

          const depositNominals = labels.map(date => data.deposit[date]?.proses.nominal || 0);
          const depositProsesCounts = labels.map(date => data.deposit[date]?.proses.count || 0);
          const depositTolakCounts = labels.map(date => data.deposit[date]?.tolak.count || 0);

          const withdrawNominals = labels.map(date => data.withdraw[date]?.proses.nominal || 0);
          const withdrawProsesCounts = labels.map(date => data.withdraw[date]?.proses.count || 0);
          const withdrawTolakCounts = labels.map(date => data.withdraw[date]?.tolak.count || 0);

          const ctx = document.getElementById('myChart').getContext('2d');

          new Chart(ctx, {
            type: 'bar',
            data: {
              labels,
              datasets: [{
                  label: 'Deposit',
                  data: depositNominals,
                  backgroundColor: 'rgba(0, 200, 0, 0.6)',
                  borderColor: 'rgba(0, 150, 0, 1)',
                  borderWidth: 1
                },
                {
                  label: 'Withdraw',
                  data: withdrawNominals,
                  backgroundColor: 'rgba(255, 0, 0, 0.6)',
                  borderColor: 'rgba(200, 0, 0, 1)',
                  borderWidth: 1
                }
              ]
            },
            options: {
              responsive: true,
              plugins: {
                tooltip: {
                  callbacks: {
                    label: function(context) {
                      const i = context.dataIndex;
                      const label = context.dataset.label;
                      const nominal = context.raw.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                      let prosesCount = 0;
                      let tolakCount = 0;

                      if (label === 'Deposit') {
                        prosesCount = depositProsesCounts[i];
                        tolakCount = depositTolakCounts[i];
                      } else if (label === 'Withdraw') {
                        prosesCount = withdrawProsesCounts[i];
                        tolakCount = withdrawTolakCounts[i];
                      }

                      const baris1 = `${label}: Rp ${nominal}`;
                      const baris2 = `(Proses: ${prosesCount}) Tolak: ${tolakCount}`;

                      return [baris1, baris2];
                    }
                  }
                },
                legend: {
                  labels: {
                    font: {
                      size: 14
                    }
                  }
                }
              },
              scales: {
                y: {
                  beginAtZero: true,
                  ticks: {
                    callback: val => val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
                  }
                }
              }
            }
          });
        }

        createChart();
      </script>




      <?php include("footer.php"); ?>