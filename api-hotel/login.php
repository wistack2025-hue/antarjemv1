<?php
require_once 'config.php';

// CORS headers (already in config.php, but ensure they're set)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'message' => 'Method not allowed'
    ]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

// Jika data tidak dalam format JSON, coba ambil dari POST
if (!$data) {
    $data = $_POST;
}

$username = trim($data['username'] ?? '');
$password = trim($data['password'] ?? '');

if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Username dan password wajib diisi'
    ]);
    exit;
}

// Query untuk mencari hotel berdasarkan username
$sql = "SELECT * FROM ajhotels WHERE username = ? AND is_active = 1";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $conn->error
    ]);
    exit;
}

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(401);
    echo json_encode([
        'status' => 'error',
        'message' => 'Username tidak ditemukan atau akun tidak aktif'
    ]);
    $stmt->close();
    exit;
}

$hotel = $result->fetch_assoc();

// Verifikasi password
if (!password_verify($password, $hotel['password'])) {
    http_response_code(401);
    echo json_encode([
        'status' => 'error',
        'message' => 'Password salah'
    ]);
    $stmt->close();
    exit;
}

// Hapus password dari response
unset($hotel['password']);

// Tambahkan img_url jika ada
if (!empty($hotel['img'])) {
    $hotel['img_url'] = 'https://leadapiv2.antarjemput.id/api-hotel/img/' . $hotel['img'];
}

// Generate token sederhana (bisa diganti dengan JWT jika diperlukan)
$token = bin2hex(random_bytes(32));
$hotel['token'] = $token;

http_response_code(200);
echo json_encode([
    'status' => 'success',
    'message' => 'Login berhasil',
    'data' => $hotel
]);

$stmt->close();
$conn->close();
?>




