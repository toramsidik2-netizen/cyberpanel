<?php
session_start();
include("../fungsi/koneksi.php");

// ===========================================
// PAGE TITLE
// ===========================================
$pageTitle = 'Cyber Panel | Banner Manage';
include("header.php");
?>

<style>
ion-icon { font-size: 34px; }
.table-responsive { overflow-x: auto; }
.table-responsive table { border: 1px solid black; }
.btn { border-radius: 15px; }
</style>

<div style="padding-top:60px;padding-bottom:50px;">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Information /</span> Banner Image
    </h4>

    <div class="row">

        <!-- ================= FORM ================= -->
        <div class="col-sm-5">
            <div class="card">
                <div class="card-body">

                    <?php
                    error_reporting(0);

                    if (!empty($_GET['notif'])) {
                        if ($_GET['notif'] == 1) echo '<div class="alert alert-success">Banner Saved!</div>';
                        if ($_GET['notif'] == 2) echo '<div class="alert alert-warning">Max Image Size 2MB!</div>';
                        if ($_GET['notif'] == 3) echo '<div class="alert alert-warning">Only JPG / PNG!</div>';
                    }

                    // Ambil data banner jika edit
                    $s2 = null;
                    if (isset($_GET['postID'])) {
                        $id = intval($_GET['postID']);
                        $sql_2 = mysqli_query($koneksi, "SELECT * FROM slideimage WHERE id='$id'");
                        $s2 = mysqli_fetch_assoc($sql_2);
                    }
                    ?>

                    <form action="<?= $alamat_websitePanel; ?>/admin_realtime/add-banner.php"
                          method="post"
                          enctype="multipart/form-data">

                        <?php if (!empty($s2)) { ?>
                            <input type="hidden" name="id" value="<?= $s2['id']; ?>">
                        <?php } ?>

                        <!-- IMAGE PC -->
                        <div class="form-group mb-2">
                            <label class="form-label">Upload Image PC (1900 x 426)</label>
                            <input class="form-control" type="file" name="image">
                            <?php if (!empty($s2['image'])) { ?>
                                <img src="image-proxy.php?img=<?= urlencode($s2['image']); ?>&folder=slideshow"
                                     style="width:100%;margin-top:10px;">
                            <?php } ?>
                        </div>

                        <!-- IMAGE MOBILE -->
                        <div class="form-group mb-2">
                            <label class="form-label">Upload Image Mobile (720 x 360)</label>
                            <input class="form-control" type="file" name="image_mobile">
                            <?php if (!empty($s2['image_mobile'])) { ?>
                                <img src="image-proxy.php?img=<?= urlencode($s2['image_mobile']); ?>&folder=slideshow"
                                     style="width:200px;margin-top:10px;">
                            <?php } ?>
                        </div>

                        <!-- SORT -->
                        <div class="form-group mb-2">
                            <label class="form-label">Posisi Banner</label>
                            <input class="form-control"
                                   type="number"
                                   name="sort"
                                   value="<?= isset($s2['sort']) ? $s2['sort'] : ''; ?>"
                                   required>
                        </div>
                        
<!-- LINK -->
<div class="form-group mb-2">
    <label class="form-label">Link</label>
    <input class="form-control" type="text" name="link" 
           value="<?= isset($s2['link']) ? $s2['link'] : ''; ?>">
</div>

<!-- DESKRIPSI -->
<div class="form-group mb-2">
    <label class="form-label">Deskripsi</label>
    <textarea class="form-control" name="deskripsi" rows="3"><?= isset($s2['deskripsi']) ? $s2['deskripsi'] : ''; ?></textarea>
</div>


                        <button type="submit" class="btn btn-primary mt-3">Publish</button>
                        <a href="<?= $alamat_websitePanel; ?>/admin/Banner-Manage"
                           class="btn btn-light mt-3">Cancel</a>
                    </form>

                </div>
            </div>
        </div>

        <!-- ================= LIST ================= -->
        <div class="col-sm-7">
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="bg-info">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Image PC</th>
                            <th class="text-center">Image Mobile</th>
                            <th class="text-center">Posisi</th>
                            <th class="text-center">Action</th>
                        </tr>
                        </thead>
                        <tbody>

                        <?php
                        $no = 0;
                        $sql = mysqli_query($koneksi, "SELECT * FROM slideimage ORDER BY sort ASC");
                        while ($s1 = mysqli_fetch_assoc($sql)) {
                            $no++;
                            ?>
                            <tr>
                                <td class="text-center"><?= $no; ?></td>

                                <td class="text-center">
                                    <?php if (!empty($s1['image'])) { ?>
                                        <img src="image-proxy.php?img=<?= urlencode($s1['image']); ?>&folder=slideshow"
                                             style="width:220px;">
                                    <?php } ?>
                                </td>

                                <td class="text-center">
                                    <?php if (!empty($s1['image_mobile'])) { ?>
                                        <img src="image-proxy.php?img=<?= urlencode($s1['image_mobile']); ?>&folder=slideshow"
                                             style="width:120px;">
                                    <?php } ?>
                                </td>

                                <td class="text-center"><?= $s1['sort']; ?></td>

                                <td class="text-center">
                                    <a href="<?= $alamat_websitePanel; ?>/admin/Banner-Manage?postID=<?= $s1['id']; ?>"
                                       class="btn btn-primary btn-sm">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <a href="<?= $alamat_websitePanel; ?>/admin_realtime/del-banner.php?id=<?= $s1['id']; ?>"
                                       onclick="return confirm('Hapus banner ini?');"
                                       class="btn btn-danger btn-sm">
                                        <i class="fa fa-trash"></i>
                                    </a>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
