<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$table = 'ajverifikasi';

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
        $stmt = $conn->prepare("SELECT * FROM $table WHERE idverifikasi = ?");
        $stmt->bind_param("i", $id);
    } elseif ($kode_driver) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE kode_driver = ?");
        $stmt->bind_param("s", $kode_driver);
    } else {
        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
        $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
        $stmt = $conn->prepare("SELECT * FROM $table ORDER BY idverifikasi DESC LIMIT ? OFFSET ?");
        $stmt->bind_param("ii", $limit, $offset);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($id || $kode_driver) {
        $data = $result->fetch_assoc();
        if ($data) {
            // Add full URLs for images
            if (!empty($data['foto_wajah'])) {
                $data['foto_wajah_url'] = 'https://leadapiv2.antarjemput.id/api-driver/img-verifikasi/' . $data['foto_wajah'];
            }
            if (!empty($data['foto_ktp'])) {
                $data['foto_ktp_url'] = 'https://leadapiv2.antarjemput.id/api-driver/img-verifikasi/' . $data['foto_ktp'];
            }
            if (!empty($data['foto_tabungan'])) {
                $data['foto_tabungan_url'] = 'https://leadapiv2.antarjemput.id/api-driver/img-verifikasi/' . $data['foto_tabungan'];
            }
            if (!empty($data['foto_kendaraan'])) {
                $data['foto_kendaraan_url'] = 'https://leadapiv2.antarjemput.id/api-driver/img-verifikasi/' . $data['foto_kendaraan'];
            }
            echo json_encode(['status' => 'success', 'data' => $data]);
        } else {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
        }
    } else {
        $data = [];
        while ($row = $result->fetch_assoc()) {
            // Add full URLs for images
            if (!empty($row['foto_wajah'])) {
                $row['foto_wajah_url'] = 'https://leadapiv2.antarjemput.id/api-driver/img-verifikasi/' . $row['foto_wajah'];
            }
            if (!empty($row['foto_ktp'])) {
                $row['foto_ktp_url'] = 'https://leadapiv2.antarjemput.id/api-driver/img-verifikasi/' . $row['foto_ktp'];
            }
            if (!empty($row['foto_tabungan'])) {
                $row['foto_tabungan_url'] = 'https://leadapiv2.antarjemput.id/api-driver/img-verifikasi/' . $row['foto_tabungan'];
            }
            if (!empty($row['foto_kendaraan'])) {
                $row['foto_kendaraan_url'] = 'https://leadapiv2.antarjemput.id/api-driver/img-verifikasi/' . $row['foto_kendaraan'];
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
    
    $uuid_verifikasi = bin2hex(random_bytes(16));
    $nama = $data['nama'] ?? '';
    $foto_wajah = $data['foto_wajah'] ?? '';
    $foto_ktp = $data['foto_ktp'] ?? '';
    $foto_tabungan = $data['foto_tabungan'] ?? '';
    $foto_kendaraan = $data['foto_kendaraan'] ?? '';
    $status_verifikasi = $data['status_verifikasi'] ?? 1;
    $catatan = $data['catatan'] ?? '';
    
    $sql = "INSERT INTO $table (uuid_verifikasi, kode_driver, nama, foto_wajah, foto_ktp, foto_tabungan, foto_kendaraan, status_verifikasi, catatan) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssis", 
        $uuid_verifikasi, $data['kode_driver'], $nama, $foto_wajah,
        $foto_ktp, $foto_tabungan, $foto_kendaraan, $status_verifikasi, $catatan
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
    
    $allowed_fields = ['nama', 'foto_wajah', 'foto_ktp', 'foto_tabungan', 'foto_kendaraan', 'status_verifikasi', 'catatan'];
    
    foreach ($allowed_fields as $field) {
        if (isset($data[$field])) {
            $fields[] = "$field = ?";
            $values[] = $data[$field];
            $types .= ($field == 'status_verifikasi') ? 'i' : 's';
        }
    }
    
    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Tidak ada data yang diupdate']);
        return;
    }
    
    if (isset($data['id'])) {
        $where = "idverifikasi = ?";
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
        $stmt = $conn->prepare("DELETE FROM $table WHERE idverifikasi = ?");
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







