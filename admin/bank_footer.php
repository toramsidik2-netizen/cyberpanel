<?php
session_start();

include("../fungsi/koneksi.php");

// Periksa apakah ada permintaan POST dari formulir
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Mendapatkan tanggal dan waktu saat ini
  date_default_timezone_set('Asia/Jakarta');
  $tanggal_update = date('Y-m-d H:i:s');

  // Iterate over each row's data
  foreach ($_POST['status'] as $index => $Bank) {
    $Status = $_POST['status'][$index];
    $id = $_POST['id'][$index]; // Retrieve the 'id' from the form data

    // Siapkan query SQL untuk memperbarui data
    $sql = "UPDATE bankfooter SET Bank=?, Status=? WHERE id=?";

    // Persiapkan statement SQL
    $stmt = $koneksi->prepare($sql);

    // Bind parameter ke statement
    $stmt->bind_param("ssi", $Bank, $Status, $id);

    // Eksekusi statement
    if ($stmt->execute()) {
      // Data berhasil diperbarui di database
      $pesan = 'Google Sheet Berhasil Di Perbaharui.';
    } else {
      // Gagal memperbarui data di database
      $pesan = 'Gagal memperbarui data di database: ' . $koneksi->error;
    }

    // Tutup statement
    $stmt->close();
  }

  // Tutup koneksi
  $koneksi->close();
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

  .custom-select {
    width: 200px;
    padding: 5px;
    border-radius: 5px;
  }

  /* Color for the selected option */
  .custom-select.online {
    color: green;
  }

  .custom-select.offline {
    color: red;
  }
</style>
<?php $pageTitle = 'Cyber Panel | Bank Footer'; ?>
<?php include("header.php") ?>

<!-- Tampilkan notifikasi Toastr jika ada -->
<?php if (!empty($pesan)) : ?>
  <script>
    // Tampilkan pesan notifikasi Toastr
    toastr.success('<?php echo $pesan; ?>');
  </script>
<?php endif; ?>

<div class="container-fluid">

  <!--Start Content-->

  <!-- Breadcrumb-->
  <div class="row pt-2 pb-2">
    <div class="col-sm-9 mt-5">
      <h4 class="page-title">Bank Footer Management System</h4>
      <ol class="breadcrumb">
        <li class="breadcrumb-item">Bank Footer</li>
      </ol>
    </div>
    <div class="col-sm-3">
      <div class="btn-group float-sm-right">

      </div>
    </div>
  </div>
  <!-- End Breadcrumb-->
  <!-- start of the row -->
  <div class="row">
    <div class="">
      <div class="card">
        <div class="table-responsive">
          <form id="google_sheet" action="Bank-Footer" method="post">
            <table class="table-bordered table border-top">
              <thead style="word-wrap: break-word; white-space: nowrap;">
                <tr>
                  <td colspan="5" class="card-header padding-5 uppercase text-center" style="background-color: black; color: white;">Status Bank Footer</td>
                </tr>
                <tr>
                  <th colspan="1" style="text-align: center;">NO</th>
                  <th colspan="1" style="text-align: center;">ID</th>
                  <th colspan="1" style="text-align: center;">BANK</th>
                  <th colspan="1" style="text-align: center;">IMAGE</th>
                  <th colspan="1" style="text-align: center;">STATUS</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $queryGoogleSheet = mysqli_query($koneksi, "SELECT * FROM bankfooter");
                $rowIndex = 1;
                while ($rowGoogleSheet = mysqli_fetch_assoc($queryGoogleSheet)) {
                  echo '<tr>';
                  echo '<td style="text-align: center;">' . $rowIndex . '</td>'; // Add the row number
                  foreach ($rowGoogleSheet as $key => $value) {
                    $uniqueId = strtolower($key) . '_' . $rowIndex; // Create a unique ID for each row
                    echo '<td>';
                    if (strtolower($key) == 'status') {
                      echo '<select class="form-control custom-select" id="' . $uniqueId . '" name="' . strtolower($key) . '[' . $rowIndex . ']" disabled="disabled">';
                      echo '<option value="Online"' . ($value == 'Online' ? ' selected' : '') . '>Online</option>';
                      echo '<option value="Offline"' . ($value == 'Offline' ? ' selected' : '') . '>Offline</option>';
                      echo '</select>';
                    } else if ($key == 'id') {
                      // Include the 'id' as a hidden input field
                      echo '<span id="' . $uniqueId . '">' . $value . '</span>';
                      echo '<input type="hidden" name="id[' . $rowIndex . ']" value="' . $value . '" >';
                    } else if ($key == 'Image') {
                      echo '<img src="' . $value . '" alt="' . strtoupper($key) . '" id="' . $uniqueId . '" class="form-control" style="max-width: 30%; display: block; margin-left: auto; margin-right: auto;" />';
                    } else {
                      echo '<input type="text" class="form-control" id="' . $uniqueId . '" name="' . strtolower($key) . '[' . $rowIndex . ']" placeholder="' . strtoupper($key) . '" value="' . $value . '" disabled="disabled">';
                    }
                    echo '</td>';
                  }
                  echo '</tr>';
                  $rowIndex++;
                }
                ?>
              </tbody>
              <tfoot>
                <tr>
                  <td scope="col" class="uppercase font-bold max-width-170px font-size-10px border-none"></td>
                  <td class="border-none" colspan="1">
                    <button type="button" id="googlesheetedit" class="btn btn-primary waves-effect waves-light float-right">
                      <i class="fas fa-edit"></i> Edit
                    </button>
                    <button type="submit" id="googlesheetsave" class="btn btn-primary waves-effect waves-light float-right" hidden="">
                      <i class="fas fa-save"></i> Save
                    </button>
                  </td>
                </tr>
              </tfoot>
            </table>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- end of the row -->

  <script type="text/javascript">
    $(document).ready(function() {
      $("#googlesheetedit").click(function() {
        document.getElementById('googlesheetedit').setAttribute("hidden", true);
        document.getElementById('googlesheetsave').removeAttribute("hidden");

        // Enable all input and select elements in the table
        $("select[id^='status_']").prop('disabled', false);
      });
    });

    document.addEventListener('DOMContentLoaded', function() {
      const selects = document.querySelectorAll('.custom-select');

      selects.forEach(select => {
        updateSelectColor(select);
        select.addEventListener('change', function() {
          updateSelectColor(this);
        });
      });

      function updateSelectColor(selectElement) {
        if (selectElement.value === 'Online') {
          selectElement.classList.add('online');
          selectElement.classList.remove('offline');
        } else {
          selectElement.classList.add('offline');
          selectElement.classList.remove('online');
        }
      }
    });
  </script>


</div>

<?php include("footer.php"); ?>