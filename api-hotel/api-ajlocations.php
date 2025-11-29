<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$table = 'ajlocations';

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
    $kategori = isset($_GET['kategori']) ? $_GET['kategori'] : null;
    $is_active = isset($_GET['is_active']) ? intval($_GET['is_active']) : null;
    
    if ($id) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE idlocations = ?");
        $stmt->bind_param("i", $id);
    } elseif ($kode_zona) {
        if ($kategori) {
            $stmt = $conn->prepare("SELECT * FROM $table WHERE kode_zona = ? AND kategori = ?");
            $stmt->bind_param("ss", $kode_zona, $kategori);
        } else {
            $stmt = $conn->prepare("SELECT * FROM $table WHERE kode_zona = ?");
            $stmt->bind_param("s", $kode_zona);
        }
    } elseif ($kategori) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE kategori = ?");
        $stmt->bind_param("s", $kategori);
    } elseif ($is_active !== null) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE is_active = ?");
        $stmt->bind_param("i", $is_active);
    } else {
        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
        $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
        $stmt = $conn->prepare("SELECT * FROM $table ORDER BY idlocations DESC LIMIT ? OFFSET ?");
        $stmt->bind_param("ii", $limit, $offset);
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
    
    if (!isset($data['nama_lokasi']) || !isset($data['kode_zona'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Field nama_lokasi dan kode_zona wajib diisi']);
        return;
    }
    
    $uuid_location = bin2hex(random_bytes(16));
    $idzonas = $data['idzonas'] ?? null;
    $alamat_detail = $data['alamat_detail'] ?? null;
    $kategori = $data['kategori'] ?? 'Lainnya';
    $kabupaten = $data['kabupaten'] ?? null;
    $kecamatan = $data['kecamatan'] ?? null;
    $desa = $data['desa'] ?? null;
    $is_active = $data['is_active'] ?? 1;
    
    $sql = "INSERT INTO $table (uuid_location, idzonas, nama_lokasi, kode_zona, alamat_detail, kategori, kabupaten, kecamatan, desa, is_active) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sisssssssi", 
        $uuid_location, $idzonas, $data['nama_lokasi'], $data['kode_zona'], 
        $alamat_detail, $kategori, $kabupaten, $kecamatan, $desa, $is_active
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
    
    $allowed_fields = ['idzonas', 'nama_lokasi', 'kode_zona', 'alamat_detail', 'kategori', 'kabupaten', 'kecamatan', 'desa', 'is_active'];
    
    foreach ($allowed_fields as $field) {
        if (isset($data[$field])) {
            $fields[] = "$field = ?";
            $values[] = $data[$field];
            if ($field == 'is_active' || $field == 'idzonas') {
                $types .= 'i';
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
    
    $sql = "UPDATE $table SET " . implode(', ', $fields) . " WHERE idlocations = ?";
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
    
    $stmt = $conn->prepare("DELETE FROM $table WHERE idlocations = ?");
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







