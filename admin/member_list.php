<?php
session_start();
include("../fungsi/koneksi.php");
date_default_timezone_set('Asia/Jakarta');
$current_date = date("Y-m-d");

function formatRupiah($nominal)
{
    return "Rp " . number_format($nominal, 0, ',', '.');
}

function addHyphens($str)
{
    if (strlen($str) === 10) $str = substr($str, 0, 3) . "-" . substr($str, 3, 3) . "-" . substr($str, 6);
    else if (strlen($str) === 15) $str = substr($str, 0, 3) . "-" . substr($str, 3, 4) . "-" . substr($str, 7, 4) . "-" . substr($str, 11);
    else if (strlen($str) === 13) $str = substr($str, 0, 3) . "-" . substr($str, 3, 3) . "-" . substr($str, 6, 3) . "-" . substr($str, 9);
    else if (strlen($str) === 12) $str = substr($str, 0, 4) . "-" . substr($str, 4, 4) . "-" . substr($str, 8, 4);
    else if (strlen($str) > 15) $str = substr($str, 0, 3) . "-" . substr($str, 3, 4) . "-" . substr($str, 7, 4) . "-" . substr($str, 11, 4) . "-" . substr($str, 15);
    else if (strlen($str) > 13) $str = substr($str, 0, 3) . "-" . substr($str, 3, 3) . "-" . substr($str, 6, 3) . "-" . substr($str, 9, 4) . "-" . substr($str, 13);
    else if (strlen($str) > 12) $str = substr($str, 0, 4) . "-" . substr($str, 4, 4) . "-" . substr($str, 8, 4) . "-" . substr($str, 12);
    else if (strlen($str) > 10) $str = substr($str, 0, 3) . "-" . substr($str, 3, 3) . "-" . substr($str, 6, 4) . "-" . substr($str, 10);
    return $str;
}
?>

<?php $pageTitle = 'Cyber Panel | Member Listing'; ?>
<?php include("header.php") ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<style>
    .table-responsive {
        overflow-x: auto;
    }

    .table {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .table th,
    .table td {
        text-align: center;
        vertical-align: middle;
        padding: 12px;
        font-size: 14px;
        word-wrap: break-word;
        white-space: nowrap;
    }

    .table th {
        background-color: #4f46e5;
        color: white;
        font-weight: 600;
    }

    .table tbody tr:hover {
        background-color: #f3f4f6;
        transition: 0.3s;
    }

    /* Buttons */
    .btn {
        font-weight: 600;
        padding: 8px 20px;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 25px;
        padding: 10px 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    .btn-info {
        background: linear-gradient(135deg, #06b6d4, #14b8a6);
        color: #fff;
        border: none;
        border-radius: 25px;
    }

    .btn-danger {
        background: linear-gradient(135deg, #ef4444, #f87171);
        color: #fff;
        border: none;
        border-radius: 25px;
    }

    /* Modal */
    .modal-content {
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        padding: 20px;
    }

    .modal-header {
        border-bottom: none;
        font-size: 18px;
        font-weight: 700;
        color: #4f46e5;
    }

    .modal-footer {
        border-top: none;
        justify-content: flex-end;
    }

    /* Status Badge */
    .status-akun {
        padding: 4px 10px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 12px;
        display: inline-block;
    }

    .text-success {
        background-color: #d1fae5;
        color: #065f46;
    }

    .text-primary {
        background-color: #dbeafe;
        color: #1e3a8a;
    }

    .text-danger {
        background-color: #fee2e2;
        color: #991b1b;
    }

    /* Avatar */
    .avatar {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        margin-right: 8px;
        vertical-align: middle;
    }

    /* High Coin */
    .high-saldo {
        font-weight: 700;
        color: #16a34a;
    }
</style>

<div class="container-fluid" style="padding-top: 80px;">
    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="page-title">Player List</h4>
        </div>
    </div>

    <!-- Search Filters -->
    <div class="card mb-4 p-3 shadow-sm rounded">
        <div class="row g-3">
            <div class="col-md-3"><input type="text" class="form-control" id="username" placeholder="Username"></div>
            <div class="col-md-3"><input type="text" class="form-control" id="fullName" placeholder="Full Name"></div>
            <div class="col-md-3"><input type="text" class="form-control" id="noRekening" placeholder="No Rekening"></div>
            <div class="col-md-3"><button type="button" id="searchButton" class="btn btn-primary w-100">Search</button></div>
        </div>
    </div>

    <!-- Member Table -->
    <div class="table-responsive shadow-sm rounded">
        <table id="dataList" class="table table-hover table-bordered display">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Registration</th>
                    <th>Member Level</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Contact Detail</th>
                    <th>Referral</th>
                    <th>Referral Used</th>
                    <th>Total Saldo</th>
                    <th>Last Deposit</th>
                    <th>Last Login</th>
                    <th>Status Akun</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="dataMemberList"></tbody>
        </table>
    </div>
</div>

</section>

<!-- Edit Modal -->
<div id="editMemberModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Member</h5>
            </div>
            <div class="modal-body">
                <form id="editMemberForm">
                    <div class="row g-3">
                        <div class="col-md-6"><label>Username</label><input type="text" class="form-control" id="modalUsername" style="background-color: #b8b8b8;" readonly></div>
                        <div class="col-md-6"><label>Full Name</label><input type="text" class="form-control" id="modalFullName"></div>
                        <div class="col-md-6"><label>Email</label><input type="email" class="form-control" id="modalEmail" readonly></div>
                        <div class="col-md-6"><label>No Phone</label><input type="text" class="form-control" id="noPhone" readonly></div>
                        <div class="col-md-6"><label>Bank</label><input type="text" class="form-control" id="bankMember"></div>
                        <div class="col-md-6"><label>No Rekening</label><input type="text" class="form-control" id="modalNoRekening"></div>
                        <div class="col-md-6"><label>Password</label><input type="text" class="form-control" id="password"></div>
                        <div class="col-md-6"><label>Status Akun</label>
                            <select class="form-control" id="statusAkun">
                                <option class="text-success" value="Aktif">Aktif</option>
                                <option class="text-primary" value="Lock">Lock</option>
                                <option class="text-danger" value="Tidak Aktif">Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="col-12"><label>Detail Info</label><textarea class="form-control" id="detailInfo" rows="4"></textarea></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-primary" id="saveChanges">Save Changes</button></div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        let table = $('#dataList').DataTable({
            responsive: true,
            paging: true,
            ordering: true,
            info: true,
            columnDefs: [{
                orderable: false,
                targets: 12
            }]
        });

        // Perbaikan pada formatRupiah untuk pengecekan null
        function formatRupiah(angka) {
            if (angka == null || isNaN(angka)) return '-'; // Cek null dan bukan angka
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function loadMembers() {
            let usernameFilter = $('#username').val().trim().toLowerCase();
            let fullNameFilter = $('#fullName').val().trim().toLowerCase();
            let noRekeningFilter = $('#noRekening').val().trim();

            $.ajax({
                url: '../admin_realtime/realtime_member.php',
                dataType: 'json',
                success: function(memberData) {

                    // Ambil deposit history
                    $.ajax({
                        url: '../admin_realtime/get_dp_history.php',
                        dataType: 'json',
                        success: function(depositData) {
                            let lastDepositMap = {};
                            depositData.forEach(d => {
                                if (d.status.includes("proses") && d.username) {
                                    if (!lastDepositMap[d.username] || new Date(d.tanggal_update) > new Date(lastDepositMap[d.username].tanggal_update)) {
                                        lastDepositMap[d.username] = d;
                                    }
                                }
                            });

                            // Ambil login history
                            $.ajax({
                                url: '../admin_realtime/realtime_member_login.php',
                                dataType: 'json',
                                success: function(loginData) {
                                    let lastLoginMap = {};
                                    loginData.forEach(l => {
                                        if (l.username) {
                                            if (!lastLoginMap[l.username] || new Date(l.tanggal_masuk) > new Date(lastLoginMap[l.username].tanggal_masuk)) {
                                                lastLoginMap[l.username] = l;
                                            }
                                        }
                                    });

                                    // Filter member sesuai input
                                    let filteredData = (usernameFilter || fullNameFilter || noRekeningFilter) ? 
                                        memberData.filter(m =>
                                            (!usernameFilter || m.username.toLowerCase().includes(usernameFilter)) &&
                                            (!fullNameFilter || m.nama_bank.toLowerCase().includes(fullNameFilter)) &&
                                            (!noRekeningFilter || m.norek.includes(noRekeningFilter))
                                        ) : memberData;

                                    table.clear();

                                    if (filteredData.length === 0) {
                                        table.row.add(['-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-']).draw();
                                    } else {
                                        filteredData.forEach((item, index) => {
                                            let avatar = `<img src="${item.avatar || 'assets/img/default-avatar.png'}" class="avatar">`;
                                            let levelIcon = '';
                                            switch (item.status_player) {
                                                case 'New Member':
                                                    levelIcon = '<img src="assets/img/user-status/New Player.svg" width="25">';
                                                    break;
                                                case 'Silver':
                                                    levelIcon = '<img src="assets/img/user-status/Silver.svg" width="25">';
                                                    break;
                                                case 'Gold':
                                                    levelIcon = '<img src="assets/img/user-status/Gold.svg" width="25">';
                                                    break;
                                                case 'Platinum':
                                                    levelIcon = '<img src="assets/img/user-status/Platinum.svg" width="25">';
                                                    break;
                                            }

                                            let saldoClass = item.coin > 1000000 ? 'high-saldo' : '';
                                            let statusBadge = item.status_akun === 'Aktif' ? 
                                                '<span class="status-akun text-success">Aktif</span>' :
                                                item.status_akun === 'Lock' ? 
                                                '<span class="status-akun text-primary">Lock</span>' : 
                                                '<span class="status-akun text-danger">Tidak Aktif</span>';

                                            let lastDepositEntry = lastDepositMap[item.username] || {}; // Pastikan objek selalu ada
                                            let lastDeposit = lastDepositEntry.tanggal_update ? lastDepositEntry.tanggal_update + '<br>Rp ' + formatRupiah(lastDepositEntry.nominal) : '-';

                                            let lastLoginEntry = lastLoginMap[item.username] || {}; // Pastikan objek selalu ada
                                            let lastLogin = lastLoginEntry.member_ip ? lastLoginEntry.member_ip + '<br>' + lastLoginEntry.tanggal_masuk : '-';

                                            let actionBtn = `<div class="btn-group-member d-flex justify-content-center" role="group">
                                                <button class="btn btn-info btn-view" data-id="${item.id}"><i class="fas fa-eye"></i></button>
                                                <button class="btn btn-primary btn-edit" data-id="${item.id}"><i class="fas fa-edit"></i></button>
                                            </div>`;

                                            table.row.add([
                                                index + 1,
                                                item.tanggal_daftar,
                                                levelIcon + ' ' + item.status_player,
                                                avatar + ' ' + item.username,
                                                item.nama_bank,
                                                `<i class="far fa-envelope"></i>: ${item.email}<br><i class="fas fa-phone-alt"></i>: ${item.nomor_ponsel}`,
                                                item.referral_player,
                                                item.referral_use,
                                                `<span class="${saldoClass}">${formatRupiah(item.coin)}</span>`,
                                                lastDeposit,
                                                lastLogin,
                                                statusBadge,
                                                actionBtn
                                            ]).draw();
                                        });
                                    }

                                    // Tombol view (buka detail member)
                                    $('.btn-view').off().on('click', function() {
                                        let id = $(this).data('id');
                                        let user = filteredData.find(x => x.id == id);
                                        if (user) window.open(`/admin/Member-Detail?username=${user.username}`, '_blank');
                                    });

                                    // Tombol edit (edit data member)
                                    $('.btn-edit').off().on('click', function() {
                                        let id = $(this).data('id');
                                        let user = filteredData.find(x => x.id == id);
                                        if (user) {
                                            $('#modalUsername').val(user.username);
                                            $('#modalFullName').val(user.nama_bank);
                                            $('#modalEmail').val(user.email);
                                            $('#noPhone').val(user.nomor_ponsel);
                                            $('#modalNoRekening').val(user.norek);
                                            $('#bankMember').val(user.bank);
                                            $('#statusAkun').val(user.status_akun);
                                            $('#detailInfo').val(user.note_info);
                                            $('#editMemberModal').modal('show');
                                        }
                                    });

                                },
                                error: function() {
                                    console.error("Error fetching login data");
                                }
                            });

                        },
                        error: function() {
                            console.error("Error fetching deposit data");
                        }
                    });

                },
                error: function() {
                    console.error("Error fetching member data");
                }
            });
        }

        // Tombol search
        $('#searchButton').click(function() {
            loadMembers();
        });

        // Simpan perubahan setelah edit
        $('#saveChanges').click(function() {
            let updatedData = {
                username: $('#modalUsername').val(),
                fullName: $('#modalFullName').val(),
                bankMember: $('#bankMember').val(),
                email: $('#modalEmail').val(),
                noRekening: $('#modalNoRekening').val(),
                password: $('#password').val().trim() || null,
                statusAkun: $('#statusAkun').val(),
                detailInfo: $('#detailInfo').val()
            };
            if (!updatedData.password) delete updatedData.password;

            $.post('../admin_realtime/update_member.php', updatedData, function(response) {
                let data = JSON.parse(response);
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: data.message,
                        timer: 1500,
                        position: 'center',
                        showConfirmButton: false
                    });
                    $('#editMemberModal').modal('hide');
                    loadMembers();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message,
                        timer: 1500,
                        position: 'center',
                        showConfirmButton: false
                    });
                }
            });
        });
    });
</script>
