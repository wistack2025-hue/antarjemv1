<?php
include 'config.php';
header('Content-Type: application/json');

// Enable error logging
error_reporting(E_ALL);
ini_set('display_errors', 1);

$zona_asal = $_GET['zona_asal'] ?? '';
$zona_tujuan = $_GET['zona_tujuan'] ?? '';

error_log("=== MENCARI MATRIX ===");
error_log("Zona Asal: " . $zona_asal);
error_log("Zona Tujuan: " . $zona_tujuan);

if (empty($zona_asal) || empty($zona_tujuan)) {
    error_log("ERROR: Zona asal atau tujuan kosong");
    echo json_encode(['success' => false, 'message' => 'Zona asal dan tujuan harus diisi']);
    exit;
}

// CEK DULU APAKAH TABEL ADA DAN KOLOM NYA
$check_table_sql = "SHOW COLUMNS FROM ajmatrix_price LIKE 'kode_zona_asal'";
$check_result = $conn->query($check_table_sql);

if ($check_result->num_rows === 0) {
    error_log("ERROR: Tabel ajmatrix_price atau kolom tidak ditemukan");
    echo json_encode(['success' => false, 'message' => 'Tabel matrix tidak ditemukan']);
    exit;
}

// CARI BERDASARKAN KODE ZONA SAJA (abaikan idlocations)
$sql = "SELECT kode_matrix, kode_zona_asal, kode_zona_tujuan, harga_driver, harga_hotel 
        FROM ajmatrix_price 
        WHERE kode_zona_asal = ? 
        AND kode_zona_tujuan = ? 
        AND is_active = 1 
        LIMIT 1";

error_log("SQL Query: " . $sql);
error_log("Parameters: [$zona_asal, $zona_tujuan]");

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    $error = $conn->error;
    error_log("ERROR Prepare Statement: " . $error);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $error]);
    exit;
}

$stmt->bind_param("ss", $zona_asal, $zona_tujuan);
$execute_result = $stmt->execute();

if ($execute_result === false) {
    $error = $stmt->error;
    error_log("ERROR Execute: " . $error);
    echo json_encode(['success' => false, 'message' => 'Execute error: ' . $error]);
    exit;
}

$result = $stmt->get_result();
$num_rows = $result->num_rows;

error_log("Jumlah data ditemukan: " . $num_rows);

if ($num_rows > 0) {
    $matrix = $result->fetch_assoc();
    error_log("MATRIX DITEMUKAN: " . json_encode($matrix));
    echo json_encode([
        'success' => true, 
        'matrix' => $matrix,
        'debug' => [
            'zona_asal' => $zona_asal,
            'zona_tujuan' => $zona_tujuan,
            'rows_found' => $num_rows
        ]
    ]);
} else {
    error_log("MATRIX TIDAK DITEMUKAN untuk $zona_asal -> $zona_tujuan");
    
    // TAMPILKAN DATA YANG ADA DI TABLE UNTUK DEBUG
    $debug_sql = "SELECT kode_zona_asal, kode_zona_tujuan, harga_driver, harga_hotel 
                  FROM ajmatrix_price 
                  WHERE is_active = 1 
                  LIMIT 5";
    $debug_result = $conn->query($debug_sql);
    $available_data = [];
    while($row = $debug_result->fetch_assoc()) {
        $available_data[] = $row;
    }
    
    error_log("Data yang tersedia di matrix_price: " . json_encode($available_data));
    
    echo json_encode([
        'success' => false, 
        'message' => 'Matrix harga tidak ditemukan untuk rute: ' . $zona_asal . ' → ' . $zona_tujuan,
        'debug' => [
            'available_routes' => $available_data
        ]
    ]);
}

$stmt->close();
?>