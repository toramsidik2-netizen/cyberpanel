<?php
session_start();
include("header.php");        // ← letakkan di sini
include("../fungsi/koneksi.php");
?>

<style>
  /* === FONT MODERN === */
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

  /*body {*/
  /*  font-family: 'Inter', sans-serif;*/
  /*  background: #f3f4f7;*/
  /*  margin: 0;*/
  /*  padding: 20px;*/
  /*  color: #333;*/
  /*}*/

  /* === CARD LAYOUT === */
  .table-responsive,
  .monitor .table-responsive {
    background: #ffffffff;
    border-radius: 18px;
    padding: 25px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    margin-bottom: 25px;
    overflow-x: auto;
    border: 1px solid #e5e7eb;
  }

  /* === PAGE HEADER === */
  .page-title {
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 5px;
    color: #4b5563;
  }

  /* === FILTER HEADER === */
  #info {
    background: linear-gradient(90deg, #ffffffff, #ffffffff);
    color: #fff !important;
    font-weight: 700;
    border-radius: 12px 12px 0 0;
    letter-spacing: 1px;
    font-size: 15px !important;
  }

  /* === CHECKBOX CHIP MODERN === */
  .checkbox-container {
    background: #eef2ff;
    padding: 8px 14px;
    border-radius: 14px;
    border: 1px solid transparent;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    transition: 0.25s;
    font-weight: 500;
  }

  .checkbox-container:hover {
    background: #e2e6ff;
    border-color: #c7d2ff;
  }

  .checkbox-container input {
    transform: scale(1.2);
  }

  /* === PRIMARY BUTTON (FROM YOU) === */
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

  /* === OTHER BUTTONS MODERNIZED === */
  .btn-success {
    background: linear-gradient(45deg, #22c55e, #16a34a);
    border: none;
    border-radius: 12px;
    font-weight: 600;
    padding: 6px 16px;
    transition: .25s;
  }

  .btn-success:hover {
    transform: translateY(-2px);
  }

  .btn-danger {
    background: linear-gradient(45deg, #ef4444, #b91c1c);
    border: none;
    border-radius: 12px;
    padding: 6px 16px;
    font-weight: 600;
    transition: .25s;
  }

  .btn-danger:hover {
    transform: translateY(-2px);
  }

  .btn-secondary {
    background: #6b7280;
    border-radius: 12px;
    border: none;
    transition: .25s;
  }

  .btn-secondary:hover {
    transform: translateY(-2px);
  }

  /* === TABLE STYLING MODERN === */
  .table {
    width: 100%;
    border-collapse: separate !important;
    border-spacing: 0 8px;
  }

  .table tr {
    background: #ffffff;
    border-radius: 14px;
  }

  .table th {
    background: #0f3460;
    border: none;
    padding: 12px 10px;
    text-transform: uppercase;
    font-size: 11px;
    letter-spacing: 1px;
    color: #475569;
  }

  .table td {
    padding: 14px;
    background: #ffffffff;
    border-bottom: 1px solid #e5e7eb;
    vertical-align: middle;
    font-size: 14px;
  }

  .table tr:hover td {
    background: #ffffffff;
  }

  /* === BANK ICON BIGGER & CLEARER === */
  table img {
    width: 130px;
    /* ukuran gambar (perbesar di sini) */
    height: auto;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, .15);
    margin-bottom: 6px;
    object-fit: contain;
  }

  /* === OVERLAY PROCESSING === */
  .overlay {
    display: none;
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.45);
    backdrop-filter: blur(4px);
    border-radius: 16px;
    color: #ffffffff;
    font-size: 24px;
    font-weight: 600;
    align-items: center;
    justify-content: center;
    z-index: 99;
  }

  .table-dark {
    background: linear-gradient(to right, #0f3460, #1a1a2e) !important;
    color: white !important;
    word-wrap: break-word;
    white-space: nowrap;
    text-align: center;
  }

  .table-dark th {
    color: white !important;
    border-bottom: 2px solid #4ecca3;
    padding: 14px 12px;
    font-weight: 600;
    text-align: center;
    vertical-align: middle;
  }
  
  /* ===== SAFE SWEETALERT OVERRIDES (non-destructive) ===== */

/* Ensure container uses fixed positioning from SweetAlert itself (don't reset it) */
/* Only tweak presentation via custom classes above */
.my-swal-popup {
  /* keep SweetAlert defaults but style visually */
  border-radius: 12px !important;
  padding: 22px 26px !important;
  box-shadow: 0 12px 35px rgba(2,6,23,0.12) !important;
  font-family: 'Inter', sans-serif !important;
  max-width: 92% !important; /* responsive */
  width: 420px !important;
}

/* icon */
.my-swal-icon {
  margin: 8px auto 6px auto !important;
  width: 74px !important;
  height: 74px !important;
  border-radius: 50% !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
}
.my-swal-icon .swal2-icon {
  transform: scale(0.95) !important;
}

/* title */
.my-swal-title {
  text-align: center !important;
  font-size: 16.5px !important;
  font-weight: 600 !important;
  margin: 6px 0 8px 0 !important;
  color: #243447 !important;
  line-height: 1.25 !important;
}

/* optional content (paragraph above input) */
.my-swal-content {
  text-align: center !important;
  color: #4b5563 !important;
  margin-bottom: 10px !important;
  font-size: 14px !important;
}

/* input */
.my-swal-input {
  width: 100% !important;
  box-sizing: border-box !important;
  padding: 10px 12px !important;
  border-radius: 8px !important;
  border: 1px solid #e5e7eb !important;
  font-size: 14.5px !important;
  margin: 6px 0 6px 0 !important;
}

/* action buttons wrapper */
.my-swal-actions {
  display: flex !important;
  gap: 10px !important;
  justify-content: center !important;
  margin-top: 14px !important;
}

/* buttons */
.my-swal-confirm,
.my-swal-cancel {
  padding: 8px 18px !important;
  border-radius: 8px !important;
  font-weight: 600 !important;
  cursor: pointer !important;
  border: none !important;
  box-shadow: none !important;
}

/* confirm = blue, cancel = grey */
.my-swal-confirm {
  background: linear-gradient(45deg,#2563eb,#2b6be6) !important;
  color: #fff !important;
}
.my-swal-cancel {
  background: #6b7280 !important;
  color: #fff !important;
}

/* Prevent table/parent styles leaking into Swal: minimal resets only on classes we control */
.my-swal-popup, 
.my-swal-popup * {
  box-sizing: border-box !important;
  -webkit-font-smoothing: antialiased !important;
}

</style>
<?php $pageTitle = 'Cyber Panel | Deposit Monitor'; ?>

<form class="formtable" style="padding-top: 60px;">
  <div class="col-sm-8">
    <h4 class="page-title"> Deposit Monitor </h4>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Deposit</li>
    </ol>
  </div>

  <div class="table-responsive test">
    <table id="dataSortList" class="table table-bordered ">
      <thead>
        <tr>
          <td class="table-dark" id="info" colspan="99">
            FILTER BANK
          </td>
        </tr>
      </thead>
      <!--<tbody class="preset-pt-header">-->
      <!--    <tr class="filter-container" style="word-wrap: break-word; white-space: nowrap;">-->
      <!--        <td colspan="1" class="label-button cursor-pointer uppercase align-center ">-->
      <!--        <div class="checkbox-container">-->
      <!--              <input type="checkbox" id="select-all" onchange="toggleCheckboxes()" checked>-->
      <!--               <label class="select-all" id="select-all" for="select-all">Select All</label>-->
      <!--        </div>-->
      <!--        </td> -->
      <!--        <td>-->
      <!--             <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="bca" checked>-->
      <!--                <label for="bca">BCA</label>-->
      <!--            </div>-->
      <!--        </td> -->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="bri" checked>-->
      <!--                <label for="bri">BRI</label>-->
      <!--            </div>-->
      <!--        </td> -->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="bni" checked>-->
      <!--                <label for="bni">BNI</label>-->
      <!--            </div>-->
      <!--        </td> -->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="mandiri" checked>-->
      <!--                <label for="mandiri">Mandiri</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="cimbniaga" checked>-->
      <!--                <label for="cimbniaga">Cimb Niaga</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="danamon" checked>-->
      <!--                <label for="danamon">Danamon</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="permata" checked>-->
      <!--                <label for="permata">Permata</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="neobank" checked>-->
      <!--                <label for="neobank">Neo Bank</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="jago" checked>-->
      <!--                <label for="jago">Jago</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="sakuku" checked>-->
      <!--                <label for="sakuku">Sakuku</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="bsi" checked>-->
      <!--                <label for="bsi">BSI</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="panin" checked>-->
      <!--                <label for="panin">Panin</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="jenius" checked>-->
      <!--                <label for="jenius">Jenius</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="ovo" checked>-->
      <!--                <label for="ovo">Ovo</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="dana" checked>-->
      <!--                <label for="dana">Dana</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="linkaja" checked>-->
      <!--                <label for="linkaja">Link Aja</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="gopay" checked>-->
      <!--                <label for="gopay">Gopay</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="xl" checked>-->
      <!--                <label for="xl">XL</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="simpati" checked>-->
      <!--                <label for="simpati">Simpati</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <td>-->
      <!--            <div class="checkbox-container">-->
      <!--                <input type="checkbox" id="banklain" checked>-->
      <!--                <label for="banklain">Bank Lain</label>-->
      <!--            </div>-->
      <!--        </td>-->
      <!--        <tr>-->
      <!--            <td colspan="50">-->
      <!--                <div class="search">-->
      <!--                <button type="button" class="btn btn-primary" onclick="search()">Search</button>-->
      <!--            </td>-->
      <!--        </tr>-->
      <!--    </tbody>-->

      <tbody class="preset-pt-header">
        <tr class="filter-container" style="word-wrap: break-word; white-space: nowrap;">
          <td colspan="1" class="label-button cursor-pointer uppercase align-center ">
            <div class="checkbox-container">
              <input type="checkbox" id="select-all" onchange="toggleCheckboxes()" checked>
              <label class="select-all" for="select-all">Select All</label>
            </div>
          </td>

          <?php
          // Loop melalui $bankOptions untuk menghasilkan checkbox bagi setiap bank
          foreach ($bankOptions as $bankCode => $bankData) {
            $adminBank = $bankData['admin_bank']; // Mengambil admin_bank saja
            $adminJenis = $bankData['jenis']; // Ambil jenis bank dari data
            // Periksa jika jenis adalah E-PAYMENT, maka abaikan bank tersebut
            if ($adminJenis === 'E-PAYMENT' || $adminJenis === 'QRIS') {
              continue; // Jika jenis bank adalah 'E-PAYMENT', lewati bank ini
            }

            $checked = 'checked'; // Default ceklis, Anda bisa menambahkan kondisi jika perlu
          ?>

            <td>
              <div class="checkbox-container">
                <input type="checkbox" id="<?= strtolower($adminBank) ?>" <?= $checked ?>>
                <label for="<?= strtolower($adminBank) ?>"><?= $adminBank ?></label>
              </div>
            </td>

          <?php } ?>

        <tr>
          <td colspan="50">
            <div class="search">
              <button type="button" class="btn btn-primary" onclick="search()">Search</button>
            </div>
          </td>
        </tr>
        </tr>
      </tbody>
    </table>
  </div>
  </div>

  <div class="monitor">
    <div class="tableproses" id=tableproses>
      <div id="info" class="table-responsive" style="min-height: 300px;">
        <table id="dataList" class="monitor table table-hover table-list table-responsive">
          <thead>
            <tr class="table-dark" id="infoTable" style="word-wrap: break-word; white-space: nowrap;">
              <th>No</th>
              <th>COPY</th>
              <th>NO TIKET</th>
              <th>Bukti Transfer</th>
              <th>WAKTU MASUK</th>
              <th>USERNAME</th>
              <th>BANK</th>
              <th></th>
              <th>TUJUAN</th>
              <th>POTONGAN</th>
              <th>NOMINAL</th>
              <th>CATATAN</th>
              <th>PROMOTION</th>
              <th>TOTAL PROMO</th>
              <th>AKSI</th>
              <th><button type="button" class="btn btn-success" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;" onclick="processAll()">PROSESALL</button></th>
            </tr>
          </thead>
          <div class="bodyTable">
            <div class="overlay">
              <div class="overlay-content">Sedang Di Proses...</div>
            </div>
            <tbody id="dataContainer">
              <!-- FORM MUNCUL DI SINI -->
            </tbody>
          </div>
      </div>
    </div>
    </table>
  </div>
  </section>
</form>

<?php include("footer.php"); ?>

<script>
  $(document).ready(function() {

    // Fungsi untuk mengubah format tanggal
    function formatDate(dateString) {
      var date = new Date(dateString);
      var year = date.getFullYear();
      var month = ("0" + (date.getMonth() + 1)).slice(-2);
      var day = ("0" + date.getDate()).slice(-2);
      var hours = ("0" + date.getHours()).slice(-2);
      var minutes = ("0" + date.getMinutes()).slice(-2);
      var seconds = ("0" + date.getSeconds()).slice(-2);
      return year + "-" + month + "-" + day + " " + hours + ":" + minutes + ":" + seconds;
    }

    // Helper function to add hyphens to a string after every three characters
    function addHyphens(str) {
      if (str.length === 10) {
        str = str.substr(0, 3) + "-" + str.substr(3, 3) + "-" + str.substr(6);
      } else if (str.length === 15) {
        str = str.substr(0, 3) + "-" + str.substr(3, 4) + "-" + str.substr(7, 4) + "-" + str.substr(11);
      } else if (str.length === 13) {
        str = str.substr(0, 3) + "-" + str.substr(3, 3) + "-" + str.substr(6, 3) + "-" + str.substr(9);
      } else if (str.length === 12) {
        str = str.substr(0, 4) + "-" + str.substr(4, 4) + "-" + str.substr(8, 4);
      } else if (str.length > 15) {
        str = str.substr(0, 3) + "-" + str.substr(3, 4) + "-" + str.substr(7, 4) + "-" + str.substr(11, 4) + "-" + str.substr(15);
      } else if (str.length > 13) {
        str = str.substr(0, 3) + "-" + str.substr(3, 3) + "-" + str.substr(6, 3) + "-" + str.substr(9, 4) + "-" + str.substr(13);
      } else if (str.length > 12) {
        str = str.substr(0, 4) + "-" + str.substr(4, 4) + "-" + str.substr(8, 4) + "-" + str.substr(12);
      } else if (str.length > 10) {
        str = str.substr(0, 3) + "-" + str.substr(3, 3) + "-" + str.substr(6, 4) + "-" + str.substr(10);
      }
      return str;
    }


    //  Buat koneksi WebSocket ke server
    const socket = new WebSocket('wss://dp.cyberpanel.cyou');

    // Event handler saat koneksi terbuka
    socket.onopen = () => {
      console.log("✅ WebSocket connected.");
    };

    // Event handler saat menerima pesan dari server
    socket.onmessage = event => {
      const response = JSON.parse(event.data);
      // console.log('Received data:', response);

      // Tampilkan data dalam tabel
      if (response.length > 0) {
        var html = '';
        var no = 1;
        var bankOptions = <?php echo $bankOptionsJson; ?>;
        $.each(response, function(index, row) {
          if (row.status !== 'Tahan') {
            html += '<tr id="formDp_' + row.id + '" name="formDp" style="word-wrap: break-word; white-space: nowrap; text-align: center; vertical-align: middle;">';
            html += '<td class="px-3 py-2" style="padding: 0px; font-size: 15px;">' + no + '</td>';

            html += '<td class="px-3 py-2" style="padding: 0px;">';
            html += '<button type="button" class="btn btn-light shadow-sm rounded-circle d-flex align-items-center justify-content-center" ';
            html += 'style="width: 45px; height: 45px; transition: transform 0.2s;" ';
            html += 'onclick="copyRowData(' + row.id + ')" ';
            html += 'onmouseover="this.style.transform=\'scale(1.1)\'" onmouseout="this.style.transform=\'scale(1)\'">';
            html += '<i class="fas fa-copy" style="font-size: 20px; color: #007bff;"></i>';
            html += '</button></td>';

            html += '<td class="px-3 py-2" style="padding: 0px; cursor: pointer;" onclick="copyText(this, \'no_tiket\')">' + row.no_tiket + '</td>';
            if (row.bukti_transfer) {
              html += '<td class="px-3 py-2" style="padding: 0px;"> <button type="button" class="btn btn-info" onclick="viewImage(\'' + row.bukti_transfer + '\')"><i class="fas fa-file-invoice"></i> View</button></td>';
            } else {
              html += '<td class="px-3 py-2" style="padding: 0px;"> </td>';
            }

            // Misal formatDate(row.tanggal_masuk) mengembalikan "2025-11-23 22:51:25"
            var fullDate = formatDate(row.tanggal_masuk);
            var parts = fullDate.split(' '); // ["2025-11-23", "22:51:25"]
            var tanggal = parts[0];
            var jam = parts[1];
            html += '<td class="px-3 py-2" style="padding: 0px; padding-top: 20px; cursor: pointer; text-align: center;" onclick="copyText(this, \'tanggal_masuk\')">';
            html += '<div>' + tanggal + '</div>';
            html += '<div>' + jam + '</div>';
            html += '</td>';

            html += '<td class="px-3 py-2" style="padding: 0px; cursor: pointer;" onclick="copyText(this, \'username\')">' + row.username + '</td>';
            html += '<td class="px-3 py-2" style="padding: 0px; cursor: pointer;" onclick="copyText(this, \'bank\')">';
            var bankImg = '';
            for (var key in bankOptions) {
              if (row.bank.includes(key)) {
                bankImg = bankOptions[key].image_panel;
              }
            }
            if (bankImg) {
              html += '<img src="../assets/img/bank/' + bankImg + '" alt="' + key + '">';
            }
            html += "<br>" + row.nama_bank + " " + "<br>" + "[" + row.norek + "]" + '</td>';

            html += '<td class="px-3 py-2" style="padding: 0px; ">  </td>';

            html += '<td class="px-3 py-2" style="padding: 0px; " id="tujuanadmin" name="tujuanadmin">';
            var tujuanAdminImg = '';
            var tujuanAdminBank = ''; // Store the bank name for the alt attribute
            for (var bank in bankOptions) {
              if (row.tujuan_admin_bank.includes(bank)) {
                tujuanAdminImg = bankOptions[bank].image_panel;
                tujuanAdminBank = bank; // Capture the bank name
              }
            }
            if (tujuanAdminImg) {
              html += '<img src="../assets/img/bank/' + tujuanAdminImg + '" alt="' + tujuanAdminBank + '">'; // Use captured bank name
            }
            html += "<br>" + row.tujuan_admin_namabank + "<br>" + "[" + (addHyphens(row.tujuan_admin_norek)) + "]" + '</td>';

            html += '<td class="px-3 py-2" style="padding: 0px; ">' + row.potongan + '%</td>';

            html += '<td class="px-3 py-2" style="padding: 0px; ">';
            if (row.potongan > 1 && row.promotiontitle !== "DEPOSIT PULSA TANPA POTONGAN") {
              var potongan = row.potongan; // Ambil nilai potongan dari data
              var nominalDipotong = row.nominal - (row.nominal * potongan / 100);
              html += '<span class="nominal-asli" style="color: blue;">' + "Real:" + " " + formatRupiah(row.nominal) + '</span><br>';
              html += '<span class="nominal-potong" style="color: red;" onclick="copyText(this, \'nominal\')" >' + formatRupiah(nominalDipotong) + '</span>';
            } else {
              html += '<span class="nominal-asli" onclick="copyText(this, \'nominal\')" >' + formatRupiah(row.nominal) + '</span>';
            }
            html += '</td>';

            html += '<td class="px-3 py-2" style="padding: 0px; ">' + row.note + '</td>';
            html += '<td class="px-3 py-2" style="padding: 0px; ">' + row.promotiontitle + '</td>';
            html += '<td class="px-3 py-2" style="padding: 0px; ">' + row.promotiondp + '%</td>';
            
            html += '<td class="px-3 py-2" style="style="margin-top: 8px;";" class="align-left">';
            
            html += '<button type="button" class="btn btn-success me-2" onclick="updateStatus(\'proses\', ' + row.id + ', \'' + row.username + '\', \'' + row.nama_bank + '\', \'' + row.bank + '\', \'' + row.norek + '\', ' + row.nominal + ')">PROSES</button>';
            
            html += '<button type="button" class="btn btn-danger" onclick="rejectRequest(' + row.id + ')">TOLAK</button>';
            html += '</td>';
            
            if (!isButtonHidden(row.id)) {
              html += '<td>';
              html += '<button id="holdButton_' + row.id + '" type="button" class="btn btn-secondary" onclick="holdRequest(' + row.id + ')">TAHAN</button>';
              html += '</td>';
            }
            html += '</tr>';
            no++;
          }
        });
        $('#dataContainer').html(html);
        search();
      } else {
        search();
        $('#dataContainer').html('<tr><td colspan="155">Tidak ada data yang tersedia</td></tr>');
      }
    };

    // Event handler saat koneksi ditutup
    socket.onclose = () => {
      console.log('⚠️ WebSocket disconnected.');
    };
  });


  // Fungsi untuk menampilkan popup dengan gambar bukti transfer
  function viewImage(imageUrl) {
    // Buat elemen HTML untuk popup
    var popup = `
        <div id="imagePopup" class="image-popup" style="display: flex; justify-content: center; align-items: center; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); z-index: 9999;">
            <div class="popup-content" style="text-align: center; padding: 20px; background: white; border-radius: 10px;">
                <img src="/admin/assets/image/bukti/${imageUrl}" alt="Bukti Transfer" style="max-width: 90%; max-height: 80vh; border-radius: 10px;">
                <br>
                <button type="button" class="btn btn-danger" style="margin-top: 10px;" onclick="closePopup()">Close</button>
            </div>
        </div>
    `;
    // Tambahkan popup ke body
    $('body').append(popup);
  }
  // Fungsi untuk menutup popup
  function closePopup() {
    $('#imagePopup').remove(); // Menghapus popup dari DOM
  }


  function copyRowData(rowId) {
    var row = $('#formDp_' + rowId);
    var rowData = '';

    row.find('td').each(function() {
      rowData += $(this).text() + '\t'; // Using tab as a separator between values
    });

    // Copy data to clipboard
    var tempTextarea = document.createElement('textarea');
    tempTextarea.value = rowData.trim();
    document.body.appendChild(tempTextarea);
    tempTextarea.select();
    document.execCommand('copy');
    document.body.removeChild(tempTextarea);

    // Show notification or perform other actions
    toastr.success('Data from selected row has been copied.');
  }

  // Fungsi Filter Bank
  function toggleCheckboxes() {
    var checkboxes = document.querySelectorAll(".filter-container input[type='checkbox']");
    var selectAllCheckbox = document.getElementById("select-all");
    checkboxes.forEach(function(checkbox) {
      checkbox.checked = selectAllCheckbox.checked;
    });
  }

  function search() {
    var checkedCheckboxes = document.querySelectorAll(".filter-container input[type='checkbox']:checked");
    var selectedBanks = [];
    checkedCheckboxes.forEach(function(checkbox) {
      if (checkbox.id !== "select-all") {
        selectedBanks.push(checkbox.id.toUpperCase());
      }
    });
    filterData(selectedBanks);
  }
  // function filterData(selectedBanks) {
  //     var tableRows = document.querySelectorAll("#dataContainer tr");
  //     tableRows.forEach(function (row) {
  //         var bankColumn = row.querySelector("td[name='tujuanadmin']");
  //         var bankImage = bankColumn.querySelector("img");
  //         var bank = bankImage ? bankImage.alt.toUpperCase() : "";

  //         if (selectedBanks.includes(bank) || selectedBanks.length === 0) {
  //             row.style.display = "table-row";
  //         } else {
  //             row.style.display = "none";
  //         }
  //     });
  // }
  function filterData(selectedBanks) {
    var tableRows = document.querySelectorAll("#dataContainer tr");
    tableRows.forEach(function(row) {
      var bankColumn = row.querySelector("td[name='tujuanadmin']");

      // Check if bankColumn exists
      if (bankColumn) {
        var bankImage = bankColumn.querySelector("img");
        var bank = bankImage ? bankImage.alt.toUpperCase() : "";

        if (selectedBanks.includes(bank) || selectedBanks.length === 0) {
          row.style.display = "table-row";
        } else {
          row.style.display = "none";
        }
      } else {
        // If the bankColumn is not found, hide the row (or handle as needed)
        row.style.display = "none";
      }
    });
  }


  // Function to format the nominal value as Indonesian Rupiah
  function formatRupiah(nominal) {
    var rupiah = '';
    var numberString = nominal.toString();
    var sisa = numberString.length % 3;
    var thousandsSeparator = '.';
    for (var i = 0; i < numberString.length; i++) {
      rupiah += numberString[i];
      if (i < numberString.length - 1) {
        if ((i + 1) % 3 === sisa) {
          rupiah += thousandsSeparator;
        }
      }
    }
    return 'Rp ' + rupiah;
  }

function copyText(element, type) {
    var text = '';

    // KHUSUS BANK → ambil sebelum "["
    if (type === 'bank') {
        let fullText = $(element).text().trim();

        let pos = fullText.indexOf('[');
        if (pos !== -1) {
            text = fullText.substring(0, pos).trim();
        } else {
            text = fullText;
        }
    }

    // KHUSUS NOMINAL → hapus semua non-digit (Rp, titik, spasi)
    else if (type === 'nominal') {
        let fullText = $(element).text();

        // hasil: "Rp 20.000" → "20000"
        text = fullText.replace(/\D/g, ''); 
    }

    // DEFAULT → copy biasa
    else {
        text = $(element).text().trim();
    }

    // Copy ke clipboard
    var tempInput = $('<input>').val(text).appendTo('body').select();
    document.execCommand('copy');
    tempInput.remove();

    // Notifikasi
    let message = '';

    switch (type) {
        case 'bank':
            message = 'Nama bank ' + text + ' berhasil disalin';
            break;
        case 'nominal':
            message = 'Nominal berhasil disalin: ' + text;
            break;
        default:
            message = 'Teks berhasil disalin';
    }

    toastr.success(message);
}


  // Function to update status via AJAX
  function updateStatus(status, id, username, namaBank, bank, norek, nominal) {
    // Display confirmation dialog
    Swal.fire({
      title: "Apakah Anda ingin memproses form berikut?",
      html: "Username: " + username +
        "<br>Nama Bank: " + namaBank +
        "<br>Nominal: " + formatRupiah(nominal),
      icon: "question",
      showCancelButton: true,
      confirmButtonText: "Proses",
      cancelButtonText: "Batal",
      customClass: {
        container: 'swal-responsive',
        popup: 'swal-popup',
        content: 'swal-content'
      },
      width: 'auto',
    }).then((result) => {
      if (result.isConfirmed) {
        var overlay = document.querySelector('.overlay');
        overlay.style.display = 'flex'; // Tampilkan overlay saat pengiriman data dimulai

        // Perform AJAX request to update status
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "../admin_realtime/proses_form.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
          if (xhr.readyState === 4 && xhr.status === 200) {
            overlay.style.display = 'none';

            // Show success notification using Toastr
            toastr.success(username + " Berhasil Diproses.", "Sukses", {
              closeButton: true,
              timeOut: 3000,
              positionClass: "toast-top-right",
            });
            // Handle response
            console.log(xhr.responseText);
            // You can perform additional actions here if needed
            hideHoldButton(id); // Hide the "Tahan" button

          }
        };
        xhr.send("status=" + status + "&id=" + id);
        // Remove data from local storage for holdButton
        localStorage.removeItem("holdButton_" + id);
      }
    });
  }

  //   // Function to update all statuses to "all proses"
  //   function processAll() {
  //     // Show confirmation notification
  //     Swal.fire({
  //       title: "Apakah Anda ingin memproseskan semua yang sudah ditahan?",
  //       icon: "question",
  //       showCancelButton: true,
  //       confirmButtonText: "Proses",
  //       cancelButtonText: "Batal",
  //       customClass: { 
  //         container: 'swal-responsive',
  //         popup: 'swal-popup',
  //         content: 'swal-content'
  //       },
  //       width: '400px',
  //     }).then((result) => {
  //       if (result.isConfirmed) {
  //         var overlay = document.querySelector('.overlay');
  //         overlay.style.display = 'flex'; // Tampilkan overlay saat pengiriman data dimulai

  //         // Perform AJAX request to update all statuses
  //         var xhr = new XMLHttpRequest();
  //         xhr.open("POST", "../admin_realtime/proses_all_form.php", true);
  //         xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  //         xhr.onreadystatechange = function () {
  //           if (xhr.readyState === 4 && xhr.status === 200) {
  //             overlay.style.display = 'none';

  //             // Show success notification using Toastr
  //             toastr.error(username + "Berhasil All Proses.", "Informasi", {
  //               closeButton: true,
  //               timeOut: 3000,
  //               positionClass: "toast-top-right",
  //             });

  //             // Handle response
  //             console.log(xhr.responseText);
  //             // Reload the page to reflect the updated statuses
  //           }
  //         };
  //         xhr.send("status=proses");
  //                 // Remove data from local storage for holdButton
  //                 localStorage.removeItem("holdButton_" + id);
  //       }
  //     });
  //   }



  function processAll() {
    var checkedCheckboxes = document.querySelectorAll(".filter-container input[type='checkbox']:checked");
    var selectedBanks = [];
    checkedCheckboxes.forEach(function(checkbox) {
      if (checkbox.id !== "select-all") {
        selectedBanks.push(checkbox.id.toUpperCase());
      }
    });

    // Show confirmation notification
    Swal.fire({
      title: "Apakah Anda ingin memproseskan semua yang sudah ditahan?",
      icon: "question",
      showCancelButton: true,
      confirmButtonText: "Proses",
      cancelButtonText: "Batal",
      width: 'auto',
    }).then((result) => {
      if (result.isConfirmed) {
        var overlay = document.querySelector('.overlay');
        overlay.style.display = 'flex'; // Show overlay during data submission

        // Perform AJAX request to update selected statuses
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "../admin_realtime/proses_all_form.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
          if (xhr.readyState === 4 && xhr.status === 200) {
            overlay.style.display = 'none';
            toastr.success("Proses berhasil.", "Informasi", {
              closeButton: true,
              timeOut: 3000,
              positionClass: "toast-top-right",
            });
            console.log(xhr.responseText);
          }
        };
        xhr.send("status=proses&selectedBanks=" + JSON.stringify(selectedBanks));
      }
    });
  }


  // Function to update all statuses to "tolak"
  function rejectRequest(id) {
    // Display prompt dialog for admin note
    Swal.fire({
      title: "Masukkan note admin untuk penolakan:",
      icon: "warning",
      input: "text",
      showCancelButton: true,
      confirmButtonText: "Kirim",
      cancelButtonText: "Batal",
      customClass: {
    popup: 'my-swal-popup',
    title: 'my-swal-title',
    content: 'my-swal-content',
    input: 'my-swal-input',
    actions: 'my-swal-actions',
    confirmButton: 'my-swal-confirm',
    cancelButton: 'my-swal-cancel',
    icon: 'my-swal-icon'
      },
      width: '400px',
      inputValidator: (value) => {},
    }).then((result) => {
      if (result.isConfirmed) {
        var overlay = document.querySelector('.overlay');
        overlay.style.display = 'flex'; // Tampilkan overlay saat pengiriman data dimulai

        var adminNote = result.value;
        // Perform AJAX request to update status and admin note
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "../admin_realtime/proses_form.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
          if (xhr.readyState === 4 && xhr.status === 200) {
            overlay.style.display = 'none';

            // Show success notification using Toastr
            toastr.error(username + "Berhasil Di Tolak.", "Informasi", {
              closeButton: true,
              timeOut: 3000,
              positionClass: "toast-top-right",
            });
            // Handle response
            console.log(xhr.responseText);
            // You can perform additional actions here if needed
            hideHoldButton(id); // Hide the "Tahan" button

          }
        };
        xhr.send("status=tolak&id=" + id + "&admin_note=" + encodeURIComponent(adminNote));
        // Remove data from local storage for holdButton
        localStorage.removeItem("holdButton_" + id);
      }
    });
  }

  // Function to update status to "Tahan"
  function holdRequest(id) {
    // Perform AJAX request to update status to "Tahan"
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "../admin_realtime/tahan_status.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4 && xhr.status === 200) {
        toastr.info("Permintaan berhasil ditahan.", "Informasi", {});
        // Handle response
        console.log(xhr.responseText);
        // Hide the "Tahan" button
        hideHoldButton(id);
        // Show success notification using Toastr
      }
    };
    xhr.send("status=tahan&id=" + id);
    // Store data in local storage for holdButton
    localStorage.setItem("holdButton_" + id, "hidden");
  }
  // Function to check if the "Tahan" button should be hidden
  function isButtonHidden(id) {
    var isHidden = localStorage.getItem("holdButton_" + id);
    return isHidden === "hidden";
  }
  // Function to remove data from local storage for holdButton when the request is processed
  function removeHoldButtonData(id) {
    localStorage.removeItem("holdButton_" + id);
  }
  // Event listener for processing request
  $(document).on("click", ".btn-success", function() {
    var id = $(this).data("id");
    removeHoldButtonData(id);
  });
  // Event listener for rejecting request
  $(document).on("click", ".btn-danger", function() {
    var id = $(this).data("id");
    removeHoldButtonData(id);
  });


  // FUNGSI UNTUK LOGOUT OTOMATIS SAAT TIDAK ADA AKTIFITAS DI PANEL DEPOSIT
  var idleTimeout = 600000; // 1 menit dalam milidetik
  var logoutTimer;

  function resetTimer() {
    clearTimeout(logoutTimer);
    logoutTimer = setTimeout(logout, idleTimeout);
  }

  function logout() {
    // Lakukan tindakan logout di sini
    window.location.href = "../admin/logout.php"; // Ganti dengan URL logout sesuai kebutuhan
  }
  // Panggil fungsi resetTimer() saat tidak terjadi aktivitas pengguna
  document.addEventListener("mousemove", resetTimer);
  document.addEventListener("keydown", resetTimer);
  document.addEventListener("click", resetTimer);
  // Tambahkan jenis aktivitas lainnya yang ingin Anda pantau
</script>