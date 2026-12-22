<?php
session_start();

include("../fungsi/koneksi.php");

date_default_timezone_set('Asia/Jakarta');
$current_date = date("Y-m-d");

function formatRupiah($nominal)
{
  $formattedNominal = "Rp " . number_format($nominal, 0, ',', '.');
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

  .table-responsive {
    position: relative;
    /* Perlu diatur relative untuk posisi anak-anak overlay */
  }

  .overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    /* Transparansi overlay */
    color: white;
    font-size: 24px;
    display: none;
    /* Mulai dengan display none */
    justify-content: center;
    align-items: center;
    z-index: 999;
    /* Pastikan overlay tampil di atas konten lain */
  }

  .overlay-content {
    text-align: center;
  }

  .table-processing {
    position: relative;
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
<?php $pageTitle = 'Cyber Panel | Rebet Monitor'; ?>
<?php include("header.php") ?>

<div class="row pb-2" style="padding-top: 80px;">
  <div class="col-sm-9">
    <h4 class="page-title"> Rebet Bonus Manage </h4>
  </div>
</div>

<table class="table table-bordered max-width-900px ">
  <tbody>
    <tr>
      <th scope="col" class="padding-10 uppercase font-bold font-size-10px form-caption">Tanggal Periode</th>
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
      <th scope="col" class="padding-10 uppercase font-bold font-size-10px form-caption">Type Provider</th>
      <td colspan="2">
        <select id="TypeProvider" class="form-control max-width-200px inline-block">
          <option selected="" value="">Default</option>
          <option value="SL">Slot</option>
          <option value="LC"> Casino </option>
          <option value="SB"> SBOSports </option>
          <option value="FH"> Fishing </option>
          <option value="OT"> Other </option>
        </select>
      </td>
    </tr>
    <tr class="search-pl filter-ref">
      <th scope="col" class="padding-10 uppercase font-bold font-size-10px form-caption">Minimal Turnover</th>
      <td id="byusnm" colspan="2">
        <div class="col-sm-4 col-md-12 padding-0">
          <input type="number" class="form-control max-width-200px" id="TotalTo" placeholder="Minimal Turnover Rebet" required>
          <div id="TotalToref"></div>
        </div>
      </td>
    </tr>
    <tr class="search-pl filter-ref">
      <th scope="col" class="padding-10 uppercase font-bold font-size-10px form-caption">Total Bonus</th>
      <td id="byusnm" colspan="2">
        <div class="col-sm-4 col-md-12 padding-0">
          <input type="number" class="form-control max-width-200px" id="TotalBonus" placeholder="Total Bonus Yang Di Berikan" required>
          <div id="TotalBonusref"></div>
        </div>
      </td>
    </tr>
    <tr class="search-pl filter-order-lmt ">
      <th scope="col" class="padding-10 uppercase font-bold font-size-10px form-caption">Catatan Bonus</th>
      <td colspan="2">
        <select id="note" class="form-control max-width-200px inline-block">
          <option selected="" value="">Default</option>
          <option value="BONUS ROLLINGAN 0.7%">Bonus Rollingan 0.7%</option>
          <option value="BONUS CASHBACK 0.5%"> Bonus Cashback 0.5%</option>
        </select>
      </td>
    </tr>
    <tr>
      <td scope="col" class="padding-10 uppercase form-caption"></td>
      <td colspan="2">
        <button type="button" id="TambahBonus" class="btn btn-primary waves-effect waves-light">Tambah Bonus</button>
      </td>
    </tr>
  </tbody>
</table>

<div class="table-responsive">
  <table id="dataList" user-lvl="5" data-report="pl" class="table table-hover table-bordered" data-tier="2" style="border: 1px;">
    <thead id="ag-head" class="table-dark" style="border-color: white;">
      <tr class="header-sub">
        <th scope="col" rowspan="2" style="text-align: center;"> No </th>
        <th scope="col" rowspan="2" style="text-align: center;"> Periode Awal</th>
        <th scope="col" rowspan="2" style="text-align: center;"> Periode Akhir </th>
        <th scope="col" rowspan="2" style="text-align: center;"> Username </th>
        <th scope="col" style="text-align: center;"> Type Provider </th>
        <th scope="col" style="text-align: center;"> Total Turnover </th>
        <th scope="col" style="text-align: center;"> Total Bonus </th>
        <th scope="col" style="text-align: center;"> Note </th>
        <th scope="col" style="text-align: center;">
          <button type="button" id="prosesAllBtn" class="btn btn-success" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;">PROSES ALL</button>
        </th>
      </tr>
    </thead>
    <tbody>
<?php
$totalTurnover  = 0;
$totalBonusAll  = 0;

/* =====================
   PARAMETER GET
===================== */
$TotalTo       = isset($_GET['TotalTo']) ? (float)$_GET['TotalTo'] : 0;
$strDate       = $_GET['strDate'] ?? '';
$endDate       = $_GET['endDate'] ?? '';
$typeProvider  = $_GET['TypeProvider'] ?? '--';
$MinimalBonus  = isset($_GET['TotalBonus']) ? (float)$_GET['TotalBonus'] : 0;
$note          = $_GET['note'] ?? '';

if ($strDate && $endDate) {

    // FORMAT DATETIME
    $startDate = $strDate . " 00:00:00";
    $endDate   = $endDate . " 23:59:59";

    /* =====================
       QUERY UTAMA
    ===================== */
    $sql = "
        SELECT 
            bh.Username, 
            SUM(bh.Turnover) AS TotalTurnover
        FROM bet_history bh
        WHERE bh.tanggal_masuk BETWEEN ? AND ?
        AND bh.Status = 1

        -- CEK DP HISTORY (SUDAH DAPAT PROMO ATAU BELUM)
        AND NOT EXISTS (
            SELECT 1
            FROM dp_history dp
            WHERE dp.username = bh.username
            AND dp.tanggal_update BETWEEN ? AND ?
            AND dp.promo_id IS NOT NULL
            AND dp.promo_id != ''
        )
    ";

    // FILTER PROVIDER
    if ($typeProvider != '--') {
        $sql .= " AND bh.Type = ?";
    }

    $sql .= " GROUP BY bh.Username";

    /* =====================
       PREPARE & BIND
    ===================== */
    $stmt = $koneksi->prepare($sql);

    if ($typeProvider != '--') {
        $stmt->bind_param(
            "sssss",
            $startDate,
            $endDate,
            $startDate,
            $endDate,
            $typeProvider
        );
    } else {
        $stmt->bind_param(
            "ssss",
            $startDate,
            $endDate,
            $startDate,
            $endDate
        );
    }

    $stmt->execute();
    $result = $stmt->get_result();

    /* =====================
       OUTPUT DATA
    ===================== */
    if ($result->num_rows > 0) {
        $i = 1;
        while ($row = $result->fetch_assoc()) {

            $turnover = (float)$row['TotalTurnover'];

            // SYARAT MINIMAL TURNOVER
            if ($turnover < $TotalTo) continue;

            $bonus = $turnover * ($MinimalBonus / 100);

            $totalTurnover  += $turnover;
            $totalBonusAll += $bonus;
            ?>
            <tr>
                <td class="text-center"><?= $i++ ?></td>
                <td class="text-center"><?= htmlspecialchars($strDate) ?></td>
                <td class="text-center"><?= htmlspecialchars($endDate) ?></td>
                <td class="text-center"><?= htmlspecialchars($row['Username']) ?></td>
                <td class="text-center"><?= convertTypeProvider($typeProvider) ?></td>
                <td class="text-center"><?= number_format($turnover) ?></td>
                <td class="text-center"><?= number_format($bonus) ?></td>
                <td class="text-center"><?= htmlspecialchars($note) ?></td>
                <td class="text-center text-success"><b>VALID</b></td>
            </tr>
            <?php
        }
    } else {
        echo "<tr><td colspan='9' class='text-center'>Tidak ada data</td></tr>";
    }

    $stmt->close();

} else {
    echo "<tr><td colspan='9' class='text-center'>Periode belum dipilih</td></tr>";
}

/* =====================
   FUNGSI PROVIDER
===================== */
function convertTypeProvider($typeProvider) {
    $map = [
        "SL" => "Slot",
        "LC" => "Live Casino",
        "SB" => "Sport Book",
        "FH" => "Fishing",
        "OT" => "Other"
    ];
    return $map[$typeProvider] ?? "All Provider";
}
?>

    </tbody>
    <tfoot>
      <tr>
        <td colspan="5" style="text-align: center;"><strong>Total</strong></td>
        <td style="text-align: center;"><strong><?php echo number_format($totalTurnover); ?></strong></td>
        <td style="text-align: center;"><strong><?php echo number_format($totalBonusAll); ?></strong></td>
        <td colspan="2"></td>
      </tr>
    </tfoot>
  </table>
  <div class="overlay">
    <div class="overlay-content">Sedang Di Proses...</div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Mendapatkan elemen-elemen yang dibutuhkan
    var TotalToInput = document.getElementById('TotalTo');
    var strDateInput = document.getElementById('strDate');
    var endDateInput = document.getElementById('endDate');
    var TypeProviderSelect = document.getElementById('TypeProvider'); // Tambahkan elemen TypeProvider
    var TotalBonusInput = document.getElementById('TotalBonus'); // Tambahkan elemen TotalBonus
    var TambahBonus = document.getElementById('TambahBonus');
    var NoteSelect = document.getElementById('note'); // Tambahkan elemen note

    // Menambahkan event listener pada tombol pencarian
    TambahBonus.addEventListener('click', function() {
      // Mendapatkan nilai dari input TotalTo, strDate, endDate, TypeProvider, dan TotalBonus
      var TotalTo = TotalToInput.value.trim();
      var strDate = strDateInput.value;
      var endDate = endDateInput.value;
      var TypeProvider = TypeProviderSelect.value; // Mendapatkan nilai TypeProvider yang dipilih
      var TotalBonus = TotalBonusInput.value.trim(); // Mendapatkan nilai TotalBonus
      var Note = NoteSelect.value; // Mendapatkan nilai note yang dipilih

      if (TotalTo === '') {
        toastr.error('Mohon isi Minimal Turnover sebelum melanjutkan.'); // Tampilkan pesan error menggunakan Toastr jika TotalTo kosong
        return; // Hentikan eksekusi jika TotalTo kosong
      }
      if (TotalBonus === '') {
        toastr.error('Mohon isi Total Bonus sebelum melanjutkan.'); // Tampilkan pesan error menggunakan Toastr jika TotalBonus kosong
        return; // Hentikan eksekusi jika TotalBonus kosong
      }
      if (TypeProvider === '') {
        toastr.error('Mohon Pilih Type Provider sebelum melanjutkan.'); // Tampilkan pesan error menggunakan Toastr jika TotalBonus kosong
        return; // Hentikan eksekusi jika TotalBonus kosong
      }
      if (Note === '') {
        toastr.error('Mohon Pilih Catatan Bonus sebelum melanjutkan.'); // Tampilkan pesan error menggunakan Toastr jika TotalBonus kosong
        return; // Hentikan eksekusi jika TotalBonus kosong
      }

      // Membuat URL baru dengan menambahkan parameter TotalTo, strDate, endDate, TypeProvider, dan TotalBonus
      var newUrl = window.location.origin + window.location.pathname +
        '?TotalTo=' + encodeURIComponent(TotalTo) +
        '&strDate=' + encodeURIComponent(strDate) +
        '&endDate=' + encodeURIComponent(endDate) +
        '&TypeProvider=' + encodeURIComponent(TypeProvider) +
        '&TotalBonus=' + encodeURIComponent(TotalBonus) +
        '&note=' + encodeURIComponent(Note); // Tambahkan parameter note ke URL

      // Mengarahkan ke URL baru
      window.location.href = newUrl;
    });

    // Mengambil nilai parameter TotalTo, strDate, endDate, TypeProvider, dan TotalBonus dari URL (jika ada)
    var urlParams = new URLSearchParams(window.location.search);
    var TotalToParam = urlParams.get('TotalTo');
    var strDateParam = urlParams.get('strDate');
    var endDateParam = urlParams.get('endDate');
    var TypeProviderParam = urlParams.get('TypeProvider'); // Mendapatkan nilai TypeProvider dari parameter URL
    var TotalBonusParam = urlParams.get('TotalBonus'); // Mendapatkan nilai TotalBonus dari parameter URL
    var NoteParam = urlParams.get('note'); // Mendapatkan nilai note dari parameter URL

    // Jika parameter TotalTo, strDate, endDate, TypeProvider, dan TotalBonus ada, set nilai input sesuai dengan nilai parameter
    if (TotalToParam) {
      TotalToInput.value = TotalToParam;
    }
    if (strDateParam) {
      strDateInput.value = strDateParam;
    }
    if (endDateParam) {
      endDateInput.value = endDateParam;
    }
    if (TypeProviderParam) {
      TypeProviderSelect.value = TypeProviderParam; // Set nilai TypeProvider sesuai dengan nilai parameter URL
    }
    if (TotalBonusParam) {
      TotalBonusInput.value = TotalBonusParam; // Set nilai TotalBonus sesuai dengan nilai parameter URL
    }
    if (NoteParam) {
      NoteSelect.value = NoteParam; // Set nilai note sesuai dengan nilai parameter URL
    }
  });
</script>
<script>
  document.getElementById("prosesAllBtn").addEventListener("click", function() {
    // Konfirmasi menggunakan SweetAlert sebelum mengirim data
    Swal.fire({
      title: 'Anda yakin ingin melanjutkan proses?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Proses',
      cancelButtonText: 'Batal',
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
    }).then((result) => {
      if (result.isConfirmed) {
        var overlay = document.querySelector('.overlay');
        overlay.style.display = 'flex'; // Tampilkan overlay saat pengiriman data dimulai

        var tableRows = document.querySelectorAll("#dataList tbody tr");
        var dataToSend = [];

        tableRows.forEach(function(row) {
          var periode_awal = row.querySelector("td:nth-child(2)").textContent.trim();
          var periode_akhir = row.querySelector("td:nth-child(3)").textContent.trim();
          var username = row.querySelector("td:nth-child(4)").textContent.trim();
          var type_provider = row.querySelector("td:nth-child(5)").textContent.trim();
          var total_turnover_str = row.querySelector("td:nth-child(6)").textContent.trim().replace(/[^0-9.-]+/g, ""); // Hapus karakter non-numerik
          var total_bonus_str = row.querySelector("td:nth-child(7)").textContent.trim().replace(/[^0-9.-]+/g, ""); // Hapus karakter non-numerik
          var note = row.querySelector("td:nth-child(8)").textContent.trim();

          var total_turnover = parseFloat(total_turnover_str); // Konversi teks menjadi nilai float
          var total_bonus = parseFloat(total_bonus_str); // Konversi teks menjadi nilai float

          var rowData = {
            'periode_awal': periode_awal,
            'periode_akhir': periode_akhir,
            'username': username,
            'type_provider': type_provider,
            'total_turnover': total_turnover,
            'total_bonus': total_bonus,
            'note': note,
          };
          dataToSend.push(rowData);
        });

        // Kirim data ke server menggunakan Ajax
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "../admin_realtime/bonus-rebet.php", true);
        xhr.setRequestHeader("Content-Type", "application/json");
        xhr.onreadystatechange = function() {
          if (xhr.readyState === 4) {
            overlay.style.display = 'none';
            if (xhr.status === 200) {
              // Jika pengiriman berhasil
              toastr.success('Bonus Berhasil Di Kirim Ke Member');
            } else {
              // Jika terjadi kesalahan
              toastr.error('Terjadi kesalahan saat memproses bonus.');
            }
          }
        };
        xhr.send(JSON.stringify(dataToSend));
      }
    });
  });
</script>


<?php include("footer.php"); ?>