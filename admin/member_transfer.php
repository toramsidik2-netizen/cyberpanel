<?php
session_start();
include("../fungsi/koneksi.php");
date_default_timezone_set('Asia/Jakarta');

function formatRupiah($nominal)
{
    return "Rp " . number_format($nominal, 0, ',', '.');
}

$current_date = date("Y-m-d H:i:s");

if (isset($_GET['username']) && isset($_GET['strDate']) && isset($_GET['endDate'])) {
    $username = $_GET['username'];
    $strDate = $_GET['strDate'];
    $endDate = $_GET['endDate'];

    $strDateFormatted = date("Y-m-d H:i:s", strtotime($strDate));
    $endDateFormatted = date("Y-m-d H:i:s", strtotime($endDate));

    $query_member_transfer = "";
    $query_dp_history = "";
    $query_wd_history = "";
    $query_rebet_history = "";

    if (!empty($username)) {
        $query_member_transfer = "SELECT * FROM member_transfer WHERE Username = '$username' AND tanggal_masuk BETWEEN '$strDateFormatted' AND '$endDateFormatted' ORDER BY tanggal_masuk DESC";
        $query_rebet_history = "SELECT * FROM rebet_history WHERE username = '$username' AND tanggal_masuk BETWEEN '$strDateFormatted' AND '$endDateFormatted' ORDER BY tanggal_masuk DESC";
    } else {
        $query_member_transfer = "SELECT * FROM member_transfer WHERE tanggal_masuk BETWEEN '$strDateFormatted' AND '$endDateFormatted' ORDER BY tanggal_masuk DESC";
        $query_rebet_history = "SELECT * FROM rebet_history WHERE tanggal_masuk BETWEEN '$strDateFormatted' AND '$endDateFormatted' ORDER BY tanggal_masuk DESC";
    }

    $query_dp_history = "SELECT * FROM dp_history WHERE tanggal_update BETWEEN '$strDateFormatted' AND '$endDateFormatted' ORDER BY tanggal_update DESC";
    $query_wd_history = "SELECT * FROM wd_history WHERE tanggal_update BETWEEN '$strDateFormatted' AND '$endDateFormatted' ORDER BY tanggal_update DESC";

    $result_member_transfer = $koneksi->query($query_member_transfer);
    $result_dp_history = $koneksi->query($query_dp_history);
    $result_wd_history = $koneksi->query($query_wd_history);
    $result_rebet_history = $koneksi->query($query_rebet_history);

    $all_results = [];

    if ($result_member_transfer && $result_member_transfer->num_rows > 0) {
        while ($row = $result_member_transfer->fetch_assoc()) {
            $row['type'] = 'transfer';
            $all_results[] = $row;
        }
    }
    if ($result_dp_history && $result_dp_history->num_rows > 0) {
        while ($row = $result_dp_history->fetch_assoc()) {
            $row['type'] = 'deposit';
            $all_results[] = $row;
        }
    }
    if ($result_wd_history && $result_wd_history->num_rows > 0) {
        while ($row = $result_wd_history->fetch_assoc()) {
            $row['type'] = 'withdrawal';
            $all_results[] = $row;
        }
    }
    if ($result_rebet_history && $result_rebet_history->num_rows > 0) {
        while ($row = $result_rebet_history->fetch_assoc()) {
            $row['type'] = 'rebet';
            $all_results[] = $row;
        }
    }

    // Urutkan berdasarkan tanggal
    usort($all_results, function ($a, $b) {
        $dateA = $a['type'] == 'transfer' || $a['type'] == 'rebet' ? $a['tanggal_masuk'] : $a['tanggal_update'];
        $dateB = $b['type'] == 'transfer' || $b['type'] == 'rebet' ? $b['tanggal_masuk'] : $b['tanggal_update'];
        // return strtotime($dateB)-strtotime($dateA);
        return strtotime($dateA) - strtotime($dateB);
    });
}
?>

<?php $pageTitle = 'Cyber Panel | Member Audit'; ?>
<?php include("header.php"); ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f4f6f9;
        color: #333;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 25px;
        padding: 10px 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        font-size: 13px;
        margin: 5px 5px 5px 0;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
    }

    .btn-danger {
        background: #dc3545;
        color: #fff;
    }

    .btn-danger:hover {
        background: #c82333;
    }

    .form-control {
        border-radius: 20px;
        border: 1px solid #ccc;
        padding: 8px 12px;
        transition: all 0.3s ease;
        font-size: 13px;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 8px rgba(102, 126, 234, 0.2);
    }

    .table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .table th,
    .table td {
        text-align: center;
        padding: 10px 8px;
        font-size: 13px;
    }

    .table thead {
        background: linear-gradient(90deg, #667eea, #764ba2);
        color: #fff;
        font-weight: bold;
        position: sticky;
        top: 0;
        z-index: 2;
    }

    .table tbody tr:nth-child(even) {
        background: #f7f7f7;
    }

    .table tbody tr:hover {
        background: rgba(102, 126, 234, 0.1);
        transform: scale(1.01);
        transition: all 0.2s ease;
    }

    .status-deposit {
        color: #28a745;
        font-weight: bold;
    }

    .status-withdraw {
        color: #dc3545;
        font-weight: bold;
    }

    .status-manual {
        color: #007bff;
        font-weight: bold;
    }

    .status-rebet {
        color: purple;
        font-weight: bold;
    }

    .nominal-in {
        color: #28a745;
        font-weight: bold;
    }

    .nominal-out {
        color: #dc3545;
        font-weight: bold;
    }

    @media(max-width:768px) {
        .btn-group {
            flex-wrap: wrap;
            gap: 10px;
        }

        .form-control,
        .btn {
            width: 100%;
        }

        table {
            font-size: 12px;
        }
    }
</style>

<div class="row pb-2" style="padding-top:80px;">
    <div class="col-sm-12">
        <h4 class="page-title">Report Member Transfer</h4>
    </div>
</div>

<div class="btn-group" style="margin-bottom:15px;">
    <input type="text" class="form-control" id="username" placeholder="Username">
    <input type="datetime-local" class="form-control" id="strDate">
    <input type="datetime-local" class="form-control" id="endDate">
    <button class="btn btn-primary" id="searchButton">Search</button>
</div>

<div class="table-responsive">
    <table id="dataList" class="table table-hover table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>No Tiket <br> Tanggal Transfer</th>
                <th>Username</th>
                <th>Description / Info Bonus</th>
                <th>Nominal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($all_results)) {
                $no = 1;
                foreach ($all_results as $row) {
                    $jenisForm = isset($row['jenis_form']) ? strtoupper($row['jenis_form']) : '';
                    $status_transfer_depowd = isset($row['status']) ? strtoupper($row['status']) : '';
                    $typeTransfer = isset($row['typeTransfer']) ? $row['typeTransfer'] : '';

                    $jenisFormColor = '';
                    if ($jenisForm == 'DEPOSIT') $jenisFormColor = 'status-deposit';
                    elseif ($jenisForm == 'WITHDRAW') $jenisFormColor = 'status-withdraw';
                    elseif ($jenisForm == 'MANUAL_DEPOSIT' || $jenisForm == 'MANUAL_WITHDRAW') $jenisFormColor = 'status-manual';
                    if ($row['type'] == 'rebet') $jenisFormColor = 'status-rebet';

                    // Tentukan warna nominal
                    $nominalClass = '';
                    if ($row['type'] == 'transfer') $nominalClass = ($typeTransfer == '0') ? 'nominal-in' : 'nominal-out';
                    elseif ($row['type'] == 'deposit') $nominalClass = 'nominal-in';
                    elseif ($row['type'] == 'withdrawal') $nominalClass = 'nominal-out';
                    elseif ($row['type'] == 'rebet') $nominalClass = 'nominal-in';

                    if ($row['type'] == 'transfer') {
                        $transferText = ($typeTransfer == '0') ? "Transfer In - " : "Transfer Out - ";
                        $provider_code = $row['provider_code'];
                        $query_provider = "SELECT nama FROM provider_code WHERE code='$provider_code' OR product_code='$provider_code'";
                        $result_provider = $koneksi->query($query_provider);
                        $providerText = ($result_provider && $result_provider->num_rows > 0) ? $result_provider->fetch_assoc()['nama'] : 'Unknown Provider';
                        $transferText .= $providerText;

                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . $row['referenceId'] . "<br>" . $row['tanggal_masuk'] . "</td>";
                        echo "<td>" . $row['username'] . "</td>";
                        echo "<td>" . $transferText . "</td>";
                        echo "<td class='$nominalClass'>" . formatRupiah($row['saldo']) . "</td>";
                        echo "<td>Sukses</td>";
                        echo "</tr>";
                    } elseif ($row['type'] == 'deposit' || $row['type'] == 'withdrawal') {
                        $promotionTitle = !empty($row['promotiontitle']) ? "<br><span style='color:black;font-weight:bold;'>" . $row['promotiontitle'] . "</span>" : "";
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . $row['no_tiket'] . "<br>" . $row['tanggal_update'] . "</td>";
                        echo "<td>" . $row['username'] . "</td>";
                        echo "<td class='$jenisFormColor'>" . $jenisForm . " " . $promotionTitle . "</td>";
                        echo "<td class='$nominalClass'>" . formatRupiah($row['nominal']) . "</td>";
                        echo "<td class='$jenisFormColor'>" . $status_transfer_depowd . "</td>";
                        echo "</tr>";
                    } elseif ($row['type'] == 'rebet') {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td><br>" . $row['tanggal_masuk'] . "</td>";
                        echo "<td>" . $row['username'] . "</td>";
                        echo "<td class='$jenisFormColor'>" . $row['note'] . "<br>" . $row['periode_awal'] . " Sampai " . $row['periode_akhir'] . "</td>";
                        echo "<td class='$nominalClass'>" . formatRupiah($row['total_bonus']) . "</td>";
                        echo "<td>Sukses</td>";
                        echo "</tr>";
                    }
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>Tidak ada data yang ditemukan</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        function getJakartaDateTime() {
            const now = new Date();
            const jakartaTime = new Date(now.toLocaleString("en-US", {
                timeZone: "Asia/Jakarta"
            }));
            const y = jakartaTime.getFullYear();
            const m = String(jakartaTime.getMonth() + 1).padStart(2, '0');
            const d = String(jakartaTime.getDate()).padStart(2, '0');
            const h = String(jakartaTime.getHours()).padStart(2, '0');
            const min = String(jakartaTime.getMinutes()).padStart(2, '0');
            return `${y}-${m}-${d}T${h}:${min}`;
        }
        document.getElementById("strDate").value = getJakartaDateTime();
        document.getElementById("endDate").value = getJakartaDateTime();
        flatpickr("#strDate", {
            enableTime: true,
            dateFormat: "Y-m-d H:i"
        });
        flatpickr("#endDate", {
            enableTime: true,
            dateFormat: "Y-m-d H:i"
        });

        document.getElementById('searchButton').addEventListener('click', function() {
            const username = document.getElementById('username').value.trim();
            const strDate = document.getElementById('strDate').value;
            const endDate = document.getElementById('endDate').value;
            const newUrl = window.location.origin + window.location.pathname + '?username=' + encodeURIComponent(username) + '&strDate=' + encodeURIComponent(strDate) + '&endDate=' + encodeURIComponent(endDate);
            window.location.href = newUrl;
        });
    });
</script>

<?php include("footer.php"); ?>