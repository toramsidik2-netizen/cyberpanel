<?php
session_start();
$pageTitle = 'Cyber Panel | Bank Listing';

include("header.php");        // ← letakkan di sini
include("../fungsi/koneksi.php");

?>
<style>

.toast-success {
    background-color: #28a745 !important;
    color: white !important;
}

  /* CSS untuk input pencarian */
  #searchBankName {
    border-radius: 25px;
    padding: 12px 25px;
    font-size: 1rem;
    border: 1px solid #ddd;
    background: #f8f9fa;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23667eea' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='8'%3E%3C/circle%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'%3E%3C/line%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: 15px center;
    padding-left: 45px;
    background-size: 20px;
  }

  #searchBankName:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
    background-color: white;
  }

  #searchBankName::placeholder {
    color: #6c757d;
    font-weight: 500;
  }

  /* Animasi untuk baris pencarian */
  tr:has(#searchBankName) {
    transition: all 0.3s ease;
  }

  tr:has(#searchBankName):hover {
    background-color: rgba(102, 126, 234, 0.03);
  }

  /* Efek glow saat fokus */
  tr:has(#searchBankName:focus) {
    box-shadow: 0 0 15px rgba(102, 126, 234, 0.1);
    position: relative;
    z-index: 1;
  }

  /* Label untuk input pencarian */
  tr:has(#searchBankName) th {
    color: #495057;
    font-size: 0.95rem;
    position: relative;
  }

  tr:has(#searchBankName) th::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 30px;
    height: 2px;
    background: linear-gradient(45deg, #667eea, #764ba2);
    border-radius: 2px;
  }

  /* Responsif untuk mobile */
  @media (max-width: 768px) {
    #searchBankName {
      padding: 10px 15px;
      padding-left: 40px;
      background-position: 12px center;
      font-size: 0.9rem;
    }

    tr:has(#searchBankName) th {
      font-size: 0.85rem;
    }
  }

  /* Efek transisi untuk seluruh tabel filter */
  .table-bordered {
    transition: all 0.3s ease;
  }

  /* Menambahkan sedikit efek hover pada seluruh baris filter */
  .table-bordered tr:hover {
    background-color: rgba(102, 126, 234, 0.02);
  }

  ion-icon {
    font-size: 36px;
  }

  body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    color: #333;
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

  .container,
  .card,
  .modal-content {
    background-color: #ffffffcc;
    border-radius: 15px;
    box-shadow: 0 15px 40px rgb(0 0 0 / 0.1);
    padding: 20px;
  }

  .page-title {
    font-weight: 700;
    font-size: 2rem;
    margin-bottom: 20px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
  }

  ol.breadcrumb {
    background: linear-gradient(45deg, #f093fb 0%, #f5576c 100%);
    border-radius: 10px;
    padding: 10px 15px;
    color: white;
  }

  .table-responsive.test {
    margin-bottom: 25px;
  }

  select.form-control,
  #searchButton,
  .btnTambah {
    border-radius: 50px;
    padding: 10px 28px;
    font-weight: 700;
    box-shadow: 0 5px 22px rgb(102 97 243 / 0.50);
    transition: all 0.4s ease;
  }

  #searchButton {
    background: linear-gradient(45deg, #56ab2f 0%, #a8e6cf 100%);
    color: white;
    border: none;
  }

  #searchButton:hover {
    filter: brightness(1.1);
  }

  .btnTambah {
    background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
  }

  .btnTambah:hover {
    filter: brightness(1.1);
  }

  table.table {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 12px 40px rgb(0 0 0 / 0.15);
  }

  table.table thead th {
    font-weight: 800;
    font-size: 0.9rem;
    color: white;
    text-shadow: 1px 1px 5px rgb(0 0 0 / 0.6);
  }

  table.table-hover tbody tr:hover {
    background-color: #e6f0ff;
    transition: all 0.4s ease;
  }

  #dataBankList td,
  #dataBankList th {
    vertical-align: middle;
    text-align: center;
    font-size: 0.95rem;
    padding: 10px;
  }

  .switch {
    position: relative;
    display: inline-block;
    width: 52px;
    height: 28px;
  }

  .switch input {
    opacity: 0;
    width: 0;
    height: 0;
  }

  .slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: #dcdcdc;
    transition: 0.3s;
    border-radius: 50px;
  }

  .slider:before {
    position: absolute;
    content: "";
    height: 22px;
    width: 22px;
    border-radius: 50%;
    left: 3px;
    bottom: 3px;
    background: white;
    transition: 0.3s;
  }

  input:checked+.slider {
    background: #28a745;
    /* Green for active */
  }

  input:not(:checked)+.slider {
    background: #dc3545;
    /* Red for inactive */
  }

  input:checked+.slider:before {
    transform: translateX(22px);
  }

  input:not(:checked)+.slider:before {
    transform: translateX(0);
  }

  input:checked.status-toggle+.slider {
    background: #28a745;
    /* Green for 'Aktif' */
  }

  input:not(:checked).status-toggle+.slider {
    background: #dc3545;
    /* Red for 'Tidak Aktif' */
  }

  input:checked.payment-info-toggle+.slider {
    background: #28a745;
    /* Green for 'Diterima' */
  }

  input:not(:checked).payment-info-toggle+.slider {
    background: #dc3545;
    /* Red for 'Ditolak' */
  }

  /* Modal */
  .modal-dialog {
    max-width: 640px;
    margin: 40px auto;
  }

  .modal-content {
    border-radius: 20px;
    box-shadow: 0 15px 45px rgb(0 0 0 / 0.2);
    background: #fff;
    padding: 35px;
  }

  .modal-header {
    border-bottom: none;
    padding: 15px 0;
    text-align: center;
    font-weight: 700;
    font-size: 1.8rem;
    color: #222;
  }

  .modal-title {
    font-size: 1.8rem;
    color: #222;
  }

  .form-group {
    margin-bottom: 1.25rem;
  }

  label {
    font-weight: 700;
    font-size: 1.05rem;
    color: #444;
    margin-bottom: 12px;
    display: block;
  }

  .form-control {
    border-radius: 25px;
    padding: 12px 25px;
    font-size: 1rem;
    border: 1px solid #ccc;
    width: 100%;
    box-sizing: border-box;
    transition: border-color 0.3s ease;
    background: #fafafa;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
  }

  .form-control:focus,
  select.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 10px 3px rgba(102, 126, 234, 0.4);
    background: #fff;
    outline: none;
  }

  select.form-control {
    padding: 12px 25px;
  }

  .btn-primary {
    background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    font-weight: 800;
    padding: 12px 35px;
    border-radius: 50px;
    cursor: pointer;
    transition: all 0.4s ease;
    display: inline-flex;
    align-items: center;
    gap: 12px;
  }

  .btn-primary:hover {
    background: linear-gradient(45deg, #856cee 0%, #9271c7 100%);
    box-shadow: 0 15px 50px rgba(102, 126, 234, 0.9);
    transform: translateY(-5px);
  }

  .btn-primary ion-icon,
  .btn-primary i {
    font-size: 1.25rem;
    transition: transform 0.3s ease;
  }

  .btn-primary:hover ion-icon,
  .btn-primary:hover i {
    transform: rotate(20deg);
  }

  .form-check {
    margin-bottom: 1.25rem;
  }

  .form-check-input {
    margin-right: 15px;
  }

  .form-check-label {
    font-size: 1rem;
    color: #555;
  }

  @media (max-width: 768px) {
    .modal-content {
      padding: 25px 15px;
    }

    .page-title {
      font-size: 1.5rem;
    }

    .form-control,
    select.form-control,
    .btn-primary {
      font-size: 0.95rem;
      padding: 10px 18px;
    }

    #searchButton,
    .btnTambah {
      padding: 10px 18px;
    }
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(15px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

<div class="row pt-2 pb-2">
  <div class="col-sm-9 mt-5">
    <h4 class="page-title"><i class="fas fa-university"></i> Bank Manage System</h4>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Bank List</li>
    </ol>
  </div>
  <div class="col-sm-3">
    <div class="btn-group float-sm-right">

    </div>
  </div>
</div>

<div class="row">
  <div class="">
    <div class="card">
      <div class="table-responsive test">
        <table class="table table-bordered ">
          <thead>
            <tr class="table-dark" style="text-align: center;">
              <th colspan="5">Bank List Filter</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="col" class="padding-10 uppercase font-bold font-size-10px form-caption">Bank</th>
              <td colspan="2">
                <select class="form-control" id="selectBnk" name="bnk">
                  <option selected="" value="all">All</option> <?php
                                                                foreach ($bankOptions as $bankCode => $bankData) {
                                                                  $adminBank = $bankData["admin_bank"];
                                                                  echo '
									<option value="' . $adminBank . '">' . $adminBank . '</option>';
                                                                }
                                                                ?>
                </select>
              </td>
            </tr>
            <tr class="search-pl filter-order-lmt">
              <th scope="col" class="padding-10 uppercase font-bold font-size-10px form-caption">Status</th>
              <td colspan="2">
                <select id="status-filter" class="form-control">
                  <option selected="" value="all">All</option>
                  <option value="Aktif">Aktif</option>
                  <option value="Tidak Aktif">Tidak Aktif</option>
                </select>
              </td>
            </tr>
            <tr>
              <th scope="col" class="padding-10 uppercase font-bold font-size-10px form-caption">Cari Nama Bank</th>
              <td colspan="2">
                <input type="text" class="form-control" id="searchBankName" placeholder="Ketik nama bank...">
              </td>
            </tr>
            <tr>
              <td scope="col" class="padding-10 uppercase form-caption">
                <button type="button" class="btn btn-primary btnTambah" data-toggle="modal" data-target="#editPopup">Tambah</button>
              </td>
              <td colspan="2">
                <button type="button" id="searchButton" class="btn btn-primary waves-effect waves-light">Search</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="col-sm-6 align-right export-to-pdf display-none"></div>
      <div class="table-responsive">
        <table class="table table-bordered table table-hover mt-4" style="font-size: 15px; width: 100%;">
          <thead class="table-dark" style="text-align: center;">
            <tr style="word-wrap: break-word; white-space: nowrap;">
              <th>No</th>
              <th>Nama</th>
              <th>Type Bank</th>
              <th>Bank</th>
              <th>No Rek</th>
              <th>Nama Bank</th>
              <th>Code Payment</th>
              <th>Jenis Potongan Admin</th>
              <th>Potongan</th>
              <th>Minimal Deposit</th>
              <th>Max Deposit</th>
              <th>Payment Info</th>
              <th>Image</th>
              <th>Status</th>
              <th>Bank Group</th>
              <th>Edit</th>
            </tr>
          </thead>
          <tbody id="dataBankList" style="text-align: center;">
            <!-- Data dari database akan dimuat di sini -->
          </tbody>
        </table>
      </div>
      </section>
      <!-- Popup untuk mengubah data -->
      <div class="modal fade" id="editPopup" tabindex="-1" role="dialog" aria-labelledby="editPopupLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="editPopupLabel">Edit Data Bank</h5>
            </div>
            <div class="modal-body">
              <form id="editForm">
                <div class="form-group">
                  <label for="editnamabankadmin">Nama :</label>
                  <input type="text" class="form-control" id="editnamabankadmin" name="editnamabankadmin">
                </div>
                <div class="form-group">
                  <label for="editType">Type Bank:</label>
                  <select class="form-control" id="editType" name="editType">
                    <option value="">--- Pilih Type Bank ---</option>
                    <optgroup label="Type Bank">
                      <option value="BANK" data-max="10" data-min="10"> BANK </option>
                      <option value="E-WALLET" data-max="0" data-min="0"> E-WALLET </option>
                      <option value="PULSA" data-max="13" data-min="13"> PULSA </option>
                      <option value="E-PAYMENT" data-max="10" data-min="10"> E-PAYMENT </option>
                      <option value="QRIS" data-max="10" data-min="10"> QRIS </option>
                    </optgroup>
                  </select>
                </div>
                <div class="form-group">
                  <label for="editBank">Bank:</label>
                  <input type="text" class="form-control" id="editBank" name="editBank" oninput="this.value = this.value.toUpperCase();" onkeypress="return /^[A-Za-z]$/.test(event.key)" title="Hanya huruf yang diperbolehkan" required />
                </div>
                <div class="form-group">
                  <label for="editNoRek">No Rek:</label>
                  <input type="number" class="form-control" id="editNoRek" name="editNoRek">
                </div>
                <div class="form-group">
                  <label for="editNamaBank">Nama Bank:</label>
                  <input type="text" class="form-control" id="editNamaBank" name="editNamaBank">
                </div>
                <div class="form-group">
                  <label for="potongan">Potongan:</label>
                  <input type="number" class="form-control" id="potongan" name="potongan">
                </div>
                <div class="form-group">
                  <label for="code_epayment">Code Epayment:</label>
                  <input type="text" class="form-control" id="code_epayment" name="code_epayment">
                </div>
                <div class="form-group">
                  <label for="jenis_admin">Jenis Admin:</label>
                  <select class="form-control" id="jenis_admin" name="jenis_admin">
                    <option value="1">Member</option>
                    <option value="0">Admin</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="MinimalDepo">Minimal Depo:</label>
                  <input type="number" class="form-control" id="MinimalDepo" name="MinimalDepo">
                </div>
                <div class="form-group">
                  <label for="MaxDepo">Max Depo:</label>
                  <input type="number" class="form-control" id="MaxDepo" name="MaxDepo">
                </div>
                <div class="form-group">
                  <label for="PaymentInfo">Payment Info:</label>
                  <select class="form-control" id="PaymentInfo" name="PaymentInfo">
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="editStatus">Status:</label>
                  <select class="form-control" id="editStatus" name="editStatus">
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                    <option value="delete">Delete</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="editBankGroup">Bank Group:</label><br>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="newMember" name="bankGroup[]" value="New Member">
                    <label class="form-check-label" for="newMember">New Member</label>
                  </div>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="silver" name="bankGroup[]" value="Silver">
                    <label class="form-check-label" for="silver">Silver</label>
                  </div>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="gold" name="bankGroup[]" value="Gold">
                    <label class="form-check-label" for="gold">Gold</label>
                  </div>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="platinum" name="bankGroup[]" value="Platinum">
                    <label class="form-check-label" for="platinum">Platinum</label>
                  </div>
                </div>
                <button type="submit" id="tambah" class="btn btn-primary">Submit</button>
              </form>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="../admin/assets/js/sidebar.js"></script>

<script>
  function fetchData() {
    $.ajax({
      url: '../admin_realtime/data_bank_list.php',
      method: 'GET',
      dataType: 'json',
      success: function(data) {
        $('#dataBankList').empty();

        const jenisOrder = ['BANK', 'E-WALLET', 'PULSA', 'QRIS', 'QRIS-1', 'E-PAYMENT'];

        // Kelompokkan data berdasarkan jenis
        const groupedData = {};
        data.forEach(item => {
          const jenis = item.jenis.toUpperCase();
          if (!groupedData[jenis]) groupedData[jenis] = [];
          groupedData[jenis].push(item);
        });

        // Fungsi format No Rek
        function addHyphens(str) {
          if (str.length === 10) return str.substr(0, 3) + "-" + str.substr(3, 3) + "-" + str.substr(6);
          if (str.length === 15) return str.substr(0, 3) + "-" + str.substr(3, 4) + "-" + str.substr(7, 4) + "-" + str.substr(11);
          if (str.length === 13) return str.substr(0, 3) + "-" + str.substr(3, 3) + "-" + str.substr(6, 3) + "-" + str.substr(9);
          if (str.length === 12) return str.substr(0, 4) + "-" + str.substr(4, 4) + "-" + str.substr(8, 4);
          return str;
        }

        // Tampilkan tiap jenis
        jenisOrder.forEach(jenis => {
          if (groupedData[jenis]) {
            // Baris judul jenis
            const headerRow = `<tr class="table-primary jenis-toggle" data-jenis="${jenis}" style="cursor: pointer;">
            <td colspan="16" style="text-align:left;"><strong>${jenis}</strong> <span style="float:right;">[+]</span></td>
          </tr>`;
            $('#dataBankList').append(headerRow);

            // Kontainer baris data per jenis
            groupedData[jenis].forEach((item, i) => {
              const formattedNoRek = addHyphens(item.admin_norek);
              const isActive = item.status.toLowerCase() === 'aktif';
              const isPaymentInfoAvailable = item.paymentInfo && item.paymentInfo.toLowerCase() === 'aktif';

              const row = `<tr data-id="${item.id}" class="data-row data-${jenis}" style="word-wrap: break-word; white-space: nowrap; display:none;">
              <td>${i + 1}</td>
              <td>${item.nama}</td>
              <td>${item.jenis}</td>
              <td>${item.admin_bank}</td>
              <td>${formattedNoRek}</td>
              <td>${item.admin_namabank.toUpperCase()}</td>
              <td>${item.code_epayment ?? ' '}</td>
              <td>${parseInt(item.jenis_admin) === 1 ? 'Member' : parseInt(item.jenis_admin) === 0 ? 'Admin' : ' '}</td>
              <td>${item.potongan}%</td>
              <td>${Number(item.minimalDeposit).toLocaleString()}</td>
              <td>${Number(item.maxDeposit).toLocaleString()}</td>
              <td>
                <label class="switch">
                  <input type="checkbox" class="payment-info-toggle" ${isPaymentInfoAvailable ? 'checked' : ''} data-id="${item.id}">
                  <span class="slider round"></span>
                </label>
              </td>
              <td><img src="${item.image}" alt="Image" width="80" height="50"></td>
              <td>
                <label class="switch">
                  <input type="checkbox" class="status-toggle" ${isActive ? 'checked' : ''} data-id="${item.id}">
                  <span class="slider round"></span>
                </label>
              </td>
              <td>${item.bank_group}</td>
              <td>
                <button type="button" class="btn btn-outline-primary btnEdit btn-sm" data-toggle="modal" data-target="#editPopup" data-row="${i}">
                  <ion-icon name="create-outline" size="small"></ion-icon> Edit
                </button>
              </td>
            </tr>`;
              $('#dataBankList').append(row);
            });
          }
        });

        // Toggle handler saat klik jenis
        $('.jenis-toggle').on('click', function() {
          const jenis = $(this).data('jenis');
          const rows = $(`.data-${jenis}`);
          const isVisible = rows.is(':visible');
          rows.toggle();
          $(this).find('span').text(isVisible ? '[+]' : '[-]');
        });

        bindToggleEvents(); // Untuk bind status & paymentInfo toggle
      },
      error: function() {
        alert('Error: Gagal mengambil data.');
      }
    });

    function bindToggleEvents() {
      $('.status-toggle').off().on('change', function() {
        const checkbox = $(this);
        const id = checkbox.data('id');
        const isChecked = checkbox.is(':checked');
        const value = isChecked ? 'Aktif' : 'Tidak Aktif';
        const adminBank = checkbox.closest('tr').find('td').eq(3).text();

        $.post('../admin_realtime/data_bank_list_field.php', {
          id,
          field: 'status',
          value,
          admin_bank: adminBank
        }, function() {
          toastr.success(`Status berhasil diubah menjadi ${value}`, 'Success');

          if (isChecked) {
            // ✅ Nonaktifkan semua toggle lain yang punya nama bank sama (BCA a,b dst)
            $(`.status-toggle`).each(function() {
              const otherCheckbox = $(this);
              const otherId = otherCheckbox.data('id');
              const otherBankName = otherCheckbox.closest('tr').find('td').eq(3).text();

              if (otherId !== id && otherBankName === adminBank) {
                // Update database to set other toggles off
                $.post('../admin_realtime/data_bank_list_field.php', {
                  id: otherId,
                  field: 'status',
                  value: 'Tidak Aktif',
                  admin_bank: otherBankName
                });

                otherCheckbox.prop('checked', false);
              }
            });
          }

        }).fail(function() {
          toastr.error('Gagal mengubah status', 'Error');
          // ❌ Kembalikan toggle ke posisi sebelumnya jika gagal
          checkbox.prop('checked', !isChecked);
        });
      });

      $('.payment-info-toggle').off().on('change', function() {
        const checkbox = $(this);
        const id = checkbox.data('id');
        const value = checkbox.is(':checked') ? 'Aktif' : 'Tidak Aktif';
        const adminBank = checkbox.closest('tr').find('td').eq(3).text();

        $.post('../admin_realtime/data_bank_list_field.php', {
          id,
          field: 'paymentInfo',
          value
        }, function() {
          toastr.success(`Payment Info berhasil diubah menjadi ${value}`, 'Success');

          if (checkbox.is(':checked')) {
            // ✅ Nonaktifkan semua toggle lain yang punya nama bank sama (BCA a,b dst)
            $(`.payment-info-toggle`).each(function() {
              const otherCheckbox = $(this);
              const otherId = otherCheckbox.data('id');
              const otherBankName = otherCheckbox.closest('tr').find('td').eq(3).text();

              if (otherId !== id && otherBankName === adminBank) {
                // Update database to set other toggles off
                $.post('../admin_realtime/data_bank_list_field.php', {
                  id: otherId,
                  field: 'paymentInfo',
                  value: 'Tidak Aktif',
                  admin_bank: otherBankName
                });

                otherCheckbox.prop('checked', false);
              }
            });
          }

        }).fail(function() {
          toastr.error('Gagal mengubah Payment Info', 'Error');
          checkbox.prop('checked', !checkbox.is(':checked'));
        });
      });
    }

  }


  // Fetch the data when page loads
  $(document).ready(function() {
    fetchData();
  });



  // Mengatur event click pada tombol Search
  $('#searchButton').click(function() {
    $('#status-filter').val('all'); // Set the value of the status-filter input to 'all'
    $('#selectBnk').val('all'); // Set the value of the selectBnk select element to 'all'
    $('#searchBankName').val(''); // Reset input pencarian
    fetchData();
  });

  $(document).on('click', '.btnEdit', function() {
    // Get the closest table row to the clicked button
    var row = $(this).closest('tr');

    // Get data from the row
    var id = row.data('id');
    var bankNama = row.find('td:nth-child(2)').text();
    var typeBank = row.find('td:nth-child(3)').text();
    var bank = row.find('td:nth-child(4)').text();
    var noRek = row.find('td:nth-child(5)').text().replace(/[^a-zA-Z0-9]/g, '');
    var namaBank = row.find('td:nth-child(6)').text();
    var code_epayment = row.find('td:nth-child(7)').text();
    var jenis_admin = row.find('td:nth-child(8)').text();
    var potongan = row.find('td:nth-child(9)').text().replace(/[^a-zA-Z0-9]/g, '');
    var MinimalDepo = row.find('td:nth-child(10)').text().replace(/[^a-zA-Z0-9]/g, '');
    var MaxDepo = row.find('td:nth-child(11)').text().replace(/[^a-zA-Z0-9]/g, '');
    var PayInfo = row.find('td:nth-child(12)').text();
    var Image = row.find('td:nth-child(13)').text();
    var status = row.find('td:nth-child(14)').text();
    var bank_group = row.find('td:nth-child(15)').text(); // Ambil data bank_group

    // Set form fields with existing data
    $('#editType').val(typeBank);
    $('#editnamabankadmin').val(bankNama);
    $('#editBank').val(bank);
    $('#editNoRek').val(noRek);
    $('#editNamaBank').val(namaBank);
    $('#potongan').val(potongan);
    $('#MinimalDepo').val(MinimalDepo);
    $('#MaxDepo').val(MaxDepo);
    $('#PaymentInfo').val(PayInfo);
    $('#Image').val(Image);
    $('#editStatus').val(status);
    $('#code_epayment').val(code_epayment);
    $('#jenis_admin').val(jenis_admin);

    // Set the bank group checkboxes based on the existing bank_group
    var selectedBankGroups = bank_group.split(", "); // Split bank_group into an array

    // Iterate over each checkbox and check if it matches the selected value
    $("input[name='bankGroup[]']").each(function() {
      var groupValue = $(this).val();
      if (selectedBankGroups.includes(groupValue)) {
        $(this).prop('checked', true); // Check the checkbox if it matches
      } else {
        $(this).prop('checked', false); // Uncheck the checkbox if it does not match
      }
    });

    // Handle submit for update or delete
    $('#editForm').off('submit').on('submit', function(event) {
      event.preventDefault();

      var updatedtypeBank = $('#editType').val();
      var updatedbankNama = $('#editnamabankadmin').val();
      var updatedBank = $('#editBank').val();
      var updatedNoRek = $('#editNoRek').val();
      var updatedNamaBank = $('#editNamaBank').val();
      var updatePotongan = $('#potongan').val();
      var updatedMinimalDepo = $('#MinimalDepo').val();
      var updatedMaxDepo = $('#MaxDepo').val();
      var updatedPaymentInfo = $('#PaymentInfo').val();
      var updatedImage = $('#Image').val();
      var updatedStatus = $('#editStatus').val();
      var updatedcode_epayment = $('#code_epayment').val();
      var updatedjenis_admin = $('#jenis_admin').val();
      // Get selected bank groups
      var updatedbankGroup = $("input[name='bankGroup[]']:checked").map(function() {
        return $(this).val();
      }).get();

      if (updatedStatus === 'delete') {
        // SweetAlert for confirmation before delete
        Swal.fire({
          title: 'Are you sure you want to delete this data?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Delete',
          cancelButtonText: 'Cancel'
        }).then((result) => {
          if (result.isConfirmed) {
            // Send request to delete data to the server (AJAX)
            $.ajax({
              url: '../admin_realtime/data_bank_list_delet.php',
              method: 'POST',
              data: {
                id: id
              },
              success: function(response) {
                // Remove the deleted row from the table and refresh
                $('#editPopup').modal('hide');
                row.remove();
                fetchData();
              },
              error: function(xhr, status, error) {
                console.log(error);
                Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: 'Failed to delete data.',
                  showConfirmButton: false,
                  timer: 1500
                });
              }
            });
          }
        });
      } else {
        // Send the updated data to the server for update
        $.ajax({
          url: '../admin_realtime/data_bank_list_update.php',
          method: 'POST',
          data: {
            id: id,
            type: updatedtypeBank,
            nama: updatedbankNama,
            bank: updatedBank,
            noRek: updatedNoRek.replace(/-/g, ''),
            namaBank: updatedNamaBank,
            potongan: updatePotongan,
            MinimalDepo: updatedMinimalDepo,
            MaxDepo: updatedMaxDepo,
            PaymentInfo: updatedPaymentInfo,
            status: updatedStatus,
            code_epayment: updatedcode_epayment,
            jenis_admin: updatedjenis_admin,
            bankGroup: updatedbankGroup
          },
          success: function(response) {
            Swal.fire({
              icon: 'success',
              title: 'Success',
              text: 'Successfully updated bank data.',
              showConfirmButton: false,
              timer: 1500
            });

            // Hide the popup after the data update is completed
            $('#editPopup').modal('hide');

            // Helper function to format account number (with hyphens)
            function addHyphens(str) {
              if (str.length === 10) {
                str = str.substr(0, 3) + "-" + str.substr(3, 3) + "-" + str.substr(6);
              } else if (str.length === 15) {
                str = str.substr(0, 3) + "-" + str.substr(3, 4) + "-" + str.substr(7, 4) + "-" + str.substr(11);
              } else if (str.length === 13) {
                str = str.substr(0, 3) + "-" + str.substr(3, 3) + "-" + str.substr(6, 3) + "-" + str.substr(9);
              } else if (str.length === 12) {
                str = str.substr(0, 4) + "-" + str.substr(4, 4) + "-" + str.substr(8, 4);
              }
              return str;
            }

            // Update the row in the table with the new data
            row.find('td:nth-child(2)').text(updatedtypeBank);
            row.find('td:nth-child(3)').text(updatedbankNama);
            row.find('td:nth-child(4)').text(updatedBank);
            row.find('td:nth-child(5)').text(addHyphens(updatedNoRek)); // Format No Rek with hyphens
            row.find('td:nth-child(6)').text(updatedNamaBank);
            row.find('td:nth-child(7)').text(updatedcode_epayment);
            row.find('td:nth-child(8)').text(updatedjenis_admin);
            row.find('td:nth-child(9)').text(updatePotongan + "%");
            row.find('td:nth-child(10)').text(Number(updatedMinimalDepo));
            row.find('td:nth-child(11)').text(Number(updatedMaxDepo));
            row.find('td:nth-child(12)').text(updatedPaymentInfo);
            row.find('td:nth-child(13)').text(updatedImage);
            row.find('td:nth-child(14)').text(updatedStatus);
            row.find('td:nth-child(15)').text(updatedbankGroup.join(", ")); // Join the selected bank groups

            // Refresh the data after update
            fetchData();
          },
          error: function(xhr, status, error) {
            console.log(error);
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'Failed to update bank data.',
              showConfirmButton: false,
              timer: 1500
            });
          }
        });
      }
    });

    // Show the modal
    $('#editPopup').modal('show');
  });


  // Menampilkan popup saat tombol "Tambah" diklik
  $(document).on('click', '.btnTambah', function() {
    $('#editType').val('');
    $('#editnamabankadmin').val('');
    $('#editBank').val('');
    $('#editNoRek').val('');
    $('#editNamaBank').val('');
    $('#potongan').val('0');
    $('#MinimalDepo').val('');
    $('#MaxDepo').val('');
    $('#PaymentInfo').val('');
    $('#Image').val('');
    $('#editStatus').val('');
    $('#code_epayment').val('');
    $('#jenis_admin').val('');
    $('#editBankGroup').val('');

    // Mengatur event input pada input nomor rekening
    $('#editNoRek').off('input').on('input', function(event) {
      var input = $(this).val();
      var onlyDigits = input.replace(/\D/g, ''); // Menghapus semua karakter non-angka

      $(this).val(onlyDigits); // Mengganti isi input dengan angka saja
    });

    // Mengatur event submit form pada form tambah
    $('#editForm').off('submit').on('submit', function(event) {
      event.preventDefault();

      var newtypeBank = $('#editType').val();
      var newnamabankadmin = $('#editnamabankadmin').val();
      var newBank = $('#editBank').val();
      var newNoRek = $('#editNoRek').val();
      var newNamaBank = $('#editNamaBank').val();
      var newPotongan = $('#potongan').val();
      var newMinimalDepo = $('#MinimalDepo').val();
      var newMaxDepo = $('#MaxDepo').val();
      var newPaymentInfo = $('#PaymentInfo').val();
      var newImage = $('#Image').val();
      var newStatus = $('#editStatus').val();
      var newcode_epayment = $('#code_epayment').val();
      var newjenis_admin = $('#jenis_admin').val();
      var newbankGroup = $("input[name='bankGroup[]']:checked").map(function() {
        return $(this).val();
      }).get();

      // Validasi input
      if (newBank === '' || newNoRek === '' || newStatus === '') {
        toastr.error('Harap lengkapi semua field sebelum menyimpan data.');
        return;
      }

      // Mengubah teks menjadi huruf besar
      newnamabankadmin = newnamabankadmin.toUpperCase();
      newBank = newBank.toUpperCase();
      newNoRek = newNoRek.toUpperCase();
      newNamaBank = newNamaBank.toUpperCase();

      // Kirim data baru ke server untuk disimpan ke database (misalnya menggunakan AJAX)
      $.ajax({
        url: '../admin_realtime/data_bank_list_insert.php',
        method: 'POST',
        data: {
          type: newtypeBank,
          nama: newnamabankadmin,
          bank: newBank,
          noRek: newNoRek,
          namaBank: newNamaBank,
          potongan: newPotongan,
          MinimalDepo: newMinimalDepo,
          MaxDepo: newMaxDepo,
          PaymentInfo: newPaymentInfo,
          status: newStatus,
          code_epayment: newcode_epayment,
          jenis_admin: newjenis_admin,
          bankGroup: newbankGroup,
        },
        success: function(response) {
          // Handle the response from the server
          // console.log(response);

          Swal.fire({
            icon: 'success',
            title: 'Success',
            text: 'Berhasil Membuat Data Bank.',
            showConfirmButton: false,
            timer: 1500
          });

          // Hide the popup after the data insertion is completed
          $('#editPopup').modal('hide');

          // Clear the input fields after successful submission
          $('#editType').val('');
          $('#editnamabankadmin').val('');
          $('#editBank').val('');
          $('#editNoRek').val('');
          $('#editNamaBank').val('');
          $('#potongan').val('');
          $('#MinimalDepo').val('');
          $('#MaxDepo').val('');
          $('#PaymentInfo').val('');
          $('#Image').val('');
          $('#editStatus').val('');
          $('#code_epayment').val('');
          $('#jenis_admin').val('');
          $('#editBankGroup').val('');

          // Clear the table data before fetching and appending the updated data
          $('#dataBankList').empty();

          // Fetch and display the updated data
          fetchData();
        },
        error: function(xhr, status, error) {
          // Handle the error when sending data to the server
          console.log(error);

          // Display an error message as needed
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Data Bank Tidak Berhasil Di Buat.',
            showConfirmButton: false,
            timer: 1500
          });

        }
      });
    });

    $('#editPopup').modal('show');
  });

  $('#status-filter, #selectBnk').change(function() {
    var selectedStatus = $('#status-filter').val();
    var selectedBank = $('#selectBnk').val();
    var searchText = $('#searchBankName').val();
    filterData(selectedStatus, selectedBank, searchText);
  });

  // Tambahkan event listener untuk input pencarian
  $('#searchBankName').on('input', function() {
    var searchText = $(this).val();
    var selectedStatus = $('#status-filter').val();
    var selectedBank = $('#selectBnk').val();

    filterData(selectedStatus, selectedBank, searchText);
  });

  // Fungsi filterData yang diperbarui untuk mendukung pencarian
  function filterData(status, bank, searchText = '') {
    // Filter only the actual data rows distinguished by class 'data-row'
    var rows = $('#dataBankList tr.data-row');

    rows.hide().filter(function() {
      var rowStatus = $(this).find('td:nth-child(14)').text().trim();
      var rowBank = $(this).find('td:nth-child(4)').text().trim();
      var rowNamaBank = $(this).find('td:nth-child(6)').text().trim().toLowerCase();

      // Fix filter to match toggle states (Aktif/Tidak Aktif exactly)
      var statusMatch = false;
      if (status === 'all') {
        statusMatch = true;
      } else if (status === 'Aktif' && rowStatus === 'Aktif') {
        statusMatch = true;
      } else if (status === 'Tidak Aktif' && rowStatus === 'Tidak Aktif') {
        statusMatch = true;
      }

      var bankMatch = (bank === 'all' || rowBank === bank);
      var searchMatch = (searchText === '' || rowNamaBank.includes(searchText.toLowerCase()));

      return statusMatch && bankMatch && searchMatch;
    }).each(function(index) {
      $(this).find('td:first-child').text(index + 1);
      $(this).show();
    });

    // Optionally, toggle visibility of group header rows based on visible data rows
    // Group headers have class 'jenis-toggle'
    $('.jenis-toggle').each(function() {
      var jenis = $(this).data('jenis');
      var dataRowsVisible = $(`.data-${jenis}:visible`).length;
      if (dataRowsVisible > 0) {
        $(this).show();
      } else {
        $(this).hide();
      }
    });
  }
</script>