<?php
include("../fungsi/koneksi.php");

// Ambil data yang dikirim melalui POST
$type = strtoupper($_POST['type']);
$nama = strtoupper($_POST['nama']);
$bank = strtoupper($_POST['bank']);
$noRek = $_POST['noRek'];
$namaBank = strtoupper($_POST['namaBank']);
$potongan = $_POST['potongan'];
$newMinimalDepo = $_POST['MinimalDepo'];
$newMaxDepo = $_POST['MaxDepo'];
$newPaymentInfo = $_POST['PaymentInfo'];
$status = $_POST['status'];
$code_epayment = $_POST['code_epayment'];
$jenis_admin = $_POST['jenis_admin'];

// Ambil dan proses data bankGroup[]
if (isset($_POST['bankGroup']) && is_array($_POST['bankGroup'])) {
    // Menggabungkan array menjadi string yang dipisahkan koma
    $bank_group = implode(', ', $_POST['bankGroup']);
} else {
    $bank_group = ''; // Jika tidak ada checkbox yang dicentang
}

// Jika nama mengandung HELP2PAY, STARPAGO, TOKOPAY, atau TRIPAY, tambahkan ke dalam noRek
if (
    strpos($nama, 'HELP2PAY') !== false ||
    strpos($nama, 'STARPAGO') !== false ||
    strpos($nama, 'TOKOPAY') !== false ||
    strpos($nama, 'TRIPAY') !== false
) {
    $noRek = $nama;
}

// Tentukan nilai $image dan $image_panel berdasarkan $bank
switch ($bank) {
    case 'BCA':
    case 'BCA INSTAN':
        $image = 'assets/img/deposit/bca.webp';
        $image_panel = 'bca.png';
        break;
    case 'SAKUKU':
        $image = 'assets/img/deposit/sakuku.webp';
        $image_panel = 'sakuku.png';
        break;
    case 'BRI':
    case 'BRI INSTAN':
        $image = 'assets/img/deposit/bri.webp';
        $image_panel = 'bri.png';
        break;
    case 'BNI':
    case 'BNI INSTAN':
        $image = 'assets/img/deposit/bni.webp';
        $image_panel = 'bni.png';
        break;
    case 'MANDIRI':
    case 'MANDIRI INSTAN':
        $image = 'assets/img/deposit/mandiri.webp';
        $image_panel = 'mandiri.png';
        break;
    case 'JAGO':
        $image = 'assets/img/deposit/jago.png';
        $image_panel = 'jago.png';
        break;
    case 'CIMB':
        $image = 'assets/img/deposit/cimb.png';
        $image_panel = 'cimb.png';
        break;
    case 'PERMATA':
        $image = 'assets/img/deposit/permata.png';
        $image_panel = 'permata.png';
        break;
    case 'BSI':
        $image = 'assets/img/deposit/bsi.png';
        $image_panel = 'bsi.png';
        break;
    case 'DANAMON':
        $image = 'assets/img/deposit/danamon.webp';
        $image_panel = 'danamon.png';
        break;
    case 'SEABANK':
        $image = 'assets/img/deposit/seabank.png';
        $image_panel = 'seabank.png';
        break;
    case 'JENIUS':
        $image = 'assets/img/deposit/jenius.png';
        $image_panel = 'jenius.png';
        break;
    case 'BNC':
        $image = 'assets/img/deposit/bnc.png';
        $image_panel = 'bnc.png';
        break;
    case 'PANIN':
        $image = 'assets/img/deposit/panin.png';
        $image_panel = 'panin.png';
        break;
    case 'DANA':
    case 'DANA INSTAN':
        $image = 'assets/img/deposit/dana.webp';
        $image_panel = 'dana.png';
        break;
    case 'LINKAJA':
    case 'LINKAJA INSTAN':
        $image = 'assets/img/deposit/linkaja.webp';
        $image_panel = 'linkaja.png';
        break;
    case 'GOPAY':
    case 'GOPAY INSTAN':
        $image = 'assets/img/deposit/gopay_color.webp';
        $image_panel = 'gopay_color.png';
        break;
    case 'OVO':
    case 'OVO INSTAN':
        $image = 'assets/img/deposit/ovo.webp';
        $image_panel = 'ovo.png';
        break;
    case 'SIMPATI':
        $image = 'assets/img/deposit/telkomsel.webp';
        $image_panel = 'telkomsel.png';
        break;
    case 'XL':
        $image = 'assets/img/deposit/xl.png';
        $image_panel = 'xl.png';
        break;
    case 'OTHER BANK':
        $image = 'assets/img/deposit/other.webp';
        $image_panel = 'other.png';
        break;
    case 'QRIS':
        $image = 'assets/img/deposit/qridr.webp';
        $image_panel = 'qridr.png';
        break;
    default:
        $image = 'assets/img/deposit/default.png';
        $image_panel = 'default.png';
        break;
}

// Query untuk menyimpan data baru ke dalam tabel bank_list, tambahkan kolom image_panel
$sql = "INSERT INTO bank_list (bank_group, jenis, admin_bank, admin_norek, admin_namabank, potongan, status, nama, minimalDeposit, maxDeposit, paymentInfo, image, image_panel, code_epayment, jenis_admin) 
        VALUES ('$bank_group', '$type', '$bank', '$noRek', '$namaBank', '$potongan', '$status', '$nama', '$newMinimalDepo', '$newMaxDepo', '$newPaymentInfo', '$image', '$image_panel', '$code_epayment', '$jenis_admin')";

// Jalankan query
if ($koneksi->query($sql) === TRUE) {
    echo 'Data inserted successfully.';
} else {
    echo 'Error: ' . $sql . '<br>' . $koneksi->error;
}

// Tutup koneksi database
$koneksi->close();
