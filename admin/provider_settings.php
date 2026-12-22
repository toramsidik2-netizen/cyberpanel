<?php
session_start();
include("../fungsi/koneksi.php");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['id_sub_menu_games'])) {
    $id_sub_menu_games = $_POST['id_sub_menu_games'];
    $status_mt = $_POST['status_mt'];
    $status_provider = $_POST['status_provider'];

    foreach ($id_sub_menu_games as $id) {
      $id = (int) $id;
      $mt_status = mysqli_real_escape_string($koneksi, $status_mt[$id]);
      $provider_status = mysqli_real_escape_string($koneksi, $status_provider[$id]);

      $update_query = "UPDATE sub_menu_games 
                             SET status_mt = '$mt_status', status_provider = '$provider_status' 
                             WHERE id_sub_menu_games = $id";

      $result = mysqli_query($koneksi, $update_query);
      if (!$result) {
        $_SESSION['pesan'] = "Update failed: " . mysqli_error($koneksi);
        header("Location: Provider-Settings");
        exit();
      }
    }

    $_SESSION['pesan'] = "Data updated successfully!";
    header("Location: Provider-Settings");
    exit();
  }
}

$providers_query = "SELECT * FROM sub_menu_games";
$Providers_result = mysqli_query($koneksi, $providers_query);
?>

<?php $pageTitle = 'Cyber Panel | Provider Manage'; ?>
<?php include("header.php"); ?>

<!-- NOTIFIKASI TOASTR -->
<?php if (!empty($_SESSION['pesan'])) : ?>
  <script>
    toastr.success('<?php echo $_SESSION['pesan']; ?>');
  </script>
<?php unset($_SESSION['pesan']);
endif; ?>

<div class="container-fluid">
  <div class="row pt-2 pb-2">
    <div class="col-sm-9 mt-5">
      <h4 class="page-title">Provider Management System</h4>
      <ol class="breadcrumb">
        <li class="breadcrumb-item">Provider settings</li>
      </ol>
    </div>
  </div>

  <div class="table-responsive">
    <form id="provider_form" action="" method="post">
      <div class="text-right mb-2">
        <button type="button" id="edit_button" class="btn btn-primary">Edit</button>
        <button type="submit" id="save_button" class="btn btn-success" style="display: none;">Save</button>
      </div>

      <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
          <tr style="word-wrap: break-word; white-space: nowrap;">
            <th>No</th>
            <th>Judul Sub Menu</th>
            <th>Provider Header</th>
            <th>Status MT</th>
            <th>Status Provider</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          while ($row = mysqli_fetch_assoc($Providers_result)):
            $mt_color = ($row['status_mt'] == 'maintenance') ? 'background-color: red; color: white;' : '';
            $provider_color = ($row['status_provider'] == 'Aktif') ? 'background-color: green; color: white;' : 'background-color: red; color: white;';
          ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo htmlspecialchars($row['judul_sub_menu_games']); ?></td>
              <td>
                <div style="background-color: black; padding: 5px; display: inline-block;">
                  <img src="<?php echo $alamat_website; ?>/assets/image/providerHeader/<?php echo $row['judul_sub_menu_games']; ?>/<?php echo $row['provider_header']; ?>" alt="Provider Image" style="width: 100px; height: auto;">
                </div>
              </td>
              <td>
                <select name="status_mt[<?php echo $row['id_sub_menu_games']; ?>]" class="form-control" required disabled style="<?php echo $mt_color; ?>">
                  <option value="none" <?php echo ($row['status_mt'] == 'none') ? 'selected' : ''; ?>>None</option>
                  <option value="maintenance" <?php echo ($row['status_mt'] == 'maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                </select>
              </td>
              <td>
                <select name="status_provider[<?php echo $row['id_sub_menu_games']; ?>]" class="form-control" required disabled style="<?php echo $provider_color; ?>">
                  <option value="Aktif" <?php echo ($row['status_provider'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                  <option value="Tidak Aktif" <?php echo ($row['status_provider'] == 'Tidak Aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
                </select>
              </td>
              <input type="hidden" name="id_sub_menu_games[]" value="<?php echo $row['id_sub_menu_games']; ?>">
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </form>
  </div>
</div>

<script>
  document.getElementById("edit_button").onclick = function() {
    const selects = document.querySelectorAll("select");
    selects.forEach(select => {
      select.removeAttribute("disabled");
    });
    document.getElementById("edit_button").style.display = "none";
    document.getElementById("save_button").style.display = "inline-block";
  };
</script>

<?php include("footer.php"); ?>