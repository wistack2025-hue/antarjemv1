<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$table = 'landingkeunggulan';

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
    
    if ($id) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE idkeunggulan = ?");
        $stmt->bind_param("i", $id);
    } else {
        $stmt = $conn->prepare("SELECT * FROM $table ORDER BY idkeunggulan DESC");
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($id) {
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
    
    if (!isset($data['nama_keunggulan']) || !isset($data['keterangan'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Field nama_keunggulan dan keterangan wajib diisi']);
        return;
    }
    
    $sql = "INSERT INTO $table (nama_keunggulan, keterangan) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $data['nama_keunggulan'], $data['keterangan']);
    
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
    
    if (isset($data['nama_keunggulan'])) {
        $fields[] = "nama_keunggulan = ?";
        $values[] = $data['nama_keunggulan'];
        $types .= 's';
    }
    
    if (isset($data['keterangan'])) {
        $fields[] = "keterangan = ?";
        $values[] = $data['keterangan'];
        $types .= 's';
    }
    
    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Tidak ada data yang diupdate']);
        return;
    }
    
    $values[] = intval($data['id']);
    $types .= 'i';
    
    $sql = "UPDATE $table SET " . implode(', ', $fields) . " WHERE idkeunggulan = ?";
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
    
    $stmt = $conn->prepare("DELETE FROM $table WHERE idkeunggulan = ?");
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







