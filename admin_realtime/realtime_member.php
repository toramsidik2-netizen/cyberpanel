<?php
include("../fungsi/koneksi.php");

$query = "SELECT * FROM member";
$result = mysqli_query($koneksi, $query);

$data = array();
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Ubah kolom coin menjadi integer jika ada
        if (isset($row['coin'])) {
            $row['coin'] = (int)$row['coin'];
        }
        $data[] = $row;
    }
}

mysqli_close($koneksi);

header('Content-Type: application/json');
echo json_encode($data);
