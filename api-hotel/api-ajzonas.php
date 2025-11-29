<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$table = 'ajzonas';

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
    $kode_zona = isset($_GET['kode_zona']) ? $_GET['kode_zona'] : null;
    $uuid_zona = isset($_GET['uuid_zona']) ? $_GET['uuid_zona'] : null;
    $kabupaten = isset($_GET['kabupaten']) ? $_GET['kabupaten'] : null;
    
    if ($id) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE idzonas = ?");
        $stmt->bind_param("i", $id);
    } elseif ($kode_zona) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE kode_zona = ?");
        $stmt->bind_param("s", $kode_zona);
    } elseif ($uuid_zona) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE uuid_zona = ?");
        $stmt->bind_param("s", $uuid_zona);
    } elseif ($kabupaten) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE kabupaten = ?");
        $stmt->bind_param("s", $kabupaten);
    } else {
        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
        $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
        $stmt = $conn->prepare("SELECT * FROM $table ORDER BY idzonas DESC LIMIT ? OFFSET ?");
        $stmt->bind_param("ii", $limit, $offset);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($id || $kode_zona || $uuid_zona) {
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
    
    if (!isset($data['kode_zona']) || empty($data['kode_zona'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Field kode_zona wajib diisi']);
        return;
    }
    
    $uuid_zona = $data['uuid_zona'] ?? '';
    if (empty($uuid_zona)) {
        $uuid_zona = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }
    
    $sql = "INSERT INTO $table (uuid_zona, kode_zona, kabupaten, kecamatan, desa) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $kabupaten = $data['kabupaten'] ?? null;
    $kecamatan = $data['kecamatan'] ?? null;
    $desa = $data['desa'] ?? null;
    $stmt->bind_param("sssss", $uuid_zona, $data['kode_zona'], $kabupaten, $kecamatan, $desa);
    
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
    
    if (isset($data['uuid_zona'])) {
        $fields[] = "uuid_zona = ?";
        $values[] = $data['uuid_zona'];
        $types .= 's';
    }
    
    if (isset($data['kode_zona'])) {
        $fields[] = "kode_zona = ?";
        $values[] = $data['kode_zona'];
        $types .= 's';
    }
    
    if (isset($data['kabupaten'])) {
        $fields[] = "kabupaten = ?";
        $values[] = $data['kabupaten'];
        $types .= 's';
    }
    
    if (isset($data['kecamatan'])) {
        $fields[] = "kecamatan = ?";
        $values[] = $data['kecamatan'];
        $types .= 's';
    }
    
    if (isset($data['desa'])) {
        $fields[] = "desa = ?";
        $values[] = $data['desa'];
        $types .= 's';
    }
    
    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Tidak ada data yang diupdate']);
        return;
    }
    
    $values[] = intval($data['id']);
    $types .= 'i';
    
    $sql = "UPDATE $table SET " . implode(', ', $fields) . " WHERE idzonas = ?";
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
    
    $stmt = $conn->prepare("DELETE FROM $table WHERE idzonas = ?");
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







