<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$table = 'ajorders';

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
    $kode_booking = isset($_GET['kode_booking']) ? $_GET['kode_booking'] : null;
    $kode_hotel = isset($_GET['kode_hotel']) ? $_GET['kode_hotel'] : null;
    $status_order = isset($_GET['status_order']) ? $_GET['status_order'] : null;
    
    if ($id) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE idorder = ?");
        $stmt->bind_param("i", $id);
    } elseif ($kode_booking) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE kode_booking = ?");
        $stmt->bind_param("s", $kode_booking);
    } elseif ($kode_hotel) {
        if ($status_order) {
            $stmt = $conn->prepare("SELECT * FROM $table WHERE kode_hotel = ? AND status_order = ? ORDER BY idorder DESC");
            $stmt->bind_param("ss", $kode_hotel, $status_order);
        } else {
            $stmt = $conn->prepare("SELECT * FROM $table WHERE kode_hotel = ? ORDER BY idorder DESC");
            $stmt->bind_param("s", $kode_hotel);
        }
    } else {
        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
        $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
        $stmt = $conn->prepare("SELECT * FROM $table ORDER BY idorder DESC LIMIT ? OFFSET ?");
        $stmt->bind_param("ii", $limit, $offset);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($id || $kode_booking) {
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
    
    $required = ['kode_booking', 'idhotel', 'kode_hotel', 'nama_hotel', 'nama_customer', 'telepon_customer', 
                 'kode_zona_asal', 'kode_zona_tujuan', 'lokasi_asal', 'lokasi_tujuan', 
                 'alamat_asal', 'alamat_tujuan', 'tanggal_pickup', 'waktu_pickup', 
                 'harga_driver', 'harga_hotel', 'platform_driver', 'kode_driver'];
    foreach ($required as $field) {
        if (!isset($data[$field])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => "Field $field wajib diisi"]);
            return;
        }
    }
    
    $uuid_order = bin2hex(random_bytes(16));
    $jumlah_penumpang = $data['jumlah_penumpang'] ?? 1;
    $catatan_khusus = $data['catatan_khusus'] ?? '';
    $harga_driver_ori = $data['harga_driver_ori'] ?? null;
    $platform_fee = $data['platform_fee'] ?? null;
    $metode_pembayaran = $data['metode_pembayaran'] ?? 'Tunai';
    $status_pembayaran = $data['status_pembayaran'] ?? 'Pending';
    $status_order = $data['status_order'] ?? 'Menunggu';
    $is_active = $data['is_active'] ?? 1;
    $status_pesanan = $data['status_pesanan'] ?? 1;
    
    $sql = "INSERT INTO $table (uuid_order, kode_booking, idhotel, kode_hotel, nama_hotel, nama_customer, telepon_customer, 
            jumlah_penumpang, catatan_khusus, kode_zona_asal, kode_zona_tujuan, lokasi_asal, lokasi_tujuan, 
            alamat_asal, alamat_tujuan, tanggal_pickup, waktu_pickup, harga_driver, harga_driver_ori, harga_hotel, 
            platform_fee, platform_driver, metode_pembayaran, status_pembayaran, status_order, is_active, status_pesanan, kode_driver) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssissssissssssssssddddssssiis", 
        $uuid_order, $data['kode_booking'], $data['idhotel'], $data['kode_hotel'], $data['nama_hotel'],
        $data['nama_customer'], $data['telepon_customer'], $jumlah_penumpang, $catatan_khusus,
        $data['kode_zona_asal'], $data['kode_zona_tujuan'], $data['lokasi_asal'], $data['lokasi_tujuan'],
        $data['alamat_asal'], $data['alamat_tujuan'], $data['tanggal_pickup'], $data['waktu_pickup'],
        $data['harga_driver'], $harga_driver_ori, $data['harga_hotel'], $platform_fee, $data['platform_driver'],
        $metode_pembayaran, $status_pembayaran, $status_order, $is_active, $status_pesanan, $data['kode_driver']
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
    
    if (!isset($data['id']) && !isset($data['kode_booking'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'ID atau kode_booking wajib diisi']);
        return;
    }
    
    $fields = [];
    $values = [];
    $types = '';
    
    $allowed_fields = ['nama_customer', 'telepon_customer', 'jumlah_penumpang', 'catatan_khusus', 
                       'lokasi_asal', 'lokasi_tujuan', 'alamat_asal', 'alamat_tujuan', 
                       'tanggal_pickup', 'waktu_pickup', 'harga_driver', 'harga_driver_ori', 
                       'harga_hotel', 'platform_fee', 'platform_driver', 'metode_pembayaran', 
                       'status_pembayaran', 'status_order', 'is_active', 'status_pesanan', 'kode_driver'];
    
    foreach ($allowed_fields as $field) {
        if (isset($data[$field])) {
            $fields[] = "$field = ?";
            $values[] = $data[$field];
            if (in_array($field, ['jumlah_penumpang', 'is_active', 'status_pesanan'])) {
                $types .= 'i';
            } elseif (in_array($field, ['harga_driver', 'harga_driver_ori', 'harga_hotel', 'platform_fee', 'platform_driver'])) {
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
    
    if (isset($data['id'])) {
        $where = "idorder = ?";
        $values[] = intval($data['id']);
        $types .= 'i';
    } else {
        $where = "kode_booking = ?";
        $values[] = $data['kode_booking'];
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
    
    if (!isset($data['id']) && !isset($data['kode_booking'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'ID atau kode_booking wajib diisi']);
        return;
    }
    
    if (isset($data['id'])) {
        $stmt = $conn->prepare("DELETE FROM $table WHERE idorder = ?");
        $stmt->bind_param("i", $data['id']);
    } else {
        $stmt = $conn->prepare("DELETE FROM $table WHERE kode_booking = ?");
        $stmt->bind_param("s", $data['kode_booking']);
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







