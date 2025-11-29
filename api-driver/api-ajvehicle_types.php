<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$table = 'ajvehicle_types';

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
    $kode_unit = isset($_GET['kode_unit']) ? $_GET['kode_unit'] : null;
    $is_active = isset($_GET['is_active']) ? intval($_GET['is_active']) : null;
    
    if ($id) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE idtype = ?");
        $stmt->bind_param("i", $id);
    } elseif ($kode_unit) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE kode_unit = ?");
        $stmt->bind_param("s", $kode_unit);
    } elseif ($is_active !== null) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE is_active = ? ORDER BY idtype DESC");
        $stmt->bind_param("i", $is_active);
    } else {
        $stmt = $conn->prepare("SELECT * FROM $table ORDER BY idtype DESC");
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($id || $kode_unit) {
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
    
    if (!isset($data['kode_unit']) || !isset($data['jenis_kendaraan']) || !isset($data['kapasitas_penumpang'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Field kode_unit, jenis_kendaraan, dan kapasitas_penumpang wajib diisi']);
        return;
    }
    
    $is_active = $data['is_active'] ?? 1;
    
    $sql = "INSERT INTO $table (kode_unit, jenis_kendaraan, kapasitas_penumpang, is_active) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssii", $data['kode_unit'], $data['jenis_kendaraan'], $data['kapasitas_penumpang'], $is_active);
    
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
    
    if (isset($data['kode_unit'])) {
        $fields[] = "kode_unit = ?";
        $values[] = $data['kode_unit'];
        $types .= 's';
    }
    
    if (isset($data['jenis_kendaraan'])) {
        $fields[] = "jenis_kendaraan = ?";
        $values[] = $data['jenis_kendaraan'];
        $types .= 's';
    }
    
    if (isset($data['kapasitas_penumpang'])) {
        $fields[] = "kapasitas_penumpang = ?";
        $values[] = intval($data['kapasitas_penumpang']);
        $types .= 'i';
    }
    
    if (isset($data['is_active'])) {
        $fields[] = "is_active = ?";
        $values[] = intval($data['is_active']);
        $types .= 'i';
    }
    
    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Tidak ada data yang diupdate']);
        return;
    }
    
    $values[] = intval($data['id']);
    $types .= 'i';
    
    $sql = "UPDATE $table SET " . implode(', ', $fields) . " WHERE idtype = ?";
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
    
    $stmt = $conn->prepare("DELETE FROM $table WHERE idtype = ?");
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







