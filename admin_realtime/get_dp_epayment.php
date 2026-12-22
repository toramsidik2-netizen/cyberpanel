<?php
include("../fungsi/koneksi.php");

// Get the selected banks from the POST request
$selectedBanks = isset($_POST['selectedBanks']) ? explode(',', $_POST['selectedBanks']) : [];

// Sanitize input
$selectedBanks = array_map(function ($bank) {
    return mysqli_real_escape_string($GLOBALS['koneksi'], $bank);
}, $selectedBanks);

// Ambil semua bank dan image dari bank_list
$bankImages = [];
$sqlBankList = "SELECT admin_bank, image FROM bank_list";
$resultBankList = $koneksi->query($sqlBankList);
if ($resultBankList->num_rows > 0) {
    while ($bankRow = $resultBankList->fetch_assoc()) {
        $bankImages[$bankRow['admin_bank']] = $bankRow['image'];
    }
}

// Build SQL query based on selected banks
$sql = "SELECT * FROM panelformqris";
if (!empty($selectedBanks)) {
    $banksList = "'" . implode("','", $selectedBanks) . "'";
    $sql .= " WHERE tujuan_admin_bank IN ($banksList)";
}

$result = $koneksi->query($sql);

function formatRupiah($nominal)
{
    return number_format($nominal, 0, ',', '.');
}

function addHyphens($str)
{
    if (strlen($str) === 10) {
        $str = substr($str, 0, 3) . "-" . substr($str, 3, 3) . "-" . substr($str, 6);
    }
    return $str;
}

if ($result->num_rows > 0) {
    $no = 1;
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td class='px-3 py-2'>" . $no++ . "</td>";
        echo "<td class='px-3 py-2'>" . $row['no_tiket'] . "<br>" . $row['unique_code'] . "</td>";
        echo "<td class='px-3 py-2'>" . $row['tanggal_masuk'] . "</td>";
        echo "<td class='px-3 py-2'>" . $row['username'] . "</td>";

        echo "<td class='px-3 py-2 text-center'>";
        $bank = $row['bank'];
        if (isset($bankImages[$bank])) {
            $imgSrc = htmlspecialchars($bankImages[$bank]);
            echo "<img src='$imgSrc' alt='$bank' style='max-height:30px; display:block; margin: 0 auto 5px auto;'>";
        }
        echo "<div class='font-semibold'>" . htmlspecialchars($row['nama_bank']) . "</div>";
        echo "<div class='text-sm text-gray-600'>[" . htmlspecialchars($row['norek']) . "]</div>";
        echo "</td>";

        // Kolom tujuan_admin_bank dengan gambar
        echo "<td class='px-3 py-2'>";
        $tujuanBank = $row['tujuan_admin_bank'];
        if (isset($bankImages[$tujuanBank])) {
            $imgSrc = htmlspecialchars($bankImages[$tujuanBank]);
            echo "<img src='$imgSrc' alt='$tujuanBank' style='max-height:30px; display:block; margin-bottom:5px;'>";
        }
        echo htmlspecialchars($tujuanBank);
        echo "</td>";

        echo "<td class='px-3 py-2'>" . htmlspecialchars($row['potongan']) . "</td>";
        echo "<td class='px-3 py-2'>" . formatRupiah($row['nominal']) . "</td>";
        echo "<td class='px-3 py-2'>" . htmlspecialchars($row['note']) . "</td>";
        echo "<td class='px-3 py-2'>" . htmlspecialchars($row['promotiontitle']) . "</td>";
        echo "<td class='px-3 py-2'>" . htmlspecialchars($row['promotiondp']) . "</td>";
        echo "<td class='px-3 py-2'><a class='btn btn-danger reject-btn' onclick='rejectTransaction(" . $row['id'] . ")'>Tolak</a></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='12'>No data available in table</td></tr>";
}

$koneksi->close();
