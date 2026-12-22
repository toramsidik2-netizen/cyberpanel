<?php
session_start();
include("../fungsi/koneksi.php");
include("upload-function.php");

$admin_username = $_SESSION['admin_username'] ?? '';

if (empty($admin_username)) {
    die("Access denied.");
}

// Ambil URL panel
$queryWebsite = mysqli_query($koneksi, "SELECT * FROM website LIMIT 1");
$rowWebsite = mysqli_fetch_assoc($queryWebsite);
$alamat_websitePanel = $rowWebsite['WebUrlPanel'];

// Ambil data POST
$id = $_POST['id'] ?? null; // untuk edit
$sort = $_POST['sort'] ?? '';
$link = $_POST['link'] ?? '';
$deskripsi = $_POST['deskripsi'] ?? '';

// Gambar PC
$gbr = $_FILES['image']['name'] ?? '';
$error = $_FILES['image']['error'] ?? 4; // 4 = no file uploaded
$ext = pathinfo($gbr, PATHINFO_EXTENSION);
$kode = date('YdmHis');
$newname_pc = "banner_" . $admin_username . "_pc_" . $kode . "." . $ext;

// Gambar Mobile
$gbr_mobile = $_FILES['image_mobile']['name'] ?? '';
$error_mobile = $_FILES['image_mobile']['error'] ?? 4;
$ext_mobile = pathinfo($gbr_mobile, PATHINFO_EXTENSION);
$newname_mobile = "banner_" . $admin_username . "_mobile_" . $kode . "." . $ext_mobile;

// Fungsi upload jika file ada
function handleUpload($tmp_name, $newname) {
    return uploadToWebB($tmp_name, $newname, "slideshow"); // folder slideshow
}

// ====================== EDIT / UPDATE ======================
if (!empty($id)) {
    $id = intval($id);

    // Ambil data lama
    $sql_old = mysqli_query($koneksi, "SELECT * FROM slideimage WHERE id='$id'");
    $old = mysqli_fetch_assoc($sql_old);

    $filename_pc = $old['image'];
    $filename_mobile = $old['image_mobile'];

    // Upload gambar baru PC
    if ($gbr !== "" && $error == 0) {
        $upload_pc = handleUpload($_FILES['image']['tmp_name'], $newname_pc);
        if ($upload_pc['status'] === "success") {
            $filename_pc = $upload_pc['file'];
        }
    }

    // Upload gambar baru Mobile
    if ($gbr_mobile !== "" && $error_mobile == 0) {
        $upload_mobile = handleUpload($_FILES['image_mobile']['tmp_name'], $newname_mobile);
        if ($upload_mobile['status'] === "success") {
            $filename_mobile = $upload_mobile['file'];
        }
    }

    // Update database
    mysqli_query($koneksi, "
        UPDATE slideimage SET
        image = '$filename_pc',
        image_mobile = '$filename_mobile',
        sort = '$sort',
        link = '$link',
        deskripsi = '$deskripsi'
        WHERE id='$id'
    ");

    header("Location: $alamat_websitePanel/admin/Banner-Manage?notif=1");
    exit();
}

// ====================== ADD NEW BANNER ======================
$filename_pc = 'no-photo.jpg';
$filename_mobile = 'no-photo.jpg';

// Upload PC
if ($gbr !== "" && $error == 0) {
    $upload_pc = handleUpload($_FILES['image']['tmp_name'], $newname_pc);
    if ($upload_pc['status'] === "success") {
        $filename_pc = $upload_pc['file'];
    } else {
        header("Location: $alamat_websitePanel/admin/Banner-Manage?notif=3");
        exit();
    }
}

// Upload Mobile
if ($gbr_mobile !== "" && $error_mobile == 0) {
    $upload_mobile = handleUpload($_FILES['image_mobile']['tmp_name'], $newname_mobile);
    if ($upload_mobile['status'] === "success") {
        $filename_mobile = $upload_mobile['file'];
    } // jika gagal tetap pakai no-photo.jpg
}

// Insert ke database
mysqli_query($koneksi, "
    INSERT INTO slideimage (image, image_mobile, sort, link, deskripsi, status)
    VALUES ('$filename_pc', '$filename_mobile', '$sort', '$link', '$deskripsi', 'aktif')
");

header("Location: $alamat_websitePanel/admin/Banner-Manage?notif=1");
exit();
