<?php
session_start();

date_default_timezone_set('Asia/Jakarta');
include("../fungsi/koneksi.php");

// Cek apakah parameter 'name' ada di dalam POST
if (isset($_POST['name']) && !empty($_POST['name'])) {
    // Mengambil nilai dari POST dan memfilter karakter berbahaya
    $name = htmlspecialchars($koneksi->real_escape_string($_POST['name']));
} else {
    // Jika 'name' tidak ada atau kosong
    die("Error: Parameter 'name' tidak ditemukan.");
}

// Inisialisasi response default
$response = [
    'status' => 'error',
    'message' => 'Metode pembayaran tidak ditemukan.',
];

// Fungsi untuk mengambil saldo berdasarkan metode pembayaran
function getSaldoByPaymentMethod($koneksi, $paymentMethod)
{
    // Query untuk mendapatkan saldo berdasarkan nama metode pembayaran
    $query = $koneksi->prepare("SELECT saldo FROM payment WHERE name = ?");
    $query->bind_param("s", $paymentMethod);
    $query->execute();
    $result = $query->get_result();

    // Jika saldo ditemukan, return saldo
    if ($data = $result->fetch_assoc()) {
        return $data['saldo'];
    } else {
        return null;  // Jika saldo tidak ditemukan
    }

    $query->close();
}

// Ambil informasi detail metode pembayaran dari database
$adminBankName = $name; // Get the bank name

$paymentData = [];
$queryPayment = mysqli_query($koneksi, "SELECT * FROM payment WHERE name = '$adminBankName' AND status = 'Aktif'");

if ($queryPayment && mysqli_num_rows($queryPayment) > 0) {
    $rowPayment = mysqli_fetch_assoc($queryPayment);
    $paymentData = [
        'name' => $rowPayment['name'],
        'api' => $rowPayment['api'],
        'api_key' => $rowPayment['api_key'],
        'merchant' => $rowPayment['merchant'],
        'status' => $rowPayment['status'],
        'private_key' => $rowPayment['PrivateKey']
    ];

    // Switch case untuk metode pembayaran
    switch ($name) {
        case 'TOKOPAY':
            // Mendapatkan data merchant dari tabel payment
            $merchant_id = $rowPayment['merchant'];
            $api_key = $rowPayment['api_key'];
            $name = $rowPayment['name']; // pastikan $name diambil dari database juga

            // Membuat signature
            $signature = md5($merchant_id . ':' . $api_key);

            // Siapkan data POST dalam format JSON
            $postData = json_encode([
                'merchant_id' => $merchant_id,
                'signature' => $signature
            ]);

            // Inisialisasi cURL
            $ch = curl_init('https://api.tokopay.id/v1/merchant');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Content-Length: ' . strlen($postData)
            ]);

            // Eksekusi dan ambil response-nya
            $result = curl_exec($ch);
            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            // Cek HTTP status code
            if ($httpcode === 200) {
                $apiResponse = json_decode($result, true);

                if ($apiResponse['status'] == 1 && isset($apiResponse['data']['saldo_tersedia'])) {
                    $saldoBaru = $apiResponse['data']['saldo_tersedia'];

                    // Update saldo di database berdasarkan name
                    $stmt = $koneksi->prepare("UPDATE payment SET saldo = ? WHERE name = ?");
                    $stmt->bind_param("is", $saldoBaru, $name);
                    $stmt->execute();
                    $stmt->close();

                    $response['status'] = 'success';
                    $response['message'] = 'Saldo TOKOPAY berhasil diperbarui.';
                    $response['saldo'] = $saldoBaru;
                } else {
                    $response['status'] = 'error';
                    $response['message'] = 'Format data dari API Tokopay tidak valid.';
                }
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Gagal mengambil data dari API Tokopay. Kode HTTP: ' . $httpcode;
            }
            break;



        case 'TRIPAY':
            // Mendapatkan saldo dari tabel payment untuk TRIPAY
            $saldo = getSaldoByPaymentMethod($koneksi, 'TRIPAY');
            if ($saldo !== null) {
                $response['status'] = 'success';
                $response['message'] = 'Berhasil Memperbaharui Saldo TRIPAY.';
                $response['saldo'] = $saldo;
            } else {
                $response['message'] = 'Saldo untuk TRIPAY tidak ditemukan.';
            }
            break;



        case 'HELP2PAY':
            // Mendapatkan saldo dari tabel payment untuk HELP2PAY
            $saldo = getSaldoByPaymentMethod($koneksi, 'HELP2PAY');
            if ($saldo !== null) {
                $response['status'] = 'success';
                $response['message'] = 'Berhasil Memperbaharui Saldo HELP2PAY.';
                $response['saldo'] = $saldo;
            } else {
                $response['message'] = 'Saldo untuk HELP2PAY tidak ditemukan.';
            }
            break;



        case 'STARPAGO':
            // Mendapatkan saldo dari tabel payment untuk STARPAGO
            $saldo = getSaldoByPaymentMethod($koneksi, 'STARPAGO');
            if ($saldo !== null) {
                $response['status'] = 'success';
                $response['message'] = 'Berhasil Memperbaharui Saldo STARPAGO.';
            } else {
                $response['message'] = 'Saldo untuk STARPAGO tidak ditemukan.';
            }

            // Mengirimkan cURL POST request ke API untuk cek saldo
            $merchantCode = $rowPayment['merchant'];
            $privateKey = $rowPayment['PrivateKey'];
            $timestamp = time();  // Mendapatkan timestamp Unix saat ini
            $sign = hash('sha256', $merchantCode . $timestamp . $privateKey);  // Membuat tanda tangan dengan SHA256

            // Menyiapkan data untuk dikirim ke API
            $data = [
                'merchantCode' => $merchantCode,
                'timestamp' => $timestamp,
                'sign' => $sign
            ];

            // cURL request untuk mengecek saldo
            $ch = curl_init('https://api.starpay.id/starpay-api/checkBalance');

            // Set cURL options to send data as JSON
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));  // Send data as JSON
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json'  // Set content type as JSON
            ]);

            $responseApi = curl_exec($ch);

            if ($responseApi === false) {
                $response['message'] = 'Error cURL: ' . curl_error($ch);
            } else {
                // Mengambil hasil dari response dan mengonversinya ke array
                $apiResponse = json_decode($responseApi, true);

                // Mengecek apakah API response mengandung 'code' dengan nilai '000'
                if ($apiResponse && isset($apiResponse['code']) && $apiResponse['code'] == '000') {
                    $saldoBaru = isset($apiResponse['merchantBlance']) ? $apiResponse['merchantBlance'] : null;

                    if ($saldoBaru !== null) {
                        $response['status'] = 'success';
                        $response['message'] = 'Saldo STARPAGO berhasil diperbarui.';
                        $response['saldo'] = $saldoBaru;

                        // Update saldo di tabel payment
                        $escapedName = mysqli_real_escape_string($koneksi, $name);
                        $escapedSaldo = mysqli_real_escape_string($koneksi, $saldoBaru);
                        $updateQuery = "UPDATE payment SET saldo = '$escapedSaldo' WHERE name = '$escapedName'";

                        if (mysqli_query($koneksi, $updateQuery)) {
                            // $response['message'] .= ' dan saldo berhasil diupdate ke database.';
                        } else {
                            // $response['message'] .= ' tapi gagal mengupdate saldo ke database.';
                        }
                    } else {
                        $response['status'] = 'error';
                        $response['message'] = 'Saldo dari API tidak ditemukan.';
                    }
                } else {
                    $response['status'] = 'error';
                    $response['message'] = isset($apiResponse['message']) ? $apiResponse['message'] : 'Gagal mendapatkan saldo dari API.';
                }
            }

            curl_close($ch);
            break;


        case 'SMILEPAYZ':
            define('MERCHANT_ID', $rowPayment['merchant']);
            define('MERCHANT_SECRET', $rowPayment['PrivateKey']);
            $privateKeyPath = 'merchant-private-key.pem';

            // Compose endpoint API dari field 'api' di database
            $base_api_url = rtrim($rowPayment['api'], '/');
            $url = $base_api_url . '/v2.0/inquiry-balance';

            // Pakai data yang sudah didefinisikan di awal file
            $merchant_id     = MERCHANT_ID;
            $merchant_secret = MERCHANT_SECRET;
            $privateKeyPath  = $privateKeyPath;

            // Body request
            $body = [
                "accountNo"    => $merchant_id,
                "balanceTypes" => ["BALANCE"]
            ];
            $balanceTypes = '["' . implode('","', $body['balanceTypes']) . '"]';
            $minified_body = '{"accountNo":"' . $body['accountNo'] . '","balanceTypes":' . $balanceTypes . '}';

            // Signature string
            $timestamp = date('Y-m-d\TH:i:sP');
            $string_to_sign = $timestamp . "|" . $merchant_secret . "|" . $minified_body;

            $privateKey = file_get_contents($privateKeyPath);
            if (!$privateKey) {
                $response['status'] = 'error';
                $response['message'] = 'Private key tidak ditemukan!';
                break;
            }
            $pkeyid = openssl_pkey_get_private($privateKey);
            if (!$pkeyid) {
                $response['status'] = 'error';
                $response['message'] = 'Gagal load private key!';
                break;
            }
            openssl_sign($string_to_sign, $raw_signature, $pkeyid, OPENSSL_ALGO_SHA256);
            openssl_free_key($pkeyid);
            $x_signature = base64_encode($raw_signature);

            $headers = [
                "Content-Type: application/json",
                "X-TIMESTAMP: $timestamp",
                "X-SIGNATURE: $x_signature",
                "X-PARTNER-ID: $merchant_id",
            ];

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $minified_body);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $result = curl_exec($ch);
            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpcode == 200 && $result) {
                $apiResponse = json_decode($result, true);

                if (
                    isset($apiResponse['code']) && $apiResponse['code'] == '00' &&
                    isset($apiResponse['message']) && strtolower($apiResponse['message']) == 'successful'
                ) {
                    // Ambil saldo dari availableBalance
                    $saldoBaru = null;
                    if (
                        isset($apiResponse['accountInfos']['availableBalance']['value'])
                    ) {
                        $saldoBaru = $apiResponse['accountInfos']['availableBalance']['value'];
                    }

                    if ($saldoBaru !== null) {
                        $response['status']  = 'success';
                        $response['message'] = 'Saldo SMILEPAYZ berhasil diambil.';
                        $response['saldo']   = $saldoBaru;

                        // Update saldo di tabel payment
                        $escapedName = mysqli_real_escape_string($koneksi, $name);
                        $escapedSaldo = mysqli_real_escape_string($koneksi, $saldoBaru);
                        $updateQuery = "UPDATE payment SET saldo = '$escapedSaldo' WHERE name = '$escapedName'";

                        if (mysqli_query($koneksi, $updateQuery)) {
                            // $response['message'] .= ' dan saldo berhasil diupdate ke database.';
                        } else {
                            // $response['message'] .= ' tapi gagal mengupdate saldo ke database.';
                        }
                    } else {
                        $response['status']  = 'error';
                        $response['message'] = 'Saldo tidak ditemukan pada response API SMILEPAYZ.';
                    }
                } else {
                    $response['status']  = 'error';
                    $response['message'] = 'Gagal mengambil saldo SMILEPAYZ: ' . ($apiResponse['responseMessage'] ?? $apiResponse['message'] ?? 'Unknown error');
                }
            } else {
                $response['status']  = 'error';
                $response['message'] = 'Gagal koneksi ke API SMILEPAYZ. HTTP: ' . $httpcode;
            }
            break;


        case 'PAYDISINI':
            $apiKey = $rowPayment['api_key'];
            $Profile = $rowPayment['merchant'];
            $signature = md5($apiKey . 'Profile'); // Sesuai format signature yang diminta

            // Siapkan data POST
            $postData = [
                'key' => $apiKey,
                'request' => 'profile',
                'signature' => $signature
            ];

            // Inisialisasi cURL
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://api.paydisini.co.id/v1/');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);

            $result = curl_exec($ch);

            if (curl_errno($ch)) {
                $response['status'] = 'error';
                $response['message'] = 'Error cURL: ' . curl_error($ch);
            } else {
                $apiResponse = json_decode($result, true);

                // Cek jika response valid dan berhasil berdasarkan format yang diberikan
                if ($apiResponse && isset($apiResponse['success']) && $apiResponse['success'] == true) {
                    // Ambil saldo dari response (data->saldo)
                    $saldoBaru = isset($apiResponse['data']['saldo']) ? $apiResponse['data']['saldo'] : null;

                    if ($saldoBaru !== null) {
                        $response['status'] = 'success';
                        $response['message'] = 'Saldo PAYDISINI berhasil diperbarui.';
                        $response['saldo'] = $saldoBaru;

                        // Update saldo di database
                        $stmt = $koneksi->prepare("UPDATE payment SET saldo = ? WHERE name = ?");
                        $stmt->bind_param("is", $saldoBaru, $name);

                        if ($stmt->execute()) {
                            // Berhasil update database
                        } else {
                            $response['message'] .= ' (Gagal update database)';
                        }
                        $stmt->close();
                    } else {
                        $response['status'] = 'error';
                        $response['message'] = 'Saldo tidak ditemukan dalam response API.';
                    }
                } else {
                    $response['status'] = 'error';
                    $response['message'] = isset($apiResponse['msg']) ?
                        $apiResponse['msg'] : 'Gagal mendapatkan data dari API PAYDISINI.';
                }
            }

            curl_close($ch);
            break;




        default:
            $response['status'] = 'error';
            $response['message'] = 'Metode pembayaran tidak ditemukan.';
            break;
    }
}

// Kirim response dalam format JSON
echo json_encode($response);
$koneksi->close();
exit();
