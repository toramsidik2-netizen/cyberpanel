<?php
include("../fungsi/koneksi.php");

session_start();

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

// Ambil data payment STARPAGO yang aktif
$queryPayment = mysqli_query($koneksi, "SELECT name, api, api_key, merchant, PrivateKey FROM payment WHERE status = 'Aktif' AND name = 'STARPAGO'");
if ($rowPayment = mysqli_fetch_assoc($queryPayment)) {
    $paymentMerchant = $rowPayment['merchant'];
    $Paymentname = $rowPayment['name'];
    $paymentapi = $rowPayment['api'];
    $paymentapi_key = $rowPayment['api_key'];
    $paymentApi_key1 = $rowPayment['PrivateKey'];
} else {
    die("Payment gateway STARPAGO tidak ditemukan atau tidak aktif.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['status'], $_POST['id'])) {
        $status = mysqli_real_escape_string($koneksi, $_POST['status']);
        $id = mysqli_real_escape_string($koneksi, $_POST['id']);

        // Waktu sekarang
        date_default_timezone_set('Asia/Jakarta');
        $tanggal_update = date('Y-m-d H:i:s');

        // Update status dan tanggal_update untuk id tertentu
        $query = "UPDATE panelformwd SET status='$status', tanggal_update='$tanggal_update' WHERE id='$id'";
        $updateResult = mysqli_query($koneksi, $query);

        if (!$updateResult) {
            die("Gagal update status: " . mysqli_error($koneksi));
        }

        // Ambil data form berdasarkan id
        $formQuery = "SELECT * FROM panelformwd WHERE id='$id'";
        $formResult = mysqli_query($koneksi, $formQuery);

        if (!$formResult || mysqli_num_rows($formResult) == 0) {
            die("Data form tidak ditemukan.");
        }

        $formData = mysqli_fetch_assoc($formResult);

        // Ambil data member berdasarkan username dari formData
        $username = mysqli_real_escape_string($koneksi, $formData['username']);
        $formQueryMember = "SELECT * FROM member WHERE username='$username'";
        $formResultMember = mysqli_query($koneksi, $formQueryMember);

        if (!$formResultMember || mysqli_num_rows($formResultMember) == 0) {
            die("Data member tidak ditemukan.");
        }

        $memberData = mysqli_fetch_assoc($formResultMember);

        // Set variabel yang dibutuhkan untuk API
        $merchant = $paymentMerchant;
        $customer = $formData['no_tiket'];
        $reference = $formData['no_tiket'];
        $bankAccount = $formData['norek'];
        $bankAccount = str_replace('-', '', $bankAccount);

        $bankCode = $formData['bank'];
        $phone = $memberData['norek'] ?? '';  // Asumsi kolom phone di tabel member
        $phone = str_replace('-', '', $phone);

        $email = $memberData['email'];
        $userName = $memberData['nama_bank'];  // Pastikan ini memang yang dimaksud

        $amount = (int) $formData['nominal'];
        // $amount = $amount - ($amount * 0.005) - 5000;
        $amount = $amount - 5000;
        $amount = (int) round($amount); // Bulatkan ke integer untuk menghindari error di API

        // URL front dan back (harus didefinisikan sesuai kebutuhan)
        $WebUrl = $alamat_website;  // Contoh saja, sesuaikan
        $backURI = $WebUrl . "Payment/Payout/Starpago/CallbackWD";

        $securityCode = $paymentApi_key1;  // PrivateKey

        // Data untuk API
        $data = [
            "merchantCode" => $merchant,
            "orderNumber" => $reference,
            "amount" => $amount,
            "bankAccount" => $bankAccount,
            "bankCode" => $bankCode,
            "phone" => $phone,
            "email" => $email,
            "userName" => $userName,
            "channelCode" => "ALL",
            "returnUrl" => $WebUrl,
            "callbackUrl" => $backURI,
        ];

        // Membuat tanda tangan (sign) SHA256
        $stringToSign = $data['amount'] . $data['bankAccount'] . $data['bankCode'] . $data['callbackUrl'] . $data['channelCode'] . $data['merchantCode'] . $data['orderNumber'] . $securityCode;
        $sign = hash('sha256', $stringToSign);

        $data['sign'] = $sign;

        // Endpoint API
        $url = $paymentapi . "/disbursement";

        // cURL
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            die("cURL Error: " . curl_error($ch));
        }

        curl_close($ch);

        $responseData = json_decode($response, true);

        // Tampilkan response dari API (atau bisa disimpan ke DB, dll)
        if ($responseData === null) {
            die("Response API tidak valid atau tidak bisa di-decode.");
        }

        // Jika response API ada indikasi gagal, update status jadi 'pending'
        // Misalnya, kalau responseData ada field 'status' yang bukan 'success'
        if (!isset($responseData['status']) || strtolower($responseData['status']) !== 'success') {
            $status_wd = "Transaksi Auto TRX-WD Gagal, <br>Silahkan Gunakan Manual WD";

            $pendingUpdate = "UPDATE panelformwd SET status='pending', tanggal_update='$tanggal_update', status_wd='$status_wd' WHERE id='$id'";
            mysqli_query($koneksi, $pendingUpdate);

            echo json_encode([
                'success' => false,
                // 'api_response' => $responseData,
                // 'message' => 'Payout gagal, status diubah ke pending.'
            ]);
            exit;
        }

        // Jika sampai sini berarti sukses
        echo json_encode([
            'success' => true,
            // 'api_response' => $responseData,
            // 'message' => 'Status updated and payout request sent.'
        ]);
    } else {
        echo json_encode([
            // 'success' => false,
            // 'message' => 'Data POST status dan id diperlukan.'
        ]);
    }
}

mysqli_close($koneksi);
