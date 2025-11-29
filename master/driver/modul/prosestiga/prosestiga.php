<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Check database connection
if (!isset($conn) || $conn->connect_error) {
    die("Connection failed: " . ($conn ? $conn->connect_error : "Connection not initialized"));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accept_order'])) {
    // Get form inputs with fallback
    $kode_booking = $_POST['kode_booking'] ?? '';
    $kode_hotel = $_POST['kode_hotel'] ?? '';
    $kode_driver = $_POST['kode_driver'] ?? '';
    $status_order = "Selesai";

    // Validate inputs
    if (empty($kode_booking) || empty($kode_hotel) || empty($kode_driver)) {
        echo "Error: One or more required fields are empty.<br>";
        exit;
    }
    if (strlen($kode_booking) > 100 || strlen($kode_hotel) > 100 || strlen($kode_driver) > 50) {
        echo "Error: Input exceeds column length limits.<br>";
        exit;
    }

    // Generate UUIDs and other values
    $uuid_proses = uniqid();
    $uuid_komisi = uniqid();
    $kode_referral = $kode_driver;
    $jumlah_komisi = 1000; // Matches INT column (use "1000" if VARCHAR)

    // Start transaction
    $conn->begin_transaction();

    try {
        // Insert into ajprosestiga
        $sql_insert = "INSERT INTO ajprosestiga (uuid_prosestiga, kode_booking, kode_hotel, kode_driver, status_order, status_proses) 
                       VALUES (?, ?, ?, ?, ?, 1)";
        $stmt = $conn->prepare($sql_insert);
        $stmt->bind_param("sssss", $uuid_proses, $kode_booking, $kode_hotel, $kode_driver, $status_order);
        if (!$stmt->execute()) {
            throw new Exception("Error inserting into ajprosestiga: " . $conn->error);
        }

        // Insert into ajkomisi
        $sql_komisi = "INSERT INTO ajkomisi (uuid_komisi, kode_booking, kode_referral, jumlah) VALUES (?, ?, ?, ?)";
        $stmt_komisi = $conn->prepare($sql_komisi);
        $stmt_komisi->bind_param("sssi", $uuid_komisi, $kode_booking, $kode_referral, $jumlah_komisi); // Use "ssss" if jumlah is VARCHAR
        if (!$stmt_komisi->execute()) {
            throw new Exception("Error inserting into ajkomisi: " . $conn->error);
        }

        // Update ajorders
        $sql_update = "UPDATE ajorders SET status_order='Selesai', is_active='0', status_pesanan='4' WHERE kode_booking = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("s", $kode_booking);
        if (!$stmt_update->execute()) {
            throw new Exception("Error updating ajorders: " . $conn->error);
        }

        // Commit transaction
        $conn->commit();

        // Redirect to riwayat
        header("Location: riwayat");
        exit;

    } catch (Exception $e) {
        // Rollback on error
        $conn->rollback();
        echo "Error: " . $e->getMessage() . "<br>";
    }
} else {
    echo "Error: Invalid request. Must be POST with accept_order set.<br>";
}
?>