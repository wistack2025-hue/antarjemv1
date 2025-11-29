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
    echo json_encode(['success' => false, 'message' => 'Nomor telepon atau password tidak boleh kosong']);
    exit();
}

// Validate phone number
$telepon = preg_replace('/[^0-9]/', '', $telepon);
if (!preg_match('/^628\d{8,13}$/', $telepon)) {
    echo json_encode(['success' => false, 'message' => 'Format nomor telepon tidak valid']);
    exit();
}

// Validate password
if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password harus minimal 6 karakter']);
    exit();
}

// Check if phone number exists in ajhotels
$sql = "SELECT idhotel FROM ajhotels WHERE telepon = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $telepon);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Nomor telepon tidak terdaftar']);
    exit();
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Update password
$sql = "UPDATE ajhotels SET password = ? WHERE telepon = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ss', $hashed_password, $telepon);
if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal mereset password']);
}

$stmt->close();
$conn->close();
?>