<?php
session_start();
include("../fungsi/koneksi.php");
date_default_timezone_set('Asia/Jakarta');

$admin_username = $_SESSION['admin_username'];

// Ambil data yang dikirimkan dari JavaScript
$data = json_decode(file_get_contents("php://input"), true);

// Loop melalui setiap data dan masukkan ke dalam database
foreach ($data as $row) {
    $periode_awal = $row['periode_awal'];
    $periode_akhir = $row['periode_akhir'];
    $username = $row['username'];
    $type_provider = $row['type_provider'];
    $total_turnover = $row['total_turnover'];
    $total_bonus = $row['total_bonus'];
    $status = 'sukses';
    $proses_oleh = $admin_username; // Sesuaikan dengan variabel admin_username yang sudah ada
    $tanggal_masuk = date('Y-m-d H:i:s');
    $tanggal_update = date('Y-m-d H:i:s');
    $note = $row['note'];

    // Buat query untuk memasukkan data ke dalam database
    $sql = "INSERT INTO rebet_history (periode_awal, periode_akhir, username, type_provider, total_turnover, total_bonus, status, proses_oleh, tanggal_masuk, tanggal_update, note)
            VALUES ('$periode_awal', '$periode_akhir', '$username', '$type_provider', '$total_turnover', '$total_bonus', '$status', '$proses_oleh', '$tanggal_masuk', '$tanggal_update', '$note')";
    // Jalankan query
    $result = $koneksi->query($sql);

    if ($result) {
        $nominal = $total_bonus; // Sesuaikan dengan kebutuhan Anda

        // Query untuk memilih data dari tabel google_sheet dimana nama adalah 'BANK', 'EWALLET', atau 'PULSA'
        $google_sheet_combined = "SELECT * FROM google_sheet WHERE status = 'Aktif'";
        $Resultgoogle_sheet_combined = mysqli_query($koneksi, $google_sheet_combined);

        // Loop melalui hasil query
        while ($row_combined = mysqli_fetch_assoc($Resultgoogle_sheet_combined)) {
            // Simpan nilai 'api' sesuai dengan nama
            $sheet_data[$row_combined['nama']] = $row_combined['api'];
        }

        // Fungsi untuk melakukan request cURL
        function performCurlRequest($url, $data)
        {
            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => json_encode($data),
                CURLOPT_HTTPHEADER => [
                    "Content-Type: application/json"
                ],
            ]);
            $response = curl_exec($curl);
            curl_close($curl);
            return $response;
        }

        $tanggalMasuk = $tanggal_masuk;
        list($tanggal, $waktu) = explode(' ', $tanggalMasuk); // Memisahkan berdasarkan spasi menjadi array [tanggal, waktu]

        // URL Endpoint API dari SheetDB
        $sheetdb_api_url = $sheet_data['BONUS'];

        // Mengatur data untuk dikirim
        $data = [
            "USERNAME" => $username,
            "DEPO" => $total_bonus,
            "JAM" => $waktu,
            "TANGGAL" => $tanggal,
            "CS" => $proses_oleh,
            "DEPOSIT-BONUS" => $note,
            "$note" => $total_bonus,
        ];

        // Melakukan request cURL
        $response = performCurlRequest($sheetdb_api_url, $data);

        $sql = "UPDATE google_sheet SET jumlah_data = jumlah_data + 1 WHERE nama = 'BONUS' AND status = 'Aktif'";
        mysqli_query($koneksi, $sql);


        // Update koin di master_admin
        $updateMasterAdminQuery = "UPDATE master_admin SET coin = coin - '$nominal'";
        // Cek jika username yang diproses bukan admin
        if ($row['username'] !== 'admin') {
            $updateMasterAdminQuery .= " WHERE id = 1";
        } else {
            $updateMasterAdminQuery .= " WHERE username = 'admin'";
        }

        if (mysqli_query($koneksi, $updateMasterAdminQuery)) {
            echo "Koin berhasil dikurangi dari nominal yang sudah diproses di database master_admin";

            // Update koin di tabel member
            $updateMemberQuery = "UPDATE member SET coin = coin + '$nominal' WHERE username = '$username'";
            if (mysqli_query($koneksi, $updateMemberQuery)) {
                echo "Koin berhasil diperbarui di database member";
            } else {
                echo "Error saat memperbarui koin di database member: " . mysqli_error($koneksi);
            }
        } else {
            echo "Error saat memperbarui koin di database master_admin: " . mysqli_error($koneksi);
        }
    } else {
        echo "Error saat memasukkan data ke dalam database rebet_history: " . mysqli_error($koneksi);
    }
}

// Keluaran untuk memberi tahu klien bahwa data telah berhasil diproses
echo "Data berhasil diproses!";
