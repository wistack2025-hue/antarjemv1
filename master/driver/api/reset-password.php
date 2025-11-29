<?php
header('Content-Type: application/json');

$host = "localhost";
$user = "ranj7473_antarjemput";
$pass = "ranj7473_antarjemput";
$dbname = "ranj7473_antarjemput";

// Database connection
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Process request
$input = json_decode(file_get_contents('php://input'), true);
$telepon = $input['telepon'] ?? '';
$password = $input['password'] ?? '';

if (empty($telepon) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Nomor telepon dan password tidak boleh kosong']);
    exit();
}

// Validate password length
if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password minimal 6 karakter']);
    exit();
}

// Format phone number
$telepon = preg_replace('/[^0-9]/', '', $telepon);
if (substr($telepon, 0, 1) === '0') {
    $telepon = '62' . substr($telepon, 1);
}

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Update password in database
$sql = "UPDATE ajdrivers SET password = ? WHERE telepon = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ss', $hashed_password, $telepon);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Password berhasil direset']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mereset password atau nomor telepon tidak ditemukan']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan saat mereset password']);
}

$stmt->close();
$conn->close();
?>