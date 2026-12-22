<?php
session_start();

include("../fungsi/koneksi.php");

date_default_timezone_set('Asia/Jakarta');
$current_date = date("Y-m-d");

function formatRupiah($nominal)
{
  $formattedNominal = number_format($nominal, 0, ',', '.');
  return $formattedNominal;
}

function addHyphens($str)
{
  if (strlen($str) === 10) {
    $str = substr($str, 0, 3) . "-" . substr($str, 3, 3) . "-" . substr($str, 6);
  } else if (strlen($str) === 15) {
    $str = substr($str, 0, 3) . "-" . substr($str, 3, 4) . "-" . substr($str, 7, 4) . "-" . substr($str, 11);
  } else if (strlen($str) === 13) {
    $str = substr($str, 0, 3) . "-" . substr($str, 3, 3) . "-" . substr($str, 6, 3) . "-" . substr($str, 9);
  } else if (strlen($str) === 12) {
    $str = substr($str, 0, 4) . "-" . substr($str, 4, 4) . "-" . substr($str, 8, 4);
  } else if (strlen($str) > 15) {
    $str = substr($str, 0, 3) . "-" . substr($str, 3, 4) . "-" . substr($str, 7, 4) . "-" . substr($str, 11, 4) . "-" . substr($str, 15);
  } else if (strlen($str) > 13) {
    $str = substr($str, 0, 3) . "-" . substr($str, 3, 3) . "-" . substr($str, 6, 3) . "-" . substr($str, 9, 4) . "-" . substr($str, 13);
  } else if (strlen($str) > 12) {
    $str = substr($str, 0, 4) . "-" . substr($str, 4, 4) . "-" . substr($str, 8, 4) . "-" . substr($str, 12);
  } else if (strlen($str) > 10) {
    $str = substr($str, 0, 3) . "-" . substr($str, 3, 3) . "-" . substr($str, 6, 4) . "-" . substr($str, 10);
  }
  return $str;
}

// Cek apakah parameter username, strDate, dan endDate sudah diset
if (isset($_GET['username']) && isset($_GET['strDate']) && isset($_GET['endDate'])) {
  $username = $_GET['username'];
  $strDate = $_GET['strDate'];
  $endDate = $_GET['endDate'];
  $note = $_GET['orderBy'];

  // Inisialisasi variabel query
  $query_member_transfer = "";

  // Cek apakah parameter username tidak kosong
  if (!empty($_GET['username'])) {
    $username = $_GET['username'];
    // Query untuk mengambil data dari bet_history sesuai dengan username, strDate, dan endDate
    $query_member_transfer = "SELECT * FROM rebet_history WHERE username = '$username' AND note = '$note' AND tanggal_masuk >= '$strDate' AND tanggal_masuk <= '$endDate 23:59:59' ORDER BY `id` DESC";
  } else {
    // Query untuk mengambil semua data jika parameter username kosong atau tidak diset
    $query_member_transfer = "SELECT * FROM rebet_history WHERE tanggal_masuk >= '$strDate' AND note = '$note' AND tanggal_masuk <= '$endDate 23:59:59' ORDER BY `id` DESC";
  }

  // Jalankan kueri
  $result_member_transfer = $koneksi->query($query_member_transfer);
}
?>

<style>
  ion-icon {
    font-size: 34px;
  }

  .formtable {
    padding: 0;
    display: block;
  }

  /* Gaya untuk tabel responsif */
  .table-responsive {
    overflow-x: auto;
  }

  .table-responsive table {
    border: 1px solid black;
  }

  /* Gaya untuk sel header dengan class "table-info" */
  .table #info {
    text-align: center;
    justify-content: center;
    font-size: 13px;
    font-weight: bold;
  }

  /* Gaya untuk checkbox-container */
  .checkbox-container {
    align-items: center;
    margin-top: -5px;
    margin-bottom: -5px;
    font-size: 12px;
    font-weight: bold;
  }

  .table-primary th {
    color: #333;
    text-align: center;
    margin-bottom: 0px;
    font-size: 15px;
  }

  .monitor {
    text-align: center;
    justify-content: center;
    margin: 0px;
    padding: 0px;
  }

  #dataContainer {
    color: #333;
    text-align: center;
    margin-bottom: 0px;
    font-size: 13px;
  }

  #dataContainer tr {
    border-bottom: 1px solid black;
    padding: 0px;
    margin: 0px;
  }

  .btn {
    display: inline-block;
    font-weight: 400;
    text-align: center;
    white-space: nowrap;
    vertical-align: middle;
    user-select: none;
    border: 1px solid transparent;
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    line-height: 1.5;
    border-radius: 15px;
    transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out,
      border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
  }

  .btn-success {
    color: #fff;
    background-color: #28a745;
    border-color: #28a745;
    margin-right: 10px;
    width: 100px;
  }

  .btn-danger {
    color: #fff;
    background-color: #dc3545;
    border-color: #dc3545;
    width: 100px;
  }

  .btn-secondary {
    color: #fff;
    background-color: #6c757d;
    border-color: #6c757d;
  }

  #infoTable th {
    padding-top: 1px;
    font-size: 12px;
    position: relative;
    text-align: center;
    justify-content: center;
    padding-bottom: -2px;
  }

  @media (max-width: 1091px) {

    .btn-success,
    .btn-danger {
      margin-top: 5px;
    }

    .btn-danger {
      margin-top: 5px;
      margin-right: 10px;
    }

    .btn-secondary {
      margin-top: 25px;
    }
  }

  @media (max-width: 440px) {
    .select-all {
      font-size: 9px;
    }

    .btn-secondary {
      margin-top: 25px;
    }
  }
</style>
<?php $pageTitle = 'Cyber Panel | Rebet History'; ?>
<?php include("header.php") ?>

<div class="row pb-2" style="padding-top: 80px;">
  <div class="col-sm-9">
    <h4 class="page-title"> Report Win Lose Player </h4>
  </div>
</div>

<table class="table table-bordered max-width-900px ">
  <tbody>
    <tr>
      <th scope="col" class="padding-10 uppercase font-bold font-size-10px form-caption">Tanggal</th>
      <td colspan="2">
        <div id="daterange-picker" class="col-sm-4 col-md-12 padding-0 min-width-350px">
          <div class="input-daterange input-group">
            <input type="date" class="form-control max-width-150px" name="strDate" id="strDate" placeholder="Start Date" value="<?php echo $current_date ?>">
            <div class="input-group-prepend"> <span class="input-group-text font-size-12px"> Sampai </span>
            </div>
            <input type="date" class="form-control max-width-150px" name="endDate" id="endDate" placeholder="End Date" value="<?php echo $current_date ?>">
          </div>
        </div>
      </td>
    </tr>
    <tr class="search-pl filter-order-lmt ">
      <th scope="col" class="padding-10 uppercase font-bold font-size-10px form-caption">Catatan Bonus</th>
      <td colspan="2">
        <select id="orderBy" class="form-control max-width-200px inline-block">
          <option selected="" value="">Default</option>
          <option value="BONUS ROLLINGAN 0.7%">Bonus Rollingan 0.7%</option>
          <option value="BONUS CASHBACK 0.5%"> Bonus Cashback 0.5%</option>
        </select>
      </td>
    </tr>
    <tr class="search-pl filter-ref">
      <th scope="col" class="padding-10 uppercase font-bold font-size-10px form-caption">Username</th>
      <td id="byusnm" colspan="2">
        <div class="col-sm-4 col-md-12 padding-0">
          <input type="text" class="form-control max-width-200px" id="username" placeholder="">
          <div id="usernameref"></div>
        </div>
      </td>
    </tr>
    <tr class="search-pl filter-order-lmt ">
      <th scope="col" class="padding-10 uppercase font-bold font-size-10px form-caption">Type Provider</th>
      <td colspan="2">
        <select id="TypeProvider" class="form-control max-width-200px inline-block">
          <option selected="" value="">Default</option>
          <option value="Slot">Slot</option>
          <option value="Live Casino"> Casino </option>
          <option value="Sport Book"> SBOSports </option>
          <option value="Fishing"> Fishing </option>
          <option value="Other"> Other </option>
        </select>
      </td>
    </tr>
    <tr>
      <td scope="col" class="padding-10 uppercase form-caption"></td>
      <td colspan="2">
        <button type="button" id="searchButton" class="btn btn-primary waves-effect waves-light">Search</button>
      </td>
    </tr>
  </tbody>
</table>

<div class="table-responsive">
  <table id="dataList" user-lvl="5" data-report="pl" class="table table-hover table-bordered" data-tier="2" style="border: 1px;">
    <thead id="ag-head" class="table-dark" style="border-color: white;">
      <tr class="header-sub " style="word-wrap: break-word; white-space: nowrap;">
        <th scope="col" rowspan="1" style="text-align: center;"> No </th>
        <th scope="col" rowspan="1" style="text-align: center;"> Periode Awal</th>
        <th scope="col" rowspan="2" style="text-align: center;"> Periode Akhir </th>
        <th scope="col" rowspan="1" style="text-align: center;">Username </th>
        <th scope="col" rowspan="1" style="text-align: center;">Type Provider </th>
        <th scope="col" rowspan="1" style="text-align: center;"> Proses Oleh </th>
        <th scope="col" rowspan="1" style="text-align: center;"> Catatan Bonus </th>
        <th scope="col" rowspan="1" style="text-align: center;"> Total Turnover </th>
        <th scope="col" rowspan="1" style="text-align: center;"> Total Bonus </th>
        <th scope="col" rowspan="1" style="text-align: center;"> Status </th>
      </tr>
    </thead>
    <tbody>
      <?php
      // Periksa apakah ada hasil dari kueri
      if (isset($result_member_transfer) && $result_member_transfer->num_rows > 0) {
        $no = 1;
        $total_turnover_sum = 0; // Inisialisasi variabel untuk total turnover
        $total_bonus_sum = 0; // Inisialisasi variabel untuk total bonus

        // Loop melalui setiap baris hasil
        while ($row = $result_member_transfer->fetch_assoc()) {
          // Tambahkan baris baru ke dalam elemen tbody
          echo "<tr data-typeProvider='" . $row['type_provider'] . "'>";
          echo "<td style='text-align:center;'>" . $no . "</td>";
          echo "<td style='text-align:center;'>" . $row['periode_awal'] . "</td>";
          echo "<td style='text-align:center;'>" . $row['periode_akhir'] . "</td>";
          echo "<td style='text-align:center;'>" . $row['username'] . "</td>";
          echo "<td style='text-align:center;'>" . $row['type_provider'] . "</td>";
          echo "<td style='text-align:center;'>" . $row['proses_oleh'] . "</td>";
          echo "<td style='text-align:center;'>" . $row['note'] . "</td>";
          echo "<td style='text-align:center;'>" . formatRupiah($row['total_turnover']) . "</td>";
          echo "<td style='text-align:center;'>" . formatRupiah($row['total_bonus']) . "</td>";
          echo "<td style='text-align:center;'>" . $row['status'] . "</td>";
          echo "</tr>";

          // Tambahkan nilai turnover dan bonus ke dalam total
          $total_turnover_sum += $row['total_turnover'];
          $total_bonus_sum += $row['total_bonus'];

          $no++;
        }
        // Tampilkan baris untuk total turnover dan bonus
        echo "<tr id='totalRow'>";
        echo "<td colspan='7' style='text-align:center; font-weight:bold;'>Total</td>";
        echo "<td style='text-align:center; font-weight:bold;'>" . formatRupiah($total_turnover_sum) . "</td>";
        echo "<td colspan='2' style='text-align:center; font-weight:bold;'>" . formatRupiah($total_bonus_sum) . "</td>";
        echo "</tr>";
      } else {
        // Tampilkan pesan jika tidak ada data yang ditemukan
        echo "<tr class='no-data'><td colspan='10' style='text-align:center;'>Data Tidak Tersedia</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Mendapatkan elemen-elemen yang dibutuhkan
    var usernameInput = document.getElementById('username');
    var strDateInput = document.getElementById('strDate');
    var endDateInput = document.getElementById('endDate');
    var searchButton = document.getElementById('searchButton');
    var orderBySelect = document.getElementById('orderBy');

    // Menambahkan event listener pada tombol pencarian
    searchButton.addEventListener('click', function() {
      // Mendapatkan nilai dari input username, strDate, dan endDate
      var username = usernameInput.value.trim();
      var strDate = strDateInput.value;
      var endDate = endDateInput.value;
      var orderBy = orderBySelect.value;

      // Validasi untuk Catatan Bonus
      if (orderBy === '') {
        Swal.fire({
          icon: 'info',
          title: 'Oops...',
          text: 'Silahkan pilih Catatan Bonus!',
        });
        return; // Hentikan eksekusi jika orderBy kosong
      }

      // Membuat URL baru dengan menambahkan parameter username, strDate, dan endDate
      var newUrl = window.location.origin + window.location.pathname +
        '?username=' + encodeURIComponent(username) +
        '&strDate=' + encodeURIComponent(strDate) +
        '&endDate=' + encodeURIComponent(endDate) +
        '&orderBy=' + encodeURIComponent(orderBy);

      // Mengarahkan ke URL baru
      window.location.href = newUrl;
    });

    // Mengambil nilai parameter username, strDate, dan endDate dari URL (jika ada)
    var urlParams = new URLSearchParams(window.location.search);
    var usernameParam = urlParams.get('username');
    var strDateParam = urlParams.get('strDate');
    var endDateParam = urlParams.get('endDate');
    var orderByParam = urlParams.get('orderBy');

    // Jika parameter username, strDate, dan endDate ada, set nilai input sesuai dengan nilai parameter
    if (usernameParam) {
      usernameInput.value = usernameParam;
    }
    if (strDateParam) {
      strDateInput.value = strDateParam;
    }
    if (endDateParam) {
      endDateInput.value = endDateParam;
    }
    if (orderByParam) {
      orderBySelect.value = orderByParam; // Set nilai orderBy sesuai dengan nilai parameter URL
    }
  });

  document.addEventListener('DOMContentLoaded', function() {
    var typeProviderSelect = document.getElementById('TypeProvider');

    typeProviderSelect.addEventListener('change', function() {
      var selectedType = this.value;
      var rows = document.querySelectorAll('#dataList tbody tr');
      var totalRow = document.getElementById('totalRow');
      var noDataRow = document.querySelector('.no-data');
      var hasVisibleRows = false;

      rows.forEach(function(row) {
        if (row !== noDataRow && row !== totalRow) {
          var typeProvider = row.getAttribute('data-typeProvider');

          if (selectedType === '' || selectedType === typeProvider) {
            row.style.display = '';
            hasVisibleRows = true;
          } else {
            row.style.display = 'none';
          }
        }
      });

      // Show or hide the total row based on whether any rows are visible
      if (hasVisibleRows) {
        totalRow.style.display = '';
        if (noDataRow) noDataRow.style.display = 'none';
      } else {
        totalRow.style.display = 'none';
        if (noDataRow) noDataRow.style.display = '';
      }
    });
  });
</script>

<?php include("footer.php"); ?>