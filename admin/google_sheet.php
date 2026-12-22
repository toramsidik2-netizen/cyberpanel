<?php
session_start();
include("../fungsi/koneksi.php");

// Proses POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    date_default_timezone_set('Asia/Jakarta');
    $tanggal_update = date('Y-m-d H:i:s');

    foreach ($_POST['nama'] as $index => $nama) {
        $api = $_POST['api'][$index];
        $webUrlSheet = $_POST['weburlsheet'][$index];
        $status = $_POST['status'][$index];
        $id = $_POST['id'][$index];
        $jumlah_data = $_POST['jumlah_data'][$index];

        $sql = "UPDATE google_sheet SET nama=?, api=?, webUrlSheet=?, status=?, tanggal_update=?, jumlah_data=? WHERE id=?";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("ssssssi", $nama, $api, $webUrlSheet, $status, $tanggal_update, $jumlah_data, $id);
        $stmt->execute();
        $stmt->close();
    }

    $pesan = 'Google Sheet Berhasil Di Perbaharui.';
    $koneksi->close();
}
?>

<?php $pageTitle = 'Cyber Panel | Google Sheet Manage'; ?>
<?php include("header.php"); ?>

<style>
    body {
        background-color: #f5f6fa;
    }

    .page-title {
        font-weight: 700;
        color: #4a4a4a;
    }

    .card {
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .card-header-custom {
        background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 700;
        font-size: 14px;
        text-align: center;
        border-radius: 15px 15px 0 0;
        padding: 10px 0;
    }

    .defaultInput,
    select {
        border-radius: 8px;
        border: 1px solid #ccc;
        padding: 6px;
        width: 100%;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .btn-custom {
        background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 25px;
        padding: 10px 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 120px;
        height: 45px;
        color: white;
        text-decoration: none;
        margin-right: 5px;
    }

    .btn-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    th,
    td {
        white-space: nowrap;
    }
</style>

<div class="container" style="padding-top: 60px;">
    <!-- Breadcrumb -->
    <div class="row mb-4">
        <div class="col-sm-8">
            <h4 class="page-title mb-1">Google Sheet Management System</h4>
            <ol class="breadcrumb p-0 m-0" style="background: none;">
                <li class="breadcrumb-item"><i class="bi bi-table"></i> Google Sheet</li>
            </ol>
        </div>
    </div>

    <?php if (!empty($pesan)) : ?>
        <script>
            toastr.success('<?php echo $pesan; ?>');
        </script>
    <?php endif; ?>

    <!-- Google Sheet Card -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header card-header-custom">GOOGLE SHEET API</div>
                <div class="card-body table-responsive">
                    <form id="google_sheet" action="" method="post">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>JUMLAH DATA</th>
                                    <th>NAMA SHEET</th>
                                    <th>API</th>
                                    <th>WEB URL SHEET</th>
                                    <th>STATUS</th>
                                    <th>TANGGAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $queryGoogleSheet = mysqli_query($koneksi, "SELECT * FROM google_sheet");
                                $rowIndex = 0;
                                while ($row = mysqli_fetch_assoc($queryGoogleSheet)) {
                                    echo '<tr>';
                                    foreach ($row as $key => $value) {
                                        $uniqueId = strtolower($key) . '_' . $rowIndex;
                                        echo '<td>';
                                        if ($key == 'status') {
                                            echo '<select class="defaultInput" id="' . $uniqueId . '" name="' . strtolower($key) . '[' . $rowIndex . ']" disabled>';
                                            echo '<option value="Aktif"' . ($value == 'Aktif' ? ' selected' : '') . '>Aktif</option>';
                                            echo '<option value="Tidak Aktif"' . ($value == 'Tidak Aktif' ? ' selected' : '') . '>Tidak Aktif</option>';
                                            echo '</select>';
                                        } elseif ($key == 'id') {
                                            echo $value . '<input type="hidden" name="id[' . $rowIndex . ']" value="' . $value . '">';
                                        } else {
                                            echo '<input type="text" class="defaultInput" id="' . $uniqueId . '" name="' . strtolower($key) . '[' . $rowIndex . ']" value="' . $value . '" disabled>';
                                        }
                                        echo '</td>';
                                    }
                                    echo '</tr>';
                                    $rowIndex++;
                                }
                                ?>
                            </tbody>
                        </table>
                        <div class="text-end mt-3">
                            <button type="button" id="googlesheetedit" class="btn btn-custom"><i class="bi bi-pencil-fill me-1"></i> Edit</button>
                            <button type="submit" id="googlesheetsave" class="btn btn-custom" hidden><i class="bi bi-save-fill me-1"></i> Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script>
    $("#googlesheetedit").click(function() {
        $(this).attr("hidden", true);
        $("#googlesheetsave").removeAttr("hidden");
        $("#google_sheet input, #google_sheet select").prop("disabled", false);
    });
</script>

<?php include("footer.php"); ?>