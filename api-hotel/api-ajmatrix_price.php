<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$table = 'ajmatrix_price';

switch ($method) {
    case 'GET':
        handleGet($conn, $table);
        break;
    case 'POST':
        handlePost($conn, $table);
        break;
    case 'PUT':
        handlePut($conn, $table);
        break;
    case 'DELETE':
        handleDelete($conn, $table);
        break;
    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
        break;
}

function handleGet($conn, $table) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : null;
    $kode_zona_asal = isset($_GET['kode_zona_asal']) ? $_GET['kode_zona_asal'] : null;
    $kode_zona_tujuan = isset($_GET['kode_zona_tujuan']) ? $_GET['kode_zona_tujuan'] : null;
    $is_active = isset($_GET['is_active']) ? intval($_GET['is_active']) : null;
    
    if ($id) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE idprice = ?");
        $stmt->bind_param("i", $id);
    } elseif ($kode_zona_asal && $kode_zona_tujuan) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE kode_zona_asal = ? AND kode_zona_tujuan = ?");
        $stmt->bind_param("ss", $kode_zona_asal, $kode_zona_tujuan);
    } elseif ($kode_zona_asal) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE kode_zona_asal = ?");
        $stmt->bind_param("s", $kode_zona_asal);
    } elseif ($is_active !== null) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE is_active = ?");
        $stmt->bind_param("i", $is_active);
    } else {
        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
        $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
        $stmt = $conn->prepare("SELECT * FROM $table ORDER BY idprice DESC LIMIT ? OFFSET ?");
        $stmt->bind_param("ii", $limit, $offset);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($id || ($kode_zona_asal && $kode_zona_tujuan)) {
        $data = $result->fetch_assoc();
        if ($data) {
            echo json_encode(['status' => 'success', 'data' => $data]);
        } else {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
        }
    } else {
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode(['status' => 'success', 'count' => count($data), 'data' => $data]);
    }
    
    $stmt->close();
}

function handlePost($conn, $table) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $required = ['kode_matrix', 'kode_zona_asal', 'idzonas_asal', 'kode_zona_tujuan', 'idzonas_tujuan', 'harga_driver', 'komisi'];
    foreach ($required as $field) {
        if (!isset($data[$field])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => "Field $field wajib diisi"]);
            return;
        }
    }
    
    $uuid_matrix = bin2hex(random_bytes(16));
    $kabupaten_asal = $data['kabupaten_asal'] ?? null;
    $kecamatan_asal = $data['kecamatan_asal'] ?? null;
    $desa_asal = $data['desa_asal'] ?? null;
    $kabupaten_tujuan = $data['kabupaten_tujuan'] ?? null;
    $kecamatan_tujuan = $data['kecamatan_tujuan'] ?? null;
    $desa_tujuan = $data['desa_tujuan'] ?? null;
    $is_active = $data['is_active'] ?? 1;
    
    $sql = "INSERT INTO $table (uuid_matrix, kode_matrix, kode_zona_asal, idzonas_asal, kabupaten_asal, kecamatan_asal, desa_asal, 
            kode_zona_tujuan, idzonas_tujuan, kabupaten_tujuan, kecamatan_tujuan, desa_tujuan, harga_driver, komisi, is_active) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssissssisssdii", 
        $uuid_matrix, $data['kode_matrix'], $data['kode_zona_asal'], $data['idzonas_asal'],
        $kabupaten_asal, $kecamatan_asal, $desa_asal, $data['kode_zona_tujuan'], $data['idzonas_tujuan'],
        $kabupaten_tujuan, $kecamatan_tujuan, $desa_tujuan, $data['harga_driver'], $data['komisi'], $is_active
    );
    
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil ditambahkan', 'id' => $conn->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan data: ' . $stmt->error]);
    }
    
    $stmt->close();
}

function handlePut($conn, $table) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'ID wajib diisi']);
        return;
    }
    
    $fields = [];
    $values = [];
    $types = '';
    
    $allowed_fields = ['kode_matrix', 'kode_zona_asal', 'idzonas_asal', 'kabupaten_asal', 'kecamatan_asal', 'desa_asal',
                       'kode_zona_tujuan', 'idzonas_tujuan', 'kabupaten_tujuan', 'kecamatan_tujuan', 'desa_tujuan',
                       'harga_driver', 'komisi', 'is_active'];
    
    foreach ($allowed_fields as $field) {
        if (isset($data[$field])) {
            $fields[] = "$field = ?";
            $values[] = $data[$field];
            if (in_array($field, ['idzonas_asal', 'idzonas_tujuan', 'komisi', 'is_active'])) {
                $types .= 'i';
            } elseif ($field == 'harga_driver') {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
    }
    
    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Tidak ada data yang diupdate']);
        return;
    }
    
    $values[] = intval($data['id']);
    $types .= 'i';
    
    $sql = "UPDATE $table SET " . implode(', ', $fields) . " WHERE idprice = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$values);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil diupdate']);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate data: ' . $stmt->error]);
    }
    
    $stmt->close();
}

function handleDelete($conn, $table) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'ID wajib diisi']);
        return;
    }
    
    $stmt = $conn->prepare("DELETE FROM $table WHERE idprice = ?");
    $stmt->bind_param("i", $data['id']);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data: ' . $stmt->error]);
    }
    
    $stmt->close();
}

$conn->close();
?>







