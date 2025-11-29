<?php
include 'config.php';

// Fungsi generate UUID untuk lokasi
function generateUUID() {
    return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff), mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
    );
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_location') {
    $response = ['success' => false, 'message' => '', 'id_lokasi' => null];
    
    try {
        $nama_lokasi = trim($_POST['nama_lokasi']);
        $kategori = trim($_POST['kategori']);
        $kode_zona = trim($_POST['kode_zona']);
        $alamat_detail = trim($_POST['alamat_detail']);
        
        // Validasi
        if (empty($nama_lokasi)) {
            throw new Exception('Nama lokasi harus diisi!');
        }
        if (empty($kategori)) {
            throw new Exception('Kategori harus dipilih!');
        }
        if (empty($kode_zona)) {
            throw new Exception('Zona harus dipilih!');
        }
        
        // Generate UUID untuk lokasi baru
        $uuid_location = generateUUID();
        
        // Cek apakah lokasi sudah ada (berdasarkan nama dan zona)
        $check_sql = "SELECT idlocations FROM ajlocations WHERE nama_lokasi = ? AND kode_zona = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ss", $nama_lokasi, $kode_zona);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            throw new Exception('Lokasi dengan nama "'.$nama_lokasi.'" di zona '.$kode_zona.' sudah ada!');
        }
        $check_stmt->close();
        
        // Insert lokasi baru dengan UUID
        $sql = "INSERT INTO ajlocations (uuid_location, nama_lokasi, kategori, kode_zona, alamat_detail, is_active) 
                VALUES (?, ?, ?, ?, ?, 1)";
        $stmt = $conn->prepare($sql);
        
        if ($stmt === false) {
            throw new Exception('Error preparing statement: ' . $conn->error);
        }
        
        $stmt->bind_param("sssss", $uuid_location, $nama_lokasi, $kategori, $kode_zona, $alamat_detail);
        
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['id_lokasi'] = $stmt->insert_id;
            $response['message'] = 'Lokasi berhasil ditambahkan!';
        } else {
            throw new Exception('Gagal menyimpan ke database: ' . $stmt->error);
        }
        
        $stmt->close();
        
    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
        error_log("Quick Add Location Error: " . $e->getMessage());
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
} else {
    $response = ['success' => false, 'message' => 'Invalid request method'];
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>