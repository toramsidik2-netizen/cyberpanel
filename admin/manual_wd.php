<?php
session_start();
include("../fungsi/koneksi.php");
?>
<?php $pageTitle = 'Cyber Panel | Manual Withdraw'; ?>
<?php include("header.php") ?>

<!-- Bootstrap & Toastr -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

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
    }

    input[readonly] {
        background-color: #e9ecef !important;
    }

    /* Tombol custom */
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
</style>

<div class="container " style="padding-top: 60px;">

    <!-- Header / Breadcrumb -->
    <div class="row mb-4">
        <div class="col-sm-8">
            <h4 class="page-title mb-1">Form Withdraw</h4>
            <ol class="breadcrumb p-0 m-0" style="background: none;">
                <li class="breadcrumb-item"><i class="bi bi-wallet2"></i> Manual Withdraw</li>
            </ol>
        </div>
    </div>

    <!-- Form Withdraw Card -->
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card p-4">
                <form id="formWithdraw">
                    <!-- Username -->
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Username</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" id="usernameInput" name="usernameInput" placeholder="Username..." required>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-custom w-100" onclick="search()">
                                <i class="bi bi-search me-1"></i> Search
                            </button>
                        </div>
                    </div>

                    <!-- Saldo Utama -->
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Saldo Utama</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="saldoUtama" name="saldoUtama" readonly>
                        </div>
                    </div>

                    <!-- Bank -->
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Bank</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="bank" name="userBank" readonly>
                        </div>
                    </div>

                    <!-- Nama Bank -->
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama Bank</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="namaBank" name="userNamaBank" readonly>
                        </div>
                    </div>

                    <!-- Norek -->
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Norek</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="norek" name="userNorek" readonly>
                        </div>
                    </div>

                    <!-- Tujuan -->
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Tujuan</label>
                        <div class="col-sm-9">
                            <select id="TransferTo" name="TransferTo" class="form-select">
                                <option value="-">-</option>
                                <?php
                                foreach ($bankOptions as $bank => $data) {
                                    $adminBank = $data["admin_bank"];
                                    $adminNamaBank = $data["admin_namabank"];
                                    $adminNorek = $data["admin_norek"];
                                    echo "<option value=\"$adminBank\">$adminBank [$adminNamaBank - $adminNorek]</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- Nominal -->
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nominal</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control" id="nominalInput" name="nominalInput" placeholder="Masukan Nominal..." required>
                        </div>
                    </div>

                    <!-- Note Admin -->
                    <div class="mb-4 row">
                        <label class="col-sm-3 col-form-label">Note Admin</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="noteAdmin" name="noteAdmin" placeholder="Masukan Note...">
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="text-end">
                        <button type="submit" class="btn btn-custom">
                            <i class="bi bi-send-fill me-1"></i> Kirim
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    function search() {
        var username = document.getElementById("usernameInput").value;
        if (username) {
            fetch('../admin_realtime/realtime_member.php')
                .then(response => response.json())
                .then(data => {
                    var filteredData = data.filter(item => item.username === username);
                    if (filteredData.length > 0) {
                        var user = filteredData[0];
                        document.getElementById("namaBank").value = user.nama_bank;
                        document.getElementById("bank").value = user.bank;
                        document.getElementById("saldoUtama").value = formatRupiah(user.coin);
                        document.getElementById("norek").value = formatNomorRekening(user.norek);
                    } else {
                        clearFields();
                        toastr.error("Username Tidak Ada.");
                    }
                }).catch(error => console.error(error));
        } else {
            clearFields();
            toastr.error("Username Tidak Ada.");
        }
    }

    function clearFields() {
        document.getElementById("namaBank").value = "";
        document.getElementById("bank").value = "";
        document.getElementById("saldoUtama").value = "";
        document.getElementById("norek").value = "";
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('formWithdraw').addEventListener('submit', function(event) {
            event.preventDefault();
            var form = this;
            var formData = new FormData(form);
            fetch('../admin_realtime/proses_manual_wd.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    if (!response.ok) throw new Error('Terjadi kesalahan saat mengirim data.');
                    return response.text();
                })
                .then(data => {
                    toastr.success('Berhasil Mengambil Saldo.');
                    form.reset();
                })
                .catch(error => toastr.error(error.message));
        });
    });

    function formatNomorRekening(nomor) {
        if (nomor.length === 10) return nomor.substr(0, 3) + '-' + nomor.substr(3, 3) + '-' + nomor.substr(6);
        if (nomor.length >= 15) return nomor.substr(0, 3) + '-' + nomor.substr(3, 4) + '-' + nomor.substr(7, 4) + '-' + nomor.substr(11);
        if (nomor.length >= 10) return nomor.substr(0, 3) + '-' + nomor.substr(3, 3) + '-' + nomor.substr(6, 4) + '-' + nomor.substr(10);
        return nomor;
    }

    function formatRupiah(nominal) {
        var rev = nominal.toString().split('').reverse().join('');
        var rupiah = '';
        for (var i = 0; i < rev.length; i++)
            if (i % 3 === 0) rupiah += rev.substr(i, 3) + '.';
        return 'Rp ' + rupiah.split('', rupiah.length - 1).reverse().join('');
    }
</script>

<?php include("footer.php"); ?>