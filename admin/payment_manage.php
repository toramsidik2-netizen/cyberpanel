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


// Handle form submission
$success = false;
$error = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
  foreach ($_POST['id'] as $index => $id) {
    $name = mysqli_real_escape_string($koneksi, $_POST['name'][$index]);
    $merchant = mysqli_real_escape_string($koneksi, $_POST['merchant'][$index]);
    $api = mysqli_real_escape_string($koneksi, $_POST['api'][$index]);
    $api_key = mysqli_real_escape_string($koneksi, $_POST['api_key'][$index]);
    $PrivateKey = mysqli_real_escape_string($koneksi, $_POST['PrivateKey'][$index]);
    $status = mysqli_real_escape_string($koneksi, $_POST['status'][$index]);

    $update = mysqli_query($koneksi, "UPDATE payment SET 
            name='$name', 
            merchant='$merchant', 
            api='$api', 
            api_key='$api_key', 
            PrivateKey='$PrivateKey', 
            status='$status' 
            WHERE id='$id'");

    if (!$update) {
      $error = true;
      break;
    } else {
      $success = true;
    }
  }
}

// Ambil data payment
$data = mysqli_query($koneksi, "SELECT * FROM payment");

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

  .btn-group-member {
    display: flex;
    gap: 10px;
    /* Adjust spacing between buttons */
  }

  td {
    word-wrap: break-word;
    /* Agar teks yang panjang tidak keluar dari kolom */
    white-space: nowrap;
    /* Untuk memastikan teks tetap dalam satu baris */
  }

  .text-success {
    color: green;
  }

  .text-danger {
    color: red;
  }


  .status-aktif {
    background-color: #d4edda !important;
    /* Hijau muda */
    color: #155724 !important;
    /* Hijau gelap */
    font-weight: bold;
  }

  .status-nonaktif {
    background-color: #f8d7da !important;
    /* Merah muda */
    color: #721c24 !important;
    /* Merah gelap */
    font-weight: bold;
  }
</style>


<?php $pageTitle = 'Cyber Panel | Member Listing'; ?>
<?php include("header.php") ?>

<div class="row pb-2" style="padding-top: 80px;">
  <div class="col-sm-9">
    <h4 class="page-title"> Payment Manage </h4>
  </div>
</div>


<div class="mt-4">
  <h4 class="mb-3 text-center">Edit Data Payment</h4>

  <form method="POST">
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle text-center">
        <thead class="table-primary">
          <tr>
            <th>Name</th>
            <th>Merchant</th>
            <th>API</th>
            <th>API Key</th>
            <th>Private Key</th>
            <th>Saldo</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $totalSaldo = 0;
          while ($row = mysqli_fetch_assoc($data)):
            $totalSaldo += $row['saldo'];
          ?>
            <tr>
              <td>
                <input type="hidden" name="id[]" value="<?= $row['id'] ?>">
                <input type="text" class="form-control form-control-sm" name="name[]" value="<?= htmlspecialchars($row['name']) ?>">
              </td>
              <td>
                <input type="text" class="form-control form-control-sm" name="merchant[]" value="<?= htmlspecialchars($row['merchant']) ?>">
              </td>
              <td>
                <input type="text" class="form-control form-control-sm" name="api[]" value="<?= htmlspecialchars($row['api']) ?>">
              </td>
              <td>
                <input type="text" class="form-control form-control-sm" name="api_key[]" value="<?= htmlspecialchars($row['api_key']) ?>">
              </td>
              <td>
                <input type="text" class="form-control form-control-sm" name="PrivateKey[]" value="<?= htmlspecialchars($row['PrivateKey']) ?>">
              </td>
              <td>
                <?= formatRupiah($row['saldo']) ?>
              </td>
              <td>
                <select name="status[]" class="form-control form-control-sm status-dropdown">
                  <option value="Aktif" <?= $row['status'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                  <option value="Tidak Aktif" <?= $row['status'] == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                </select>
              </td>
              <td>
                <a href="#" class="btn btn-secondary btn-saldo" data-name="<?= htmlspecialchars($row['name']) ?>"><i class="fas fa-sync-alt"></i> Refresh Saldo</a>
              </td>
            </tr>
          <?php endwhile; ?>

          <!-- Total Saldo -->
          <tr style="font-weight: bold; background-color: #f2f2f2;">
            <td colspan="5" class="text-end text-center">Total Saldo</td>
            <td><?= formatRupiah($totalSaldo); ?></td>
            <td colspan="2"></td>
          </tr>
        </tbody>

      </table>
    </div>
    <div class="text-center mt-3">
      <button type="submit" name="update" class="btn btn-success">Update</button>
    </div>
  </form>
</div>

<!-- Notifikasi SweetAlert -->
<?php if ($success): ?>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      Swal.fire({
        title: 'Berhasil!',
        text: 'Data berhasil diperbarui!',
        icon: 'success',
        confirmButtonText: 'OK'
      }).then(() => {
        window.location.href = window.location.href;
      });
    });
  </script>
<?php elseif ($error): ?>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      Swal.fire({
        title: 'Gagal!',
        text: 'Terjadi kesalahan saat memperbarui data!',
        icon: 'error',
        confirmButtonText: 'OK'
      });
    });
  </script>
<?php endif; ?>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-saldo').forEach(button => {
      button.addEventListener('click', function(e) {
        e.preventDefault();

        const name = this.getAttribute('data-name');

        fetch('../admin_realtime/payment_saldo.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams({
              name: name
            })
          })
          .then(response => response.json()) // parsing response jadi JSON
          .then(data => {
            console.log('Response:', data); // Debug

            // Cek status dari response
            if (data.status === 'success') {
              Swal.fire({
                title: 'Berhasil',
                text: data.message,
                icon: 'success',
                confirmButtonText: 'OK'
              });
            } else {
              Swal.fire({
                title: 'Gagal',
                text: data.message,
                icon: 'error',
                confirmButtonText: 'OK'
              });
            }
          })
          .catch(error => {
            Swal.fire({
              title: 'Error',
              text: 'Terjadi kesalahan saat mengirim saldo.',
              icon: 'error',
              confirmButtonText: 'OK'
            });
            console.error('Error:', error);
          });
      });
    });
  });



  document.addEventListener('DOMContentLoaded', function() {
    const statusDropdowns = document.querySelectorAll('.status-dropdown');

    statusDropdowns.forEach(dropdown => {
      setStatusColor(dropdown); // Set warna awal

      dropdown.addEventListener('change', function() {
        setStatusColor(this);
      });
    });

    function setStatusColor(dropdown) {
      dropdown.classList.remove('status-aktif', 'status-nonaktif');
      if (dropdown.value === 'Aktif') {
        dropdown.classList.add('status-aktif');
      } else if (dropdown.value === 'Tidak Aktif') {
        dropdown.classList.add('status-nonaktif');
      }
    }
  });
</script>


</section>


<?php include("footer.php"); ?>