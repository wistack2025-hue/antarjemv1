<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'config.php';

// Header untuk prevent caching
header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Fungsi sederhana untuk mendapatkan harga
function getHargaSimple($conn, $kode_zona_asal, $kode_zona_tujuan) {
    
    // 1. Cari berdasarkan kode_zona langsung (paling spesifik)
    $sql = "SELECT harga_driver FROM ajmatrix_price 
            WHERE kode_zona_asal = ? AND kode_zona_tujuan = ? 
            AND is_active = 1 
            ORDER BY created_at DESC LIMIT 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $kode_zona_asal, $kode_zona_tujuan);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $stmt->close();
        return $data['harga_driver'];
    }
    $stmt->close();
    
    // 2. Jika tidak ketemu, coba reverse
    $sql_reverse = "SELECT harga_driver FROM ajmatrix_price 
                   WHERE kode_zona_asal = ? AND kode_zona_tujuan = ? 
                   AND is_active = 1 
                   ORDER BY created_at DESC LIMIT 1";
    
    $stmt_reverse = $conn->prepare($sql_reverse);
    $stmt_reverse->bind_param("ss", $kode_zona_tujuan, $kode_zona_asal);
    $stmt_reverse->execute();
    $result_reverse = $stmt_reverse->get_result();
    
    if ($result_reverse->num_rows > 0) {
        $data = $result_reverse->fetch_assoc();
        $stmt_reverse->close();
        return $data['harga_driver'];
    }
    $stmt_reverse->close();
    
    return false;
}

// Main execution
if (isset($_GET['zona_asal']) && isset($_GET['zona_tujuan'])) {
    $zona_asal = trim($_GET['zona_asal']);
    $zona_tujuan = trim($_GET['zona_tujuan']);
    
    // Validasi input
    if (empty($zona_asal) || empty($zona_tujuan)) {
        echo json_encode(['success' => false, 'message' => 'Parameter zona tidak boleh kosong']);
        exit;
    }
    
    // Cari harga
    $harga = getHargaSimple($conn, $zona_asal, $zona_tujuan);
    
    if ($harga !== false) {
        echo json_encode([
            'success' => true, 
            'harga' => (int)$harga,
            'message' => 'Harga berhasil ditemukan'
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Harga tidak ditemukan untuk rute ini'
        ]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Parameter tidak lengkap']);
}
?>