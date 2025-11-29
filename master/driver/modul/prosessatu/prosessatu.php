<?php


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accept_order'])) {
    $kode_booking = $_POST['kode_booking'];
    $kode_hotel = $_POST['kode_hotel'];
    $kode_driver = $_POST['kode_driver'];
    $status_order = "Diterima";
    
    // Generate UUID
    $uuid_proses = uniqid();
    
    // Insert ke tabel ajproses
    $sql_insert = "INSERT INTO ajproses (uuid_proses, kode_booking, kode_hotel, kode_driver, status_order, status_proses) 
                   VALUES (?, ?, ?, ?, ?, 1)";
    $stmt = $conn->prepare($sql_insert);
    $stmt->bind_param("sssss", $uuid_proses, $kode_booking, $kode_hotel, $kode_driver, $status_order);
    
    if ($stmt->execute()) {
        // Update status_pesanan di ajorders menjadi 2
        $sql_update = "UPDATE ajorders SET status_order='Diterima', status_pesanan ='2',kode_driver='$kode_driver' WHERE kode_booking = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("s", $kode_booking);
        $stmt_update->execute();
        
        // Redirect ke home
        header("Location: orders");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>