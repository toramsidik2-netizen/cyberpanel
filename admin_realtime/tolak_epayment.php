<?php
include("../fungsi/koneksi.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $id = $_POST['id'];
    $adminNote = $_POST['admin_note'];

    // Mendapatkan tanggal dan waktu saat ini
    date_default_timezone_set('Asia/Jakarta');
    $tanggal_update = date('Y-m-d H:i:s');

    // Update the status in the panelformqris table
    $query = "UPDATE panelformqris SET status='$status', tanggal_update='$tanggal_update'";

    // If status is 'tolak', add the admin note
    if ($status === 'tolak') {
        $query .= ", admin_note='$adminNote'";
    }

    $query .= " WHERE id='$id'";

    if (mysqli_query($koneksi, $query)) {
        echo "Status berhasil diperbarui";

        // Retrieve form data to insert into dp_history
        $formQuery = "SELECT * FROM panelformqris WHERE id='$id'";
        $formResult = mysqli_query($koneksi, $formQuery);

        if ($formResult && mysqli_num_rows($formResult) > 0) {
            $formData = mysqli_fetch_assoc($formResult);

            // Get the username from the session
            $processedBy = $_SESSION['admin_username'];
            $dicekOleh = $_SESSION['admin_username'];

            // Query to match the session with the master_admin table
            $query_admin = "SELECT name FROM master_admin WHERE username='$processedBy'";
            $result_admin = mysqli_query($koneksi, $query_admin);

            // Get the admin's name
            $row_admin = mysqli_fetch_assoc($result_admin);
            $processedBy = $row_admin['name'];
            $nominal1 = $formData['nominal'];

            // Calculate the nominal based on promotion title
            if (!empty($formData['promotiontitle']) && $formData['promotiontitle'] === "DEPOSIT PULSA TANPA POTONGAN") {
                $nominal = $formData['nominal'];
            } else {
                $nominal = ($formData['potongan'] > 1) ? $formData['nominal'] - ($formData['nominal'] * $formData['potongan'] / 100) : $formData['nominal'];
            }

            // Before inserting into dp_history, check if bukti_transfer exists
            if (isset($formData['bukti_transfer'])) {
                $bukti_transfer = $formData['bukti_transfer'];
            } else {
                $bukti_transfer = ''; // Handle the case where bukti_transfer is not available
            }

            // Insert the form data into dp_history
            $insertQuery = "INSERT INTO dp_history (bukti_transfer, no_tiket, id_transaksi, username, bank, nama_bank, norek, tujuan_admin_bank, tujuan_admin_namabank, tujuan_admin_norek, nominal, note, tanggal_masuk, tanggal_update, status, admin_note, jenis_form, proses_oleh, potongan, dicek_oleh, promo_id, promotiontitle, promotiondp) VALUES ";
            $insertQuery .= "('" . $bukti_transfer . "', '" . $formData['no_tiket'] . "', '" . $formData['id'] . "', '" . $formData['username'] . "', '" . $formData['bank'] . "', '" . $formData['nama_bank'] . "', '" . $formData['norek'] . "', '" . $formData['tujuan_admin_bank'] . "', '" . $formData['tujuan_admin_namabank'] . "', '" . $formData['tujuan_admin_norek'] . "', '" . $nominal . "', '" . $formData['note'] . "', '" . $formData['tanggal_masuk'] . "', '$tanggal_update', '$status', '$adminNote', 'deposit', '$processedBy', '" . $formData['potongan'] . "', '" . $formData['dicek_oleh'] . "', '" . $formData['promo_id'] . "', '" . $formData['promotiontitle'] . "', '" . $formData['promotiondp'] . "')";

            if (mysqli_query($koneksi, $insertQuery)) {
                echo "Data berhasil disimpan ke dp_history";

                // Menghapus form yang telah diupdate
                $deleteQuery = "DELETE FROM panelformqris WHERE id='$id'";
                if (mysqli_query($koneksi, $deleteQuery)) {
                    echo "Form berhasil dihapus";
                } else {
                    echo "Error saat menghapus form: " . mysqli_error($koneksi);
                }
            } else {
                echo "Gagal menyimpan data ke dp_history: " . mysqli_error($koneksi);
            }
        } else {
            echo "Data tidak ditemukan";
        }
    } else {
        echo "Gagal memperbarui status: " . mysqli_error($koneksi);
    }

    // Close connection
    $koneksi->close();
}
