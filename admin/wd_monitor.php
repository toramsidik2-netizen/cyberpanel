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
    background: #fff;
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
    background: #fff;
    border-bottom: 1px solid #e5e7eb;
    vertical-align: middle;
    font-size: 14px;
  }

  .table tr:hover td {
    background: #f9fafb;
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
    color: #fff;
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
</style>
<?php $pageTitle = 'Cyber Panel | Withdtaw Monitor'; ?>

<form class="formtable" style="padding-top: 60px;">
  <div class="col-sm-8">
    <h4 class="page-title"> Withdraw Monitor </h4>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Withdraw</li>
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
        <table id="dataList" class="monitor table table-hover table-list">
          <thead>
            <tr class="table-dark" id="infoTable" style="word-wrap: break-word; white-space: nowrap;">
              <th>No</th>
              <th>COPY</th>
              <th>WAKTU MASUK</th>
              <th>NO TIKET</th>
              <th>USERNAME</th>
              <th>BANK</th>
              <!-- <th>TUJUAN</th>
        <th>POTONGAN</th> -->
              <th>NOMINAL</th>
              <th>STATUS</th>
              <th>AKSI</th>
              <th><button type="button" class="btn btn-success" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;" onclick="processAll()">PROSESALL</button></th>
            </tr>
          </thead>
          <div class="bodyTable">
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
<!-- Ionic Web Components -->
<script type="module" src="https://cdn.jsdelivr.net/npm/@ionic/core/dist/ionic/ionic.esm.js"></script>
<script nomodule src="https://cdn.jsdelivr.net/npm/@ionic/core/dist/ionic/ionic.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ionic/core/css/ionic.bundle.css" />

<script>
  $(document).ready(function() {
    // Buat koneksi WebSocket ke server
    const socket = new WebSocket('wss://wd.cyberpanel.cyou');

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

    // Event handler saat koneksi terbuka
    socket.onopen = () => {
      // console.log('Connected to WebSocket server');
    };

    // Event handler saat menerima pesan dari server
    socket.onmessage = event => {
      const response = JSON.parse(event.data);
      // console.log('Received data:', response);

      // Tampilkan data dalam tabel
      if (response.length > 0) {
        var html = '';
        var no = 1;
        $.each(response, function(index, row) {
          // if (row.status !== 'tahan') {
          if (row.status === 'pending' || row.status === 'tahan' || row.status === 'fail' || row.status === 'menunggu') {
            html += '<tr id="formWd_' + row.id + '" name="formDp" style="word-wrap: break-word; white-space: nowrap; text-align: center; vertical-align: middle;">';
            html += '<td class="px-3 py-2" style="padding: 0px; padding-top: 20px; font-size: 15px;">' + no + '</td>';

            html += '<td class="px-3 py-2" style="padding: 0px;">';
            html += '<button type="button" class="btn btn-light shadow-sm rounded-circle d-flex align-items-center justify-content-center" ';
            html += 'style="width: 45px; height: 45px; transition: transform 0.2s;" ';
            html += 'onclick="copyRowData(' + row.id + ')" ';
            html += 'onmouseover="this.style.transform=\'scale(1.1)\'" onmouseout="this.style.transform=\'scale(1)\'">';
            html += '<i class="fas fa-copy" style="font-size: 20px; color: #007bff;"></i>';
            html += '</button></td>';

            // Misal formatDate(row.tanggal_masuk) mengembalikan "2025-11-23 22:51:25"
            var fullDate = formatDate(row.tanggal_masuk);
            var parts = fullDate.split(' '); // ["2025-11-23", "22:51:25"]
            var tanggal = parts[0];
            var jam = parts[1];
            html += '<td class="px-3 py-2" style="padding: 0px; padding-top: 20px; cursor: pointer; font-size: 1em; font-weight: bold; text-align: center;" onclick="copyText(this, \'tanggal_masuk\')">';
            html += '<div>' + tanggal + '</div>';
            html += '<div>' + jam + '</div>';
            html += '</td>';

            html += '<td class="px-3 py-2" style="padding: 0px; padding-top: 20px; cursor: pointer; font-size: 1em; font-weight: bold;" onclick="copyText(this, \'no_tiket\')">' + row.no_tiket + '</td>';
            html += '<td class="px-3 py-2" style="padding: 0px; padding-top: 20px; cursor: pointer; font-size: 1em; font-weight: bold;" onclick="copyText(this, \'username\')">' + row.username + '</td>';
            html += '<td class="px-3 py-2" style="padding: 0px; padding-top: 5px; cursor: pointer; font-size: 1em; font-weight: bold;" id="bankMemberWd" name="bankMemberWd" onclick="copyText(this, \'bank\')">';
            if (row.bank.includes('BCA')) {
              html += '<img src="../assets/img/bank/bca.png" alt="BCA">';
            } else if (row.bank.includes('BRI')) {
              html += '<img src="../assets/img/bank/bri.png" alt="BRI">';
            } else if (row.bank.includes('BNI')) {
              html += '<img src="../assets/img/bank/bni.png" alt="BNI">';
            } else if (row.bank.includes('MANDIRI')) {
              html += '<img src="../assets/img/bank/mandiri.png" alt="Mandiri">';
            } else if (row.bank.includes('BSI')) {
              html += '<img src="../assets/img/bank/bsi.png" alt="BSI">';
            } else if (row.bank.includes('JENIUS')) {
              html += '<img src="../assets/img/bank/jenius.png" alt="JENIUS">';
            } else if (row.bank.includes('PANIN')) {
              html += '<img src="../assets/img/bank/panin.png" alt="PANIN">';
            } else if (row.bank.includes('PERMATA')) {
              html += '<img src="../assets/img/bank/permata.png" alt="PERMATA">';
            } else if (row.bank.includes('DANA')) {
              html += '<img src="../assets/img/bank/dana.png" alt="DANA">';
            } else if (row.bank.includes('OVO')) {
              html += '<img src="../assets/img/bank/ovo.png" alt="OVO">';
            } else if (row.bank.includes('GOPAY')) {
              html += '<img src="../assets/img/bank/gopay.png" alt="GOPAY">';
            } else if (row.bank.includes('BNC')) {
              html += '<img src="../assets/img/bank/bnc.png" alt="BNC">';
            } else if (row.bank.includes('LINKAJA')) {
              html += '<img src="../assets/img/bank/linkaja.png" alt="LINKAJA">';
            } else if (row.bank.includes('JAGO')) {
              html += '<img src="../assets/img/bank/jago.png" alt="JAGO">';
            } else if (row.bank.includes('SEABANK')) {
              html += '<img src="../assets/img/bank/seabank.png" alt="SEABANK">';
            } else if (row.bank.includes('CMB')) {
              html += '<img src="../assets/img/bank/cmb.png" alt="CMB">';
            } else if (row.bank.includes('OTHERBANK')) {
              html += '<img src="../assets/img/bank/otherbank.png" alt="OTHERBANK">';
            }
            // Misal row.norek = "1234567890"
            html += "<br>" + row.nama_bank + "<br>[<span class='norek-display'>" + addHyphens(row.norek) + "</span>";
            // Simpan norek asli dalam atribut data
            html += "<span class='norek-copy' style='display:none;' data-norek='" + row.norek + "'></span>]</td>";

            // Set warna background status_wd
            let bgColor = "orange";
            if (row.status_wd.toLowerCase().includes("menunggu")) {
              bgColor = "blue";
            } else if (row.status_wd.toLowerCase().includes("fail") || row.status_wd.toLowerCase().includes("gagal")) {
              bgColor = "red";
            }

            html += '<td style="padding: 0px; padding-top: 20px;">';
            html += '<span class="nominal-asli" style="color: red; font-size: 1em; font-weight: bold;">' + formatRupiah1(row.nominal) + '</span>';
            html += '</td>';

            html += '<td class="px-3 py-2" style="padding: 0px; padding-top: 20px;">';
            if (row.status_wd && row.status_wd.trim() !== "") {
              html += '<span class="status_wd" style="background-color: ' + bgColor + '; color: white; font-size: 1em; font-weight: bold; border-radius: 5px; padding: 4px 8px; display: inline-flex; align-items: center; gap: 6px;">';
              html += '<ion-spinner name="circles" style="width:16px; height:16px;"></ion-spinner>';
              html += '<span style="display:inline-block; line-height:16px;">' + row.status_wd + '</span>';
              html += '</span>';
            } else {
              html += ' ';
            }
            html += '</td>';

            // Hanya tampilkan tombol jika status bukan "menunggu"
            if (row.status !== 'menunggu') {
              html += '<td class="px-3 py-2" style="margin-top: 8px;" class="align-left">';
              html += '<button type="button" class="btn btn-success me-2" onclick="updateStatus(\'proses\', ' + row.id + ', \'' + row.username + '\', \'' + row.nama_bank + '\', \'' + row.bank + '\', \'' + row.norek + '\', ' + row.nominal + ')">PROSES</button>';
              html += '<button type="button" class="btn btn-danger" onclick="rejectRequest(' + row.id + ')">TOLAK</button>';
              html += '<div style="text-align: center; margin-top: 6px;">';
              html += '<button type="button" class="btn btn-info" onclick="AutoWd(\'pengiriman\', ' + row.id + ', \'' + row.username + '\', \'' + row.nama_bank + '\', \'' + row.bank + '\', \'' + row.norek + '\', ' + row.nominal + ')">TRX-WD</button>';
              html += '</div>';
              html += '</td>';

              if (!isButtonHidden(row.id)) {
                html += '<td>';
                html += '<button id="holdButton_' + row.id + '" type="button" class="btn btn-secondary" onclick="holdRequest(' + row.id + ')">TAHAN</button>';
                html += '</td>';
              }
            }
            html += '</tr>';
            no++;
          }
        });
        $('#dataContainer').html(html);
      } else {
        $('#dataContainer').html('<tr><td colspan="15">Tidak ada data yang tersedia</td></tr>');
      }
    };

    // Event handler saat koneksi ditutup
    socket.onclose = () => {
      console.log('Disconnected from WebSocket server');
    };
  });

  function copyRowData(rowId) {
    var row = $('#formWd_' + rowId);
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

  function filterData(selectedBanks) {
    var tableRows = document.querySelectorAll("#dataContainer tr");
    tableRows.forEach(function(row) {
      var bankColumn = row.querySelector("td[name='bankMemberWd']");
      var bankImage = bankColumn.querySelector("img");
      var bank = bankImage ? bankImage.alt.toUpperCase() : "";

      if (selectedBanks.includes(bank) || selectedBanks.length === 0) {
        row.style.display = "table-row";
      } else {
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

  // Function to format the nominal value as Indonesian Rupiah
  function formatRupiah1(nominal) {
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
    var text = $(element).text().trim();

    if (type === 'bank') {
      // Ambil norek asli dari elemen tersembunyi
      var originalNorek = $(element).find('.norek-copy').data('norek');
      if (originalNorek) {
        text = originalNorek; // ganti text untuk copy
      }
    }

    var tempInput = $('<input>').val(text).appendTo('body').select();
    document.execCommand('copy');
    tempInput.remove();

    // Menentukan pesan notifikasi berdasarkan jenis data
    var message = '';
    switch (type) {
      case 'no':
        message = 'Nomor berhasil disalin';
        break;
      case 'tanggal_masuk':
        message = 'Tanggal masuk ' + text + ' berhasil disalin';
        break;
      case 'username':
        message = 'Username ' + text + ' berhasil disalin';
        break;
      case 'bank':
        message = 'Nomor rekening berhasil disalin';
        break;
      case 'nominal':
        message = 'Nominal berhasil disalin';
        break;
      case 'no_tiket':
        message = 'No tiket berhasil disalin';
        break;
      default:
        message = 'Teks berhasil disalin ke clipboard';
    }

    toastr.success(message);
  }

  // Function to update status via AJAX
  function updateStatus(status, id, username, namaBank, bank, norek, nominal) {
    // Display confirmation dialog
    Swal.fire({
      title: "Ingin Memproses Withdraw Berikut?",
      html: "Username : " + username +
        "<br>Nama Bank : " + namaBank +
        "<br>Withdraw : " + formatRupiah(nominal),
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
        // Perform AJAX request to update status
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "../admin_realtime/proses_form_wd.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
          if (xhr.readyState === 4 && xhr.status === 200) {
            // Show success notification using Toastr
            toastr.success("Status berhasil diperbarui.", "Sukses", {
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

  // Function to update status via AJAX
  function AutoWd(status, id, username, namaBank, bank, norek, nominal) {
    // Display confirmation dialog
    Swal.fire({
      title: "Ingin Memproses Auto TRX-WD Berikut?",
      html: "Username : " + username +
        "<br>Nama Bank : " + namaBank +
        "<br>Withdraw : " + formatRupiah(nominal),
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
        // Perform AJAX request to update status
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "../admin_realtime/proses_form_auto_wd.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
          if (xhr.readyState === 4 && xhr.status === 200) {
            // Show success notification using Toastr
            toastr.success("Status berhasil diperbarui.", "Sukses", {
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

  // Function to update all statuses to "all proses"
  function processAll() {
    // Show confirmation notification
    Swal.fire({
      title: "Apakah Anda Ingin Memproses Semua Yang Sudah DiTahan?",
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
        // Perform AJAX request to update all statuses
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "../admin_realtime/proses_all_form_wd.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
          if (xhr.readyState === 4 && xhr.status === 200) {
            // Handle response
            console.log(xhr.responseText);
            // Reload the page to reflect the updated statuses
          }
        };
        xhr.send("status=proses");
        // Remove data from local storage for holdButton
        localStorage.removeItem("holdButton_" + id);
      }
    });
  }

  // Function to update all statuses to "tolak"
  function rejectRequest(id) {
    // Display prompt dialog for admin note
    Swal.fire({
      title: "Masukkan Catatan Untuk Penolakan:",
      icon: "warning",
      input: "text",
      showCancelButton: true,
      confirmButtonText: "Tolak",
      cancelButtonText: "Batal",
      customClass: {
        container: 'swal-responsive',
        popup: 'swal-popup',
        content: 'swal-content'
      },
      width: 'auto',
      inputValidator: (value) => {},
    }).then((result) => {
      if (result.isConfirmed) {
        var adminNote = result.value;
        // Perform AJAX request to update status and admin note
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "../admin_realtime/proses_form_wd.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
          if (xhr.readyState === 4 && xhr.status === 200) {
            // Show success notification using Toastr
            toastr.error("Permintaan berhasil ditolak.", "Informasi", {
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
    xhr.open("POST", "../admin_realtime/tahan_status_wd.php", true);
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