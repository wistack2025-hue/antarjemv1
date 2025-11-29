<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$table = 'ajprofil';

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
    $kode_driver = isset($_GET['kode_driver']) ? $_GET['kode_driver'] : null;
    
    if ($id) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE idprofil = ?");
        $stmt->bind_param("i", $id);
    } elseif ($kode_driver) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE kode_driver = ?");
        $stmt->bind_param("s", $kode_driver);
    } else {
        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
        $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
        $stmt = $conn->prepare("SELECT * FROM $table ORDER BY idprofil DESC LIMIT ? OFFSET ?");
        $stmt->bind_param("ii", $limit, $offset);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($id || $kode_driver) {
        $data = $result->fetch_assoc();
        if ($data) {
            if (!empty($data['img'])) {
                $data['img_url'] = 'https://leadapiv2.antarjemput.id/api-driver/img-profil/' . $data['img'];
            }
            echo json_encode(['status' => 'success', 'data' => $data]);
        } else {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
        }
    } else {
        $data = [];
        while ($row = $result->fetch_assoc()) {
            if (!empty($row['img'])) {
                $row['img_url'] = 'https://leadapiv2.antarjemput.id/api-driver/img-profil/' . $row['img'];
            }
            $data[] = $row;
        }
        echo json_encode(['status' => 'success', 'count' => count($data), 'data' => $data]);
    }
    
    $stmt->close();
}

function handlePost($conn, $table) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['kode_driver']) || empty($data['kode_driver'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Field kode_driver wajib diisi']);
        return;
    }
    
    $uuid_profil = bin2hex(random_bytes(16));
    $img = $data['img'] ?? '';
    
    $sql = "INSERT INTO $table (uuid_profil, kode_driver, img) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $uuid_profil, $data['kode_driver'], $img);
    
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
    
    if (!isset($data['id']) && !isset($data['kode_driver'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'ID atau kode_driver wajib diisi']);
        return;
    }
    
    $fields = [];
    $values = [];
    $types = '';
    
    if (isset($data['img'])) {
        $fields[] = "img = ?";
        $values[] = $data['img'];
        $types .= 's';
    }
    
    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Tidak ada data yang diupdate']);
        return;
    }
    
    if (isset($data['id'])) {
        $where = "idprofil = ?";
        $values[] = intval($data['id']);
        $types .= 'i';
    } else {
        $where = "kode_driver = ?";
        $values[] = $data['kode_driver'];
        $types .= 's';
    }
    
    $sql = "UPDATE $table SET " . implode(', ', $fields) . " WHERE $where";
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
    
    if (!isset($data['id']) && !isset($data['kode_driver'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'ID atau kode_driver wajib diisi']);
        return;
    }
    
    if (isset($data['id'])) {
        $stmt = $conn->prepare("DELETE FROM $table WHERE idprofil = ?");
        $stmt->bind_param("i", $data['id']);
    } else {
        $stmt = $conn->prepare("DELETE FROM $table WHERE kode_driver = ?");
        $stmt->bind_param("s", $data['kode_driver']);
    }
    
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







