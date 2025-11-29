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

// Fungsi untuk mendapatkan data zona lengkap berdasarkan kode_zona
function getZonaDetail($conn, $kode_zona) {
    $sql = "SELECT kode_zona, kabupaten, kecamatan, desa FROM ajzonas WHERE kode_zona = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        error_log("Error preparing statement in getZonaDetail: " . $conn->error);
        return false;
    }
    
    $stmt->bind_param("s", $kode_zona);
    
    if (!$stmt->execute()) {
        error_log("Error executing statement in getZonaDetail: " . $stmt->error);
        $stmt->close();
        return false;
    }
    
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $stmt->close();
        return $data;
    }
    
    $stmt->close();
    return false;
}

// Fungsi untuk mendapatkan harga dengan prioritas - DENGAN DEBUG DETAIL
function getHargaWithPriority($conn, $kode_zona_asal, $kode_zona_tujuan) {
    error_log("=== START getHargaWithPriority ===");
    error_log("Kode Zona Asal: $kode_zona_asal");
    error_log("Kode Zona Tujuan: $kode_zona_tujuan");
    
    $zona_asal_detail = getZonaDetail($conn, $kode_zona_asal);
    $zona_tujuan_detail = getZonaDetail($conn, $kode_zona_tujuan);
    
    error_log("Zona Asal Detail: " . print_r($zona_asal_detail, true));
    error_log("Zona Tujuan Detail: " . print_r($zona_tujuan_detail, true));
    
    if (!$zona_asal_detail || !$zona_tujuan_detail) {
        error_log("ERROR: Zona detail not found");
        return false;
    }
    
    // Ekstrak data dengan handling null
    $desa_asal = !empty($zona_asal_detail['desa']) ? $zona_asal_detail['desa'] : null;
    $kecamatan_asal = !empty($zona_asal_detail['kecamatan']) ? $zona_asal_detail['kecamatan'] : null;
    $kabupaten_asal = !empty($zona_asal_detail['kabupaten']) ? $zona_asal_detail['kabupaten'] : null;
    
    $desa_tujuan = !empty($zona_tujuan_detail['desa']) ? $zona_tujuan_detail['desa'] : null;
    $kecamatan_tujuan = !empty($zona_tujuan_detail['kecamatan']) ? $zona_tujuan_detail['kecamatan'] : null;
    $kabupaten_tujuan = !empty($zona_tujuan_detail['kabupaten']) ? $zona_tujuan_detail['kabupaten'] : null;
    
    error_log("Extracted - Desa Asal: $desa_asal, Kec Asal: $kecamatan_asal, Kab Asal: $kabupaten_asal");
    error_log("Extracted - Desa Tujuan: $desa_tujuan, Kec Tujuan: $kecamatan_tujuan, Kab Tujuan: $kabupaten_tujuan");
    
    // Array query dengan prioritas dari spesifik ke umum
    $queries = [];
    
    // 1. DESA -> DESA (paling spesifik)
    if ($desa_asal && $desa_tujuan) {
        $queries[] = [
            'sql' => "SELECT harga_driver FROM ajmatrix_price 
                     WHERE desa_asal = ? AND desa_tujuan = ? 
                     AND is_active = 1 
                     ORDER BY created_at DESC LIMIT 1",
            'params' => [$desa_asal, $desa_tujuan],
            'type' => 'DESA'
        ];
        error_log("Added DESA query: $desa_asal -> $desa_tujuan");
    }
    
    // 2. KECAMATAN -> KECAMATAN
    if ($kecamatan_asal && $kecamatan_tujuan) {
        $queries[] = [
            'sql' => "SELECT harga_driver FROM ajmatrix_price 
                     WHERE kecamatan_asal = ? AND kecamatan_tujuan = ? 
                     AND is_active = 1 
                     ORDER BY created_at DESC LIMIT 1",
            'params' => [$kecamatan_asal, $kecamatan_tujuan],
            'type' => 'KECAMATAN'
        ];
        error_log("Added KECAMATAN query: $kecamatan_asal -> $kecamatan_tujuan");
    }
    
    // 3. KABUPATEN -> KABUPATEN  
    if ($kabupaten_asal && $kabupaten_tujuan) {
        $queries[] = [
            'sql' => "SELECT harga_driver FROM ajmatrix_price 
                     WHERE kabupaten_asal = ? AND kabupaten_tujuan = ? 
                     AND is_active = 1 
                     ORDER BY created_at DESC LIMIT 1",
            'params' => [$kabupaten_asal, $kabupaten_tujuan],
            'type' => 'KABUPATEN'
        ];
        error_log("Added KABUPATEN query: $kabupaten_asal -> $kabupaten_tujuan");
    }
    
    // 4. KODE_ZONA -> KODE_ZONA (paling umum)
    $queries[] = [
        'sql' => "SELECT harga_driver FROM ajmatrix_price 
                 WHERE kode_zona_asal = ? AND kode_zona_tujuan = ? 
                 AND is_active = 1 
                 ORDER BY created_at DESC LIMIT 1",
        'params' => [$kode_zona_asal, $kode_zona_tujuan],
        'type' => 'KODE_ZONA'
    ];
    error_log("Added KODE_ZONA query: $kode_zona_asal -> $kode_zona_tujuan");
    
    // Eksekusi dengan prioritas
    foreach ($queries as $query) {
        error_log("Executing {$query['type']} query: {$query['sql']}");
        error_log("With params: " . implode(', ', $query['params']));
        
        $stmt = $conn->prepare($query['sql']);
        if ($stmt) {
            $stmt->bind_param(str_repeat('s', count($query['params'])), ...$query['params']);
            if ($stmt->execute()) {
                $result = $stmt->get_result();
                error_log("Query returned {$result->num_rows} rows");
                if ($result->num_rows > 0) {
                    $data = $result->fetch_assoc();
                    $harga = $data['harga_driver'];
                    error_log("SUCCESS: Harga ditemukan by {$query['type']}: " . implode(' -> ', $query['params']) . " = $harga");
                    $stmt->close();
                    error_log("=== END getHargaWithPriority - SUCCESS ===");
                    return $harga;
                }
            } else {
                error_log("ERROR executing query: " . $stmt->error);
            }
            $stmt->close();
        } else {
            error_log("ERROR preparing statement: " . $conn->error);
        }
    }
    
    error_log("=== END getHargaWithPriority - NO Harga Found ===");
    return false;
}

// Fungsi untuk mencoba reverse route
function getHargaReverseRoute($conn, $kode_zona_asal, $kode_zona_tujuan) {
    error_log("=== START getHargaReverseRoute ===");
    
    $zona_asal_detail = getZonaDetail($conn, $kode_zona_asal);
    $zona_tujuan_detail = getZonaDetail($conn, $kode_zona_tujuan);
    
    if (!$zona_asal_detail || !$zona_tujuan_detail) return false;
    
    $desa_asal = !empty($zona_asal_detail['desa']) ? $zona_asal_detail['desa'] : null;
    $kecamatan_asal = !empty($zona_asal_detail['kecamatan']) ? $zona_asal_detail['kecamatan'] : null;
    $kabupaten_asal = !empty($zona_asal_detail['kabupaten']) ? $zona_asal_detail['kabupaten'] : null;
    
    $desa_tujuan = !empty($zona_tujuan_detail['desa']) ? $zona_tujuan_detail['desa'] : null;
    $kecamatan_tujuan = !empty($zona_tujuan_detail['kecamatan']) ? $zona_tujuan_detail['kecamatan'] : null;
    $kabupaten_tujuan = !empty($zona_tujuan_detail['kabupaten']) ? $zona_tujuan_detail['kabupaten'] : null;
    
    // Reverse queries (tujuan -> asal)
    $reverse_queries = [];
    
    if ($desa_tujuan && $desa_asal) {
        $reverse_queries[] = [
            'sql' => "SELECT harga_driver FROM ajmatrix_price 
                     WHERE desa_asal = ? AND desa_tujuan = ? 
                     AND is_active = 1 
                     ORDER BY created_at DESC LIMIT 1",
            'params' => [$desa_tujuan, $desa_asal],
            'type' => 'REVERSE_DESA'
        ];
    }
    
    if ($kecamatan_tujuan && $kecamatan_asal) {
        $reverse_queries[] = [
            'sql' => "SELECT harga_driver FROM ajmatrix_price 
                     WHERE kecamatan_asal = ? AND kecamatan_tujuan = ? 
                     AND is_active = 1 
                     ORDER BY created_at DESC LIMIT 1",
            'params' => [$kecamatan_tujuan, $kecamatan_asal],
            'type' => 'REVERSE_KECAMATAN'
        ];
    }
    
    if ($kabupaten_tujuan && $kabupaten_asal) {
        $reverse_queries[] = [
            'sql' => "SELECT harga_driver FROM ajmatrix_price 
                     WHERE kabupaten_asal = ? AND kabupaten_tujuan = ? 
                     AND is_active = 1 
                     ORDER BY created_at DESC LIMIT 1",
            'params' => [$kabupaten_tujuan, $kabupaten_asal],
            'type' => 'REVERSE_KABUPATEN'
        ];
    }
    
    $reverse_queries[] = [
        'sql' => "SELECT harga_driver FROM ajmatrix_price 
                 WHERE kode_zona_asal = ? AND kode_zona_tujuan = ? 
                 AND is_active = 1 
                 ORDER BY created_at DESC LIMIT 1",
        'params' => [$kode_zona_tujuan, $kode_zona_asal],
        'type' => 'REVERSE_KODE_ZONA'
    ];
    
    foreach ($reverse_queries as $query) {
        error_log("Executing REVERSE {$query['type']} query");
        $stmt = $conn->prepare($query['sql']);
        if ($stmt) {
            $stmt->bind_param(str_repeat('s', count($query['params'])), ...$query['params']);
            if ($stmt->execute()) {
                $result = $stmt->get_result();
                error_log("Reverse query returned {$result->num_rows} rows");
                if ($result->num_rows > 0) {
                    $data = $result->fetch_assoc();
                    $harga = $data['harga_driver'];
                    error_log("SUCCESS: Harga ditemukan by REVERSE {$query['type']}");
                    $stmt->close();
                    error_log("=== END getHargaReverseRoute - SUCCESS ===");
                    return $harga;
                }
            }
            $stmt->close();
        }
    }
    
    error_log("=== END getHargaReverseRoute - NO Harga Found ===");
    return false;
}

// Main execution
if (isset($_GET['zona_asal']) && isset($_GET['zona_tujuan'])) {
    $zona_asal = trim($_GET['zona_asal']);
    $zona_tujuan = trim($_GET['zona_tujuan']);
    
    error_log("=== API CALL ===");
    error_log("Request: zona_asal=$zona_asal, zona_tujuan=$zona_tujuan");
    
    // Validasi input
    if (empty($zona_asal) || empty($zona_tujuan)) {
        error_log("ERROR: Parameter kosong");
        echo json_encode(['success' => false, 'message' => 'Parameter zona tidak boleh kosong']);
        exit;
    }
    
    // Langsung gunakan logika normal
    $harga = getHargaWithPriority($conn, $zona_asal, $zona_tujuan);
    
    if ($harga !== false) {
        error_log("RESPONSE: Success - Harga: $harga");
        echo json_encode([
            'success' => true, 
            'harga' => (int)$harga,
            'message' => 'Harga berhasil ditemukan'
        ]);
    } else {
        error_log("Primary search failed, trying reverse route...");
        // Coba reverse route
        $harga_reverse = getHargaReverseRoute($conn, $zona_asal, $zona_tujuan);
        
        if ($harga_reverse !== false) {
            error_log("RESPONSE: Success (Reverse) - Harga: $harga_reverse");
            echo json_encode([
                'success' => true, 
                'harga' => (int)$harga_reverse,
                'message' => 'Harga berhasil ditemukan (reverse route)'
            ]);
        } else {
            error_log("RESPONSE: Failed - No harga found");
            echo json_encode([
                'success' => false, 
                'message' => 'Harga tidak ditemukan untuk rute ini'
            ]);
        }
    }
} else {
    error_log("ERROR: Parameter tidak lengkap");
    echo json_encode(['success' => false, 'message' => 'Parameter tidak lengkap']);
}
?>