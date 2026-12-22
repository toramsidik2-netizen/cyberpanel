<?php

11111





















// =============================================== PAYMENT DEPOSIT ===============================================

// include("fungsi/koneksi.php");

// date_default_timezone_set('Asia/Jakarta');

// define('MERCHANT_ID', 'sandbox-21052');
// define('MERCHANT_SECRET', '6fb5a9595a406d09f115da8e82c1a2301f2ad268d0900b103b6a57dd4d8d0132');
// $privateKeyPath = 'merchant-private-key.pem';

// $body = [
//     "orderNo"        => "000006",
//     "purpose"        => "transaction for business bla bla",
//     "paymentMethod"  => "QRIS",
//     "money"          => [
//         "currency" => "IDR",
//         "amount"   => 10000
//     ],
//     "merchant"       => [
//         "merchantId" => MERCHANT_ID
//     ],
//     "area"           => 10,
//     "callbackUrl"           => "https://nagahitam777.site/Payment/Payout/Smilepayz/Callback",
// ];

// function minify_json_body($body) {
//     return '{"orderNo":"'.$body['orderNo'].'","purpose":"'.$body['purpose'].'","paymentMethod":"'.$body['paymentMethod'].'","money":{"currency":"'.$body['money']['currency'].'","amount":'.$body['money']['amount'].'},"merchant":{"merchantId":"'.$body['merchant']['merchantId'].'"},"area":'.$body['area'].'}';
// }
// $minified_body = minify_json_body($body);

// $timestamp = date('Y-m-d\TH:i:sP');
// $string_to_sign = $timestamp . "|" . MERCHANT_SECRET . "|" . $minified_body;

// $privateKey = file_get_contents($privateKeyPath);
// if (!$privateKey) die("Private key tidak ditemukan!\n");

// // --- Gunakan resource, lebih aman
// $pkeyid = openssl_pkey_get_private($privateKey);
// if (!$pkeyid) die("Gagal load private key!\n");
// openssl_sign($string_to_sign, $raw_signature, $pkeyid, OPENSSL_ALGO_SHA256);
// openssl_free_key($pkeyid);

// $x_signature = base64_encode($raw_signature);

// $headers = [
//     "Content-Type: application/json",
//     "X-TIMESTAMP: $timestamp",
//     "X-SIGNATURE: $x_signature",
//     "X-PARTNER-ID: " . MERCHANT_ID,
// ];

// $ch = curl_init('https://sandbox-gateway.smilepayz.com/v2.0/transaction/pay-in');
// curl_setopt($ch, CURLOPT_POST, true);
// curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
// curl_setopt($ch, CURLOPT_POSTFIELDS, $minified_body);
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// $response = curl_exec($ch);

// curl_close($ch);

// // Assuming $response is the API response
// $response = json_decode($response, true); // Decoding the JSON response from the API





























// =============================================== PAYMENT WITHDRAW ===============================================

// include("fungsi/koneksi.php");

// date_default_timezone_set('Asia/Jakarta');

// define('MERCHANT_ID', 'sandbox-21052');
// define('MERCHANT_SECRET', '6fb5a9595a406d09f115da8e82c1a2301f2ad268d0900b103b6a57dd4d8d0132');
// $privateKeyPath = 'merchant-private-key.pem';

// // Silakan ubah value di bawah sesuai kebutuhan
// $body = [
//     "orderNo"        => "000002",
//     "purpose"        => "payout to e-wallet/bank account",
//     "paymentMethod"  => "DANA", // atau "BANK", sesuai kebutuhan
//     "money"          => [
//         "currency" => "IDR",
//         "amount"   => 10000
//     ],
//     "merchant"       => [
//         "merchantId" => MERCHANT_ID
//     ],
//     "cashAccount"    => "81234567890", // E-wallet/Bank Account number
//     "area"           => 10,
//     // Optional fields:
//     //"productDetail"  => "Test disbursement",
//     "callbackUrl"    => "https://nagahitam777.site/Payment/Payout/Smilepayz/CallbackWD",
// ];

// // Membuat minify JSON sesuai format yang diharapkan (jangan pakai json_encode biasa jika ingin sama seperti contohmu)
// function minify_json_body($body) {
//     $json = '{"orderNo":"'.$body['orderNo'].'","purpose":"'.$body['purpose'].'","paymentMethod":"'.$body['paymentMethod'].'","money":{"currency":"'.$body['money']['currency'].'","amount":'.$body['money']['amount'].'},"merchant":{"merchantId":"'.$body['merchant']['merchantId'].'"},"cashAccount":"'.$body['cashAccount'].'","area":'.$body['area'];
//     if(isset($body['productDetail'])) {
//         $json .= ',"productDetail":"'.$body['productDetail'].'"';
//     }
//     if(isset($body['callbackUrl'])) {
//         $json .= ',"callbackUrl":"'.$body['callbackUrl'].'"';
//     }
//     $json .= '}';
//     return $json;
// }

// $minified_body = minify_json_body($body);

// $timestamp = date('Y-m-d\TH:i:sP');
// $string_to_sign = $timestamp . "|" . MERCHANT_SECRET . "|" . $minified_body;

// $privateKey = file_get_contents($privateKeyPath);
// if (!$privateKey) die("Private key tidak ditemukan!\n");

// $pkeyid = openssl_pkey_get_private($privateKey);
// if (!$pkeyid) die("Gagal load private key!\n");

// openssl_sign($string_to_sign, $raw_signature, $pkeyid, OPENSSL_ALGO_SHA256);
// openssl_free_key($pkeyid);

// $x_signature = base64_encode($raw_signature);

// $headers = [
//     "Content-Type: application/json",
//     "X-TIMESTAMP: $timestamp",
//     "X-SIGNATURE: $x_signature",
//     "X-PARTNER-ID: " . MERCHANT_ID,
// ];

// $ch = curl_init('https://sandbox-gateway.smilepayz.com/v2.0/disbursement/pay-out');
// curl_setopt($ch, CURLOPT_POST, true);
// curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
// curl_setopt($ch, CURLOPT_POSTFIELDS, $minified_body);
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// $response = curl_exec($ch);

// curl_close($ch);

// $response = json_decode($response, true);

// // Debugging response
// print_r($response);



























// =============================================== PAYMENT BALANCE ===============================================

// include("fungsi/koneksi.php");

// date_default_timezone_set('Asia/Jakarta');

// define('MERCHANT_ID', 'sandbox-21052');
// define('MERCHANT_SECRET', '6fb5a9595a406d09f115da8e82c1a2301f2ad268d0900b103b6a57dd4d8d0132');
// $privateKeyPath = 'merchant-private-key.pem';

// // --- SETTING PARAMETER BODY ---
// // Ganti sesuai akun sandbox-mu
// $body = [
//     "accountNo"    => "sandbox-21052",      // accountNo, biasanya sama dengan merchantId di sandbox
//     "balanceTypes" => ["BALANCE"]           // List of String, default BALANCE
// ];

// // Buat minified JSON string (atau gunakan json_encode untuk list)
// function minify_json_body($body) {
//     // Untuk array balanceTypes agar tidak terjadi kesalahan, encode manual
//     $balanceTypes = '["' . implode('","', $body['balanceTypes']) . '"]';
//     $json = '{"accountNo":"'.$body['accountNo'].'","balanceTypes":'.$balanceTypes.'}';
//     return $json;
// }

// $minified_body = minify_json_body($body);

// $timestamp = date('Y-m-d\TH:i:sP');
// $string_to_sign = $timestamp . "|" . MERCHANT_SECRET . "|" . $minified_body;

// $privateKey = file_get_contents($privateKeyPath);
// if (!$privateKey) die("Private key tidak ditemukan!\n");

// $pkeyid = openssl_pkey_get_private($privateKey);
// if (!$pkeyid) die("Gagal load private key!\n");

// openssl_sign($string_to_sign, $raw_signature, $pkeyid, OPENSSL_ALGO_SHA256);
// openssl_free_key($pkeyid);

// $x_signature = base64_encode($raw_signature);

// $headers = [
//     "Content-Type: application/json",
//     "X-TIMESTAMP: $timestamp",
//     "X-SIGNATURE: $x_signature",
//     "X-PARTNER-ID: " . MERCHANT_ID,
// ];

// // API ENDPOINT BARU inquiry-balance
// $url = 'https://sandbox-gateway.smilepayz.com/v2.0/inquiry-balance';

// $ch = curl_init($url);
// curl_setopt($ch, CURLOPT_POST, true);
// curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
// curl_setopt($ch, CURLOPT_POSTFIELDS, $minified_body);
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// $response = curl_exec($ch);
// curl_close($ch);

// $response = json_decode($response, true);

// // Debugging response
// print_r($response);
?>
