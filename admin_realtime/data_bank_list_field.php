<?php
// data_bank_list_field.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input data
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0; // Ensure ID is an integer
    $field = isset($_POST['field']) ? $_POST['field'] : ''; // Field to update (status/paymentInfo)
    $value = isset($_POST['value']) ? $_POST['value'] : ''; // New value
    $adminBank = isset($_POST['admin_bank']) ? $_POST['admin_bank'] : ''; // Admin bank to identify rows with same admin_bank

    // Validate the required data
    if ($id > 0 && !empty($field) && !empty($value)) {
        // Connect to the database
        include("../fungsi/koneksi.php");

        // Check if the row has 'E-PAYMENT' or 'QRIS' jenis before proceeding
        $sql_check_jenis = "SELECT jenis FROM bank_list WHERE id = ?";
        $stmt_check_jenis = $koneksi->prepare($sql_check_jenis);
        $stmt_check_jenis->bind_param("i", $id);
        $stmt_check_jenis->execute();
        $stmt_check_jenis->store_result();

        if ($stmt_check_jenis->num_rows > 0) {
            $stmt_check_jenis->bind_result($jenis);
            $stmt_check_jenis->fetch();

            // If the jenis is 'E-PAYMENT' or 'QRIS'
            if ($jenis === 'E-PAYMENT' || $jenis === 'QRIS') {
                // If the status is being updated to 'Aktif', update all rows with the same admin_bank to 'Tidak Aktif'
                if ($field === 'status' && $value === 'Aktif' && !empty($adminBank)) {
                    // Update all rows with the same admin_bank to 'Tidak Aktif' (except for the one being set to 'Aktif')
                    $sql_update_all = "UPDATE bank_list SET status = 'Tidak Aktif' WHERE admin_bank = ? AND id != ?";
                    $stmt_update_all = $koneksi->prepare($sql_update_all);
                    $stmt_update_all->bind_param("si", $adminBank, $id);
                    $stmt_update_all->execute();
                    $stmt_update_all->close();
                }

                // Prepare the query based on the field to be updated
                if ($field === 'status') {
                    $sql = "UPDATE bank_list SET status = ? WHERE id = ?";
                } elseif ($field === 'paymentInfo') {
                    $sql = "UPDATE bank_list SET paymentInfo = ? WHERE id = ?";
                } else {
                    echo 'Invalid field';
                    exit;
                }

                // Prepare the query and bind parameters
                $stmt = $koneksi->prepare($sql);
                if ($stmt) {
                    $stmt->bind_param("si", $value, $id);
                    if ($stmt->execute()) {
                        echo $field . ' updated successfully';
                    } else {
                        echo 'Failed to update ' . $field;
                    }
                    $stmt->close();
                } else {
                    echo 'Database query preparation failed';
                }
            } else {
                // For non E-PAYMENT or QRIS, only update the record being edited
                if ($field === 'status') {
                    $sql = "UPDATE bank_list SET status = ? WHERE id = ?";
                } elseif ($field === 'paymentInfo') {
                    $sql = "UPDATE bank_list SET paymentInfo = ? WHERE id = ?";
                } else {
                    echo 'Invalid field';
                    exit;
                }

                // Prepare the query and bind parameters for specific update
                $stmt = $koneksi->prepare($sql);
                if ($stmt) {
                    $stmt->bind_param("si", $value, $id);
                    if ($stmt->execute()) {
                        echo $field . ' updated successfully';
                    } else {
                        echo 'Failed to update ' . $field;
                    }
                    $stmt->close();
                } else {
                    echo 'Database query preparation failed';
                }
            }
        } else {
            echo 'Record not found.';
        }

        // Close the database connection
        $koneksi->close();
    } else {
        echo 'Invalid data';
    }
}
