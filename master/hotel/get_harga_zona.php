<?php
session_start();
include 'config.php';

// Fungsi untuk mendapatkan harga dengan prioritas + komisi
function getHargaFromZona($conn, $kode_zona_asal, $kode_zona_tujuan) {
    // DEBUG: Log pencarian
    error_log("Mencari harga: $kode_zona_asal -> $kode_zona_tujuan");
    
    // SOLUSI: Hanya cari exact match by kode_zona saja
    // Hapus logic pencarian by desa/kecamatan/kabupaten yang terlalu luas
    
    $sql = "SELECT harga_driver, komisi FROM ajmatrix_price 
            WHERE kode_zona_asal = ? AND kode_zona_tujuan = ? 
            AND is_active = 1 
            ORDER BY created_at DESC LIMIT 1";
    
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        error_log("Error preparing statement: " . $conn->error);
        return false;
    }
    
    $stmt->bind_param("ss", $kode_zona_asal, $kode_zona_tujuan);
    
    if (!$stmt->execute()) {
        error_log("Error executing statement: " . $stmt->error);
        $stmt->close();
        return false;
    }
    
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        error_log("DATA DITEMUKAN: " . $data['harga_driver']);
        $result_data = [
            'harga_driver' => $data['harga_driver'],
            'komisi' => $data['komisi']
        ];
        $stmt->close();
        return $result_data;
    }
    
    error_log("TIDAK ADA DATA untuk: $kode_zona_asal -> $kode_zona_tujuan");
    $stmt->close();
    return false;
}

header('Content-Type: application/json');

if (!isset($_GET['zona_asal']) || !isset($_GET['zona_tujuan'])) {
    echo json_encode(['success' => false, 'message' => 'Parameter tidak lengkap']);
    exit;
}

$zona_asal = $_GET['zona_asal'];
$zona_tujuan = $_GET['zona_tujuan'];

// DEBUG: Log request
error_log("=== REQUEST: $zona_asal -> $zona_tujuan ===");

// Gunakan fungsi yang sama seperti di form
$harga_data = getHargaFromZona($conn, $zona_asal, $zona_tujuan);

if ($harga_data !== false && $harga_data['harga_driver'] > 0) {
    error_log("=== RESPONSE: SUCCESS - " . $harga_data['harga_driver'] . " ===");
    echo json_encode([
        'success' => true, 
        'harga' => $harga_data['harga_driver'],
        'komisi' => $harga_data['komisi']
    ]);
} else {
    error_log("=== RESPONSE: FAILED - Harga tidak ditemukan ===");
    echo json_encode([
        'success' => false, 
        'harga' => 0,
        'message' => 'Harga tidak ditemukan'
    ]);
}
?>