<?php
include 'config.php';
header('Content-Type: application/json');

// Enable error logging
error_reporting(E_ALL);
ini_set('display_errors', 1);

$zona_asal = $_GET['zona_asal'] ?? '';
$zona_tujuan = $_GET['zona_tujuan'] ?? '';

error_log("Mencari matrix untuk: $zona_asal -> $zona_tujuan");

if (empty($zona_asal) || empty($zona_tujuan)) {
    error_log("Error: Zona asal atau tujuan kosong");
    echo json_encode(['success' => false, 'message' => 'Zona asal dan tujuan harus diisi']);
    exit;
}

// Query berdasarkan kode_zona_asal dan kode_zona_tujuan saja
// Karena idlocations di matrix_price tidak match dengan idlocations di locations
$sql = "SELECT kode_matrix, kode_zona_asal, kode_zona_tujuan, harga_driver, harga_hotel 
        FROM ajmatrix_price 
        WHERE kode_zona_asal = ? AND kode_zona_tujuan = ? AND is_active = 1 
        LIMIT 1";
        
error_log("SQL: $sql");
error_log("Parameters: $zona_asal, $zona_tujuan");

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    error_log("Prepare failed: " . $conn->error);
    echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
    exit;
}

$stmt->bind_param("ss", $zona_asal, $zona_tujuan);
$stmt->execute();
$result = $stmt->get_result();

error_log("Number of rows found: " . $result->num_rows);

if ($result->num_rows > 0) {
    $matrix = $result->fetch_assoc();
    error_log("Matrix found: " . json_encode($matrix));
    echo json_encode(['success' => true, 'matrix' => $matrix]);
} else {
    error_log("No matrix found for $zona_asal -> $zona_tujuan");
    
    // Coba cari data sample untuk testing
    $sample_sql = "SELECT kode_matrix, kode_zona_asal, kode_zona_tujuan, harga_driver, harga_hotel 
                   FROM ajmatrix_price 
                   WHERE is_active = 1 
                   LIMIT 1";
    $sample_result = $conn->query($sample_sql);
    
    if ($sample_result->num_rows > 0) {
        error_log("Sample data available in matrix table");
    } else {
        error_log("No data at all in matrix table");
    }
    
    echo json_encode(['success' => false, 'message' => 'Matrix tidak ditemukan']);
}

$stmt->close();
?>