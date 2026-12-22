<?php
session_start();
include("../fungsi/koneksi.php");
include("upload-function.php"); // <-- berisi fungsi uploadToWebB()

$admin_username = $_SESSION['admin_username'];

$queryWebsite = mysqli_query($koneksi, "SELECT * FROM website");
$rowWebsite = mysqli_fetch_assoc($queryWebsite);
$alamat_websitePanel = $rowWebsite['WebUrlPanel'];

$users = $admin_username;
$author = $admin_username;

$title = str_replace(["’", "'"], "&apos;", $_POST['title']);
$slug = strtolower(preg_replace("/[^a-zA-Z0-9]/", "-", $title));
$content = str_replace(["’", "'"], "&apos;", $_POST['content']);

$persen = $_POST['persen'];
$min_to = $_POST['min_to'];
$max_bonus = $_POST['max_bonus'];
$min_depo = $_POST['min_depo'];
$status = $_POST['status'];
$status_Banner = $_POST['status_Banner'];
$posisi_banner1 = $_POST['posisi_banner'];
$satuan = $_POST['satuan'];
$kategori = $_POST['kategori'];
$postID = $_POST['postID'];

$date = date('Y-m-d');
$kode = date('YdmHis');

// File upload properties
$gbr = $_FILES['image']['name'];
$error = $_FILES['image']['error'];

$extensi = pathinfo($gbr, PATHINFO_EXTENSION);
$newname = $users . "_" . $kode . "." . $extensi;

// === INSERT PROMOSI BARU ===
if ($postID == '') {

    if ($gbr !== "" && $error == 0) {

        // ---- UPLOAD KE WEB B (folder promosi) ----
        $upload = uploadToWebB($_FILES['image']['tmp_name'], $newname, "promosi");

        if ($upload['status'] === "success") {
            $filename = $upload['file'];

            mysqli_query($koneksi, "
                INSERT INTO promodepo (
                    slug, title, persen, min_to, max_bonus, satuan, image, content,
                    author, kategori, created_date, last_update, user, status,
                    banner_status, posisi_banner, min_depo
                ) VALUES (
                    '$slug', '$title', '$persen', '$min_to', '$max_bonus', '$satuan',
                    '$filename', '$content', '$author', '$kategori',
                    '$date', '$date', '$users', '$status',
                    '$status_Banner', '$posisi_banner1', '$min_depo'
                )
            ");

            header("Location: $alamat_websitePanel/admin/Promotion?do=add&notif=1");
            exit();
        }

        header("Location: $alamat_websitePanel/admin/Promotion?do=add&notif=3");
        exit();
    }

    // Tidak upload gambar
    mysqli_query($koneksi, "
        INSERT INTO promodepo (
            slug, title, persen, min_to, max_bonus, satuan, image, content,
            author, kategori, created_date, last_update, user, status,
            banner_status, posisi_banner, min_depo
        ) VALUES (
            '$slug', '$title', '$persen', '$min_to', '$max_bonus', '$satuan',
            'no-photo.jpg', '$content', '$author', '$kategori',
            '$date', '$date', '$users', '$status',
            '$status_Banner', '$posisi_banner1', '$min_depo'
        )
    ");

    header("Location: $alamat_websitePanel/admin/Promotion?do=add&notif=1");
    exit();
}


// === UPDATE PROMOSI ===
if ($gbr !== "" && $error == 0) {

    $upload = uploadToWebB($_FILES['image']['tmp_name'], $newname, "promosi");

    if ($upload['status'] === "success") {

        $filename = $upload['file'];

        mysqli_query($koneksi, "
            UPDATE promodepo SET
                slug='$slug', title='$title', persen='$persen',
                min_to='$min_to', max_bonus='$max_bonus',
                satuan='$satuan', image='$filename', content='$content',
                author='$author', kategori='$kategori', last_update='$date',
                user='$users', status='$status', banner_status='$status_Banner',
                posisi_banner='$posisi_banner1', min_depo='$min_depo'
            WHERE cuid='$postID'
        ");

        header("Location: $alamat_websitePanel/admin/Promotion?do=add&postID=$postID&notif=1");
        exit();
    }

    header("Location: $alamat_websitePanel/admin/Promotion?do=add&postID=$postID&notif=3");
    exit();
}

// Update tanpa upload gambar
mysqli_query($koneksi, "
    UPDATE promodepo SET
        slug='$slug', title='$title', persen='$persen',
        min_to='$min_to', max_bonus='$max_bonus',
        satuan='$satuan', content='$content',
        author='$author', kategori='$kategori', last_update='$date',
        user='$users', status='$status', banner_status='$status_Banner',
        posisi_banner='$posisi_banner1', min_depo='$min_depo'
    WHERE cuid='$postID'
");

header("Location: $alamat_websitePanel/admin/Promotion?do=add&postID=$postID&notif=1");
exit();
?>
