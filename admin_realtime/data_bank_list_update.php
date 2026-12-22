<?php
// Koneksi ke database
include("../fungsi/koneksi.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengambil data yang dikirim dari AJAX
    $id = $_POST['id'];
    $updatedType = strtoupper($_POST['type']);
    $updatedNama = strtoupper($_POST['nama']);
    $updatedBank = strtoupper($_POST['bank']);
    $updatedNoRek = $_POST['noRek'];
    $updatedNamaBank = strtoupper($_POST['namaBank']);
    $updatedPotongan = $_POST['potongan']; // Add this line
    $updatedMinimalDepo = $_POST['MinimalDepo'];
    $updatedMaxDepo = $_POST['MaxDepo'];
    $updatedPaymentInfo = $_POST['PaymentInfo'];
    $updatedStatus = $_POST['status'];
    $updatedcode_epayment = $_POST['code_epayment'];
    $updatedjenis_admin = $_POST['jenis_admin'];

    // Ambil dan proses data bankGroup[]
    if (isset($_POST['bankGroup']) && is_array($_POST['bankGroup'])) {
        // Menggabungkan array menjadi string yang dipisahkan koma
        $bank_group = implode(', ', $_POST['bankGroup']);
    } else {
        $bank_group = ''; // Jika tidak ada checkbox yang dicentang
    }

    // Tentukan nilai $image dan $image_panel berdasarkan $updatedBank
    switch ($updatedBank) {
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

    // Update data dalam database, tambahkan image_panel
    $query = "UPDATE bank_list SET bank_group=?, code_epayment=?, jenis_admin=?, jenis=?, admin_bank=?, admin_norek=?, admin_namabank=?, potongan=?, status=?, nama=?, minimalDeposit=?, maxDeposit=?, paymentInfo=?, image=?, image_panel=? WHERE id=?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "sssssssssssssssi", $bank_group, $updatedcode_epayment, $updatedjenis_admin, $updatedType, $updatedBank, $updatedNoRek, $updatedNamaBank, $updatedPotongan, $updatedStatus, $updatedNama, $updatedMinimalDepo, $updatedMaxDepo, $updatedPaymentInfo, $image, $image_panel, $id);
    $result = mysqli_stmt_execute($stmt);

    if ($result) {
        $response = array('status' => 'success', 'message' => 'Data updated successfully');
        echo json_encode($response);
    } else {
        $response = array('status' => 'error', 'message' => 'Failed to update data');
        echo json_encode($response);
    }

    mysqli_stmt_close($stmt);
}
