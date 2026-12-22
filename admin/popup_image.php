<?php
session_start();

include("../fungsi/koneksi.php");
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
<?php $pageTitle = 'Cyber Panel | Popup Manage'; ?>
<?php include("header.php") ?>

<div class="" style="padding-top: 60px; padding-bottom: 50px;">
  <h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Information /</span> Popup Image
  </h4>
  <div class="row">
    <div class="col-sm-5">
      <div class="card">
        <div class="card-body">
          <?php
          include("../fungsi/koneksi.php");
          error_reporting(0);
          if (!empty($_GET['notif'])) {
            if ($_GET['notif'] == 1) {
              echo '
                              <div class="alert alert-success d-flex align-items-center" role="alert">
                                <span class="alert-icon text-success me-2">
                                  <i class="ti ti-check ti-xs"></i>
                                </span>
                                <span><strong>Well Done!</strong> Popup Saved!</span>
                              </div>
                            ';
            }
            if ($_GET['notif'] == 2) {
              echo '
                              <div class="alert alert-warning d-flex align-items-center" role="alert">
                                <span class="alert-icon text-warning me-2">
                                  <i class="ti ti-bell ti-xs"></i>
                                </span>
                                <span><strong>Warning!</strong> Max Image Size 2MB!</span>
                              </div>
                            ';
            }
            if ($_GET['notif'] == 3) {
              echo '
                              <div class="alert alert-warning d-flex align-items-center" role="alert">
                                <span class="alert-icon text-warning me-2">
                                  <i class="ti ti-bell ti-xs"></i>
                                </span>
                                <span><strong>Warning!</strong> Only JPG atau PNG!</span>
                              </div>
                            ';
            }
          }
          if (isset($_GET['postID'])) {
            $catID = $_GET['postID'];
            $sql_2 = mysqli_query($koneksi, "SELECT * FROM `popup_image` WHERE id = '$catID'");
            $s2 = mysqli_fetch_array($sql_2);
          }
          ?>
          <form role="form" action="<?php echo $alamat_websitePanel; ?>/admin_realtime/add-popup.php" method="post" enctype="multipart/form-data">
            <div class="form-group mb-2">
              <label class="form-label">Upload Image ( 900 X 180 ):</label>
              <input class="form-control" type="file" name="image">
            </div>
            <div class="form-group mb-2">
              <label class="form-label">Posisi Banner</label>
              <input class="form-control" type="number" name="posisi" value="<?php if (isset($_GET['postID'])) {
                                                                                echo $s2['posisi'];
                                                                              } ?>" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary" style="margin-top: 30px;">Publish</button>
            <a href="<?php echo $alamat_websitePanel; ?>/admin/Popup-Setting" class="btn btn-light" style="margin-top: 30px;">Cancel</a>
          </form>

        </div>
      </div>
    </div>
    <div class="col-sm-7">
      <!-- Invoice List Table -->
      <div class="card">
        <div class="card-datatable table-responsive">
          <table id="default-datatable" class="table table-bordered table-hover invoice-list-table table border-top">
            <thead>
              <tr class="bg-info" style="word-wrap: break-word; white-space: nowrap;">
                <th class="text-center">#</th>
                <th class="text-center">Image</th>
                <th class="text-center">Posisi Banner</th>
                <th class="text-center">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              // Lakukan koneksi ke database
              $sql_1 = mysqli_query($koneksi, "SELECT * FROM `popup_image`");
              $no = 0;
              while ($s1 = mysqli_fetch_array($sql_1)) {
                $no++;
                $idkategori = $s1['cuid'];
              ?>
                <tr>
                  <td class="text-center"><?php echo $no; ?></td>
                  <td class="text-center">
                    <?php
                    // Periksa apakah ada nama file gambar dan bukan 'no-photo.jpg'
                    if (!empty($s1['image']) && $s1['image'] !== 'no-photo.jpg') {
                    ?>
                      <img src="image-proxy.php?img=<?php echo $s1['image']; ?>&folder=popup" style="display: block; margin: 0 auto; width: 250px; height: auto;">
                    <?php
                    }
                    ?>
                  </td>
                  <td class="text-center"><?php echo ($s1['posisi']) ?></td>
                  <td class="text-center">
                    <div class="d-flex justify-content-end">
                      <a href="<?php echo $alamat_websitePanel; ?>/admin/Popup-Setting?postID=<?php echo $s1['id']; ?>" class="btn btn-primary btn-sm mr-2">
                        <i class="fa fa-edit"></i>
                      </a>
                      <a href="<?php echo $alamat_websitePanel; ?>/admin_realtime/del-popup.php?id=<?php echo $s1['id']; ?>&jenis=1" class="btn btn-danger btn-sm mr-2" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?');">
                        <i class="fa fa-trash"></i>
                      </a>
                    </div>
                  </td>

                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include("footer.php"); ?>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>