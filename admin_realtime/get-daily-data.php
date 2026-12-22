<?php
include "../fungsi/koneksi.php";

date_default_timezone_set('Asia/Jakarta');

$current_date = date("Y-m-d");
$seven_days_ago = date("Y-m-d", strtotime("-6 days", strtotime($current_date)));

$deposit_data = [];
$withdraw_data = [];

for ($i = 6; $i >= 0; $i--) {
    $tanggal = date("Y-m-d", strtotime("-$i days"));
    $deposit_data[$tanggal] = ['proses' => ['nominal' => 0, 'count' => 0], 'tolak' => ['nominal' => 0, 'count' => 0]];
    $withdraw_data[$tanggal] = ['proses' => ['nominal' => 0, 'count' => 0], 'tolak' => ['nominal' => 0, 'count' => 0]];
}

$sql_deposit = "
    SELECT DATE(tanggal_update) AS tanggal, status, SUM(nominal) AS total_nominal, COUNT(*) AS total_count
    FROM dp_history
    WHERE status IN ('proses', 'tolak')
    AND DATE(tanggal_update) BETWEEN '$seven_days_ago' AND '$current_date'
    GROUP BY tanggal, status
    ORDER BY tanggal ASC
";

$sql_withdraw = "
    SELECT DATE(tanggal_update) AS tanggal, status, SUM(nominal) AS total_nominal, COUNT(*) AS total_count
    FROM wd_history
    WHERE status IN ('proses', 'tolak')
    AND DATE(tanggal_update) BETWEEN '$seven_days_ago' AND '$current_date'
    GROUP BY tanggal, status
    ORDER BY tanggal ASC
";

$result_deposit = $koneksi->query($sql_deposit);
$result_withdraw = $koneksi->query($sql_withdraw);

if (!$result_deposit || !$result_withdraw) {
    http_response_code(500);
    echo json_encode(['error' => 'Query error']);
    exit;
}

while ($row = $result_deposit->fetch_assoc()) {
    $tanggal = $row['tanggal'];
    $status = strtolower($row['status']);
    $deposit_data[$tanggal][$status] = [
        'nominal' => (int)$row['total_nominal'],
        'count' => (int)$row['total_count'],
    ];
}

while ($row = $result_withdraw->fetch_assoc()) {
    $tanggal = $row['tanggal'];
    $status = strtolower($row['status']);
    $withdraw_data[$tanggal][$status] = [
        'nominal' => (int)$row['total_nominal'],
        'count' => (int)$row['total_count'],
    ];
}

header('Content-Type: application/json');
echo json_encode([
    'deposit' => $deposit_data,
    'withdraw' => $withdraw_data
]);

$koneksi->close();
