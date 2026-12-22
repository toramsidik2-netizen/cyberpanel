<?php
session_start();
include("../fungsi/koneksi.php");


$processedBy = $_SESSION['admin_username'];

// Query untuk mencocokkan isi session dengan database master_admin
$query_admin = "SELECT name FROM master_admin WHERE username='$processedBy'";
$result_admin = mysqli_query($koneksi, $query_admin);

// Mengambil nama admin dari hasil query
$row_admin = mysqli_fetch_assoc($result_admin);
$processedBy = $row_admin['name'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ensure required fields are provided
    if (isset($_POST['username']) && isset($_POST['fullName']) && isset($_POST['email']) && isset($_POST['noRekening']) && isset($_POST['bankMember']) && isset($_POST['statusAkun']) && isset($_POST['detailInfo'])) {
        // Sanitize input data
        $username = mysqli_real_escape_string($koneksi, $_POST['username']);
        $fullName = strtoupper(mysqli_real_escape_string($koneksi, $_POST['fullName']));
        $bankMember = strtoupper(mysqli_real_escape_string($koneksi, $_POST['bankMember']));
        $email = mysqli_real_escape_string($koneksi, $_POST['email']);
        $noRekening = mysqli_real_escape_string($koneksi, $_POST['noRekening']);
        $statusAkun = mysqli_real_escape_string($koneksi, $_POST['statusAkun']);
        $detailInfo = mysqli_real_escape_string($koneksi, $_POST['detailInfo']);
        $password = isset($_POST['password']) ? mysqli_real_escape_string($koneksi, $_POST['password']) : null;

        // Start building the SQL query for updating member data
        $updateQuery = "UPDATE member SET nama_bank = '$fullName', email = '$email', norek = '$noRekening', bank = '$bankMember', status_akun = '$statusAkun', note_info='$detailInfo'";

        $passwordUpdated = false; // Track if password is updated
        $statusUpdated = false;  // Track if status_akun is updated

        // Check if password is provided and should be updated
        if ($password) {
            // Hash the password using bcrypt for security
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $updateQuery .= ", password = '$password'"; // Add password to query
            $passwordUpdated = true; // Mark password as updated

            // Log password change in member_history
            $historyQuery = "INSERT INTO member_history (username, info, keterangan, processed_by, info_status) 
                             VALUES ('$username', 'Password', 'Ubah Password', '$processedBy', '$statusAkun')";
            if (!mysqli_query($koneksi, $historyQuery)) {
                echo json_encode(['status' => 'error', 'message' => 'Failed to log password change in history']);
                mysqli_close($koneksi);
                exit;
            }
        }

        // Check if statusAkun has been updated (changed)
        if ($statusAkun) {
            // Log status change in member_history
            $historyQuery = "INSERT INTO member_history (username, info, keterangan, processed_by, info_status) 
                             VALUES ('$username', 'Status', 'Ubah Status', '$processedBy', '$statusAkun')";
            if (!mysqli_query($koneksi, $historyQuery)) {
                echo json_encode(['status' => 'error', 'message' => 'Failed to log status change in history']);
                mysqli_close($koneksi);
                exit;
            }
        }

        // Add the condition to target the specific member by username
        $updateQuery .= " WHERE username = '$username'";

        // Execute the update query
        if (mysqli_query($koneksi, $updateQuery)) {
            echo json_encode(['status' => 'success', 'message' => 'Member ' . $username . ' updated successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update member']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
    }

    // Close the database connection
    mysqli_close($koneksi);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
