<?php
// session_start();
if (empty($_SESSION['admin_username'])) {
  header("Location: ../admin/login.php");
  exit();
}
include("../fungsi/koneksi.php");

date_default_timezone_set('Asia/Jakarta');
$current_date = date("Y-m-d");

// Mengambil username dari $_SESSION
$admin_username = $_SESSION['admin_username'];

// Mencari username di tabel master_admin
$query = "SELECT name FROM master_admin WHERE username = '$admin_username'";
$result = $koneksi->query($query);

// Memeriksa apakah query berhasil dieksekusi
if ($result) {
  // Memeriksa apakah ada baris data yang ditemukan
  if ($result->num_rows > 0) {
    // Mengambil data dari baris pertama
    $row = $result->fetch_assoc();
    $admin_name = $row['name'];

    // Menampilkan nama admin
  } else {
    echo "Tidak ada data yang ditemukan dalam tabel master_admin.";
  }
} else {
  echo "Terjadi kesalahan dalam menjalankan query: " . $koneksi;
}

// Mendapatkan data bank dari tabel bank_list dengan status aktif
$sqlBank = "SELECT * FROM bank_list";
$resultBank = $koneksi->query($sqlBank);

$bankOptions = array();

// Pastikan query berhasil
if ($resultBank->num_rows > 0) {
  while ($rowBank = $resultBank->fetch_assoc()) {
    $adminBank = $rowBank["admin_bank"];
    $adminNamaBank = $rowBank["admin_namabank"];
    $adminNorek = $rowBank["admin_norek"];
    $adminimage = $rowBank["image"];
    $adminminimalDeposit = $rowBank["minimalDeposit"];
    $adminmaxDeposit = $rowBank["maxDeposit"];
    $adminpaymentInfo = $rowBank["paymentInfo"];
    $image_panel = $rowBank["image_panel"];
    $adminJenis = $rowBank["jenis"];

    // Tambahkan opsi bank ke array bankOptions
    $bankOptions[$adminBank] = array(
      "admin_bank" => $adminBank,
      "admin_namabank" => $adminNamaBank,
      "admin_norek" => $adminNorek,
      "image" => $adminimage,
      "minimalDeposit" => $adminminimalDeposit,
      "maxDeposit" => $adminmaxDeposit,
      "paymentInfo" => $adminpaymentInfo,
      "image_panel" => $image_panel,
      "jenis" => $adminJenis,
    );
  }
} else {
  // Jika tidak ada data bank aktif ditemukan, tampilkan notifikasi kosong
  echo "Data bank tidak ditemukan";
}

// Mengonversi array menjadi JSON
$bankOptionsJson = json_encode($bankOptions, JSON_UNESCAPED_UNICODE);

// Mendapatkan data dompet utama dari tabel member
$sqlDompet = "SELECT coin FROM member";
$resultDompet = $koneksi->query($sqlDompet);

$queryWebsite = mysqli_query($koneksi, "SELECT * FROM website");
if ($rowWebsite = mysqli_fetch_assoc($queryWebsite)) {
  $Marquee = $rowWebsite['Marquee'];
  $alamat_website = $rowWebsite['WebUrl'];
  $alamat_websitePanel = $rowWebsite['WebUrlPanel'];
  $websiteIcon = $rowWebsite['icon'];
  $namaWebsite = $rowWebsite['namaWebsite'];
  $websiteDescription = $rowWebsite['description'];
  $websiteMetaHeader = $rowWebsite['MetaHeader'];
  $websiteMetaHeaderWeb = $rowWebsite['MetaHeaderWeb'];
  $websiteFooterHeader = $rowWebsite['FooterHeader'];
  $websiteFooterWebsite = $rowWebsite['Footer'];
  $LiveChatDesktop = $rowWebsite['LiveChatDesktop'];
  $LiveChatMobile = $rowWebsite['LiveChatMobile'];
  $GoogleAnalytic   = $rowWebsite['GoogleAnalytic'];
  $websiteKeyword = $rowWebsite['Keyword'];
  $websiteTitle = $rowWebsite['Title'];
  $websiteFooter = $rowWebsite['Footer'];
  $websiteTransaksiInfoDP = $rowWebsite['transaksiInfoDP'];
  $websiteTransaksiInfoWD = $rowWebsite['transaksiInfoWD'];

  // Evaluasi PHP di dalam string HTML
  ob_start(); // Menyimpan output di buffer
  echo $websiteMetaHeader; // Tampilkan header yang diambil
  $htmlContent = ob_get_clean(); // Ambil semua output dan simpan dalam variabel

  // Evaluasi PHP dalam HTML
  eval('?>' . $htmlContent . '<?php ');
}

$queryWebsitekontakkami = mysqli_query($koneksi, "SELECT * FROM kontakkami");
if ($rowWebsiteKontakKami = mysqli_fetch_assoc($queryWebsitekontakkami)) {
  $Whatsapp = $rowWebsiteKontakKami['Whatsapp'];
  $Telegram = $rowWebsiteKontakKami['Telegram'];
  $Facebook = $rowWebsiteKontakKami['Facebook'];
  $Twitter = $rowWebsiteKontakKami['Twitter'];
  $Youtube = $rowWebsiteKontakKami['Youtube'];
}

$query_api_transaksi = mysqli_query($koneksi, "SELECT * FROM api_transaksi");
if ($row_api_transaksi = mysqli_fetch_assoc($query_api_transaksi)) {
  $api_deposit = $row_api_transaksi['api_deposit'];
  $api_withdraw = $row_api_transaksi['api_withdraw'];
  $domain_depo = $row_api_transaksi['domain_depo'];
  $domain_wd = $row_api_transaksi['domain_wd'];
}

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

$query_master_admin = "SELECT coin FROM master_admin WHERE name = 'MASTER ADMIN'";
$result_master_admin = mysqli_query($koneksi, $query_master_admin);

while ($row_master_admin = mysqli_fetch_assoc($result_master_admin)) {
  $coin_admin = $row_master_admin['coin'];
}

$sql_total_member = "SELECT COUNT(*) AS total FROM member";
$result_total_member = $koneksi->query($sql_total_member);

if ($result_total_member->num_rows > 0) {
  $row_total_member = $result_total_member->fetch_assoc();
  $total_member = $row_total_member["total"];
}

$sql_total_Nominal_deposit = "SELECT SUM(nominal) AS total_nominal_dp FROM dp_history WHERE status = 'proses'";
$result_total_Nominal_deposit = $koneksi->query($sql_total_Nominal_deposit);

if ($result_total_Nominal_deposit->num_rows > 0) {
  $row_total_Nominal_deposit = $result_total_Nominal_deposit->fetch_assoc();
  $total_nominal_deposit = $row_total_Nominal_deposit["total_nominal_dp"];
}

$sql_total_Nominal_wd = "SELECT SUM(nominal) AS total_nominal_wd FROM wd_history WHERE status = 'proses'";
$result_total_Nominal_wd = $koneksi->query($sql_total_Nominal_wd);

if ($result_total_Nominal_wd->num_rows > 0) {
  $row_total_Nominal_wd = $result_total_Nominal_wd->fetch_assoc();
  $total_nominal_wd = $row_total_Nominal_wd["total_nominal_wd"];
}

////
$daily_total_member = "SELECT COUNT(*) AS total_member_daily FROM member WHERE DATE(tanggal_daftar) = '$current_date'";
$daily_total_member = $koneksi->query($daily_total_member);

if ($daily_total_member->num_rows > 0) {
  $daily_total_member = $daily_total_member->fetch_assoc();
  $daily_member = $daily_total_member["total_member_daily"];
}

$daily_total_Nominal_deposit = "SELECT SUM(nominal) AS daily_nominal_dp FROM dp_history WHERE DATE(tanggal_masuk) = '$current_date' AND status = 'proses'";
$daily_total_Nominal_deposit = $koneksi->query($daily_total_Nominal_deposit);

if ($daily_total_Nominal_deposit->num_rows > 0) {
  $daily_total_Nominal_deposit = $daily_total_Nominal_deposit->fetch_assoc();
  $daily_nominal_deposit = $daily_total_Nominal_deposit["daily_nominal_dp"];
}

$daily_total_Nominal_wd = "SELECT SUM(nominal) AS daily_nominal_wd FROM wd_history WHERE DATE(tanggal_masuk) = '$current_date' AND status = 'proses'";
$daily_total_Nominal_wd = $koneksi->query($daily_total_Nominal_wd);

if ($daily_total_Nominal_wd->num_rows > 0) {
  $daily_total_Nominal_wd = $daily_total_Nominal_wd->fetch_assoc();
  $daily_nominal_wd = $daily_total_Nominal_wd["daily_nominal_wd"];
}

?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
  <?php echo $websiteMetaHeader; ?>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>
  /* Semua tombol btn-custom */
  .btn-custom {
    background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 25px;
    padding: 10px 20px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 120px;
    /* panjang minimum tombol */
    height: 45px;
    /* tinggi tombol seragam */
    color: white;
    text-decoration: none;
    /* untuk link */
    margin-right: 5px;
    /* spasi antar tombol */
  }

  .btn-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
  }

  /* Icon di dalam tombol */
  .btn-custom i {
    margin-right: 5px;
    /* beri jarak antara icon dan text */
    font-size: 16px;
  }

  /* Pastikan span a di dalam tombol tidak pecah styling */
  .btn-custom span a {
    color: white;
    text-decoration: none;
  }

  /* Logout tetap default, tidak digabung ke group */
  .logout-btn .btn-danger {
    display: flex;
    align-items: center;
    justify-content: center;
  }

  /* Responsive: tombol wrap jika terlalu sempit */
  .group-top {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
  }

  .sidebar .logo-details {
    display: flex;
    /* Menggunakan flexbox untuk elemen di dalamnya */
    align-items: center;
    /* Menyelaraskan logo dan teks secara vertikal di tengah */
    justify-content: center;
    /* Menyelaraskan logo dan teks secara horizontal di tengah */
  }

  .sidebar .logo-details img {
    max-width: 150px;
    /* Maximum width of the image */
    max-height: 50px;
    /* Maximum height of the image */
    width: auto;
    height: auto;
    margin-right: 10px;
    /* Memberikan jarak antara logo gambar dan teks */
  }

  .sidebar .logo-details .logo_name {
    font-size: 20px;
    /* Sesuaikan ukuran font sesuai kebutuhan */
    color: white;
    /* Membuat teks logo berwarna putih */
  }


  /* Increase the size of the refresh button */
  .btn.user-info-balance {
    padding: 12px 24px;
    /* Increase padding to make the button even wider */
    font-size: 14px;
    /* Optional: Increase font size for the text */
    height: 40px;
    /* Explicit height to ensure the button is bigger */
    display: flex;
    align-items: center;
    /* Center the icon vertically */
    justify-content: center;
    /* Center the icon horizontally */
    border-radius: 40px;
    /* Optional: Add border radius for rounded corners */
  }

  /* Keep the icon size the same */
  .fas.fa-sync {
    font-size: 16px;
    /* Keep the icon size the same as before */
    color: white;
    /* Ensure icon color is white */
    display: block;
    /* Ensure the icon is treated as a block element */
    margin: 0 auto;
    /* Center the icon horizontally */
  }

  /* Sidebar Container */
  .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px;
    height: 100%;
    background: rgba(31, 28, 44, 0.95);
    backdrop-filter: blur(10px);
    /* glass effect */
    transition: 0.4s ease;
    overflow-y: auto;
    z-index: 100;
    padding-top: 20px;
    box-shadow: 4px 0 20px rgba(0, 0, 0, 0.3);
    border-right: 1px solid rgba(255, 255, 255, 0.05);
  }

  /* Sidebar Close Mode */
  /* .sidebar.close {
    width: 80px;
  } */

  /* Logo */
  .sidebar .logo-details {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding: 0 20px 20px 20px;
  }

  .sidebar .logo-details img {
    max-width: 50px;
    border-radius: 12px;
    transition: 0.3s;
  }

  .sidebar .logo-details .logo_name {
    color: #fff;
    font-size: 22px;
    font-weight: 700;
    margin-left: 12px;
    white-space: nowrap;
    transition: 0.3s;
  }

  /* Navigation */
  .sidebar .nav-links {
    margin-top: 15px;
  }

  .sidebar .nav-links li {
    position: relative;
    list-style: none;
  }

  .sidebar .nav-links li a {
    display: flex;
    align-items: center;
    text-decoration: none;
    color: #ffffffcc;
    padding: 12px 20px;
    border-radius: 12px;
    transition: 0.3s;
    font-size: 15px;
    font-weight: 500;
  }

  .sidebar .nav-links li a:hover {
    background: rgba(255, 255, 255, 0.15);
    color: #fff;
    transform: translateX(5px);
  }

  /* Icon */
  .sidebar .nav-links li i {
    min-width: 25px;
    font-size: 18px;
    margin-right: 15px;
    transition: 0.3s;
  }

  /* Arrow */
  .sidebar .arrow {
    position: absolute;
    right: 20px;
    font-size: 12px;
    transition: 0.3s;
  }

  /* Rotate arrow on open */
  .sidebar .arrow.rotate {
    transform: rotate(90deg);
  }

  /* Submenu */
  .sidebar .sub-menu {
    display: none;
    padding-left: 50px;
    flex-direction: column;
  }

  .sidebar .sub-menu li a {
    font-size: 14px;
    color: #ddd;
    padding: 10px 0;
    transition: 0.3s;
  }

  .sidebar .sub-menu li a:hover {
    color: #fff;
    transform: translateX(5px);
  }

  /* Active Menu Highlight */
  .sidebar .nav-links li.active>a {
    background: #667eea;
    color: #fff;
  }

  /* Announcement Marquee */
  .announcement {
    margin: 10px 20px;
    padding: 8px 12px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.05);
    font-size: 14px;
    font-weight: 500;
    overflow: hidden;
    white-space: nowrap;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  }

  /* Custom Scrollbar */
  .sidebar::-webkit-scrollbar {
    width: 6px;
  }

  .sidebar::-webkit-scrollbar-track {
    background: transparent;
  }

  .sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 10px;
  }

  /* Tooltip for Close Sidebar */
  .sidebar.close .nav-links li a span {
    display: none;
  }

  .sidebar.close .nav-links li a::after {
    content: attr(data-tooltip);
    position: absolute;
    left: 100%;
    top: 50%;
    transform: translateY(-50%);
    background: #667eea;
    padding: 5px 10px;
    border-radius: 6px;
    color: #fff;
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transition: 0.3s;
  }

  .sidebar.close .nav-links li a:hover::after {
    opacity: 1;
  }
</style>
<link rel="stylesheet" href="assets/css/admin-modern.css?v=1">

</head>
<body>
  <aside class="sidebar" id="adminSidebar">
  <div class="logo-details">
    <img src="../assets/img/cyberpanel.png" alt="Logo">
    <?php echo '<span class="logo_name">CYBER PANEL</span>'; ?>
  </div>

  <div class="announcement"><span class="announcement-dot"></span><span>Selamat datang, <?php echo htmlspecialchars($admin_name ?? 'Admin', ENT_QUOTES, 'UTF-8'); ?></span></div>
  <ul class="nav-links">
    <li>
      <div class="iocn-link">
        <a href="javascript:void(0);" id="dashboardLink">
          <i class='bx bx-grid-alt'></i>
          <span class="link_name">Dashboard</span>
        </a>
      </div>
    </li>
    <li>
      <div class="iocn-link">
        <a href="javascript:void(0);">
          <i class="fas fa-globe"></i>
          <span class="link_name">Website Manage</span>
        </a>
        <i class='bx bxs-chevron-left arrow'></i>
      </div>
      <ul class="sub-menu">
        <li><a class="link_name">Website Management</a></li>
        <li><a href="Banner-Manage">[ Banner Manage ]</a></li>
        <li><a href="Promotion">[ Promotion ]</a></li>
        <li><a href="Popup-Setting">[ Popup Manage ]</a></li>
        <li><a href="Web-Setting">[ Website Setting ]</a></li>
        <li><a href="contactus">[ Contact Us ]</a></li>
        <li><a href="googlesheet">[ Google Sheet ]</a></li>
        <li><a href="Api-Transaksi">[ Api Transaksi ]</a></li>
      </ul>
    </li>
    <li>
      <div class="iocn-link">
        <a href="javascript:void(0);">
          <i class="fas fa-gamepad"></i>
          <span class="link_name">Game Manage</span>
        </a>
        <i class='bx bxs-chevron-left arrow'></i>
      </div>
      <ul class="sub-menu">
        <li><a class="link_name">Game Management</a></li>
        <li><a href="Provider-Settings">[ Provider Settings ]</a></li>
      </ul>
    </li>
    <li>
      <div class="iocn-link">
        <a href="javascript:void(0);">
          <i class="fas fa-users"></i>
          <span class="link_name">Member Manage</span>
        </a>
        <i class='bx bxs-chevron-left arrow'></i>
      </div>
      <ul class="sub-menu">
        <li><a class="link_name">Member Manage</a></li>
        <li><a href="Member-List">[ Member List ]</a></li>
        <li><a href="Member-Detail">[ Member Detail ]</a></li>
        <li><a href="Member-WinLose">[ Member Win Lose ]</a></li>
        <li><a href="Member-Transfer">[ Member Audit ]</a></li>
        <li><a href="Room-Player">[ Room Player ]</a></li>
      </ul>
    </li>
    <li>
      <div class="iocn-link">
        <a href="javascript:void(0);">
          <i class="fas fa-university"></i>
          <span class="link_name">Bank Manage</span>
        </a>
        <i class='bx bxs-chevron-left arrow'></i>
      </div>
      <ul class="sub-menu">
        <li><a class="link_name">Bank Management</a></li>
        <li><a href="Bank-List">[ Bank List Monitor ]</a></li>
        <li><a href="Bank-Footer">[ Bank Footer ]</a></li>
      </ul>
    </li>
    <li>
      <div class="iocn-link">
        <a href="javascript:void(0);">
          <i class="fas fa-bell"></i>
          <span class="link_name">Rebet Manage</span>
        </a>
        <i class='bx bxs-chevron-left arrow'></i>
      </div>
      <ul class="sub-menu">
        <li><a class="link_name">Rebet Management</a></li>
        <li><a href="Rebet">[ Rebet Monitor ]</a></li>
        <li><a href="Rebet-History">[ Rebet History ]</a></li>
      </ul>
    </li>
    <li>
      <div class="iocn-link">
        <a href="javascript:void(0);">
          <i class="far fa-arrow-alt-circle-down"></i>
          <span class="link_name">DP Monitor</span>
        </a>
        <i class='bx bxs-chevron-left arrow'></i>
      </div>
      <ul class="sub-menu">
        <li><a class="link_name">Monitoring Deposit</a></li>
        <li><a href="Depo-Monitor">[ Deposit Monitor ]</a></li>
        <li><a href="Manual-Depo">[ Deposit Manual ]</a></li>
        <li><a href="Depo-History">[ Deposit History ]</a></li>
      </ul>
    </li>
    <li>
      <div class="iocn-link">
        <a href="javascript:void(0);">
          <i class="far fa-arrow-alt-circle-up"></i>
          <span class="link_name">WD Monitor</span>
        </a>
        <i class='bx bxs-chevron-left arrow'></i>
      </div>
      <ul class="sub-menu">
        <li><a class="link_name">Withdraw Monitor</a></li>
        <li><a href="Wd-Monitor">[ Withdraw Monitor ]</a></li>
        <li><a href="Manual-Withdraw">[ Withdraw Manual ]</a></li>
        <li><a href="Withdraw-History">[ Withdraw History ]</a></li>
      </ul>
    </li>
    <li>
      <div class="iocn-link">
        <a href="javascript:void(0);">
          <i class="fas fa-money-bill-wave"></i>
          <span class="link_name">E-Payment</span>
        </a>
        <i class='bx bxs-chevron-left arrow'></i>
      </div>
      <ul class="sub-menu">
        <li><a class="link_name">EPay Monitor</a></li>
        <li><a href="EPayment-Monitor">[ E-Payment Monitor ]</a></li>
        <li><a href="Payment-Manage">[ Payment Manage ]</a></li>
      </ul>
    </li>
    <li>
      <div class="iocn-link">
        <a href="javascript:void(0);">
          <i class="fas fa-chart-line"></i>
          <span class="link_name">Provider Report</span>
        </a>
        <i class='bx bxs-chevron-left arrow'></i>
      </div>
      <ul class="sub-menu">
        <li><a class="link_name">Provider Report</a></li>
        <li><a href="Provider-Win-Lose">[ Report Provider ]</a></li>
      </ul>
    </li>
    <li>
      <div class="iocn-link">
        <a href="javascript:void(0);">
          <i class="fas fa-star" style="color: #ffffff;"></i>
          <span class="link_name">Call Manage Game</span>
        </a>
        <i class='bx bxs-chevron-left arrow'></i>
      </div>
      <ul class="sub-menu">
        <li><a class="link_name">Call Manage</a></li>
        <li><a href="Call-Manage">[ Call Manage ]</a></li>
      </ul>
    </li>

    <li>
      <div class="iocn-link">
        <a href="javascript:void(0);">
          <i class="far fa-user"></i>
          <span class="link_name">User Manage</span>
        </a>
        <i class='bx bxs-chevron-left arrow'></i>
      </div>
      <ul class="sub-menu">
        <li><a class="link_name" href="#">User Manage</a></li>
        <li><a href="User-Manage">[ User Manage ]</a></li>
        <li><a href="Logout">[ Logout ]</a></li>
      </ul>
    </li>
  </ul>
  </aside>
  <main class="home-section">
    <header class="home-content">
      <div class="topbar-main">
        <button class="sidebar-toggle" type="button" aria-label="Buka atau tutup menu" aria-controls="adminSidebar"><i class='bx bx-menu'></i></button>
        <div class="topbar-brand"><span class="topbar-eyebrow">ADMINISTRATOR</span><strong>Panel Kontrol</strong></div>
        <div class="topbar-spacer"></div>
        <div class="topbar-status">
          <div class="status-chip admin-chip"><i class="zmdi zmdi-account"></i><span><?php echo htmlspecialchars($admin_name ?? 'Admin', ENT_QUOTES, 'UTF-8'); ?></span></div>
          <a class="status-chip transaction-chip" href="Depo-Monitor"><span class="status-label">Deposit</span><strong id="tpdp">0</strong></a>
          <a class="status-chip transaction-chip" href="Wd-Monitor"><span class="status-label">Withdraw</span><strong id="tpwd">0</strong></a>
          <div class="status-chip balance-chip" title="Saldo panel"><span class="status-label">Saldo</span><strong id="coin">Memuat...</strong></div>
          <button class="refresh-button" type="button" title="Perbarui saldo" id="buttonRefresh"><i class="fas fa-sync"></i></button>
          <a class="logout-link" href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Keluar</span></a>
        </div>
      </div>
    </header>
    <audio id="sound" src="../coin.mp3"></audio>

    <script>
      document.addEventListener("DOMContentLoaded", function() {
        const dashboardLink = document.getElementById("dashboardLink");
        if (dashboardLink) dashboardLink.addEventListener("click", function(event) {
          event.preventDefault();
          window.location.href = "Dashboard";
        });

        const sidebar = document.getElementById("adminSidebar");
        const toggle = document.querySelector(".sidebar-toggle");
        if (toggle && sidebar) toggle.addEventListener("click", function() {
          if (window.matchMedia("(max-width: 900px)").matches) sidebar.classList.toggle("mobile-open");
          else sidebar.classList.toggle("close");
        });
        document.addEventListener("click", function(event) {
          if (sidebar && sidebar.classList.contains("mobile-open") && !sidebar.contains(event.target) && !event.target.closest(".sidebar-toggle")) sidebar.classList.remove("mobile-open");
        });

        document.querySelectorAll(".nav-links .iocn-link").forEach(function(item) {
          item.addEventListener("click", function(event) {
            const parent = item.parentElement;
            if (item.querySelector("#dashboardLink")) return;
            if (event.target.closest("a")) event.preventDefault();
            document.querySelectorAll(".nav-links > li.showMenu").forEach(function(openItem) {
              if (openItem !== parent) openItem.classList.remove("showMenu");
            });
            parent.classList.toggle("showMenu");
          });
        });

        const currentPath = window.location.pathname.toLowerCase();
        document.querySelectorAll(".nav-links .sub-menu a[href]").forEach(function(link) {
          const target = link.getAttribute("href").toLowerCase();
          if (target && currentPath.includes(target.replace(/\.php$/, ""))) {
            link.classList.add("current-page");
            const parentMenu = link.closest(".nav-links > li");
            if (parentMenu) parentMenu.classList.add("showMenu");
          }
        });

        const sound = document.getElementById("sound");
        let lastUpdateDepo = 0;
        let lastUpdateWd = 0;
        function formatRupiah(value) {
          const digits = String(value == null ? "0" : value).replace(/[^0-9-]/g, "");
          return "Rp " + (digits || "0").replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
        function loadBalance() {
          if (window.jQuery) $.get("../admin_realtime/realtime_coin.php", function(response) { $("#coin").text(formatRupiah(response)); });
        }
        function updateCount(url, selector, lastKey) {
          if (!window.jQuery) return;
          $.get(url, function(response) {
            const count = response.length;
            $(selector).text(count);
            if (count > 0 && Date.now() - lastKey.value >= 60000) {
              if (sound) sound.play().catch(function() {});
              lastKey.value = Date.now();
            }
          });
        }
        function refreshRealtime() {
          loadBalance();
          updateCount("../admin_realtime/realtime_formdepo.php", "#tpdp", { get value() { return lastUpdateDepo; }, set value(value) { lastUpdateDepo = value; } });
          updateCount("../admin_realtime/realtime_formwd.php", "#tpwd", { get value() { return lastUpdateWd; }, set value(value) { lastUpdateWd = value; } });
        }
        refreshRealtime();
        window.setInterval(refreshRealtime, 10000);
        const refreshButton = document.getElementById("buttonRefresh");
        if (refreshButton) refreshButton.addEventListener("click", loadBalance);
      });
    </script>
