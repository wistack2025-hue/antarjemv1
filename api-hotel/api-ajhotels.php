<?php
require_once 'config.php';

// Get request method
$method = $_SERVER['REQUEST_METHOD'];
$table = 'ajhotels';

// Handle different HTTP methods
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
        echo json_encode([
            'status' => 'error',
            'message' => 'Method not allowed'
        ]);
        break;
}

// GET - Read data
function handleGet($conn, $table) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : null;
    $kode_hotel = isset($_GET['kode_hotel']) ? $_GET['kode_hotel'] : null;
    
    if ($id) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE idhotel = ?");
        $stmt->bind_param("i", $id);
    } elseif ($kode_hotel) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE kode_hotel = ?");
        $stmt->bind_param("s", $kode_hotel);
    } else {
        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
        $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
        $stmt = $conn->prepare("SELECT * FROM $table ORDER BY idhotel DESC LIMIT ? OFFSET ?");
        $stmt->bind_param("ii", $limit, $offset);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($id || $kode_hotel) {
        $data = $result->fetch_assoc();
        if ($data) {
            if (!empty($data['img'])) {
                $data['img_url'] = 'https://leadapiv2.antarjemput.id/api-hotel/img/' . $data['img'];
            }
            echo json_encode([
                'status' => 'success',
                'data' => $data
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ]);
        }
    } else {
        $data = [];
        while ($row = $result->fetch_assoc()) {
            if (!empty($row['img'])) {
                $row['img_url'] = 'https://leadapiv2.antarjemput.id/api-hotel/img/' . $row['img'];
            }
            $data[] = $row;
        }
        echo json_encode([
            'status' => 'success',
            'count' => count($data),
            'data' => $data
        ]);
    }
    
    $stmt->close();
}

// POST - Create data
function handlePost($conn, $table) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $required = ['kode_hotel', 'nama_hotel', 'alamat', 'telepon', 'email', 'username', 'password'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => "Field $field wajib diisi"
            ]);
            return;
        }
    }
    
    $uuid_hotel = bin2hex(random_bytes(16));
    $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO $table (uuid_hotel, kode_hotel, nama_hotel, alamat, telepon, email, kode_zona, kabupaten, kecamatan, desa, bintang, username, password, kode_referral, is_active, img) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $kode_zona = $data['kode_zona'] ?? '';
    $kabupaten = $data['kabupaten'] ?? null;
    $kecamatan = $data['kecamatan'] ?? null;
    $desa = $data['desa'] ?? null;
    $bintang = $data['bintang'] ?? 0;
    $kode_referral = $data['kode_referral'] ?? '';
    $is_active = $data['is_active'] ?? 1;
    $img = $data['img'] ?? '';
    
    $stmt->bind_param("ssssssssssisssis", 
        $uuid_hotel, $data['kode_hotel'], $data['nama_hotel'], $data['alamat'],
        $data['telepon'], $data['email'], $kode_zona, $kabupaten, $kecamatan,
        $desa, $bintang, $data['username'], $hashed_password, $kode_referral,
        $is_active, $img
    );
    
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode([
            'status' => 'success',
            'message' => 'Data berhasil ditambahkan',
            'id' => $conn->insert_id
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal menambahkan data: ' . $stmt->error
        ]);
    }
    
    $stmt->close();
}

// PUT - Update data
function handlePut($conn, $table) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id']) && !isset($data['kode_hotel'])) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'ID atau kode_hotel wajib diisi'
        ]);
        return;
    }
    
    $fields = [];
    $values = [];
    $types = '';
    
    $allowed_fields = ['nama_hotel', 'alamat', 'telepon', 'email', 'kode_zona', 'kabupaten', 'kecamatan', 'desa', 'bintang', 'username', 'is_active', 'img'];
    
    foreach ($allowed_fields as $field) {
        if (isset($data[$field])) {
            $fields[] = "$field = ?";
            $values[] = $data[$field];
            $types .= is_int($data[$field]) ? 'i' : 's';
        }
    }
    
    if (isset($data['password']) && !empty($data['password'])) {
        $fields[] = "password = ?";
        $values[] = password_hash($data['password'], PASSWORD_DEFAULT);
        $types .= 's';
    }
    
    if (empty($fields)) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'Tidak ada data yang diupdate'
        ]);
        return;
    }
    
    if (isset($data['id'])) {
        $where = "idhotel = ?";
        $values[] = intval($data['id']);
        $types .= 'i';
    } else {
        $where = "kode_hotel = ?";
        $values[] = $data['kode_hotel'];
        $types .= 's';
    }
    
    $sql = "UPDATE $table SET " . implode(', ', $fields) . " WHERE $where";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$values);
    
    if ($stmt->execute()) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Data berhasil diupdate'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal mengupdate data: ' . $stmt->error
        ]);
    }
    
    $stmt->close();
}

// DELETE - Delete data
function handleDelete($conn, $table) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id']) && !isset($data['kode_hotel'])) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'ID atau kode_hotel wajib diisi'
        ]);
        return;
    }
    
    if (isset($data['id'])) {
        $stmt = $conn->prepare("DELETE FROM $table WHERE idhotel = ?");
        $stmt->bind_param("i", $data['id']);
    } else {
        $stmt = $conn->prepare("DELETE FROM $table WHERE kode_hotel = ?");
        $stmt->bind_param("s", $data['kode_hotel']);
    }
    
    if ($stmt->execute()) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Data berhasil dihapus'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal menghapus data: ' . $stmt->error
        ]);
    }
    
    $stmt->close();
}

$conn->close();
?>







