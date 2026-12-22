<?php
session_start();
include("../fungsi/koneksi.php");
include("upload-function.php");

$admin_username = $_SESSION['admin_username'];

$queryWebsite = mysqli_query($koneksi, "SELECT * FROM website");
$rowWebsite = mysqli_fetch_assoc($queryWebsite);
$alamat_websitePanel = $rowWebsite['WebUrlPanel'];

$date = date('Y-m-d');
$kode = date('YdmHis');

$posisi = $_POST['posisi'];

$gbr = $_FILES['image']['name'];
$error = $_FILES['image']['error'];

$ext = pathinfo($gbr, PATHINFO_EXTENSION);
$newname = "popup_" . $admin_username . "_" . $kode . "." . $ext;


// === UPLOAD POPUP ===
if ($gbr !== "" && $error == 0) {

    // upload ke web B folder popup
    $upload = uploadToWebB($_FILES['image']['tmp_name'], $newname, "popup");

    if ($upload['status'] === "success") {

        $filename = $upload['file'];

        mysqli_query($koneksi, "
            INSERT INTO popup_image (image, posisi)
            VALUES ('$filename', '$posisi')
        ");

        header("Location: $alamat_websitePanel/admin/Popup-Setting?do=add&notif=1");
        exit();
    }

    header("Location: $alamat_websitePanel/admin/Popup-Setting?do=add&notif=3");
    exit();
}

// === TANPA GAMBAR ===
mysqli_query($koneksi, "
    INSERT INTO popup_image (image, posisi)
    VALUES ('no-photo.jpg', '$posisi')
");

header("Location: $alamat_websitePanel/admin/Popup-Setting?do=add&notif=1");
exit();
?>
