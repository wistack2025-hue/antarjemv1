<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$table = 'ajdrivers';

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
    $telepon = isset($_GET['telepon']) ? $_GET['telepon'] : null;
    
    if ($id) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE iddriver = ?");
        $stmt->bind_param("i", $id);
    } elseif ($kode_driver) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE kode_driver = ?");
        $stmt->bind_param("s", $kode_driver);
    } elseif ($telepon) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE telepon = ?");
        $stmt->bind_param("s", $telepon);
    } else {
        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
        $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
        $stmt = $conn->prepare("SELECT * FROM $table ORDER BY iddriver DESC LIMIT ? OFFSET ?");
        $stmt->bind_param("ii", $limit, $offset);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($id || $kode_driver || $telepon) {
        $data = $result->fetch_assoc();
        if ($data) {
            unset($data['password']); // Jangan kirim password
            echo json_encode(['status' => 'success', 'data' => $data]);
        } else {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
        }
    } else {
        $data = [];
        while ($row = $result->fetch_assoc()) {
            unset($row['password']); // Jangan kirim password
            $data[] = $row;
        }
        echo json_encode(['status' => 'success', 'count' => count($data), 'data' => $data]);
    }
    
    $stmt->close();
}

function handlePost($conn, $table) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $required = ['nama', 'telepon', 'password', 'jenis_kendaraan', 'nomor_unit'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => "Field $field wajib diisi"]);
            return;
        }
    }
    
    $uuid_driver = bin2hex(random_bytes(16));
    $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
    $kode_driver = $data['kode_driver'] ?? '';
    $tanggal_daftar = $data['tanggal_daftar'] ?? date('Y-m-d');
    $akun_verifikasi = $data['akun_verifikasi'] ?? 'Belum Terverifikasi';
    $status_akun = $data['status_akun'] ?? 'Aktif';
    $kode_referral = $data['kode_referral'] ?? '';
    
    $sql = "INSERT INTO $table (uuid_driver, jenis_kendaraan, nama, telepon, password, kode_driver, tanggal_daftar, nomor_unit, akun_verifikasi, status_akun, kode_referral) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssssss", 
        $uuid_driver, $data['jenis_kendaraan'], $data['nama'], $data['telepon'],
        $hashed_password, $kode_driver, $tanggal_daftar, $data['nomor_unit'],
        $akun_verifikasi, $status_akun, $kode_referral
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
    
    if (!isset($data['id']) && !isset($data['kode_driver'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'ID atau kode_driver wajib diisi']);
        return;
    }
    
    $fields = [];
    $values = [];
    $types = '';
    
    $allowed_fields = ['nama', 'telepon', 'jenis_kendaraan', 'nomor_unit', 'akun_verifikasi', 'status_akun', 'kode_referral'];
    
    foreach ($allowed_fields as $field) {
        if (isset($data[$field])) {
            $fields[] = "$field = ?";
            $values[] = $data[$field];
            $types .= 's';
        }
    }
    
    if (isset($data['password']) && !empty($data['password'])) {
        $fields[] = "password = ?";
        $values[] = password_hash($data['password'], PASSWORD_DEFAULT);
        $types .= 's';
    }
    
    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Tidak ada data yang diupdate']);
        return;
    }
    
    if (isset($data['id'])) {
        $where = "iddriver = ?";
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
        $stmt = $conn->prepare("DELETE FROM $table WHERE iddriver = ?");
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







